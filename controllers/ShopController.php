<?php
// Contrôleur des crèmeries : la liste de l'accueil, la fiche, puis ajouter, modifier et supprimer
namespace App\Controllers;

// Importe les modèles Shop, City, ShopImage, ShopCategory et Category et les classes Product, View, Validator et Auth
use App\Models\Shop;
use App\Models\City;
use App\Models\ShopImage;
use App\Models\ShopCategory;
use App\Models\Category;
use App\Models\Product;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class ShopController
{

    // Accueil : les crèmeries avec la recherche, les filtres et le tri (T21)
    public function index($data = [])
    {
        $form = $this->searchForm($data);
        $shop = new Shop;
        $city = new City;
        $category = new Category;
        return View::render('home', [
            'shops' => $shop->search($form['search'], $form['city_id'], $form['categories'], $form['sort']),
            'cities' => $city->selectWithProvince(),
            'allCategories' => $category->select('name'),
            'form' => $form,
            'scripts' => ['live-search.js']
        ]);
    }

    // API de live-search.js, ex. /api/shops?search=vanille&sort=rating : la même recherche, en JSON
    public function apiSearch($data = [])
    {
        $form = $this->searchForm($data);
        $shop = new Shop;
        $shops = $shop->search($form['search'], $form['city_id'], $form['categories'], $form['sort']);
        // can_edit : le JS affiche le bouton Modifier seulement à l'admin ou à la propriétaire, comme home.php
        foreach ($shops as $index => $one) {
            $shops[$index]['can_edit'] = isset($_SESSION['user_id']) && ($_SESSION['user_role'] == 'admin' || $_SESSION['user_id'] == $one['owner_id']);
        }
        return View::json(['shops' => $shops]);
    }

    // Lit les valeurs du formulaire de recherche (vides quand on arrive sur l'accueil)
    private function searchForm(array $data): array
    {
        $form = [];
        $form['search'] = trim($data['search'] ?? '');
        $form['city_id'] = (int) ($data['city_id'] ?? 0);
        $form['categories'] = [];
        // categories doit être un tableau (categories[]=1&categories[]=4), sinon on l'ignore
        if (isset($data['categories']) && is_array($data['categories'])) {
            // (int) : garde seulement des nombres, pour le SQL et pour recocher les cases dans home.php
            foreach ($data['categories'] as $categoryId) {
                $form['categories'][] = (int) $categoryId;
            }
        }
        // Le tri : seulement name, rating ou newest (name par défaut)
        $form['sort'] = $data['sort'] ?? 'name';
        if (!in_array($form['sort'], ['name', 'rating', 'newest'])) {
            $form['sort'] = 'name';
        }
        return $form;
    }

    // Affiche la fiche d'une crèmerie, ex. /shop/show?id=3 (tout le monde)
    public function show($data = [])
    {
        $shop = false;
        if (isset($data['id'])) {
            $crud = new Shop;
            $shop = $crud->selectIdWithCity((int) $data['id']);
        }
        // Pas d'id ou id qui n'existe pas : page d'erreur
        if (!$shop) {
            http_response_code(404);
            return View::render('error', ['msg' => 'Crèmerie introuvable']);
        }
        // Les images (1 à 3) et les catégories de la crèmerie
        $image = new ShopImage;
        $category = new Category;
        // Les produits de la crèmerie, pour la liste de la fiche (T16 d'Amélie)
        $product = new Product;
        return View::render('shop/show', [
            'shop' => $shop,
            'images' => $image->selectByShop($shop['id']),
            'categories' => $category->selectByShop($shop['id']),
            'products' => $product->selectByShop($shop['id'])
        ]);
    }

    // Mes crèmeries : celles de la propriétaire connectée (toutes pour l'admin)
    public function owned()
    {
        // Seulement pour une propriétaire ou l'admin connecté
        if (!$this->canManage()) return;
        $crud = new Shop;
        // L'admin gère toutes les crèmeries ; la propriétaire seulement les siennes
        if ($_SESSION['user_role'] == 'admin') {
            $shops = $crud->selectAllWithCity();
        } else {
            $shops = $crud->selectByOwner($_SESSION['user_id']);
        }
        return View::render('shop/owned', ['shops' => $shops]);
    }

    // Affiche le formulaire pour ajouter une crèmerie
    public function create()
    {
        if (!$this->canManage()) return;
        // formData : les villes, les 13 catégories et le JS
        return View::render('shop/create', $this->formData());
    }

    // Valide le formulaire et ajoute la crèmerie, ses images et ses catégories
    public function store(array $data)
    {
        if (!$this->canManage()) return;
        $val = $this->validate($data);
        // On réunit les erreurs du formulaire (Validator) et celles des photos
        $errors = array_merge($val->getErrors() ?? [], $this->imageErrors());

        if (empty($errors)) {
            $shop = new Shop;
            // owner_id : la personne connectée devient la propriétaire de la crèmerie
            $data['owner_id'] = $_SESSION['user_id'];
            $data['postal_code'] = strtoupper($data['postal_code']);
            // insert retourne l'id de la nouvelle crèmerie : il sert pour les images et les catégories
            $shopId = $shop->insert($data);
            $this->saveImagesAndCategories($shopId, $data);
            // On arrive sur la fiche de la nouvelle crèmerie
            return View::redirect('shop/show?id=' . $shopId);
        } else {
            return View::render('shop/create', $this->formData(['errors' => $errors, 'shop' => $data]));
        }
    }

    // Affiche le formulaire de modification, ex. /shop/edit?id=3
    public function edit($data = [])
    {
        if (!$this->canManage()) return;
        $shop = $this->findShop($data);
        if (!$shop) return;
        // T15 : une propriétaire ne gère que ses crèmeries (l'admin, toutes)
        if (!$this->isOwner($shop)) return $this->forbidden();

        // On remplit les champs des images et les cases des catégories avec ce qui est dans la base
        $shop = $this->addImagesAndCategories($shop);
        return View::render('shop/edit', $this->formData(['shop' => $shop]));
    }

    // Valide le formulaire et enregistre les changements, les images et les catégories
    public function update(array $data, $params = [])
    {
        if (!$this->canManage()) return;
        $shop = $this->findShop($params);
        if (!$shop) return;
        // T15 : une propriétaire ne gère que ses crèmeries (l'admin, toutes)
        if (!$this->isOwner($shop)) return $this->forbidden();

        // Les images déjà enregistrées : si la crèmerie en a la première n'est pas obligatoire
        $image = new ShopImage;
        $oldImages = $image->selectByShop($shop['id']);
        $val = $this->validate($data);
        // On réunit les erreurs du formulaire (Validator) et celles des photos
        $errors = array_merge($val->getErrors() ?? [], $this->imageErrors(!empty($oldImages)));

        if (empty($errors)) {
            $crud = new Shop;
            // On ne change pas owner_id : la crèmerie garde sa propriétaire
            $data['postal_code'] = strtoupper($data['postal_code']);
            unset($data['owner_id']);
            $crud->update($data, $shop['id']);
            $this->saveImagesAndCategories($shop['id'], $data);
            // On revient sur la fiche de la crèmerie
            return View::redirect('shop/show?id=' . $shop['id']);
        } else {
            // On garde l'id pour que le formulaire renvoie à la bonne crèmerie
            $data['id'] = $shop['id'];

            // On remet les images actuelles pour les afficher au-dessus des champs
            foreach ($oldImages as $img) {
                $data['image' . $img['position'] . '_url'] = $img['image_url'];
            }

            return View::render('shop/edit', $this->formData(['errors' => $errors, 'shop' => $data]));
        }
    }

    // Supprime la crèmerie, l'id vient d'un champ caché du formulaire
    public function delete(array $data)
    {
        if (!$this->canManage()) return;
        $shop = $this->findShop($data);
        if (!$shop) return;
        // T15 : une propriétaire ne supprime que ses crèmeries (l'admin, toutes)
        if (!$this->isOwner($shop)) return $this->forbidden();

        $crud = new Shop;
        // Les images, catégories, produits, avis et favoris partent avec (ON DELETE CASCADE)
        // Mais un produit déjà commandé bloque la suppression (order_items : ON DELETE RESTRICT)
        try {
            $crud->delete($shop['id']);
        } catch (\PDOException $e) {
            return View::render('error', ['msg' => 'Cette crèmerie a des produits déjà commandés : elle ne peut pas être supprimée.']);
        }
        // On revient sur Mes crèmeries, où était la crèmerie supprimée
        return View::redirect('shop/owned');
    }

    // Seuls les propriétaires et l'admin peuvent gérer les crèmeries
    // Auth redirige vers le login, mais le code continue, donc on arrête la méthode avec return
    private function canManage(): bool
    {
        return Auth::session() && Auth::role(['owner', 'admin']);
    }

    // Vrai si la personne connectée est l'admin ou la propriétaire de cette crèmerie
    private function isOwner(array $shop): bool
    {
        return $_SESSION['user_role'] == 'admin' || $shop['owner_id'] == $_SESSION['user_id'];
    }

    // Page d'erreur 403 : la crèmerie n'est pas à elle
    private function forbidden()
    {
        http_response_code(403);
        return View::render('error', ['msg' => 'Vous ne pouvez pas gérer cette crèmerie']);
    }

    // Trouve la crèmerie à partir de l'id, sinon affiche la page d'erreur
    private function findShop(array $data): array|bool
    {
        $shop = false;
        if (isset($data['id'])) {
            $crud = new Shop;
            $shop = $crud->selectId((int) $data['id']);
        }
        if (!$shop) {
            http_response_code(404);
            View::render('error', ['msg' => 'Crèmerie introuvable']);
        }
        return $shop;
    }

    // Données communes aux formulaires Ajouter et Modifier : villes, catégories et le JS
    private function formData(array $data = []): array
    {
        $city = new City;
        $category = new Category;
        $data['cities'] = $city->selectWithProvince();
        // select('name') du CRUD : les 13 catégories triées par nom, pour les cases à cocher
        $data['allCategories'] = $category->select('name');
        // image-preview.js : aperçu des photos choisies (T22)
        $data['scripts'] = ['shop-form.js', 'image-preview.js'];
        return $data;
    }

    // Ajoute image1_url, image2_url, image3_url et les catégories cochées à la crèmerie (pour le formulaire)
    private function addImagesAndCategories(array $shop): array
    {
        $image = new ShopImage;
        foreach ($image->selectByShop($shop['id']) as $img) {
            // position 1 → image1_url, position 2 → image2_url…
            $shop['image' . $img['position'] . '_url'] = $img['image_url'];
        }
        $category = new Category;
        // array_column : garde seulement les id, ex. [2, 5, 9]
        $shop['categories'] = array_column($category->selectByShop($shop['id']), 'id');
        return $shop;
    }

    // Efface les images et les catégories de la crèmerie, puis enregistre celles du formulaire
    // C'est le plus simple pour modifier : on n'a pas à chercher ce qui a changé
    private function saveImagesAndCategories(int $shopId, array $data): void
    {
        $image = new ShopImage;
        // Les adresses déjà enregistrées, par position : [1 => '/public/uploads/a1b2.jpg', 2 => …]
        $old = array_column($image->selectByShop($shopId), 'image_url', 'position');
        $image->deleteByShop($shopId);
        $position = 1;
        for ($i = 1; $i <= 3; $i++) {
            // error 0 : une nouvelle photo est choisie, on l'enregistre. Sinon on garde l'ancienne
            if ($_FILES['image' . $i]['error'] == 0) {
                $url = $this->uploadImage('image' . $i);
                // Si la case "Supprimer l'image" est cochée (images 2 et 3) : on ne garde pas l'ancienne
            } elseif ($i > 1 && isset($data['delete_image' . $i])) {
                $url = '';
            } else {
                $url = $old[$i] ?? '';
            }
            // Une image vide est sautée, les autres gardent l'ordre 1, 2, 3
            if ($url != '') {
                $image->insert(['shop_id' => $shopId, 'image_url' => $url, 'position' => $position]);
                $position++;
            }
        }

        $shopCategory = new ShopCategory;
        $shopCategory->deleteByShop($shopId);
        // categories : le tableau des cases cochées, ex. ['2', '5', '9']
        foreach ($data['categories'] ?? [] as $categoryId) {
            $shopCategory->insert(['shop_id' => $shopId, 'category_id' => (int) $categoryId]);
        }
    }

    // Vérifie la photo du champ image1, image2 ou image3
    // Retourne un message d'erreur, ou null si tout est correct (ou si aucune photo n'a été choisie)
    private function imageError(string $field, string $label): string|null
    {
        $file = $_FILES[$field];
        // error 4 : aucune photo choisie (ce n'est pas une erreur ici)
        if ($file['error'] == 4) {
            return null;
        }
        // error 1 ou plus de 2 Mo : la photo est trop grosse
        if ($file['error'] == 1 or $file['size'] > 2000000) {
            return "$label doit faire 2 Mo au plus.";
        }
        // Une autre erreur pendant l'envoi
        if ($file['error'] != 0) {
            return "$label n'a pas pu être envoyée.";
        }
        // getimagesize lit le vrai type à l'intérieur du fichier : un faux .jpg est refusé
        $info = getimagesize($file['tmp_name']);
        if (!$info or !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'])) {
            return "$label doit être une image d'un de ces formats : JPG, PNG ou WebP.";
        }
        return null;
    }

    // Enregistre la photo du champ dans public/uploads/ et retourne son adresse pour la base
    // (à appeler seulement quand imageError n'a trouvé aucune erreur)
    private function uploadImage(string $field): string
    {
        $file = $_FILES[$field];
        // L'extension selon le vrai type : jpg, png ou webp
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        // $info est un tableau d'informations sur l'image : largeur, hauteur… et 'mime' => 'image/png'
        $info = getimagesize($file['tmp_name']);
        $mime = $info['mime'];
        // On cherche la clé 'image/png' dans $types, ce qui donne 'png'
        $extension = $types[$mime];
        // Nom unique sans accents ni espaces : 16 caractères au hasard de 0 à f, ex. 3f9a1c0be47d52e8.jpg
        $name = bin2hex(random_bytes(8)) . '.' . $extension;
        // move_uploaded_file : déplace la photo du dossier temporaire de PHP vers public/uploads/
        move_uploaded_file($file['tmp_name'], 'public/uploads/' . $name);
        // L'adresse gardée dans shop_images, ex. /public/uploads/3f9a1c0be47d52e8.jpg
        return ASSET . '/uploads/' . $name;
    }

    // Vérifie les 3 photos et retourne leurs erreurs, ex. ['image2' => 'Image 2 doit faire 2 Mo au plus.']
    // $hasImage1 : true en modification quand la crèmerie a déjà une image (la 1re n'est alors pas obligatoire)
    private function imageErrors(bool $hasImage1 = false): array
    {
        $errors = [];
        for ($i = 1; $i <= 3; $i++) {
            $error = $this->imageError('image' . $i, 'Image ' . $i);
            if ($error) {
                $errors['image' . $i] = $error;
            }
        }
        // La 1re image est obligatoire : une photo choisie (error différent de 4), ou une image déjà enregistrée
        if ($_FILES['image1']['error'] == 4 && !$hasImage1) {
            $errors['image1'] = 'Image 1 est obligatoire.';
        }
        return $errors;
    }

    // Mêmes règles pour ajouter et pour modifier
    private function validate(array $data): Validator
    {
        $val = new Validator;
        $val->field('name', $data['name'] ?? '', 'Nom')->required()->max(150);
        $val->field('description', $data['description'] ?? '', 'Description')->max(2000);
        $val->field('address', $data['address'] ?? '', 'Adresse')->required()->max(255);
        $val->field('city_id', $data['city_id'] ?? '', 'Ville')->required()->int();
        $val->field('postal_code', $data['postal_code'] ?? '', 'Code postal')->max(7);
        // Les cases cochées arrivent dans un tableau : implode en fait un texte pour le Validator
        $val->field('categories', implode(',', $data['categories'] ?? []), 'Catégorie')->required();

        return $val;
    }
}

<?php
// Contrôleur des crèmeries : la liste de l'accueil, la fiche, puis ajouter, modifier et supprimer
namespace App\Controllers;

// Importe les modèles Shop, City, ShopImage et Category et les classes View, Validator et Auth
use App\Models\Shop;
use App\Models\City;
use App\Models\ShopImage;
use App\Models\Category;
use App\Models\Product;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class ShopController{

    // Accueil : affiche toutes les crèmeries de la base
    public function index(){
        $shop = new Shop;
        return View::render('home', ['shops' => $shop->selectAllWithCity()]);
    }

    // Affiche la fiche d'une crèmerie, ex. /shop/show?id=3 (tout le monde)
    public function show($data = []){
        $shop = false;
        if(isset($data['id'])){
            $crud = new Shop;
            $shop = $crud->selectIdWithCity((int) $data['id']);
        }
        // Pas d'id ou id qui n'existe pas : page d'erreur
        if(!$shop){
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
    public function owned(){
        // Seulement pour une propriétaire ou l'admin connecté
        if(!$this->canManage()) return;
        $crud = new Shop;
        // L'admin gère toutes les crèmeries ; la propriétaire seulement les siennes
        if($_SESSION['user_role'] == 'admin'){
            $shops = $crud->selectAllWithCity();
        }else{
            $shops = $crud->selectByOwner($_SESSION['user_id']);
        }
        return View::render('shop/owned', ['shops' => $shops]);
    }

    // Affiche le formulaire pour ajouter une crèmerie
    public function create(){
        if(!$this->canManage()) return;
        $city = new City;
        return View::render('shop/create', ['cities' => $city->selectWithProvince(), 'scripts' => ['shop-form.js']]);
    }

    // Valide le formulaire et ajoute la crèmerie
    public function store(array $data){
        if(!$this->canManage()) return;
        $val = $this->validate($data);

        if($val->isSuccess()){
            $shop = new Shop;
            // owner_id : la personne connectée devient la propriétaire de la crèmerie
            $data['owner_id'] = $_SESSION['user_id'];
            $data['postal_code'] = strtoupper($data['postal_code']);
            $shop->insert($data);
            return View::redirect('');
        }else{
            $city = new City;
            return View::render('shop/create', ['errors' => $val->getErrors(), 'shop' => $data, 'cities' => $city->selectWithProvince(), 'scripts' => ['shop-form.js']]);
        }
    }

    // Affiche le formulaire de modification, ex. /shop/edit?id=3
    public function edit($data = []){
        if(!$this->canManage()) return;
        $shop = $this->findShop($data);
        if(!$shop) return;

        $city = new City;
        return View::render('shop/edit', ['shop' => $shop, 'cities' => $city->selectWithProvince(), 'scripts' => ['shop-form.js']]);
    }

    // Valide le formulaire et enregistre les changements
    public function update(array $data, $params = []){
        if(!$this->canManage()) return;
        $shop = $this->findShop($params);
        if(!$shop) return;

        $val = $this->validate($data);
        if($val->isSuccess()){
            $crud = new Shop;
            // On ne change pas owner_id : la crèmerie garde sa propriétaire
            $data['postal_code'] = strtoupper($data['postal_code']);
            unset($data['owner_id']);
            $crud->update($data, $shop['id']);
            return View::redirect('');
        }else{
            // On garde l'id pour que le formulaire renvoie à la bonne crèmerie
            $data['id'] = $shop['id'];
            $city = new City;
            return View::render('shop/edit', ['errors' => $val->getErrors(), 'shop' => $data, 'cities' => $city->selectWithProvince(), 'scripts' => ['shop-form.js']]);
        }
    }

    // Supprime la crèmerie, l'id vient d'un champ caché du formulaire
    public function delete(array $data){
        if(!$this->canManage()) return;
        $shop = $this->findShop($data);
        if(!$shop) return;

        $crud = new Shop;
        // Les images, catégories, avis et favoris liés partent avec (ON DELETE CASCADE)
        $crud->delete($shop['id']);
        return View::redirect('');
    }

    // Seuls les propriétaires et l'admin peuvent gérer les crèmeries
    // Auth redirige vers le login, mais le code continue, donc on arrête la méthode avec return
    private function canManage():bool{
        return Auth::session() && Auth::role(['owner', 'admin']);
    }

    // Trouve la crèmerie à partir de l'id, sinon affiche la page d'erreur
    private function findShop(array $data):array|bool{
        $shop = false;
        if(isset($data['id'])){
            $crud = new Shop;
            $shop = $crud->selectId((int) $data['id']);
        }
        if(!$shop){
            http_response_code(404);
            View::render('error', ['msg' => 'Crèmerie introuvable']);
        }
        return $shop;
    }

    // Mêmes règles pour ajouter et pour modifier
    private function validate(array $data):Validator{
        $val = new Validator;
        $val->field('name', $data['name'] ?? '', 'Nom')->required()->max(150);
        $val->field('description', $data['description'] ?? '', 'Description')->max(2000);
        $val->field('address', $data['address'] ?? '', 'Adresse')->required()->max(255);
        $val->field('city_id', $data['city_id'] ?? '', 'Ville')->required()->int();
        $val->field('postal_code', $data['postal_code'] ?? '', 'Code postal')->max(7);
        return $val;
    }
}

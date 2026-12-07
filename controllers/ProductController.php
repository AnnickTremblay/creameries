<?php
// Contrôleur des produits : la propriétaire (ou l'admin) gère les produits de ses crèmeries
namespace App\Controllers;

// Importe les modèles Product et Shop et les classes View, Validator et Auth
use App\Models\Product;
use App\Models\Shop;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class ProductController{

    // Produits d'une crèmerie, ex. /products?shop_id=3
    public function index($data = []){
        if(!$this->canManage()) return;
        $shop = $this->findShop($data['shop_id'] ?? 0);
        if(!$shop) return;
        return $this->renderIndex($shop);
    }

    // Affiche le formulaire pour ajouter un produit, ex. /product/create?shop_id=3
    public function create($data = []){
        if(!$this->canManage()) return;
        $shop = $this->findShop($data['shop_id'] ?? 0);
        if(!$shop) return;
        return View::render('product/create', ['shop' => $shop, 'scripts' => ['product-form.js']]);
    }

    // Ajoute un produit, shop_id vient d'un champ caché du formulaire
    public function store(array $data){
        if(!$this->canManage()) return;
        $shop = $this->findShop($data['shop_id'] ?? 0);
        if(!$shop) return;

        $data['price'] = $this->cleanPrice($data['price'] ?? '');
        $val = $this->validate($data);
        if($val->isSuccess()){
            $product = new Product;
            $data['shop_id'] = $shop['id'];
            $product->insert($data);
            return View::redirect('products?shop_id='.$shop['id']);
        }else{
            return View::render('product/create', ['errors' => $val->getErrors(), 'product' => $data, 'shop' => $shop, 'scripts' => ['product-form.js']]);
        }
    }

    // Affiche le formulaire de modification, ex. /product/edit?id=4
    public function edit($data = []){
        if(!$this->canManage()) return;
        $product = $this->findProduct($data['id'] ?? 0);
        if(!$product) return;
        $shop = $this->findShop($product['shop_id']);
        if(!$shop) return;

        return View::render('product/edit', ['product' => $product, 'shop' => $shop, 'scripts' => ['product-form.js']]);
    }

    // Valide le formulaire et enregistre les changements
    public function update(array $data, $params = []){
        if(!$this->canManage()) return;
        $product = $this->findProduct($params['id'] ?? 0);
        if(!$product) return;
        $shop = $this->findShop($product['shop_id']);
        if(!$shop) return;

        $data['price'] = $this->cleanPrice($data['price'] ?? '');
        $val = $this->validate($data);
        if($val->isSuccess()){
            $crud = new Product;
            // Le produit reste dans sa crèmerie : on ne change pas shop_id
            unset($data['shop_id']);
            $crud->update($data, $product['id']);
            return View::redirect('products?shop_id='.$shop['id']);
        }else{
            // On garde l'id pour que le formulaire renvoie au bon produit
            $data['id'] = $product['id'];
            return View::render('product/edit', ['errors' => $val->getErrors(), 'product' => $data, 'shop' => $shop, 'scripts' => ['product-form.js']]);
        }
    }

    // Supprime un produit, l'id vient d'un champ caché du formulaire
    public function delete(array $data){
        if(!$this->canManage()) return;
        $product = $this->findProduct($data['id'] ?? 0);
        if(!$product) return;
        $shop = $this->findShop($product['shop_id']);
        if(!$shop) return;

        $crud = new Product;
        // Un produit déjà commandé ne peut pas être supprimé (order_items : ON DELETE RESTRICT)
        try{
            $crud->delete($product['id']);
        }catch(\PDOException $e){
            return $this->renderIndex($shop, ['deleteError' => $product['name'].' a déjà été commandé : il ne peut pas être supprimé.']);
        }
        return View::redirect('products?shop_id='.$shop['id']);
    }

    // Seuls les propriétaires et l'admin gèrent des produits
    // Auth redirige vers le login, mais le code continue, donc on arrête la méthode avec return
    private function canManage():bool{
        return Auth::session() && Auth::role(['owner', 'admin']);
    }

    // Trouve la crèmerie et vérifie qu'elle est à la personne connectée (owner_id), l'admin a accès à toutes
    private function findShop($shopId):array|bool{
        $crud = new Shop;
        $shop = $crud->selectId((int) $shopId);
        if(!$shop){
            http_response_code(404);
            View::render('error', ['msg' => 'Crèmerie introuvable']);
            return false;
        }
        if($_SESSION['user_role'] != 'admin' && $shop['owner_id'] != $_SESSION['user_id']){
            http_response_code(403);
            View::render('error', ['msg' => 'Vous ne pouvez pas gérer les produits de cette crèmerie']);
            return false;
        }
        return $shop;
    }

    // Trouve le produit à partir de l'id, sinon affiche la page d'erreur
    private function findProduct($id):array|bool{
        $crud = new Product;
        $product = $crud->selectId((int) $id);
        if(!$product){
            http_response_code(404);
            View::render('error', ['msg' => 'Produit introuvable']);
        }
        return $product;
    }

    // Accepte 4,50 comme 4.50 : la virgule devient un point avant de valider
    private function cleanPrice(string $price):string{
        return str_replace(',', '.', trim($price));
    }

    // Mêmes règles pour ajouter et pour modifier (number vient du Validator d'Annick)
    private function validate(array $data):Validator{
        $val = new Validator;
        $val->field('name', $data['name'] ?? '', 'Nom')->required()->max(150);
        $val->field('price', $data['price'] ?? '', 'Prix')->required()->number();
        return $val;
    }

    // Affiche la page des produits, avec les erreurs du formulaire s'il y en a
    private function renderIndex(array $shop, array $data = []){
        $product = new Product;
        $data['shop'] = $shop;
        $data['products'] = $product->selectByShop($shop['id']);
        $data['scripts'] = ['product-form.js'];
        return View::render('product/index', $data);
    }
}

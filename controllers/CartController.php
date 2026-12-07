<?php
// Contrôleur du panier : le panier est gardé dans la session, ex. $_SESSION['cart'] = [4 => 2, 7 => 1]
// (id du produit => quantité), pas de table dans la base
namespace App\Controllers;

// Importe le modèle Product et les classes View et Auth
use App\Models\Product;
use App\Providers\View;
use App\Providers\Auth;

class CartController{

    // Affiche le panier avec le nom, le prix et le sous-total de chaque produit
    public function index(){
        if(!$this->isClient()) return;
        $lines = [];
        $total = 0;
        $product = new Product;
        foreach($_SESSION['cart'] ?? [] as $productId => $quantity){
            // Nom et prix lus dans la base : on ne fait pas confiance au formulaire
            $p = $product->selectId($productId);
            if(!$p){
                // Le produit a été supprimé depuis : on le retire du panier
                unset($_SESSION['cart'][$productId]);
                continue;
            }
            $p['quantity'] = $quantity;
            $p['subtotal'] = $p['price'] * $quantity;
            $total += $p['subtotal'];
            $lines[] = $p;
        }
        return View::render('cart/index', ['lines' => $lines, 'total' => $total]);
    }

    // Ajoute le produit au panier, ou augmente sa quantité s'il y est déjà
    public function add(array $data){
        if(!$this->isClient()) return;
        $id = (int) ($data['product_id'] ?? 0);
        $quantity = $this->cleanQuantity($data['quantity'] ?? 1);
        // On ajoute seulement un produit qui existe
        $product = new Product;
        if($quantity > 0 && $product->selectId($id)){
            $_SESSION['cart'][$id] = min(99, ($_SESSION['cart'][$id] ?? 0) + $quantity);
        }
        return View::redirect('cart');
    }

    // Change la quantité d'un produit, 0 le retire du panier
    public function update(array $data){
        if(!$this->isClient()) return;
        $id = (int) ($data['product_id'] ?? 0);
        $quantity = $this->cleanQuantity($data['quantity'] ?? 0);
        if(isset($_SESSION['cart'][$id])){
            if($quantity > 0){
                $_SESSION['cart'][$id] = $quantity;
            }else{
                unset($_SESSION['cart'][$id]);
            }
        }
        return View::redirect('cart');
    }

    // Retire un produit du panier
    public function remove(array $data){
        if(!$this->isClient()) return;
        $id = (int) ($data['product_id'] ?? 0);
        unset($_SESSION['cart'][$id]);
        return View::redirect('cart');
    }

    // Seul un client connecté a un panier
    // Auth redirige vers le login, mais le code continue, donc on arrête la méthode avec return
    private function isClient():bool{
        return Auth::session() && Auth::role(['client']);
    }

    // Validation PHP de la quantité : un nombre entier entre 0 et 99 (même règle que min et max du champ)
    private function cleanQuantity($quantity):int{
        return max(0, min(99, (int) $quantity));
    }
}

<?php
// Contrôleur des commandes : passer la commande (T18), puis voir les commandes (T19, Annick)
namespace App\Controllers;

// Importe les modèles et les classes View et Auth
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Providers\View;
use App\Providers\Auth;

class OrderController{

    // Passe la commande avec le panier de la session (le paiement est simulé)
    public function store(array $data = []){
        if(!(Auth::session() && Auth::role(['client']))) return;
        // Panier vide : rien à commander
        if(empty($_SESSION['cart'])){
            return View::redirect('cart');
        }

        // Numéro unique : CMD + date et heure + id du client, ex. CMD-261205143012-7
        // order_number a 20 caractères au plus : date('ymdHis') écrit l'année sur 2 chiffres
        $number = 'CMD-'.date('ymdHis').'-'.$_SESSION['user_id'];
        $order = new Order;
        $orderId = $order->insert(['user_id' => $_SESSION['user_id'], 'order_number' => $number, 'status' => 'payee']);

        // Une ligne par produit, avec le prix de la base au moment de l'achat
        $item = new OrderItem;
        $product = new Product;
        $total = 0;
        foreach($_SESSION['cart'] as $productId => $quantity){
            $p = $product->selectId($productId);
            if(!$p) continue;
            $item->insert(['order_id' => $orderId, 'product_id' => $productId, 'quantity' => $quantity, 'unit_price' => $p['price']]);
            $total += $p['price'] * $quantity;
        }

        // Le panier est vidé après la commande
        unset($_SESSION['cart']);
        return View::render('order/confirmation', ['number' => $number, 'total' => $total]);
    }
}

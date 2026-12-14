<?php
// Contrôleur des commandes : passer la commande (T18), puis voir les commandes (T19, Annick)
namespace App\Controllers;

// Importe les modèles et les classes View et Auth
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shop;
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

        // On vérifie les produits avant de créer la commande : si un produit a été supprimé,
        // on retourne au panier, qui le retire et recalcule le total
        $product = new Product;
        foreach($_SESSION['cart'] as $productId => $quantity){
            if(!$product->selectId($productId)){
                return View::redirect('cart');
            }
        }

        // Numéro unique : CMD + date et heure + id du client, ex. CMD-261205143012-7
        // order_number a 20 caractères au plus : date('ymdHis') écrit l'année sur 2 chiffres
        $number = 'CMD-'.date('ymdHis').'-'.$_SESSION['user_id'];
        $order = new Order;
        $orderId = $order->insert(['user_id' => $_SESSION['user_id'], 'order_number' => $number, 'status' => 'payee']);

        // Une ligne par produit, avec le prix de la base au moment de l'achat
        $item = new OrderItem;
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

    // Mes commandes : l'historique du client connecté
    public function index(){
        if(!Auth::session()) return;
        $order = new Order;
        return View::render('order/index', ['orders' => $order->selectByUser($_SESSION['user_id'])]);
    }

    // Détail d'une commande, ex. /account/order?id=5 (seulement les siennes)
    public function show($data = []){
        if(!Auth::session()) return;
        $crud = new Order;
        $order = $crud->selectId((int) ($data['id'] ?? 0));
        // La commande d'un autre client est traitée comme introuvable
        if(!$order || $order['user_id'] != $_SESSION['user_id']){
            http_response_code(404);
            return View::render('error', ['msg' => 'Commande introuvable']);
        }

        $items = $crud->selectItems($order['id']);
        $total = 0;
        foreach($items as $item){
            $total += $item['quantity'] * $item['unit_price'];
        }
        return View::render('order/show', ['order' => $order, 'items' => $items, 'total' => $total]);
    }

    // Commandes reçues par une crèmerie, ex. /shop/orders?id=3 (sa propriétaire ou l'admin)
    public function shop($data = []){
        if(!(Auth::session() && Auth::role(['owner', 'admin']))) return;
        $crud = new Shop;
        $shop = $crud->selectId((int) ($data['id'] ?? 0));
        if(!$shop){
            http_response_code(404);
            return View::render('error', ['msg' => 'Crèmerie introuvable']);
        }
        // Même règle qu'en T15 : une propriétaire voit seulement les commandes de ses crèmeries
        if($_SESSION['user_role'] != 'admin' && $shop['owner_id'] != $_SESSION['user_id']){
            http_response_code(403);
            return View::render('error', ['msg' => 'Vous ne pouvez pas voir les commandes de cette crèmerie']);
        }

        $order = new Order;
        return View::render('order/shop', ['shop' => $shop, 'lines' => $order->selectByShop($shop['id'])]);
    }
}

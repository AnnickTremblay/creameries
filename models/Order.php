<?php
// Modèle de la table orders : les commandes des clients
namespace App\Models;
use App\Models\CRUD;

class Order extends CRUD{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'order_number', 'status'];

    // Les commandes d'un client avec leur total (pas de colonne total : on le calcule)
    public function selectByUser(int $userId):array{
        $sql = "SELECT o.id, o.order_number, o.status, o.created_at, SUM(i.quantity * i.unit_price) AS total
                FROM orders o
                JOIN order_items i ON i.order_id = o.id
                WHERE o.user_id = :user_id
                GROUP BY o.id, o.order_number, o.status, o.created_at
                ORDER BY o.created_at DESC";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Les produits d'une commande, avec leur nom
    public function selectItems(int $orderId):array{
        $sql = "SELECT i.*, p.name
                FROM order_items i
                JOIN products p ON p.id = i.product_id
                WHERE i.order_id = :order_id
                ORDER BY p.name";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':order_id', $orderId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Les lignes commandées dans une crèmerie : seulement ses produits, avec le nom du client
    public function selectByShop(int $shopId):array{
        $sql = "SELECT o.order_number, o.created_at, u.first_name, u.last_name,
                       p.name, i.quantity, i.unit_price
                FROM orders o
                JOIN order_items i ON i.order_id = o.id
                JOIN products p ON p.id = i.product_id
                JOIN users u ON u.id = o.user_id
                WHERE p.shop_id = :shop_id
                ORDER BY o.created_at DESC, p.name";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
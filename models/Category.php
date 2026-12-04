<?php
// Modèle de la table categories : les 13 catégories (sortes de glaces et restrictions)
namespace App\Models;
use App\Models\CRUD;

class Category extends CRUD{
    protected $table = 'categories';
    protected $primaryKey = 'id';

    // Les catégories d'une crèmerie (pour la fiche), triées par nom
    public function selectByShop(int $shopId):array{
        $sql = "SELECT c.*
                FROM categories c
                JOIN shop_categories sc ON sc.category_id = c.id
                WHERE sc.shop_id = :shop_id
                ORDER BY c.name";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
<?php
// Modèle de la table products : les produits vendus par une crèmerie
namespace App\Models;
use App\Models\CRUD;

class Product extends CRUD{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $fillable = ['shop_id', 'name', 'price'];

    // Les produits d'une crèmerie, triés par nom (page des produits et fiche)
    public function selectByShop(int $shopId):array{
        $sql = "SELECT * FROM $this->table WHERE shop_id = :shop_id ORDER BY name";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

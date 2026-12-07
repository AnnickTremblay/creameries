<?php
// Modèle de la table shop_categories : quelles catégories a une crèmerie (relation N à N)
namespace App\Models;
use App\Models\CRUD;

class ShopCategory extends CRUD{
    protected $table = 'shop_categories';
    // La clé est composée (shop_id, category_id) : on utilise seulement insert() du CRUD
    protected $primaryKey = 'shop_id';
    protected $fillable = ['shop_id', 'category_id'];

    // Efface les catégories d'une crèmerie (avant d'enregistrer celles du formulaire)
    public function deleteByShop(int $shopId):bool{
        $sql = "DELETE FROM $this->table WHERE shop_id = :shop_id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId);
        return $stmt->execute();
    }
}
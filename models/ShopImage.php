<?php
// Modèle de la table shop_images : 1 à 3 images par crèmerie (l'adresse web de l'image)
namespace App\Models;
use App\Models\CRUD;

class ShopImage extends CRUD{
    protected $table = 'shop_images';
    protected $primaryKey = 'id';
    protected $fillable = ['shop_id', 'image_url', 'position'];

    // Les images d'une crèmerie dans l'ordre (position 1, 2, 3)
    public function selectByShop(int $shopId):array{
        $sql = "SELECT * FROM $this->table WHERE shop_id = :shop_id ORDER BY position";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Efface toutes les images d'une crèmerie (avant d'enregistrer celles du formulaire)
    public function deleteByShop(int $shopId):bool{
        $sql = "DELETE FROM $this->table WHERE shop_id = :shop_id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId);
        return $stmt->execute();
    }
}
<?php
// Modèle de la table shops : les crèmeries
namespace App\Models;
use App\Models\CRUD;

class Shop extends CRUD{
    protected $table = 'shops';
    protected $primaryKey = 'id';
    protected $fillable = ['owner_id', 'city_id', 'name', 'description', 'address', 'postal_code'];

    // Toutes les crèmeries pour l'accueil, avec le nom de la ville et de la province
    public function selectAllWithCity():array{
        $sql = "SELECT s.*, c.name AS city_name, p.name AS province_name
                FROM shops s
                JOIN cities c ON c.id = s.city_id
                JOIN provinces p ON p.id = c.province_id
                ORDER BY s.name";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
}

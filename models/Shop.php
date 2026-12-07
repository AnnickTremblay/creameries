<?php
// Modèle de la table shops : les crèmeries
namespace App\Models;
use App\Models\CRUD;

class Shop extends CRUD{
    protected $table = 'shops';
    protected $primaryKey = 'id';
    protected $fillable = ['owner_id', 'city_id', 'name', 'description', 'address', 'postal_code'];

    // Toutes les crèmeries pour l'accueil, avec la ville, la province, la 1re image et le nombre de produits
    public function selectAllWithCity():array{
        // LEFT JOIN : garde aussi les crèmeries sans image (image_url sera vide)
        // Sous-requête COUNT : compte les produits de chaque crèmerie (0 si elle n'en a pas)
        $sql = "SELECT s.*, c.name AS city_name, p.name AS province_name, i.image_url,
                       (SELECT COUNT(*) FROM products pr WHERE pr.shop_id = s.id) AS product_count
                FROM shops s
                JOIN cities c ON c.id = s.city_id
                JOIN provinces p ON p.id = c.province_id
                LEFT JOIN shop_images i ON i.shop_id = s.id AND i.position = 1
                ORDER BY s.name";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }

    // Une crèmerie avec sa ville et sa province (pour la fiche), ou false
    public function selectIdWithCity(int $id):array|bool{
        $sql = "SELECT s.*, c.name AS city_name, p.name AS province_name
                FROM shops s
                JOIN cities c ON c.id = s.city_id
                JOIN provinces p ON p.id = c.province_id
                WHERE s.id = :id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Les crèmeries d'une propriétaire (page Mes crèmeries), avec la ville, la province et la 1re image
    public function selectByOwner(int $ownerId):array{
        // :owner_id = case vide remplie par bindValue (protège contre l'injection SQL)
        $sql = "SELECT s.*, c.name AS city_name, p.name AS province_name, i.image_url
                FROM shops s
                JOIN cities c ON c.id = s.city_id
                JOIN provinces p ON p.id = c.province_id
                LEFT JOIN shop_images i ON i.shop_id = s.id AND i.position = 1
                WHERE s.owner_id = :owner_id
                ORDER BY s.name";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':owner_id', $ownerId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

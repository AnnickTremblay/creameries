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

    // Recherche, filtres et tri des crèmeries (accueil et API /api/shops), avec la note moyenne
    public function search(string $search, int $cityId, array $categories, string $sort):array{
        // WHERE 1 = 1 : permet d'ajouter chaque filtre avec AND, seulement s'il est rempli
        // AVG : la note moyenne des avis (vide s'il n'y a pas encore d'avis)
        $sql = "SELECT s.*, c.name AS city_name, p.name AS province_name, i.image_url,
                       (SELECT COUNT(*) FROM products pr WHERE pr.shop_id = s.id) AS product_count,
                       (SELECT ROUND(AVG(r.rating), 1) FROM reviews r WHERE r.shop_id = s.id) AS average_rating
                FROM shops s
                JOIN cities c ON c.id = s.city_id
                JOIN provinces p ON p.id = c.province_id
                LEFT JOIN shop_images i ON i.shop_id = s.id AND i.position = 1
                WHERE 1 = 1";
        // values : les cases :nom du SQL et leur valeur, remplies avec bindValue à la fin
        $values = [];

        // Recherche : le mot tapé dans le nom ou la description (% = n'importe quel texte avant ou après)
        if($search != ''){
            $sql .= " AND (s.name LIKE :search_name OR s.description LIKE :search_description)";
            $values[':search_name'] = '%'.$search.'%';
            $values[':search_description'] = '%'.$search.'%';
        }

        // Ville choisie dans la liste
        if($cityId > 0){
            $sql .= " AND s.city_id = :city_id";
            $values[':city_id'] = $cityId;
        }

        // Catégories cochées : la crèmerie doit avoir au moins une de ces catégories
        if(!empty($categories)){
            $names = [];
            $i = 0;
            foreach($categories as $categoryId){
                $names[] = ':category'.$i;
                $values[':category'.$i] = $categoryId;
                $i++;
            }
            $sql .= " AND s.id IN (SELECT shop_id FROM shop_categories WHERE category_id IN (".implode(', ', $names)."))";
        }

        // Tri : seulement les 3 choix permis (le texte reçu ne va jamais directement dans le SQL)
        if($sort == 'rating'){
            $sql .= " ORDER BY average_rating DESC, s.name";
        }elseif($sort == 'newest'){
            $sql .= " ORDER BY s.created_at DESC";
        }else{
            $sql .= " ORDER BY s.name";
        }

        $stmt = $this->prepare($sql);
        foreach($values as $key => $value){
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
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

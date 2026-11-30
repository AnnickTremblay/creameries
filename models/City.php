<?php
namespace App\Models;
use App\Models\CRUD;

// La classe City hérite de CRUD : elle reçoit select(), selectId(), insert(), etc.
class City extends CRUD{
    // Nom de la table dans la DB cremeries
    protected $table = 'cities';
    protected $primaryKey = 'id';

    // Les villes avec le nom de leur province, triées par province puis par ville
    public function selectWithProvince():array{
        $sql = "SELECT c.*, p.name AS province_name
                FROM cities c
                JOIN provinces p ON p.id = c.province_id
                ORDER BY p.name, c.name";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
}
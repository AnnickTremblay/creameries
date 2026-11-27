<?php
namespace App\Models;
use App\Models\CRUD;

// La classe City hérite de CRUD : elle reçoit select(), selectId(), insert(), etc.
class City extends CRUD{
    // Nom de la table dans la DB cremeries
    protected $table = 'cities';
    protected $primaryKey = 'id';
}
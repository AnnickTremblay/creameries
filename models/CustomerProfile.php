<?php
// Modèle de la table customer_profiles : un profil par compte (1 à 1 avec users)
namespace App\Models;
use App\Models\CRUD;

class CustomerProfile extends CRUD{
    protected $table = 'customer_profiles';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'phone', 'address', 'birth_date', 'city_id', 'postal_code'];
}

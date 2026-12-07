<?php
// Modèle de la table orders : les commandes des clients
namespace App\Models;
use App\Models\CRUD;

class Order extends CRUD{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'order_number', 'status'];
}

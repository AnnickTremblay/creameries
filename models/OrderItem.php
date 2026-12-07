<?php
// Modèle de la table order_items : les lignes d'une commande (un produit par ligne)
namespace App\Models;
use App\Models\CRUD;

class OrderItem extends CRUD{
    protected $table = 'order_items';
    // La clé est composée (order_id, product_id) : on utilise seulement insert du CRUD
    protected $primaryKey = 'order_id';
    protected $fillable = ['order_id', 'product_id', 'quantity', 'unit_price'];
}

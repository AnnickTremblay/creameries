<?php

namespace App\Controllers;

// Importe le modèle City (pour lire les villes) et la classe View.
use App\Models\City;
use App\Providers\View;

class HomeController {

    // Affiche la page d'accueil et vérifie la connexion à la base cremeries.
    public function index($queryParams = []){
        // $data = "Salut example de données!!!!";
        $city = new City;

        // select : retourne toutes les lignes de la table cities.
        View::render('home', ['cities' => $city->select()]);
    }
}
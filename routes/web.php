<?php
// Liste des routes : adresse → Contrôleur@méthode.
use App\Routes\Route;

// Accueil : la liste des crèmeries
Route::get('/', 'ShopController@index');
Route::get('/home', 'ShopController@index');

// Ajouter, modifier et supprimer une crèmerie (propriétaire ou admin)
Route::get('/shop/create', 'ShopController@create');
Route::post('/shop/create', 'ShopController@store');
Route::get('/shop/edit', 'ShopController@edit');
Route::post('/shop/edit', 'ShopController@update');
Route::post('/shop/delete', 'ShopController@delete');

// Fiche d'une crèmerie (tout le monde) et Mes crèmeries (propriétaire ou admin)
Route::get('/shop/show', 'ShopController@show');
// Route::get('/shop/owned', 'ShopController@owned');

// Mon compte : afficher et enregistrer le profil client
Route::get('/account', 'ProfileController@show');
Route::post('/account', 'ProfileController@update');

// Connexion et déconnexion
Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@delete');

// Inscription
Route::get('/register', 'UserController@create');
Route::post('/register', 'UserController@store');

Route::dispatch();

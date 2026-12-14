<?php
// Liste des routes : adresse → Contrôleur@méthode.
use App\Routes\Route;

// Accueil : la liste des crèmeries
Route::get('/', 'ShopController@index');
Route::get('/home', 'ShopController@index');

// API de la recherche (live-search.js) : les crèmeries en JSON
Route::get('/api/shops', 'ShopController@apiSearch');

// Ajouter, modifier et supprimer une crèmerie (propriétaire ou admin)
Route::get('/shop/create', 'ShopController@create');
Route::post('/shop/create', 'ShopController@store');
Route::get('/shop/edit', 'ShopController@edit');
Route::post('/shop/edit', 'ShopController@update');
Route::post('/shop/delete', 'ShopController@delete');

// Fiche d'une crèmerie (tout le monde) et Mes crèmeries (propriétaire ou admin)
Route::get('/shop/show', 'ShopController@show');
Route::get('/shop/owned', 'ShopController@owned');

// Produits d'une crèmerie (propriétaire ou admin)
Route::get('/products', 'ProductController@index');
Route::get('/product/create', 'ProductController@create');
Route::post('/product/create', 'ProductController@store');
Route::get('/product/edit', 'ProductController@edit');
Route::post('/product/edit', 'ProductController@update');
Route::post('/product/delete', 'ProductController@delete');

// Panier du client (gardé dans la session)
Route::get('/cart', 'CartController@index');
Route::post('/cart/add', 'CartController@add');
Route::post('/cart/update', 'CartController@update');
Route::post('/cart/remove', 'CartController@remove');

// Passer la commande avec le panier (client)
Route::post('/cart/checkout', 'OrderController@store');

// Commandes : Mes commandes et le détail (client), commandes reçues (propriétaire ou admin)
Route::get('/account/orders', 'OrderController@index');
Route::get('/account/order', 'OrderController@show');
Route::get('/shop/orders', 'OrderController@shop');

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

// API du mot de passe (password.js) : validation pendant qu'on le tape
Route::post('/api/account/password/validate', 'UserController@apiPassword');


Route::dispatch();

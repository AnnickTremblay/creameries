<?php
// Liste des routes : adresse → Contrôleur@méthode.
use App\Routes\Route;

// Accueil
Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');

// Connexion et déconnexion
Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@delete');

// Inscription
Route::get('/register', 'UserController@create');
Route::post('/register', 'UserController@store');

Route::dispatch();
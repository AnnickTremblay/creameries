<?php
// Liste des routes : adresse → Contrôleur@méthode.
use App\Routes\Route;
use App\Controllers\HomeController;

// Accueil
Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');

// Clients
Route::get('/clients', 'ClientController@index');
Route::get('/client/show', 'ClientController@show');
Route::get('/client/create', 'ClientController@create');
Route::post('/client/create', 'ClientController@store');
Route::get('/client/edit', 'ClientController@edit');
Route::post('/client/edit', 'ClientController@update');
Route::post('/client/delete', 'ClientController@delete');

// Utilisateurs
Route::get('/user/create', 'UserController@create');
Route::post('/user/create', 'UserController@store');

// Connexion et déconnexion
Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@delete');

Route::dispatch();

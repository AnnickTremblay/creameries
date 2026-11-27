<?php
// Contrôleur des clients : liste, fiche, ajout, modification et suppression.
namespace App\Controllers;

// Importe les modèles Client et City et les classes View, Validator et Auth.
use App\Models\Client;
use App\Models\City;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class ClientController{

    // Affiche la liste des clients.
    public function index(){
        $crud = new Client;
        $clients = $crud->select();
        if($clients){
            return View::render('client/index', ['clients' => $clients]);
        }else{
            echo "error";
        }
    }

    // Affiche la fiche d'un client avec le nom de sa ville.
    public function show($data = []){
        if(isset($data['id'])){
            $id = $data['id'];
            $crud = new Client;
            $client = $crud->selectId($id);
            if($client){
                $cityId = $client['city_id'];
                $city = new City;
                $city = $city->selectId($cityId);
                $cityName = $city['city'];
                return View::render("client/show", ['client'=>$client, 'cityName' => $cityName]);
            }else{
                return View::render('error', ['msg'=>'Client not found']);
            }
        }else{
            return View::render('error', ['msg'=>'Code 404 - Page not found']);
        }
    }

    // Affiche le formulaire d'ajout (il faut être connecté).
    public function create(){
        Auth::session();
        $cities = new City;
        $cities = $cities->select('city');
        return View::render('client/create', ['cities' => $cities]);
    }

    // Valide et enregistre un nouveau client.
    public function store(array $data){
        Auth::session();
        $val = new Validator;
        $val->field('name', $data['name'])->min(3)->max(45);
        $val->field('address', $data['address'])->max(45);
        $val->field('zip_code', $data['zip_code'], 'zip Code')->max(10);
        $val->field('phone', $data['phone'])->max(20);
        $val->field('email', $data['email'])->max(45)->email();
        $val->field('city_id', $data['city_id'], 'City')->required()->int();

        if($val->isSuccess()){
            $client = new Client;
            $insert = $client->insert($data);
            if($insert){
                return View::redirect('client/show?id='.$insert);
            }else{
                echo "error";
            }
        }else{
            // Retourne au formulaire avec les erreurs et les valeurs tapées.
            $errors = $val->getErrors();
            $cities = new City;
            $cities = $cities->select('city');
            return View::render('client/create', ['errors'=>$errors, 'client' => $data, 'cities' => $cities]);
        }
    }

    // Affiche le formulaire de modification (connecté et administrateur).
    public function edit($data = []){
        Auth::session();
        Auth::privilege(1);
         if(isset($data['id'])){
            $id = $data['id'];
            $crud = new Client;
            $client = $crud->selectId($id);
            if($client){
                $cities = new City;
                $cities = $cities->select('city');
                return View::render('client/edit', ['client' => $client, 'cities' => $cities]);
            }else{
                echo "error";
            }
         }else{
            echo "error";
         }
    }

    // Valide et enregistre les modifications d'un client.
    public function update(array $data, $get = []){
        if($get['id']){
            $val = new Validator;
            $val->field('name', $data['name'])->min(3)->max(45);
            $val->field('address', $data['address'])->max(45);
            $val->field('zip_code', $data['zip_code'], 'zip Code')->max(10);
            $val->field('phone', $data['phone'])->max(20);
            $val->field('email', $data['email'])->max(45)->email();
            $val->field('city_id', $data['city_id'], 'City')->required()->int();

            if($val->isSuccess()){
                $client = new Client;
                $client = $client->update($data, $get['id']);
                if($client){
                    return View::redirect('client/show?id='.$get['id']);
                }else{
                    echo "error";
                }
            }else{
                $errors = $val->getErrors();
                $cities = new City;
                $cities = $cities->select('city');
                return View::render('client/edit', ['errors'=>$errors, 'client' => $data, 'cities' => $cities]);
            }
        }else{
            echo "error";
        }
    }

    // Supprime un client, seulement si l'utilisateur est connecté.
    public function delete($data){
        // Le if est nécessaire : redirect n'arrête pas le code PHP.
        if(Auth::session()){
            $client = new Client;
            $delete = $client->delete($data['id']);
            if($delete){
                return View::redirect('clients');
            }else{
                echo "error";
            }
        }
    }
}

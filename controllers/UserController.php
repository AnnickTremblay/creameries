<?php
// Contrôleur des utilisateurs : création d'un compte.
namespace App\Controllers;

// Importe les modèles Privilege et User et les classes View, Validator et Auth.
use App\Models\Privilege;
use App\Models\User;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class UserController {

    // Bloque tout le contrôleur : il faut être connecté et administrateur.
    public function __construct(){
        Auth::session();
        Auth::privilege(1);
    }

    // Affiche le formulaire avec la liste des privilèges.
    public function create(){
        $privilege = new Privilege;
        $privileges = $privilege->select('privilege');
        return View::render('user/create', ['privileges' => $privileges]);
    }

    // Valide et enregistre un nouvel utilisateur.
    public function store(array $data){
        $val = new Validator;
        $val->field('name', $data['name'])->min(2)->max(50);
        $val->field('username', $data['username'])->max(50)->required()->email()->unique('User');
        $val->field('password', $data['password'])->max(20)->min(6);
        $val->field('privilege_id', $data['privilege_id'], 'Privilege')->required()->int();

        if($val->isSuccess()){
            // Le courriel de connexion sert aussi de courriel de contact.
            $data['email'] = $data['username'];

            $user = new User;
            // Le mot de passe est haché avant d'être enregistré.
            $data['password'] = $user->hashPassword($data['password']);
            $user = $user->insert($data);
            if($user){
                return View::redirect('login');
            }else{
                return View::render('error');
            }
        }else{
            // Retourne au formulaire avec les erreurs, les privilèges et les valeurs tapées.
            $errors = $val->getErrors();
            $privilege = new Privilege;
            $privileges = $privilege->select('privilege');
            return View::render('user/create', ['errors' => $errors, 'privileges' => $privileges, 'user' => $data]);
        }
    }
}

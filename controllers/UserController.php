<?php
// Contrôleur des utilisateurs : création d'un compte.
namespace App\Controllers;

// Importe le modèle User et les classes View et Validator.
use App\Models\User;
use App\Providers\View;
use App\Providers\Validator;

class UserController {

    // Affiche le formulaire d'inscription.
    public function create(){
        return View::render('user/create');
    }

    // Valide et enregistre un nouveau compte.
    public function store(array $data){
        $val = new Validator;
        $val->field('first_name', $data['first_name'], 'Prénom')->required()->max(100);
        $val->field('last_name', $data['last_name'], 'Nom')->required()->max(100);
        $val->field('email', $data['email'], 'Courriel')->required()->max(255)->email()->unique('User');
        $val->field('password', $data['password'], "Mot de passe")->max(20)->min(6);
        $val->field('password_confirm', $data['password_confirm'], "Confirmation")->required()->same($data['password']);

        if($val->isSuccess()){
            // role : seulement client ou owner, jamais admin à partir du formulaire.
            if($data['role'] !== 'owner') {
                $data['role'] = 'client';
            }

            $user = new User;
            // Le mot de passe est haché avant d'être enregistré.
            $data['password_hash'] = $user->hashPassword($data['password']);

            $user = $user->insert($data);

            if($user){
                // checkUser : connecte la personne tout de suite après son inscription.
                $newUser = new User;
                $newUser->checkUser($data['email'], $data['password']);
                return View::redirect('');
            }else{
                return View::render('error', ['msg' => "Le compte n'a pas pu être créé."]);
            }
        }else{
            // Retourne au formulaire avec les erreurs et les valeurs tapées.
            $errors = $val->getErrors();
            return View::render('user/create', ['errors' => $errors, 'user' => $data]);
        }
    }
}

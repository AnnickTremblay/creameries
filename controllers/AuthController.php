<?php
// Contrôleur de l'authentification : connexion et déconnexion.
namespace App\Controllers;

// Importe le modèle User et les classes View et Validator.
use App\Models\User;
use App\Providers\View;
use App\Providers\Validator;

class AuthController{

    // Affiche le formulaire de connexion.
    public function create(){
        return View::render('auth/create');
    }

    // Vérifie le formulaire de connexion et connecte l'utilisateur.
    public function store(array $data){
        $val = new Validator;

        // Pas de unique() ici : au login, le courriel doit exister.
        $val->field('username', $data['username'])->max(50)->required()->email();
        $val->field('password', $data['password'])->max(20)->min(6);

        if($val->isSuccess()){
            $user = new User;

            // checkUser : vérifie le courriel et le mot de passe, puis crée la session.
            if($user->checkUser($data['username'], $data['password'])){
                return View::redirect('client/create');
            }else{
                // Un seul message : on ne dit pas si c'est le courriel ou le mot de passe qui est faux.
                $errors['message'] = "Please check your credentials";
                return View::render('auth/create', ['errors' => $errors, 'user' =>$data]);
            }
        }else{
            $errors = $val->getErrors();
            return View::render('auth/create', ['errors' => $errors, 'user' =>$data]);
        }
    }

    // Déconnecte l'utilisateur.
    public function delete(){
        // session_destroy : supprime toutes les variables de session.
        session_destroy();
        return View::redirect('login');
    }
}

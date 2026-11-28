<?php
// Vérifie si l'utilisateur est connecté et s'il a le bon rôle.
namespace App\Providers;
use App\Providers\View;

class Auth{

    // Retourne true si l'utilisateur est connecté, sinon redirige vers le login.
    static public function session(){
        // Compare le fingerPrint de la session avec celui du navigateur actuel.
        if(isset($_SESSION['fingerPrint']) and $_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR'])){
            return true;
        }else{
            return View::redirect('login');
        }
    }

    // Retourne true si le rôle de l'utilisateur est dans la liste, sinon redirige vers le login.
    static public function role(array $roles){
        // in_array : vérifie si le rôle de la session fait partie de la liste.
        if(in_array($_SESSION['user_role'], $roles)){
            return true;
        }else{
            return View::redirect('login');
        }
    }
}

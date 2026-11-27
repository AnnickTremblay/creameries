<?php
// Vérifie si l'utilisateur est connecté et s'il a le bon privilège.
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

    // Retourne true si l'utilisateur a le privilège demandé, sinon redirige vers le login.
    static public function privilege(int $id){
        if($_SESSION['user_privilege'] == $id){
            return true;
        }else{
            return View::redirect('login');
        }
    }
}

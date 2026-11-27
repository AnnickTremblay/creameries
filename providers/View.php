<?php
// Affiche les pages avec Twig et fait les redirections.
namespace App\Providers;

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

class View {

    // Affiche un template Twig du dossier views avec ses données.
    static public function render(string $template, $data = []){
        $loader = new FilesystemLoader('views');
        $twig = new Environment($loader);
        // Variables globales : disponibles dans tous les templates.
        $twig->addGlobal('asset', ASSET);
        $twig->addGlobal('base', BASE);
        $twig->addGlobal('session', $_SESSION);
        // guest : true si personne n'est connecté.
        if(isset($_SESSION['fingerPrint']) and $_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR'])){
            $guest = false;
        }else{
            $guest = true;
        }
        $twig->addGlobal('guest', $guest);
        echo $twig->render($template.".php", $data);
    }

    // Redirige vers une autre page du site.
    static public function redirect(string $url){
        header('location:'.BASE.'/'.$url);
    }
}

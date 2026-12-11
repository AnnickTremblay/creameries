<?php
// Affiche les pages avec Twig et fait les redirections.
namespace App\Providers;

// Importe les classes de Twig pour lire et afficher les templates.
use Twig\Loader\FilesystemLoader;
use Twig\Environment;

// View : classe utilisée par les contrôleurs pour afficher une page (render) ou changer de page (redirect).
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

    // Envoie des données en JSON (pour le JavaScript qui appelle fetch), avec un code HTTP (200 = OK, 404 = introuvable…).
    static public function json(array $data, int $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        // JSON_UNESCAPED_UNICODE : garde les accents lisibles.
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    // Redirige vers une autre page du site.
    static public function redirect(string $url){
        header('location:'.BASE.'/'.$url);
    }
}

<?php
// Routeur : trouve la route qui correspond à l'URL et appelle le bon contrôleur.
namespace App\Routes;

// Importe View pour afficher la page d'erreur 404.
use App\Providers\View;

class Route {

    // routes : liste de toutes les routes déclarées dans web.php.
    private static $routes = [];

    // Ajoute une route GET (afficher une page).
    static public function get(string $url, string $controller):void{
        self::$routes[] = ['url' => $url, 'controller' => $controller, 'method' => 'GET'];
    }

    // Ajoute une route POST (envoyer un formulaire).
    static public function post(string $url, string $controller):void{
        self::$routes[] = ['url' => $url, 'controller' => $controller, 'method' => 'POST'];
    }

    // Compare l'URL demandée avec les routes et appelle la méthode du contrôleur.
    static public function dispatch(){
        $url = $_SERVER['REQUEST_URI'];
        // explode : sépare le chemin (/shop/show) et les paramètres après le « ? » (id=3).
        $urlSegments = explode('?', $url);
        $urlPath = $urlSegments[0];
        $method = $_SERVER['REQUEST_METHOD'];

        foreach(self::$routes as $route){

            // La route correspond si l'adresse et la méthode (GET ou POST) sont les mêmes.
            if(BASE.$route['url'] == $urlPath && $route['method'] == $method){
                // « ShopController@show » : le nom du contrôleur et le nom de la méthode.
                $controllerSegments = explode('@', $route['controller']);
                $controllerName = 'App\\Controllers\\'.$controllerSegments[0];
                $methodName = $controllerSegments[1];
                $controllerInstance = new $controllerName();

                if($method == "GET"){
                    if(isset($urlSegments[1])){
                        // parse_str : transforme « id=3 » en tableau ['id' => '3'].
                        parse_str($urlSegments[1], $queryParams);
                        $controllerInstance->$methodName($queryParams);
                    }else{
                        $controllerInstance->$methodName();
                    }

                }elseif($method == "POST"){
                    // POST reçoit le formulaire ($_POST) et les paramètres de l'URL s'il y en a.
                    if(isset($urlSegments[1])){
                        parse_str($urlSegments[1], $queryParams);
                        $controllerInstance->$methodName($_POST, $queryParams);
                    }else{
                        $controllerInstance->$methodName($_POST);
                    }

                }
                return;
            }

        }
        // Aucune route trouvée : page d'erreur 404.
        http_response_code(404);
        View::render('error', ['msg' => 'Page introuvable (404)']);
    }

}
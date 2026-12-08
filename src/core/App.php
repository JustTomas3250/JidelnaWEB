<?php

namespace App\Core;

class App {
    protected $controller = 'JidloController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $urlParts = $this->parseUrl();

        require_once '../routes.php';

        $urlSet = false;

        for ($i = 0; $i < count($urlParts); $i++) {
            $route = join('/', array_slice($urlParts, 0, $i + 1));

            if (isset($routes[$route]) && $routes[$route]['params'] == (count($urlParts) - $i - 1)) {
                $this->controller = $routes[$route]['controller'];
                $this->method = $routes[$route]['method'];
                $this->params = array_slice($urlParts, $i + 1);
                $auth = $routes[$route]['auth'];
                $urlSet = true;
                break;
            }
        }

        if (!$urlSet) {
            http_response_code(404);
            echo "404 - Route Not found!";
            return;
        }

        if (!in_array(0, $auth) && !Auth::check()) {
            header('Location: /Prihlaseni');
            exit;
        }

        if (!in_array(Auth::getAuthNum(), $auth)) {
            http_response_code(404);
            echo "404 - Route Not found!";
            return;
        }

        $controllerClass = 'App\\Controllers\\' . $this->controller;
        $this->controller = new $controllerClass();

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [''];
    }
}

?>
<?php

namespace App\Core;

class App {
    // stránky, na které smí uživatel, který si ještě nezměnil výchozí heslo
    const BEZ_ZMENY_HESLA = ['Ucet', 'ZmenitHeslo', 'Odhlaseni', 'Prihlaseni', 'Error'];

    public function __construct()
    {
        require_once '../routes.php';

        $casti = explode('/', trim($_GET['url'] ?? '', '/'));

        // hledá nejkratší cestu, za kterou zbývá přesně tolik částí URL, kolik má routa parametrů
        $route = null;
        for ($i = 1; $i <= count($casti); $i++) {
            $cesta = implode('/', array_slice($casti, 0, $i));
            if (isset($routes[$cesta]) && $routes[$cesta]['params'] === count($casti) - $i) {
                $route = $routes[$cesta];
                $params = array_slice($casti, $i);
                break;
            }
        }

        if (!$route) {
            $this->redirect('/Error');
        }

        if (!in_array(0, $route['auth']) && !Auth::check()) {
            $this->redirect('/Prihlaseni');
        }

        if (!in_array(Auth::getAuthNum(), $route['auth'])) {
            $this->redirect('/Error');
        }

        if (Auth::check() && Auth::user()['prvni_prihlaseni'] && !in_array($cesta, self::BEZ_ZMENY_HESLA, true)) {
            $this->redirect('/Ucet');
        }

        $jePost = $_SERVER['REQUEST_METHOD'] === 'POST';

        if (!empty($route['post']) && !$jePost) {
            $this->redirect('/');
        }

        if ($jePost && !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $_SESSION['zprava'] = ['text' => 'Platnost formuláře vypršela, zkuste to prosím znovu.', 'chyba' => true];
            $this->redirect('/' . ltrim(parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH) ?? '', '/'));
        }

        $controller = 'App\\Controllers\\' . $route['controller'];
        (new $controller())->{$route['method']}(...$params);
    }

    private function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
}

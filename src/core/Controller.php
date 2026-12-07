<?php

namespace App\Core;

class Controller {
    protected function loadModel($model)
    {
        $class = 'App\\Models\\' . $model;
        return new $class();
    }

    protected function renderView($viewPath, $data = [], $title = "Jidelna")
    {
        extract($data);
        require_once '../views/layout.php';
    }

    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
}

?>
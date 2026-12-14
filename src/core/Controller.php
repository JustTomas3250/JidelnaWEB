<?php

namespace App\Core;

class Controller {
    protected function loadModel($model)
    {
        $class = 'App\\Models\\' . $model;
        return new $class();
    }

    // Vykreslí view uvnitř layoutu; klíče z $data jsou ve view dostupné jako proměnné.
    protected function renderView($viewPath, $data = [], $title = 'Jídelna')
    {
        extract($data);
        require_once '../views/layout.php';
    }

    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    // Přesměruje a na další stránce zobrazí zelenou hlášku (vykresluje ji layout).
    protected function uspech($url, $text)
    {
        $_SESSION['zprava'] = ['text' => $text, 'chyba' => false];
        $this->redirect($url);
    }

    // Přesměruje a na další stránce zobrazí červenou hlášku.
    protected function chyba($url, $text)
    {
        $_SESSION['zprava'] = ['text' => $text, 'chyba' => true];
        $this->redirect($url);
    }
}

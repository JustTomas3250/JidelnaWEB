<?php

// Autoloader: App\Core\Database → src/core/Database.php
spl_autoload_register(function (string $class) {
    $map = [
        'App\\Core\\'        => __DIR__ . '/../core/',
        'App\\Controllers\\' => __DIR__ . '/../controllers/',
        'App\\Models\\'      => __DIR__ . '/../models/',
    ];

    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
            return;
        }
    }
});

// Bezpečný výpis textu do HTML
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES);
}

use App\Core\App;
use App\Core\Auth;

// Skryté pole s CSRF tokenem – patří do každého POST formuláře (ověřuje ho App).
function csrf() {
    return '<input type="hidden" name="csrf_token" value="' . e(Auth::csrfToken()) . '">';
}

date_default_timezone_set('Europe/Prague');
Auth::startSession();

new App();

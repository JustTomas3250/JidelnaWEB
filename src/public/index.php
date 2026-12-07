<?php

require_once __DIR__ . '/../config/config.php';

// Autoloader: namespace App\Core\Database -> src/core/Database.php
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

use App\Core\App;
use App\Core\Auth;

Auth::startSession();

$app = new App();

?>
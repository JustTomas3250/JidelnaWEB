<?php

$routes = [
    // stránky
    ''                 => ['controller' => 'NastenkaController',   'method' => 'index',          'params' => 0, 'auth' => [1, 2, 3, 4]],
    'Jidla'            => ['controller' => 'JidloController',      'method' => 'index',          'params' => 0, 'auth' => [1, 2, 3]],
    'Jidlo'            => ['controller' => 'JidloController',      'method' => 'jidlo',          'params' => 1, 'auth' => [1, 2, 3]],
    'Objednavky'       => ['controller' => 'ObjednavkyController', 'method' => 'index',          'params' => 0, 'auth' => [1, 2, 3]],
    'Uzivatele'        => ['controller' => 'UzivateleController',  'method' => 'index',          'params' => 1, 'auth' => [3, 4]],
    'Ucet'             => ['controller' => 'AuthController',       'method' => 'ucet',           'params' => 0, 'auth' => [1, 2, 3, 4]],
    'Prihlaseni'       => ['controller' => 'AuthController',       'method' => 'login',          'params' => 0, 'auth' => [0, 1, 2, 3, 4]],
    'Error'            => ['controller' => 'ErrorController',      'method' => 'index',          'params' => 0, 'auth' => [0, 1, 2, 3, 4]],

    // akce – jídla
    'PridatJidlo'      => ['controller' => 'JidloController',      'method' => 'pridat',         'params' => 0, 'auth' => [2, 3],          'post' => true],
    'UpravitJidlo'     => ['controller' => 'JidloController',      'method' => 'upravit',        'params' => 0, 'auth' => [2, 3],          'post' => true],
    'SmazatJidlo'      => ['controller' => 'JidloController',      'method' => 'smazat',         'params' => 0, 'auth' => [2, 3],          'post' => true],
    'SmazatFotku'      => ['controller' => 'JidloController',      'method' => 'smazatFoto',     'params' => 0, 'auth' => [2, 3],          'post' => true],

    // akce – menu a objednávky
    'Objednat'         => ['controller' => 'ObjednavkyController', 'method' => 'objednat',       'params' => 0, 'auth' => [1],             'post' => true],
    'Zrusit'           => ['controller' => 'ObjednavkyController', 'method' => 'zrusit',         'params' => 0, 'auth' => [1],             'post' => true],
    'Pridat'           => ['controller' => 'ObjednavkyController', 'method' => 'pridat',         'params' => 0, 'auth' => [2, 3],          'post' => true],
    'Smazat'           => ['controller' => 'ObjednavkyController', 'method' => 'smazat',         'params' => 0, 'auth' => [2, 3],          'post' => true],

    // akce – uživatelé a účet
    'PridatUzivatele'  => ['controller' => 'UzivateleController',  'method' => 'pridat',         'params' => 0, 'auth' => [3, 4],          'post' => true],
    'UpravitUzivatele' => ['controller' => 'UzivateleController',  'method' => 'upravit',        'params' => 0, 'auth' => [3, 4],          'post' => true],
    'ResetovatHeslo'   => ['controller' => 'UzivateleController',  'method' => 'resetovatHeslo', 'params' => 0, 'auth' => [3, 4],          'post' => true],
    'ZmenitHeslo'      => ['controller' => 'AuthController',       'method' => 'zmenitHeslo',    'params' => 0, 'auth' => [1, 2, 3, 4],    'post' => true],
    'Odhlaseni'        => ['controller' => 'AuthController',       'method' => 'logout',         'params' => 0, 'auth' => [0, 1, 2, 3, 4], 'post' => true],
];

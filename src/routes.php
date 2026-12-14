<?php

$routes = [
    '' =>                   ['controller' => 'NastenkaController',      'method' => 'index',        'params' => 0, 'auth' => [1, 2, 3, 4]],
    'Jidla' =>              ['controller' => 'JidloController',         'method' => 'index',        'params' => 0, 'auth' => [1, 2, 3]],
    'Jidlo' =>              ['controller' => 'JidloController',         'method' => 'jidlo',        'params' => 1, 'auth' => [1, 2, 3]],
    'PridatJidlo'=>         ['controller' => 'JidloController',         'method' => 'pridat',       'params' => 0, 'auth' => [2, 3]],
    'SmazatJidlo'=>         ['controller' => 'JidloController',         'method' => 'smazat',       'params' => 0, 'auth' => [2, 3]],
    'ZmenitText' =>         ['controller' => 'JidloController',         'method' => 'zmenit',       'params' => 0, 'auth' => [2, 3]],
    'ZmenitFotku'=>         ['controller' => 'JidloController',         'method' => 'upravitFoto',  'params' => 0, 'auth' => [2, 3]],
    'SmazatFotku'=>         ['controller' => 'JidloController',         'method' => 'smazatFoto',   'params' => 0, 'auth' => [2, 3]],
    'Objednavky' =>         ['controller' => 'ObjednavkyController',    'method' => 'index',        'params' => 0, 'auth' => [1, 2, 3]],
    'Objednat' =>           ['controller' => 'ObjednavkyController',    'method' => 'objednat',     'params' => 0, 'auth' => [1]],
    'Zrusit' =>             ['controller' => 'ObjednavkyController',    'method' => 'zrusit',       'params' => 0, 'auth' => [1]],
    'Smazat' =>             ['controller' => 'ObjednavkyController',    'method' => 'smazat',       'params' => 0, 'auth' => [2, 3]],
    'Pridat' =>             ['controller' => 'ObjednavkyController',    'method' => 'pridat',       'params' => 0, 'auth' => [2, 3]],
    'Ucet' =>               ['controller' => 'AuthController',          'method' => 'ucet',         'params' => 0, 'auth' => [1, 2, 3, 4]],
    'ZmenitHeslo' =>        ['controller' => 'AuthController',          'method' => 'zmenitHeslo',  'params' => 0, 'auth' => [1, 2, 3, 4]],
    'Uzivatele' =>          ['controller' => 'UzivateleController',     'method' => 'index',        'params' => 1, 'auth' => [3, 4]],
    'UpravitUzivatele' =>   ['controller' => 'UzivateleController',     'method' => 'upravit',      'params' => 0, 'auth' => [3, 4]],
    'PridatUzivatele' =>    ['controller' => 'UzivateleController',     'method' => 'pridat',       'params' => 0, 'auth' => [3, 4]],
    'ResetovatHeslo' =>     ['controller' => 'UzivateleController',     'method' => 'resetovatHeslo','params' => 0, 'auth' => [3, 4]],
    'Prihlaseni' =>         ['controller' => 'AuthController',          'method' => 'login',        'params' => 0, 'auth' => [0, 1, 2, 3, 4]],
    'Odhlaseni' =>          ['controller' => 'AuthController',          'method' => 'logout',       'params' => 0, 'auth' => [0, 1, 2, 3, 4]],
    'Error' =>              ['controller' => 'ErrorController',         'method' => 'index',        'params' => 0, 'auth' => [0, 1, 2, 3, 4]]
];

?>
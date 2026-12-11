<?php

$routes = [
    '' =>           ['controller' => 'NastenkaController',      'method' => 'index',        'params' => 0, 'auth' => [1, 2]],
    'Jidla' =>      ['controller' => 'JidloController',         'method' => 'index',        'params' => 0, 'auth' => [1, 2]],
    'Jidlo' =>      ['controller' => 'JidloController',         'method' => 'jidlo',        'params' => 1, 'auth' => [1, 2]],
    'PridatJidlo'=> ['controller' => 'JidloController',         'method' => 'pridat',       'params' => 0, 'auth' => [2]],
    'SmazatJidlo'=> ['controller' => 'JidloController',         'method' => 'smazat',       'params' => 0, 'auth' => [2]],
    'ZmenitText' => ['controller' => 'JidloController',         'method' => 'zmenit',       'params' => 0, 'auth' => [2]],
    'ZmenitFotku'=> ['controller' => 'JidloController',         'method' => 'upravitFoto',  'params' => 0, 'auth' => [2]],
    'SmazatFotku'=> ['controller' => 'JidloController',         'method' => 'smazatFoto',   'params' => 0, 'auth' => [2]],
    'Objednavky' => ['controller' => 'ObjednavkyController',    'method' => 'index',        'params' => 0, 'auth' => [1, 2]],
    'Objednat' =>   ['controller' => 'ObjednavkyController',    'method' => 'objednat',     'params' => 0, 'auth' => [1]],
    'Zrusit' =>     ['controller' => 'ObjednavkyController',    'method' => 'zrusit',       'params' => 0, 'auth' => [1]],
    'Smazat' =>     ['controller' => 'ObjednavkyController',    'method' => 'smazat',       'params' => 0, 'auth' => [2]],
    'Pridat' =>     ['controller' => 'ObjednavkyController',    'method' => 'pridat',       'params' => 0, 'auth' => [2]],
    'Prihlaseni' => ['controller' => 'AuthController',          'method' => 'login',        'params' => 0, 'auth' => [0, 1, 2]],
    'Odhlaseni' =>  ['controller' => 'AuthController',          'method' => 'logout',       'params' => 0, 'auth' => [0, 1, 2]]
];

?>
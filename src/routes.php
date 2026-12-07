<?php

$routes = [
    '' => ['controller' => 'NastenkaController', 'method' => 'index', 'params' => 0],
    'Jidla' => ['controller' => 'JidloController', 'method' => 'index', 'params' => 0],
    'Jidlo' => ['controller' => 'JidloController', 'method' => 'jidlo', 'params' => 1],
    'Objednavky' => ['controller' => 'ObjednavkyController', 'method' => 'index', 'params' => 0],
    'Objednat' => ['controller' => 'ObjednavkyController', 'method' => 'objednat', 'params' => 0],
    'Zrusit' => ['controller' => 'ObjednavkyController', 'method' => 'zrusit', 'params' => 0],
    'Prihlaseni' => ['controller' => 'AuthController', 'method' => 'login', 'params' => 0, 'auth' => false],
    'Odhlaseni' => ['controller' => 'AuthController', 'method' => 'logout', 'params' => 0, 'auth' => false]
];

?>
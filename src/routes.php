<?php

$routes = [
    '' => ['controller' => 'NastenkaController', 'method' => 'index', 'params' => 0],
    'Jidla' => ['controller' => 'JidloController', 'method' => 'index', 'params' => 0],
    'Jidlo' => ['controller' => 'JidloController', 'method' => 'jidlo', 'params' => 1],
    'Prihlaseni' => ['controller' => 'AuthController', 'method' => 'login', 'params' => 0, 'auth' => false],
    'Odhlaseni' => ['controller' => 'AuthController', 'method' => 'logout', 'params' => 0, 'auth' => false]
];

?>
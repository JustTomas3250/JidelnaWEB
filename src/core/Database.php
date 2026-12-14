<?php

namespace App\Core;

use PDO;

// Tenká vrstva nad PDO: query() připraví dotaz, bind() doplní parametry, result(s)() ho spustí.
class Database {
    private $dbh;
    private $stmt;

    public function __construct()
    {
        $host = getenv('DB_HOST');
        $port = getenv('DB_PORT') ?: 3306;
        $passwordFile = getenv('PASSWORD_FILE_PATH');
        $password = ($passwordFile && is_file($passwordFile)) ? trim(file_get_contents($passwordFile)) : '';

        // chyba připojení se nechytá – PHP ji zaloguje a uživateli neukáže detaily
        $this->dbh = new PDO("mysql:host=$host;port=$port;dbname=jidelnadb;charset=utf8mb4", getenv('DB_USER'), $password, [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE    => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    public function query($sql)
    {
        $this->stmt = $this->dbh->prepare($sql);
    }

    public function bind($param, $value)
    {
        $this->stmt->bindValue($param, $value);
    }

    public function execute()
    {
        return $this->stmt->execute();
    }

    // spustí dotaz a vrátí všechny řádky
    public function results()
    {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // spustí dotaz a vrátí první řádek (false = nic)
    public function result()
    {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }
}

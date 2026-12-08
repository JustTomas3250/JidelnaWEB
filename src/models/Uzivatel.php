<?php

namespace App\Models;

use App\Core\Database;

class Uzivatel {
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    //Najde uživatele podle e-mailu (včetně hashe hesla – jen pro ověření při přihlášení).
    public function getByEmail($email)
    {
        $this->db->query("SELECT * FROM Uzivatele WHERE email = :email");
        $this->db->bind(':email', $email);
        return $this->db->result();
    }

    //Vrátí uživatele podle id bez hashe hesla.
    public function get($id)
    {
        $this->db->query(
            "SELECT id, jmeno, email, velikost_porce, stav_konta, opravneni FROM Uzivatele WHERE id = :id"
        );
        $this->db->bind(':id', $id);
        return $this->db->result();
    }

    //Přepočítá hash hesla, pokud PHP mezitím změnilo výchozí algoritmus/cenu.
    public function updatePasswordHash($id, $hash)
    {
        $this->db->query("UPDATE Uzivatele SET heslo = :heslo WHERE id = :id");
        $this->db->bind(':heslo', $hash);
        $this->db->bind(':id', $id);
        $this->db->execute();
    }
}

?>

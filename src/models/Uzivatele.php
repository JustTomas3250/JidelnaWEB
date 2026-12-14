<?php

namespace App\Models;

use App\Core\Auth;
use App\Core\Database;

class Uzivatele {
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getOpravneni($opravneni) {
        $this->db->query(
            "SELECT *
            FROM Uzivatele
            WHERE opravneni = :o"
        );
        $this->db->bind(":o", $opravneni);
        $this->db->execute();
        return $this->db->results();
    }

    public function get($id) {
        $this->db->query("SELECT * FROM Uzivatele WHERE id = :id");
        $this->db->bind(":id", $id);
        $this->db->execute();
        return $this->db->result();
    }

    public function upravit($id, $jmeno, $email, $porce) {
        $this->db->query(
            "UPDATE Uzivatele
            SET jmeno = :jmeno, email = :email, velikost_porce = :porce
            WHERE id = :id"
        );
        $this->db->bind(":jmeno", $jmeno);
        $this->db->bind(":email", $email);
        $this->db->bind(":porce", $porce);
        $this->db->bind(":id", $id);
        $this->db->execute();
    }

    public function upravitPrava($id, $prava) {
        $uzivatel = $this->get($id);

        if ($uzivatel['opravneni'] > 2 && Auth::user()['opravneni'] != 4)
            return;

        $this->db->query(
            "UPDATE Uzivatele
            SET opravneni = :prava
            WHERE id = :id"
        );
        $this->db->bind(":prava", $prava);
        $this->db->bind(":id", $id);
        $this->db->execute();
    }

    public function pridat($jmeno, $heslo, $email, $porce, $prava) {
        $this->db->query(
            "INSERT INTO Uzivatele (jmeno, heslo, email, velikost_porce, opravneni)
            VALUES (:jmeno, :heslo, :email, :porce, :prava)"
        );
        $this->db->bind(":jmeno", $jmeno);
        $this->db->bind(":heslo", $heslo);
        $this->db->bind(":email", $email);
        $this->db->bind(":porce", $porce);
        $this->db->bind(":prava", $prava);
        $this->db->execute();
    }

    // Nastaví heslo na výchozí a vynutí jeho změnu při dalším přihlášení.
    public function resetovatHeslo($id, $heslo) {
        $this->db->query(
            "UPDATE Uzivatele
            SET heslo = :heslo, prvni_prihlaseni = 1
            WHERE id = :id"
        );
        $this->db->bind(":heslo", $heslo);
        $this->db->bind(":id", $id);
        $this->db->execute();
    }
}

?>
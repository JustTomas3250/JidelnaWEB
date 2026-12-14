<?php

namespace App\Models;

use App\Core\Database;

class Uzivatel {
    const OPRAVNENI = [1 => 'strávník', 2 => 'kuchař', 3 => 'admin', 4 => 'super admin'];
    const PORCE     = [1 => '7–10 let', 2 => '11–14 let', 3 => '15+ let'];

    // sloupce bez hashe hesla – ten se čte jen v getByEmail() a getHash()
    const SLOUPCE = 'id, jmeno, email, velikost_porce, opravneni, prvni_prihlaseni';

    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function get($id)
    {
        $this->db->query("SELECT " . self::SLOUPCE . " FROM Uzivatele WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->result();
    }

    // včetně hashe hesla – jen pro přihlášení
    public function getByEmail($email)
    {
        $this->db->query("SELECT * FROM Uzivatele WHERE email = :email");
        $this->db->bind(':email', $email);
        return $this->db->result();
    }

    public function getHash($id)
    {
        $this->db->query("SELECT heslo FROM Uzivatele WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->result()['heslo'] ?? null;
    }

    public function getPodleOpravneni($opravneni)
    {
        $this->db->query("SELECT " . self::SLOUPCE . " FROM Uzivatele WHERE opravneni = :o ORDER BY jmeno");
        $this->db->bind(':o', $opravneni);
        return $this->db->results();
    }

    // [oprávnění => počet uživatelů]
    public function getPocty()
    {
        $this->db->query("SELECT opravneni, COUNT(*) AS pocet FROM Uzivatele GROUP BY opravneni");
        return array_column($this->db->results(), 'pocet', 'opravneni');
    }

    // nový uživatel musí při prvním přihlášení změnit heslo (prvni_prihlaseni má v DB výchozí 1)
    public function pridat($jmeno, $hash, $email, $porce, $opravneni)
    {
        $this->db->query(
            "INSERT INTO Uzivatele (jmeno, heslo, email, velikost_porce, opravneni)
            VALUES (:jmeno, :heslo, :email, :porce, :opravneni)"
        );
        $this->db->bind(':jmeno', $jmeno);
        $this->db->bind(':heslo', $hash);
        $this->db->bind(':email', $email);
        $this->db->bind(':porce', $porce);
        $this->db->bind(':opravneni', $opravneni);
        $this->db->execute();
    }

    public function upravit($id, $jmeno, $email, $porce, $opravneni)
    {
        $this->db->query(
            "UPDATE Uzivatele
            SET jmeno = :jmeno, email = :email, velikost_porce = :porce, opravneni = :opravneni
            WHERE id = :id"
        );
        $this->db->bind(':jmeno', $jmeno);
        $this->db->bind(':email', $email);
        $this->db->bind(':porce', $porce);
        $this->db->bind(':opravneni', $opravneni);
        $this->db->bind(':id', $id);
        $this->db->execute();
    }

    // $vynutitZmenu = true → uživatel si heslo musí při dalším přihlášení změnit (reset adminem)
    public function nastavHeslo($id, $hash, $vynutitZmenu)
    {
        $this->db->query("UPDATE Uzivatele SET heslo = :heslo, prvni_prihlaseni = :zmena WHERE id = :id");
        $this->db->bind(':heslo', $hash);
        $this->db->bind(':zmena', (int) $vynutitZmenu);
        $this->db->bind(':id', $id);
        $this->db->execute();
    }

    // přepočet hashe po změně výchozího algoritmu PHP (nemění příznak prvního přihlášení)
    public function updatePasswordHash($id, $hash)
    {
        $this->db->query("UPDATE Uzivatele SET heslo = :heslo WHERE id = :id");
        $this->db->bind(':heslo', $hash);
        $this->db->bind(':id', $id);
        $this->db->execute();
    }
}

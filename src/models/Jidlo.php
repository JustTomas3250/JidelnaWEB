<?php

namespace App\Models;

use App\Core\Database;

class Jidlo {
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function get($id)
    {
        $this->db->query("SELECT * FROM Jidla WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->result();
    }

    /**
     * Všechna jídla i s informací o vaření vzhledem k danému dni:
     * naposledy = kdy se naposledy vařilo před tímto dnem (null = nikdy), v_menu = 1, když je v menu přímo ten den.
     */
    public function getSNaposledy($datum)
    {
        $this->db->query(
            "SELECT j.*,
                MAX(CASE WHEN m.datum < :datum1 THEN m.datum END) AS naposledy,
                MAX(m.datum = :datum2) AS v_menu
            FROM Jidla j
            LEFT JOIN Menu m ON m.jidlo_id = j.id
            GROUP BY j.id
            ORDER BY j.nazev"
        );
        $this->db->bind(':datum1', $datum);
        $this->db->bind(':datum2', $datum);
        return $this->db->results();
    }

    public function insert($nazev, $typ, $cena, $popis, $alergeny, $img)
    {
        $this->db->query(
            "INSERT INTO Jidla (nazev, typ, cena, popis, alergeny, img)
            VALUES (:nazev, :typ, :cena, :popis, :alergeny, :img)"
        );
        $this->db->bind(':nazev', $nazev);
        $this->db->bind(':typ', $typ);
        $this->db->bind(':cena', $cena);
        $this->db->bind(':popis', $popis);
        $this->db->bind(':alergeny', $alergeny);
        $this->db->bind(':img', $img);
        $this->db->execute();
    }

    public function update($id, $nazev, $typ, $cena, $popis, $alergeny)
    {
        $this->db->query(
            "UPDATE Jidla
            SET nazev = :nazev, typ = :typ, cena = :cena, popis = :popis, alergeny = :alergeny
            WHERE id = :id"
        );
        $this->db->bind(':nazev', $nazev);
        $this->db->bind(':typ', $typ);
        $this->db->bind(':cena', $cena);
        $this->db->bind(':popis', $popis);
        $this->db->bind(':alergeny', $alergeny);
        $this->db->bind(':id', $id);
        $this->db->execute();
    }

    public function updateImg($id, $img)
    {
        $this->db->query("UPDATE Jidla SET img = :img WHERE id = :id");
        $this->db->bind(':img', $img);
        $this->db->bind(':id', $id);
        $this->db->execute();
    }

    public function delete($id)
    {
        $this->db->query("DELETE FROM Jidla WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    }
}

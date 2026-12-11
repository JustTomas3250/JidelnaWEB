<?php

namespace App\Models;

use App\Core\Database;

class Jidlo {
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // všechna jídla
    public function getAll() {
        $this->db->query("SELECT * FROM Jidla");
        $this->db->execute();
        return $this->db->results();
    }

    // jedno jídlo
    public function get($id)
    {
        $this->db->query("SELECT * FROM Jidla WHERE id=:id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->result();
    }

    public function insert($nazev, $typ, $popis = null, $alergeny = null, $fotka = null) {
        $this->db->query(
            "INSERT INTO Jidla (nazev, typ, popis, alergeny, img)
            VALUES (:nazev, :typ, :popis, :alergeny, :fotka)"
        );
        $this->db->bind(':nazev', $nazev);
        $this->db->bind(':typ', $typ);
        $this->db->bind(':popis', $popis);
        $this->db->bind(':alergeny', $alergeny);
        $this->db->bind(':fotka', $fotka);
        $this->db->execute();
    }

    public function delete($id) {
        $this->db->query(
            "DELETE FROM Jidla
            WHERE id = :id"
        );
        $this->db->bind(':id', $id);
        $this->db->execute();
    }

    /**
     * Všechna jídla i s informací o vaření vzhledem k danému dni:
     * - naposledy = kdy se jídlo naposledy vařilo před tímto dnem (null = ještě nikdy)
     * - v_menu    = 1, když je v menu přímo na tento den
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
        $this->db->execute();
        return $this->db->results();
    }

    const UPRAVITELNE_SLOUPCE = ['nazev', 'typ', 'popis', 'alergeny'];

    public function updateValue($type, $val, $id) {
        if (!in_array($type, self::UPRAVITELNE_SLOUPCE, true)) {
            return false;
        }

        $this->db->query(
            "UPDATE Jidla
            SET `$type` = :val
            WHERE id = :id"
        );
        $this->db->bind(':val', $val);
        $this->db->bind(':id', $id);
        $this->db->execute();
        return true;
    }

    public function updateImg($id, $jmeno) {
        $this->db->query(
            "UPDATE Jidla
            SET img = :val
            WHERE id = :id"
        );
        $this->db->bind(':val', $jmeno);
        $this->db->bind(':id', $id);
        $this->db->execute();
    }
}

?>
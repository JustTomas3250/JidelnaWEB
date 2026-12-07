<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Auth;
use DateTime;
use DateTimeZone;

class Objednavky {
    private $db;
    private $uzivatel;

    public function __construct()
    {
        $this->db = new Database();
        $this->uzivatel = Auth::user();
    }

    // dnešní objednávka
    public function getToday() {
        $dnes = (new DateTime('now', new DateTimeZone('Europe/Prague')))->format('Y-m-d');

        $this->db->query(
            "SELECT o.vyzvednuto, j.id AS jidlo_id, j.nazev
            FROM Objednavky o
            JOIN Menu m  ON m.datum = o.datum AND m.jidlo_id = o.jidlo_id
            JOIN Jidla j ON j.id = o.jidlo_id
            WHERE o.uzivatel_id = :uzivatel_id AND o.datum = :datum"
        );
        $this->db->bind(':uzivatel_id', $this->uzivatel['id']);
        $this->db->bind(':datum', $dnes);

        return $this->db->result();
    }
}
?>

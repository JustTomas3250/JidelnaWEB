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

    // celé menu (i s počtem objednávek)
    public function getAll() {
        $this->db->query(
            "SELECT m.datum, j.nazev, m.jidlo_id, j.cena,
                (SELECT COUNT(*) FROM Objednavky o
                 WHERE o.datum = m.datum AND o.jidlo_id = m.jidlo_id) AS pocet_objednavek
            FROM Menu m
            JOIN Jidla j ON j.id = m.jidlo_id
            "
        );
        
        return $this->db->results();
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

    //vrací dny, které se vaří
    public function getDnySMenu() {
        $this->db->query("SELECT DISTINCT datum FROM Menu");

        $res = [];

        foreach ($this->db->results() as $r) {
            array_push($res, $r["datum"]);
        }

        return $res;
    }

    //všechny objednávky uživatele
    public function getObjednavky() {
        $this->db->query(
            "SELECT o.vyzvednuto, j.id AS jidlo_id, j.nazev, m.datum
            FROM Objednavky o
            JOIN Menu m  ON m.datum = o.datum AND m.jidlo_id = o.jidlo_id
            JOIN Jidla j ON j.id = o.jidlo_id
            WHERE o.uzivatel_id = :uzivatel_id"
        );
        $this->db->bind(':uzivatel_id', $this->uzivatel['id']);

        return $this->db->results();
    }

    // uzávěrka objednávek na daný den: předchozí den ve 12:00 (český čas)
    public static function uzaverka($datum) {
        $tz = new DateTimeZone('Europe/Prague');
        return (new DateTime($datum, $tz))->modify('-1 day')->setTime(12, 0);
    }

    // jde ještě objednat / změnit / zrušit objednávku na daný den?
    public static function lzeObjednat($datum) {
        return new DateTime('now', new DateTimeZone('Europe/Prague')) < self::uzaverka($datum);
    }

    public function zrus($datum) {
        $this->db->query("DELETE FROM Objednavky WHERE uzivatel_id = :uzivatel_id AND datum = :datum");
        $this->db->bind(':uzivatel_id', $this->uzivatel['id']);
        $this->db->bind(':datum', $datum);
        $this->db->execute();
    }

    // přidá jídlo do menu na daný den
    public function pridejDoMenu($datum, $jidloId) {
        $this->db->query("INSERT IGNORE INTO Menu (datum, jidlo_id) VALUES (:datum, :jidlo_id)");
        $this->db->bind(':datum', $datum);
        $this->db->bind(':jidlo_id', $jidloId);
        $this->db->execute();
    }

    public function smazZMenu($datum, $jidloId) {
        $this->db->query("DELETE FROM Menu WHERE datum = :datum AND jidlo_id = :jidlo_id");
        $this->db->bind(':datum', $datum);
        $this->db->bind(':jidlo_id', $jidloId);
        $this->db->execute();
    }

    public function objednej($datum, $jidloId) {
        $this->db->query(
            "INSERT INTO Objednavky (uzivatel_id, datum, jidlo_id)
            VALUES (:uzivatel_id, :datum, :jidlo_id)
            ON DUPLICATE KEY UPDATE jidlo_id = VALUES(jidlo_id)"
        );
        $this->db->bind(':uzivatel_id', $this->uzivatel['id']);
        $this->db->bind(':datum', $datum);
        $this->db->bind(':jidlo_id', $jidloId);
        $this->db->execute();
    }
}
?>

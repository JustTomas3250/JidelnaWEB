<?php

namespace App\Models;

use App\Core\Auth;
use App\Core\Database;
use DateTime;

// Menu (co se který den vaří) a objednávky přihlášeného uživatele.
class Objednavky {
    const DNY = ['pondělí', 'úterý', 'středa', 'čtvrtek', 'pátek', 'sobota', 'neděle'];

    private $db;
    private $uzivatelId;

    public function __construct()
    {
        $this->db = new Database();
        $this->uzivatelId = Auth::user()['id'] ?? null;
    }

    // uzávěrka objednávek na daný den: předchozí den ve 12:00
    public static function uzaverka($datum)
    {
        return (new DateTime($datum))->modify('-1 day')->setTime(12, 0);
    }

    // "středa 17. 12."
    public static function nazevDne($datum)
    {
        $d = new DateTime($datum);
        return self::DNY[$d->format('N') - 1] . ' ' . $d->format('j. n.');
    }

    // jde ještě objednat, zrušit nebo měnit menu na daný den?
    public static function lzeObjednat($datum)
    {
        return new DateTime() < self::uzaverka($datum);
    }

    // menu na jeden den i s počtem objednávek každého jídla
    public function getMenu($datum)
    {
        $this->db->query(
            "SELECT m.jidlo_id, j.nazev, j.cena,
                (SELECT COUNT(*) FROM Objednavky o
                 WHERE o.datum = m.datum AND o.jidlo_id = m.jidlo_id) AS pocet_objednavek
            FROM Menu m
            JOIN Jidla j ON j.id = m.jidlo_id
            WHERE m.datum = :datum
            ORDER BY j.nazev"
        );
        $this->db->bind(':datum', $datum);
        return $this->db->results();
    }

    // dny, kdy se vaří (pro tečky v kalendáři)
    public function getDnySMenu()
    {
        $this->db->query("SELECT DISTINCT datum FROM Menu");
        return array_column($this->db->results(), 'datum');
    }

    // všechny objednávky uživatele
    public function getObjednavky()
    {
        $this->db->query(
            "SELECT o.datum, o.vyzvednuto, j.id AS jidlo_id, j.nazev
            FROM Objednavky o
            JOIN Jidla j ON j.id = o.jidlo_id
            WHERE o.uzivatel_id = :uzivatel_id"
        );
        $this->db->bind(':uzivatel_id', $this->uzivatelId);
        return $this->db->results();
    }

    // objednávka uživatele na daný den (false = nic objednáno)
    public function getObjednavka($datum)
    {
        $this->db->query(
            "SELECT o.vyzvednuto, j.id AS jidlo_id, j.nazev
            FROM Objednavky o
            JOIN Jidla j ON j.id = o.jidlo_id
            WHERE o.uzivatel_id = :uzivatel_id AND o.datum = :datum"
        );
        $this->db->bind(':uzivatel_id', $this->uzivatelId);
        $this->db->bind(':datum', $datum);
        return $this->db->result();
    }

    // objedná jídlo, nebo změní už existující objednávku na ten den
    public function objednej($datum, $jidloId)
    {
        $this->db->query(
            "INSERT INTO Objednavky (uzivatel_id, datum, jidlo_id)
            VALUES (:uzivatel_id, :datum, :jidlo_id)
            ON DUPLICATE KEY UPDATE jidlo_id = VALUES(jidlo_id)"
        );
        $this->db->bind(':uzivatel_id', $this->uzivatelId);
        $this->db->bind(':datum', $datum);
        $this->db->bind(':jidlo_id', $jidloId);
        $this->db->execute();
    }

    public function zrus($datum)
    {
        $this->db->query("DELETE FROM Objednavky WHERE uzivatel_id = :uzivatel_id AND datum = :datum");
        $this->db->bind(':uzivatel_id', $this->uzivatelId);
        $this->db->bind(':datum', $datum);
        $this->db->execute();
    }

    public function pridejDoMenu($datum, $jidloId)
    {
        $this->db->query("INSERT IGNORE INTO Menu (datum, jidlo_id) VALUES (:datum, :jidlo_id)");
        $this->db->bind(':datum', $datum);
        $this->db->bind(':jidlo_id', $jidloId);
        $this->db->execute();
    }

    public function smazZMenu($datum, $jidloId)
    {
        $this->db->query("DELETE FROM Menu WHERE datum = :datum AND jidlo_id = :jidlo_id");
        $this->db->bind(':datum', $datum);
        $this->db->bind(':jidlo_id', $jidloId);
        $this->db->execute();
    }
}

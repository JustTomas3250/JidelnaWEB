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
}

?>
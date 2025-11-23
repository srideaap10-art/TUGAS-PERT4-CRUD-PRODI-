<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "kampus";
    public function koneksi() {
        return new mysqli($this->host, $this->user, $this->pass, $this->db);
    }
}
?>
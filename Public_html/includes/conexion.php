<?php
date_default_timezone_set('America/Guayaquil');

class Conexion {

    public $db;

    public function __construct() {
        $this->db = new mysqli(
            "localhost",
            "root",
            "",
            "restoAdmin"
        );

        if ($this->db->connect_error) {
            die("Conexión fallida: " . $this->db->connect_error);
        }

        $this->db->query("SET time_zone = '-05:00'");
        $this->db->set_charset("utf8mb4");
    }
}

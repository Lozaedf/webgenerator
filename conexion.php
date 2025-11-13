<?php

define("DB_HOST", "localhost");
define("DB_USER", "adm_webgenerator");
define("DB_PASS", "webgenerator2024");
define("DB_NAME", "webgenerator");

class DBAbstract
{
    public $db;

    function __construct()
    {
        $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        // Asegurar codificación correcta
        if ($this->db) {
            $this->db->set_charset('utf8mb4');
        }
    }

    public function consultar($sql){
        $response = $this->db->query($sql);
        return $response->fetch_all(MYSQLI_ASSOC);
    }

    public function ejecutar($sql) {
        return $this->db->query($sql);
    }
}

$conexion = new DBAbstract();
$db = $conexion->db;
?>
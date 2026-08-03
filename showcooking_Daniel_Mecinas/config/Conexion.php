<?php
class Conexion {
    protected $conexion_db;

    public function __construct() {
        try {
            $this->conexion_db = new PDO(
                "mysql:host=localhost;dbname=showcooking2;charset=utf8mb4",
                "root",
                ""
            );

            $this->conexion_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>

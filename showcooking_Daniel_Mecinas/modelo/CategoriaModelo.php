<?php
require_once __DIR__ . "/../config/Conexion.php";

class CategoriaModelo extends Conexion {
    public function __construct() {
        parent::__construct();
    }

    public function listarCategorias() {
        $sql = "SELECT * FROM Categoria ORDER BY id_categoria";
        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerCategoria($id_categoria) {
        $sql = "SELECT * FROM Categoria WHERE id_categoria = :id_categoria";
        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute([":id_categoria" => $id_categoria]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function crearCategoria($nombre_categoria) {
        $sql = "INSERT INTO Categoria (nombre_categoria) VALUES (:nombre_categoria)";
        $consulta = $this->conexion_db->prepare($sql);
        return $consulta->execute([":nombre_categoria" => $nombre_categoria]);
    }

    public function actualizarCategoria($id_categoria, $nombre_categoria) {
        $sql = "UPDATE Categoria
                SET nombre_categoria = :nombre_categoria
                WHERE id_categoria = :id_categoria";
        $consulta = $this->conexion_db->prepare($sql);
        return $consulta->execute([
            ":nombre_categoria" => $nombre_categoria,
            ":id_categoria" => $id_categoria
        ]);
    }

    public function eliminarCategoria($id_categoria) {
        $sql = "DELETE FROM Categoria WHERE id_categoria = :id_categoria";
        $consulta = $this->conexion_db->prepare($sql);
        return $consulta->execute([":id_categoria" => $id_categoria]);
    }
}
?>

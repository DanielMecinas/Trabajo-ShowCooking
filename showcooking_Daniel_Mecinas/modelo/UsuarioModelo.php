<?php
require_once "config/Conexion.php";

class UsuarioModelo extends Conexion {
    public function __construct() {
        parent::__construct();
    }

    public function obtenerRol($id_rol) {
        $sql = "SELECT * FROM Rol WHERE id_rol = :id_rol";
        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute([":id_rol" => $id_rol]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function login($username, $contrasena) {
        $sql = "SELECT * FROM Usuario WHERE username = :username";
        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute([":username" => $username]);
        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            return false;
        }

        if ($usuario["contrasena"] == $contrasena) {
            $rol = $this->obtenerRol($usuario["id_rol"]);
            $usuario["nombre_rol"] = $rol["nombre_rol"];
            return $usuario;
        }

        return false;
    }

    public function registrarVisitante($username, $contrasena, $email) {
        $sql = "INSERT INTO Usuario (username, contrasena, email, id_rol)
                VALUES (:username, :contrasena, :email, 3)";

        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute([
            ":username" => $username,
            ":contrasena" => $contrasena,
            ":email" => $email
        ]);

        return $consulta->rowCount() > 0;
    }

    public function listarUsuarios() {
        $sql = "SELECT * FROM Usuario ORDER BY id_usuario";
        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute();
        $usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);

        foreach ($usuarios as $posicion => $usuario) {
            $rol = $this->obtenerRol($usuario["id_rol"]);
            $usuarios[$posicion]["nombre_rol"] = $rol["nombre_rol"];
        }

        return $usuarios;
    }

    public function obtenerUsuario($id_usuario) {
        $sql = "SELECT * FROM Usuario WHERE id_usuario = :id_usuario";
        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute([":id_usuario" => $id_usuario]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function crearUsuario($username, $contrasena, $email, $id_rol) {
        $sql = "INSERT INTO Usuario (username, contrasena, email, id_rol)
                VALUES (:username, :contrasena, :email, :id_rol)";

        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute([
            ":username" => $username,
            ":contrasena" => $contrasena,
            ":email" => $email,
            ":id_rol" => $id_rol
        ]);

        return $consulta->rowCount() > 0;
    }

    public function actualizarUsuario($id_usuario, $username, $contrasena, $email, $id_rol) {
        $sql = "UPDATE Usuario
                SET username = :username,
                    contrasena = :contrasena,
                    email = :email,
                    id_rol = :id_rol
                WHERE id_usuario = :id_usuario";

        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute([
            ":username" => $username,
            ":contrasena" => $contrasena,
            ":email" => $email,
            ":id_rol" => $id_rol,
            ":id_usuario" => $id_usuario
        ]);

        return $consulta->rowCount() > 0;
    }

    public function eliminarUsuario($id_usuario) {
        $sql = "DELETE FROM Usuario WHERE id_usuario = :id_usuario";
        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute([":id_usuario" => $id_usuario]);
        return $consulta->rowCount() > 0;
    }

    public function listarRoles() {
        $sql = "SELECT * FROM Rol ORDER BY id_rol";
        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

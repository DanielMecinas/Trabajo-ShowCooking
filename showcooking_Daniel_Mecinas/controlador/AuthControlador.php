<?php
require_once __DIR__ . "/../modelo/UsuarioModelo.php";

class AuthControlador {
    private $modelo;

    public function __construct() {
        $this->modelo = new UsuarioModelo();
    }

    public function login() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $username = $_POST["username"] ?? "";
            $contrasena = $_POST["contrasena"] ?? "";

            if ($username == "" || $contrasena == "") {
                $mensaje = "Debes rellenar usuario y contraseña";
                require __DIR__ . "/../vista/auth/login.php";
                return;
            }

            $usuario = $this->modelo->login($username, $contrasena);

            if ($usuario) {
                $_SESSION["id_usuario"] = $usuario["id_usuario"];
                $_SESSION["username"] = $usuario["username"];
                $_SESSION["id_rol"] = $usuario["id_rol"];
                $_SESSION["nombre_rol"] = $usuario["nombre_rol"];

                header("Location: index.php?accion=menu");
                exit;
            }

            $mensaje = "Usuario o contraseña incorrectos";
        }

        require __DIR__ . "/../vista/auth/login.php";
    }

    public function registro() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $username = $_POST["username"] ?? "";
            $contrasena = $_POST["contrasena"] ?? "";
            $email = $_POST["email"] ?? "";

            if ($username == "" || $contrasena == "" || $email == "") {
                $mensaje = "Todos los campos son obligatorios";
                require __DIR__ . "/../vista/auth/registro.php";
                return;
            }

            try {
                $this->modelo->registrarVisitante($username, $contrasena, $email);
                $mensaje = "Usuario registrado correctamente. Ya puedes iniciar sesión.";
            } catch (PDOException $e) {
                $mensaje = "No se ha podido registrar. Revisa que el usuario o email no exista.";
            }
        }

        require __DIR__ . "/../vista/auth/registro.php";
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>

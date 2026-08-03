<?php
require_once __DIR__ . "/../modelo/UsuarioModelo.php";
require_once __DIR__ . "/../modelo/CategoriaModelo.php";

class AdminControlador {
    private $usuarioModelo;
    private $categoriaModelo;

    public function __construct() {
        $this->usuarioModelo = new UsuarioModelo();
        $this->categoriaModelo = new CategoriaModelo();
    }

    private function comprobarAdmin() {
        if (!isset($_SESSION["nombre_rol"]) || $_SESSION["nombre_rol"] != "Administrador") {
            header("Location: index.php");
            exit;
        }
    }

    public function usuarios() {
        $this->comprobarAdmin();
        $usuarios = $this->usuarioModelo->listarUsuarios();
        require __DIR__ . "/../vista/admin/usuarios.php";
    }

    public function crearUsuario() {
        $this->comprobarAdmin();
        $roles = $this->usuarioModelo->listarRoles();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $username = $_POST["username"] ?? "";
            $contrasena = $_POST["contrasena"] ?? "";
            $email = $_POST["email"] ?? "";
            $id_rol = $_POST["id_rol"] ?? "";

            if ($username != "" && $contrasena != "" && $email != "" && $id_rol != "") {
                try {
                    $this->usuarioModelo->crearUsuario($username, $contrasena, $email, $id_rol);
                    header("Location: index.php?accion=admin_usuarios");
                    exit;
                } catch (PDOException $e) {
                    $mensaje = "No se ha podido crear el usuario.";
                }
            } else {
                $mensaje = "Todos los campos son obligatorios";
            }
        }

        require __DIR__ . "/../vista/admin/usuario_form.php";
    }

    public function editarUsuario() {
        $this->comprobarAdmin();
        $roles = $this->usuarioModelo->listarRoles();
        $id_usuario = $_GET["id"] ?? null;
        $usuario = $this->usuarioModelo->obtenerUsuario($id_usuario);

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->usuarioModelo->actualizarUsuario(
                $_POST["id_usuario"],
                $_POST["username"],
                $_POST["contrasena"],
                $_POST["email"],
                $_POST["id_rol"]
            );
            header("Location: index.php?accion=admin_usuarios");
            exit;
        }

        require __DIR__ . "/../vista/admin/usuario_form.php";
    }

    public function eliminarUsuario() {
        $this->comprobarAdmin();
        $id_usuario = $_GET["id"] ?? null;

        try {
            $this->usuarioModelo->eliminarUsuario($id_usuario);
        } catch (PDOException $e) {
            $mensaje = "No se puede eliminar porque el usuario tiene datos asociados.";
            $usuarios = $this->usuarioModelo->listarUsuarios();
            require __DIR__ . "/../vista/admin/usuarios.php";
            return;
        }

        header("Location: index.php?accion=admin_usuarios");
        exit;
    }

    public function categorias() {
        $this->comprobarAdmin();
        $categorias = $this->categoriaModelo->listarCategorias();
        require __DIR__ . "/../vista/admin/categorias.php";
    }

    public function crearCategoria() {
        $this->comprobarAdmin();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nombre_categoria = $_POST["nombre_categoria"] ?? "";

            if ($nombre_categoria != "") {
                $this->categoriaModelo->crearCategoria($nombre_categoria);
                header("Location: index.php?accion=admin_categorias");
                exit;
            }

            $mensaje = "El nombre es obligatorio";
        }

        require __DIR__ . "/../vista/admin/categoria_form.php";
    }

    public function editarCategoria() {
        $this->comprobarAdmin();
        $id_categoria = $_GET["id"] ?? null;
        $categoria = $this->categoriaModelo->obtenerCategoria($id_categoria);

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->categoriaModelo->actualizarCategoria($_POST["id_categoria"], $_POST["nombre_categoria"]);
            header("Location: index.php?accion=admin_categorias");
            exit;
        }

        require __DIR__ . "/../vista/admin/categoria_form.php";
    }

    public function eliminarCategoria() {
        $this->comprobarAdmin();
        $id_categoria = $_GET["id"] ?? null;

        try {
            $this->categoriaModelo->eliminarCategoria($id_categoria);
        } catch (PDOException $e) {
            $mensaje = "No se puede eliminar porque hay showcookings con esta categoría.";
            $categorias = $this->categoriaModelo->listarCategorias();
            require __DIR__ . "/../vista/admin/categorias.php";
            return;
        }

        header("Location: index.php?accion=admin_categorias");
        exit;
    }
}
?>

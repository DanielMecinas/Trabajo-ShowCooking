<?php
class MenuControlador {
    public function menu() {
        if (!isset($_SESSION["id_usuario"])) {
            header("Location: index.php");
            exit;
        }

        if ($_SESSION["nombre_rol"] == "Administrador") {
            require __DIR__ . "/../vista/admin/menu.php";
        } elseif ($_SESSION["nombre_rol"] == "Cocinero") {
            require __DIR__ . "/../vista/cocinero/menu.php";
        } else {
            require __DIR__ . "/../vista/visitante/menu.php";
        }
    }
}
?>

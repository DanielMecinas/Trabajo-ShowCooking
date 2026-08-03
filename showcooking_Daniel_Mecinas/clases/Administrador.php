<?php
require_once __DIR__ . "/Usuario.php";

class Administrador extends Usuario {
    public function gestionUsuarios() {
        return "Gestión de usuarios";
    }

    public function gestionCategorias() {
        return "Gestión de categorías";
    }
}
?>

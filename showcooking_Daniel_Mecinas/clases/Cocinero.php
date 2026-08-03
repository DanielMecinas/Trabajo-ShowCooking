<?php
require_once __DIR__ . "/Usuario.php";

class Cocinero extends Usuario {
    public function altaVideos() {
        return "Alta de vídeos";
    }

    public function actualizar() {
        return "Actualizar showcooking";
    }

    public function accesibles() {
        return "Gestionar accesibilidad";
    }
}
?>

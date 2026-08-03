<?php
require_once __DIR__ . "/Usuario.php";

class VisitanteRegistrado extends Usuario {
    public function verVideos() {
        return "Ver vídeos";
    }

    public function valorarPuntuaciones() {
        return "Valorar vídeos";
    }

    public function comentar() {
        return "Comentar vídeos";
    }
}
?>

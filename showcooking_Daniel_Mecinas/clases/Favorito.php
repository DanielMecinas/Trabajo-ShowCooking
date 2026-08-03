<?php
class Favorito {
    private $id_usuario;
    private $id_showcooking;

    public function __construct($id_usuario, $id_showcooking) {
        $this->id_usuario = $id_usuario;
        $this->id_showcooking = $id_showcooking;
    }
}
?>

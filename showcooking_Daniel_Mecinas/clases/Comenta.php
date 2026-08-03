<?php
class Comenta {
    private $id_usuario;
    private $id_showcooking;
    private $comentario;
    private $fecha;

    public function __construct($id_usuario, $id_showcooking, $comentario, $fecha) {
        $this->id_usuario = $id_usuario;
        $this->id_showcooking = $id_showcooking;
        $this->comentario = $comentario;
        $this->fecha = $fecha;
    }
}
?>

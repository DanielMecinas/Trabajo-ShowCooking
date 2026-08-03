<?php
class Valora {
    private $id_usuario;
    private $id_showcooking;
    private $valoracion;
    private $fecha;

    public function __construct($id_usuario, $id_showcooking, $valoracion, $fecha) {
        $this->id_usuario = $id_usuario;
        $this->id_showcooking = $id_showcooking;
        $this->valoracion = $valoracion;
        $this->fecha = $fecha;
    }
}
?>

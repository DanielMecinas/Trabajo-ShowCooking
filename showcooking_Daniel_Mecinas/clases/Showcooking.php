<?php
class Showcooking {
    private $id_showcooking;
    private $titulo;
    private $descripcion;
    private $url_youtube;
    private $fecha_creacion;
    private $foto_url;
    private $chefs;
    private $id_categoria;

    public function __construct($id_showcooking, $titulo, $descripcion, $url_youtube, $fecha_creacion, $foto_url, $chefs, $id_categoria) {
        $this->id_showcooking = $id_showcooking;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->url_youtube = $url_youtube;
        $this->fecha_creacion = $fecha_creacion;
        $this->foto_url = $foto_url;
        $this->chefs = $chefs;
        $this->id_categoria = $id_categoria;
    }
}
?>

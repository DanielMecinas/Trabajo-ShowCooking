<?php
require_once __DIR__ . "/../modelo/ShowcookingModelo.php";
require_once __DIR__ . "/../modelo/CategoriaModelo.php";

class ShowcookingControlador {
    private $showcookingModelo;
    private $categoriaModelo;

    public function __construct() {
        $this->showcookingModelo = new ShowcookingModelo();
        $this->categoriaModelo = new CategoriaModelo();
    }

    private function comprobarLogin() {
        if (!isset($_SESSION["id_usuario"])) {
            header("Location: index.php");
            exit;
        }
    }

    private function comprobarCocinero() {
        if (!isset($_SESSION["nombre_rol"]) || $_SESSION["nombre_rol"] != "Cocinero") {
            header("Location: index.php");
            exit;
        }
    }

    public function listar() {
        $this->comprobarLogin();
        $showcookings = $this->showcookingModelo->listarShowcookings();
        require __DIR__ . "/../vista/visitante/showcookings.php";
    }

    public function detalle() {
        $this->comprobarLogin();
        $id = $_GET["id"] ?? null;
        $showcooking = $this->showcookingModelo->obtenerShowcooking($id);
        $comentarios = $this->showcookingModelo->listarComentarios($id);
        $valoraciones = $this->showcookingModelo->listarValoraciones($id);
        $media = $this->showcookingModelo->mediaValoraciones($id);
        $favoritos = $this->showcookingModelo->numeroFavoritos($id);
        require __DIR__ . "/../vista/visitante/showcooking_detalle.php";
    }

    public function valorar() {
        $this->comprobarLogin();
        $id_showcooking = $_POST["id_showcooking"] ?? null;
        $valoracion = $_POST["valoracion"] ?? null;

        if ($valoracion >= 1 && $valoracion <= 5) {
            $this->showcookingModelo->valorar($_SESSION["id_usuario"], $id_showcooking, $valoracion);
        }

        header("Location: index.php?accion=showcooking_detalle&id=" . $id_showcooking);
        exit;
    }

    public function comentar() {
        $this->comprobarLogin();
        $id_showcooking = $_POST["id_showcooking"] ?? null;
        $comentario = $_POST["comentario"] ?? "";

        if ($comentario != "") {
            $this->showcookingModelo->comentar($_SESSION["id_usuario"], $id_showcooking, $comentario);
        }

        header("Location: index.php?accion=showcooking_detalle&id=" . $id_showcooking);
        exit;
    }

    public function favorito() {
        $this->comprobarLogin();
        $id_showcooking = $_GET["id"] ?? null;
        $this->showcookingModelo->agregarFavorito($_SESSION["id_usuario"], $id_showcooking);
        header("Location: index.php?accion=showcooking_detalle&id=" . $id_showcooking);
        exit;
    }

    public function favoritos() {
        $this->comprobarLogin();
        $showcookings = $this->showcookingModelo->listarFavoritos($_SESSION["id_usuario"]);
        require __DIR__ . "/../vista/visitante/favoritos.php";
    }

    public function eliminarFavorito() {
        $this->comprobarLogin();
        $id_showcooking = $_GET["id"] ?? null;
        $this->showcookingModelo->eliminarFavorito($_SESSION["id_usuario"], $id_showcooking);
        header("Location: index.php?accion=favoritos");
        exit;
    }

    public function cocineroListado() {
        $this->comprobarCocinero();
        $showcookings = $this->showcookingModelo->listarShowcookings();
        require __DIR__ . "/../vista/cocinero/showcookings.php";
    }

    public function crear() {
        $this->comprobarCocinero();
        $categorias = $this->categoriaModelo->listarCategorias();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->showcookingModelo->crearShowcooking(
                $_POST["titulo"],
                $_POST["descripcion"],
                $_POST["url_youtube"],
                $_POST["foto_url"],
                $_POST["chefs"],
                $_POST["id_categoria"]
            );

            header("Location: index.php?accion=cocinero_showcookings");
            exit;
        }

        require __DIR__ . "/../vista/cocinero/showcooking_form.php";
    }

    public function editar() {
        $this->comprobarCocinero();
        $categorias = $this->categoriaModelo->listarCategorias();
        $id = $_GET["id"] ?? null;
        $showcooking = $this->showcookingModelo->obtenerShowcooking($id);

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->showcookingModelo->actualizarShowcooking(
                $_POST["id_showcooking"],
                $_POST["titulo"],
                $_POST["descripcion"],
                $_POST["url_youtube"],
                $_POST["foto_url"],
                $_POST["chefs"],
                $_POST["id_categoria"]
            );

            header("Location: index.php?accion=cocinero_showcookings");
            exit;
        }

        require __DIR__ . "/../vista/cocinero/showcooking_form.php";
    }
}
?>

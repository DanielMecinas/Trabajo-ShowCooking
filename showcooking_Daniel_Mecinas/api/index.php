<?php
require_once __DIR__ . "/../modelo/ShowcookingModelo.php";

header("Content-Type: application/json; charset=utf-8");

$modelo = new ShowcookingModelo();
$metodo = $_SERVER["REQUEST_METHOD"];

$uri = $_SERVER["REQUEST_URI"];
$ruta = parse_url($uri, PHP_URL_PATH);
$partes = explode("/", trim($ruta, "/"));

$recurso = $_GET["recurso"] ?? end($partes);
$id = $_GET["id"] ?? null;

if (is_numeric($recurso)) {
    $id = $recurso;
    $recurso = $partes[count($partes) - 2] ?? "";
}

if ($metodo == "GET" && $recurso == "showcooking" && $id == null) {
    $showcookings = $modelo->listarShowcookings();

    foreach ($showcookings as $clave => $showcooking) {
        $id_showcooking = $showcooking["id_showcooking"];
        $showcookings[$clave]["valoraciones"] = $modelo->listarValoraciones($id_showcooking);
        $showcookings[$clave]["comentarios"] = $modelo->listarComentarios($id_showcooking);
        $showcookings[$clave]["numero_favoritos"] = $modelo->numeroFavoritos($id_showcooking);
    }

    http_response_code(200);
    echo json_encode($showcookings);

} elseif ($metodo == "GET" && $recurso == "showcooking" && $id != null) {
    $showcooking = $modelo->obtenerShowcooking($id);

    if ($showcooking) {
        $showcooking["valoraciones"] = $modelo->listarValoraciones($id);
        $showcooking["comentarios"] = $modelo->listarComentarios($id);
        $showcooking["numero_favoritos"] = $modelo->numeroFavoritos($id);

        http_response_code(200);
        echo json_encode($showcooking);
    } else {
        http_response_code(404);
        echo json_encode(["mensaje" => "Showcooking no encontrado"]);
    }

} elseif ($metodo == "POST" && $recurso == "showcooking") {
    $datos = json_decode(file_get_contents("php://input"), true);

    if (!$datos) {
        $datos = $_POST;
    }

    $id_showcooking = $datos["id_showcooking"] ?? null;
    $titulo = $datos["titulo"] ?? "";
    $descripcion = $datos["descripcion"] ?? "";
    $url_youtube = $datos["url_youtube"] ?? "";
    $foto_url = $datos["foto_url"] ?? "";
    $chefs = $datos["chefs"] ?? "";
    $id_categoria = $datos["id_categoria"] ?? "";

    if ($titulo == "" || $url_youtube == "" || $chefs == "" || $id_categoria == "") {
        http_response_code(400);
        echo json_encode(["mensaje" => "Faltan datos obligatorios"]);
        exit;
    }

    if ($id_showcooking) {
        $modelo->actualizarShowcooking($id_showcooking, $titulo, $descripcion, $url_youtube, $foto_url, $chefs, $id_categoria);
        http_response_code(200);
        echo json_encode(["mensaje" => "Showcooking actualizado correctamente"]);
    } else {
        $modelo->crearShowcooking($titulo, $descripcion, $url_youtube, $foto_url, $chefs, $id_categoria);
        http_response_code(201);
        echo json_encode(["mensaje" => "Showcooking creado correctamente"]);
    }

} else {
    http_response_code(404);
    echo json_encode(["mensaje" => "Recurso no encontrado"]);
}
?>

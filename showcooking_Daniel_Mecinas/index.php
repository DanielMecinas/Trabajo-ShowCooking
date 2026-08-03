<?php
session_start();

require_once "controlador/AuthControlador.php";
require_once "controlador/MenuControlador.php";
require_once "controlador/AdminControlador.php";
require_once "controlador/ShowcookingControlador.php";

$accion = $_GET["accion"] ?? "login";

$auth = new AuthControlador();
$menu = new MenuControlador();
$admin = new AdminControlador();
$show = new ShowcookingControlador();

if ($accion == "login") {
    $auth->login();
} elseif ($accion == "registro") {
    $auth->registro();
} elseif ($accion == "logout") {
    $auth->logout();
} elseif ($accion == "menu") {
    $menu->menu();
} elseif ($accion == "admin_usuarios") {
    $admin->usuarios();
} elseif ($accion == "admin_crear_usuario") {
    $admin->crearUsuario();
} elseif ($accion == "admin_editar_usuario") {
    $admin->editarUsuario();
} elseif ($accion == "admin_eliminar_usuario") {
    $admin->eliminarUsuario();
} elseif ($accion == "admin_categorias") {
    $admin->categorias();
} elseif ($accion == "admin_crear_categoria") {
    $admin->crearCategoria();
} elseif ($accion == "admin_editar_categoria") {
    $admin->editarCategoria();
} elseif ($accion == "admin_eliminar_categoria") {
    $admin->eliminarCategoria();
} elseif ($accion == "showcookings") {
    $show->listar();
} elseif ($accion == "showcooking_detalle") {
    $show->detalle();
} elseif ($accion == "valorar") {
    $show->valorar();
} elseif ($accion == "comentar") {
    $show->comentar();
} elseif ($accion == "favorito") {
    $show->favorito();
} elseif ($accion == "favoritos") {
    $show->favoritos();
} elseif ($accion == "eliminar_favorito") {
    $show->eliminarFavorito();
} elseif ($accion == "cocinero_showcookings") {
    $show->cocineroListado();
} elseif ($accion == "cocinero_crear_showcooking") {
    $show->crear();
} elseif ($accion == "cocinero_editar_showcooking") {
    $show->editar();
} else {
    echo "Acción no válida";
}
?>

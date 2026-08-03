<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú administrador</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Menú administrador</h1>
    <p>Bienvenido, <?php echo $_SESSION["username"]; ?></p>

    <ul>
        <li><a href="index.php?accion=admin_usuarios">Gestionar usuarios</a></li>
        <li><a href="index.php?accion=admin_categorias">Gestionar categorías</a></li>
        <li><a href="index.php?accion=logout">Salir</a></li>
    </ul>
</body>
</html>

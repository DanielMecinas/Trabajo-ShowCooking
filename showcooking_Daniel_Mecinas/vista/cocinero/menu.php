<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú cocinero</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Menú cocinero</h1>
    <p>Bienvenido, <?php echo $_SESSION["username"]; ?></p>

    <ul>
        <li><a href="index.php?accion=cocinero_showcookings">Ver y actualizar showcookings</a></li>
        <li><a href="index.php?accion=cocinero_crear_showcooking">Dar de alta vídeo</a></li>
        <li><a href="index.php?accion=logout">Salir</a></li>
    </ul>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú visitante</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Menú visitante registrado</h1>
    <p>Bienvenido, <?php echo $_SESSION["username"]; ?></p>

    <ul>
        <li><a href="index.php?accion=showcookings">Ver vídeos de showcooking</a></li>
        <li><a href="index.php?accion=favoritos">Mis favoritos</a></li>
        <li><a href="index.php?accion=logout">Salir</a></li>
    </ul>
</body>
</html>

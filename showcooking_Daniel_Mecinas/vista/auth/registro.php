<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Registro de visitante</h1>

    <?php if (isset($mensaje)) { echo "<p>$mensaje</p>"; } ?>

    <form action="index.php?accion=registro" method="post">
        <label>Usuario:</label>
        <input type="text" name="username" required>
        <br><br>

        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>
        <br><br>

        <input type="submit" value="Registrar">
    </form>

    <p><a href="index.php">Volver al login</a></p>
</body>
</html>

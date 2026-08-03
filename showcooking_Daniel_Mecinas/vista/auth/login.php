<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Showcooking</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Login Showcooking</h1>

    <?php if (isset($mensaje)) { echo "<p>$mensaje</p>"; } ?>

    <form action="index.php?accion=login" method="post">
        <label>Usuario:</label>
        <input type="text" name="username" required>
        <br><br>

        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>
        <br><br>

        <input type="submit" value="Entrar">
    </form>

    <p><a href="index.php?accion=registro">Registrarse como visitante</a></p>
</body>
</html>

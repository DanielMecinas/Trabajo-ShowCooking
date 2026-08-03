<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario usuario</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1><?php echo isset($usuario) && $usuario ? "Editar usuario" : "Crear usuario"; ?></h1>

    <?php if (isset($mensaje)) { echo "<p>$mensaje</p>"; } ?>

    <form method="post" action="<?php echo isset($usuario) && $usuario ? 'index.php?accion=admin_editar_usuario&id=' . $usuario['id_usuario'] : 'index.php?accion=admin_crear_usuario'; ?>">
        <?php if (isset($usuario) && $usuario) { ?>
            <input type="hidden" name="id_usuario" value="<?php echo $usuario["id_usuario"]; ?>">
        <?php } ?>

        <label>Usuario:</label>
        <input type="text" name="username" value="<?php echo $usuario["username"] ?? ""; ?>" required>
        <br><br>

        <label>Contraseña:</label>
        <input type="text" name="contrasena" value="<?php echo $usuario["contrasena"] ?? ""; ?>" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $usuario["email"] ?? ""; ?>" required>
        <br><br>

        <label>Rol:</label>
        <select name="id_rol" required>
            <?php foreach ($roles as $rol) { ?>
                <option value="<?php echo $rol["id_rol"]; ?>"
                    <?php if (isset($usuario) && $usuario && $usuario["id_rol"] == $rol["id_rol"]) { echo "selected"; } ?>>
                    <?php echo $rol["nombre_rol"]; ?>
                </option>
            <?php } ?>
        </select>
        <br><br>

        <input type="submit" value="Guardar">
    </form>

    <p><a href="index.php?accion=admin_usuarios">Volver</a></p>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Gestión de usuarios</h1>

    <?php if (isset($mensaje)) { echo "<p>$mensaje</p>"; } ?>

    <p><a href="index.php?accion=admin_crear_usuario">Crear usuario</a></p>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($usuarios as $usuario) { ?>
            <tr>
                <td><?php echo $usuario["id_usuario"]; ?></td>
                <td><?php echo $usuario["username"]; ?></td>
                <td><?php echo $usuario["email"]; ?></td>
                <td><?php echo $usuario["nombre_rol"]; ?></td>
                <td>
                    <a href="index.php?accion=admin_editar_usuario&id=<?php echo $usuario["id_usuario"]; ?>">Editar</a>
                    |
                    <a href="index.php?accion=admin_eliminar_usuario&id=<?php echo $usuario["id_usuario"]; ?>">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <p><a href="index.php?accion=menu">Volver al menú</a></p>
</body>
</html>

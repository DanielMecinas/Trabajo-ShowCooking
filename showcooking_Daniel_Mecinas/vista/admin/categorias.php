<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Gestión de categorías</h1>

    <?php if (isset($mensaje)) { echo "<p>$mensaje</p>"; } ?>

    <p><a href="index.php?accion=admin_crear_categoria">Crear categoría</a></p>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($categorias as $categoria) { ?>
            <tr>
                <td><?php echo $categoria["id_categoria"]; ?></td>
                <td><?php echo $categoria["nombre_categoria"]; ?></td>
                <td>
                    <a href="index.php?accion=admin_editar_categoria&id=<?php echo $categoria["id_categoria"]; ?>">Editar</a>
                    |
                    <a href="index.php?accion=admin_eliminar_categoria&id=<?php echo $categoria["id_categoria"]; ?>">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <p><a href="index.php?accion=menu">Volver al menú</a></p>
</body>
</html>

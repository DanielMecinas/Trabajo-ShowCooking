<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Favoritos</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Mis favoritos</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>ID categoría</th>
            <th>Acción</th>
        </tr>

        <?php foreach ($showcookings as $showcooking) { ?>
            <tr>
                <td><?php echo $showcooking["id_showcooking"]; ?></td>
                <td><?php echo $showcooking["titulo"]; ?></td>
                <td><?php echo $showcooking["id_categoria"]; ?></td>
                <td>
                    <a href="index.php?accion=showcooking_detalle&id=<?php echo $showcooking["id_showcooking"]; ?>">Ver</a>
                    |
                    <a href="index.php?accion=eliminar_favorito&id=<?php echo $showcooking["id_showcooking"]; ?>">Quitar</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <p><a href="index.php?accion=menu">Volver al menú</a></p>
</body>
</html>

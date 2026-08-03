<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Showcookings cocinero</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1>Gestión de showcookings</h1>

    <p><a href="index.php?accion=cocinero_crear_showcooking">Crear nuevo showcooking</a></p>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>ID categoría</th>
            <th>Chef</th>
            <th>Acción</th>
        </tr>

        <?php foreach ($showcookings as $showcooking) { ?>
            <tr>
                <td><?php echo $showcooking["id_showcooking"]; ?></td>
                <td><?php echo $showcooking["titulo"]; ?></td>
                <td><?php echo $showcooking["id_categoria"]; ?></td>
                <td><?php echo $showcooking["chefs"]; ?></td>
                <td>
                    <a href="index.php?accion=cocinero_editar_showcooking&id=<?php echo $showcooking["id_showcooking"]; ?>">Editar</a>
                    |
                    <a href="index.php?accion=showcooking_detalle&id=<?php echo $showcooking["id_showcooking"]; ?>">Ver</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <p><a href="index.php?accion=menu">Volver al menú</a></p>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario categoría</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1><?php echo isset($categoria) && $categoria ? "Editar categoría" : "Crear categoría"; ?></h1>

    <?php if (isset($mensaje)) { echo "<p>$mensaje</p>"; } ?>

    <form method="post" action="<?php echo isset($categoria) && $categoria ? 'index.php?accion=admin_editar_categoria&id=' . $categoria['id_categoria'] : 'index.php?accion=admin_crear_categoria'; ?>">
        <?php if (isset($categoria) && $categoria) { ?>
            <input type="hidden" name="id_categoria" value="<?php echo $categoria["id_categoria"]; ?>">
        <?php } ?>

        <label>Nombre categoría:</label>
        <input type="text" name="nombre_categoria" value="<?php echo $categoria["nombre_categoria"] ?? ""; ?>" required>
        <br><br>

        <input type="submit" value="Guardar">
    </form>

    <p><a href="index.php?accion=admin_categorias">Volver</a></p>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario showcooking</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <h1><?php echo isset($showcooking) && $showcooking ? "Editar showcooking" : "Crear showcooking"; ?></h1>

    <form method="post" action="<?php echo isset($showcooking) && $showcooking ? 'index.php?accion=cocinero_editar_showcooking&id=' . $showcooking['id_showcooking'] : 'index.php?accion=cocinero_crear_showcooking'; ?>">
        <?php if (isset($showcooking) && $showcooking) { ?>
            <input type="hidden" name="id_showcooking" value="<?php echo $showcooking["id_showcooking"]; ?>">
        <?php } ?>

        <label>Título:</label>
        <input type="text" name="titulo" value="<?php echo $showcooking["titulo"] ?? ""; ?>" required>
        <br><br>

        <label>Descripción:</label>
        <textarea name="descripcion" required><?php echo $showcooking["descripcion"] ?? ""; ?></textarea>
        <br><br>

        <label>URL YouTube:</label>
        <input type="text" name="url_youtube" value="<?php echo $showcooking["url_youtube"] ?? ""; ?>" required>
        <br><br>

        <label>Foto URL:</label>
        <input type="text" name="foto_url" value="<?php echo $showcooking["foto_url"] ?? ""; ?>">
        <br><br>

        <label>Chef/s:</label>
        <input type="text" name="chefs" value="<?php echo $showcooking["chefs"] ?? $_SESSION["username"]; ?>" required>
        <br><br>

        <label>Categoría:</label>
        <select name="id_categoria" required>
            <?php foreach ($categorias as $categoria) { ?>
                <option value="<?php echo $categoria["id_categoria"]; ?>"
                    <?php if (isset($showcooking) && $showcooking && $showcooking["id_categoria"] == $categoria["id_categoria"]) { echo "selected"; } ?>>
                    <?php echo $categoria["nombre_categoria"]; ?>
                </option>
            <?php } ?>
        </select>
        <br><br>

        <input type="submit" value="Guardar">
    </form>

    <p><a href="index.php?accion=cocinero_showcookings">Volver</a></p>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle showcooking</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <?php if (!$showcooking) { ?>
        <p>No se ha encontrado el showcooking.</p>
        <p><a href="index.php?accion=showcookings">Volver</a></p>
    <?php } else { ?>
        <h1><?php echo $showcooking["titulo"]; ?></h1>
        <p><?php echo $showcooking["descripcion"]; ?></p>
        <p>ID categoría: <?php echo $showcooking["id_categoria"]; ?></p>
        <p>Chef/s: <?php echo $showcooking["chefs"]; ?></p>

        <?php
        $url = $showcooking["url_youtube"];
        $embed = $url;

        if (strpos($url, "youtu.be/") !== false) {
            $partes = explode("youtu.be/", $url);
            $idVideo = $partes[1] ?? "";
            $embed = "https://www.youtube.com/embed/" . $idVideo;
        } elseif (strpos($url, "watch?v=") !== false) {
            $partes = explode("watch?v=", $url);
            $idVideo = $partes[1] ?? "";
            $embed = "https://www.youtube.com/embed/" . $idVideo;
        }
        ?>

        <iframe width="560" height="315" src="<?php echo $embed; ?>" allowfullscreen></iframe>

        <p>Media de valoraciones: <?php echo $media ? round($media, 2) : "Sin valorar"; ?></p>
        <p>Número de favoritos: <?php echo $favoritos; ?></p>

        <p><a href="index.php?accion=favorito&id=<?php echo $showcooking["id_showcooking"]; ?>">Añadir a favoritos</a></p>

        <h2>Valorar</h2>
        <form action="index.php?accion=valorar" method="post">
            <input type="hidden" name="id_showcooking" value="<?php echo $showcooking["id_showcooking"]; ?>">
            <select name="valoracion" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <input type="submit" value="Valorar">
        </form>

        <h2>Comentar</h2>
        <form action="index.php?accion=comentar" method="post">
            <input type="hidden" name="id_showcooking" value="<?php echo $showcooking["id_showcooking"]; ?>">
            <textarea name="comentario" required></textarea>
            <br>
            <input type="submit" value="Comentar">
        </form>

        <h2>Comentarios</h2>
        <?php foreach ($comentarios as $comentario) { ?>
            <p><strong>Usuario <?php echo $comentario["id_usuario"]; ?>:</strong> <?php echo $comentario["comentario"]; ?> (<?php echo $comentario["fecha"]; ?>)</p>
        <?php } ?>

        <h2>Valoraciones</h2>
        <?php foreach ($valoraciones as $valoracion) { ?>
            <p>Usuario <?php echo $valoracion["id_usuario"]; ?>: <?php echo $valoracion["valoracion"]; ?>/5</p>
        <?php } ?>

        <p><a href="index.php?accion=showcookings">Volver a vídeos</a></p>
        <p><a href="index.php?accion=menu">Volver al menú</a></p>
    <?php } ?>
</body>
</html>

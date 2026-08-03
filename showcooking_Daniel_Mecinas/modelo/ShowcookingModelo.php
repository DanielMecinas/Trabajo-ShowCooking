<?php
require_once __DIR__ . "/../config/Conexion.php";

class ShowcookingModelo extends Conexion {

    public function __construct() {
        parent::__construct();
    }

    public function listarShowcookings() {
        $sql = "SELECT * FROM Showcooking ORDER BY id_showcooking";

        $consulta = $this->conexion_db->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerShowcooking($id_showcooking) {
        $sql = "SELECT * FROM Showcooking 
                WHERE id_showcooking = :id_showcooking";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_showcooking" => $id_showcooking
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function crearShowcooking($titulo, $descripcion, $url_youtube, $foto_url, $chefs, $id_categoria) {
        $sql = "INSERT INTO Showcooking (titulo, descripcion, url_youtube, foto_url, chefs, id_categoria)
                VALUES (:titulo, :descripcion, :url_youtube, :foto_url, :chefs, :id_categoria)";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":titulo" => $titulo,
            ":descripcion" => $descripcion,
            ":url_youtube" => $url_youtube,
            ":foto_url" => $foto_url,
            ":chefs" => $chefs,
            ":id_categoria" => $id_categoria
        ]);

        return $consulta->rowCount() > 0;
    }

    public function actualizarShowcooking($id_showcooking, $titulo, $descripcion, $url_youtube, $foto_url, $chefs, $id_categoria) {
        $sql = "UPDATE Showcooking
                SET titulo = :titulo,
                    descripcion = :descripcion,
                    url_youtube = :url_youtube,
                    foto_url = :foto_url,
                    chefs = :chefs,
                    id_categoria = :id_categoria
                WHERE id_showcooking = :id_showcooking";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":titulo" => $titulo,
            ":descripcion" => $descripcion,
            ":url_youtube" => $url_youtube,
            ":foto_url" => $foto_url,
            ":chefs" => $chefs,
            ":id_categoria" => $id_categoria,
            ":id_showcooking" => $id_showcooking
        ]);

        return $consulta->rowCount() > 0;
    }

    public function valorar($id_usuario, $id_showcooking, $valoracion) {

        $sql = "SELECT * FROM Valora
                WHERE id_usuario = :id_usuario
                AND id_showcooking = :id_showcooking";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_usuario" => $id_usuario,
            ":id_showcooking" => $id_showcooking
        ]);

        $existe = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($existe) {
            $sql = "UPDATE Valora
                    SET valoracion = :valoracion
                    WHERE id_usuario = :id_usuario
                    AND id_showcooking = :id_showcooking";
        } else {
            $sql = "INSERT INTO Valora (id_usuario, id_showcooking, valoracion)
                    VALUES (:id_usuario, :id_showcooking, :valoracion)";
        }

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_usuario" => $id_usuario,
            ":id_showcooking" => $id_showcooking,
            ":valoracion" => $valoracion
        ]);

        return $consulta->rowCount() > 0;
    }

    public function comentar($id_usuario, $id_showcooking, $comentario) {
        $sql = "INSERT INTO Comenta (id_usuario, id_showcooking, comentario)
                VALUES (:id_usuario, :id_showcooking, :comentario)";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_usuario" => $id_usuario,
            ":id_showcooking" => $id_showcooking,
            ":comentario" => $comentario
        ]);

        return $consulta->rowCount() > 0;
    }

    public function agregarFavorito($id_usuario, $id_showcooking) {

        $sql = "SELECT * FROM Favoritos
                WHERE id_usuario = :id_usuario
                AND id_showcooking = :id_showcooking";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_usuario" => $id_usuario,
            ":id_showcooking" => $id_showcooking
        ]);

        $existe = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($existe) {
            return false;
        }

        $sql = "INSERT INTO Favoritos (id_usuario, id_showcooking)
                VALUES (:id_usuario, :id_showcooking)";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_usuario" => $id_usuario,
            ":id_showcooking" => $id_showcooking
        ]);

        return $consulta->rowCount() > 0;
    }

    public function eliminarFavorito($id_usuario, $id_showcooking) {
        $sql = "DELETE FROM Favoritos
                WHERE id_usuario = :id_usuario
                AND id_showcooking = :id_showcooking";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_usuario" => $id_usuario,
            ":id_showcooking" => $id_showcooking
        ]);

        return $consulta->rowCount() > 0;
    }

    public function listarFavoritos($id_usuario) {
        $sql = "SELECT * FROM Favoritos
                WHERE id_usuario = :id_usuario";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_usuario" => $id_usuario
        ]);

        $favoritos = $consulta->fetchAll(PDO::FETCH_ASSOC);

        $showcookings = [];

        foreach ($favoritos as $favorito) {
            $showcooking = $this->obtenerShowcooking($favorito["id_showcooking"]);

            if ($showcooking) {
                $showcookings[] = $showcooking;
            }
        }

        return $showcookings;
    }
    public function listarComentarios($id_showcooking) {
        $sql = "SELECT * FROM Comenta
                WHERE id_showcooking = :id_showcooking
                ORDER BY fecha DESC";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_showcooking" => $id_showcooking
        ]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    public function listarValoraciones($id_showcooking) {
        $sql = "SELECT * FROM Valora
                WHERE id_showcooking = :id_showcooking
                ORDER BY fecha DESC";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_showcooking" => $id_showcooking
        ]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    public function mediaValoraciones($id_showcooking) {
        $valoraciones = $this->listarValoraciones($id_showcooking);

        if (count($valoraciones) == 0) {
            return 0;
        }

        $total = 0;

        foreach ($valoraciones as $valoracion) {
            $total += $valoracion["valoracion"];
        }

        return $total / count($valoraciones);
    }
    public function numeroFavoritos($id_showcooking) {
        $sql = "SELECT * FROM Favoritos
                WHERE id_showcooking = :id_showcooking";

        $consulta = $this->conexion_db->prepare($sql);

        $consulta->execute([
            ":id_showcooking" => $id_showcooking
        ]);

        $favoritos = $consulta->fetchAll(PDO::FETCH_ASSOC);

        return count($favoritos);
    }
}
?>

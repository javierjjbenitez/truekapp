<?php

class Solicitud extends Modelo
{
    public function crear($datos)
    {
        $sql = "INSERT INTO solicitudes 
                (publicacion_id, usuario_solicitante_id, usuario_receptor_id, mensaje)
                VALUES 
                (:publicacion_id, :usuario_solicitante_id, :usuario_receptor_id, :mensaje)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":publicacion_id" => $datos["publicacion_id"],
            ":usuario_solicitante_id" => $datos["usuario_solicitante_id"],
            ":usuario_receptor_id" => $datos["usuario_receptor_id"],
            ":mensaje" => $datos["mensaje"]
        ]);
    }

    public function obtenerEnviadas($usuario_id)
    {
        $sql = "SELECT 
                    s.*,
                    p.titulo AS publicacion_titulo,
                    u.nombre AS receptor_nombre,
                    u.apellido AS receptor_apellido
                FROM solicitudes s
                INNER JOIN publicaciones p ON s.publicacion_id = p.id
                INNER JOIN usuarios u ON s.usuario_receptor_id = u.id
                WHERE s.usuario_solicitante_id = :usuario_id
                ORDER BY s.fecha_creacion DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":usuario_id" => $usuario_id]);

        return $stmt->fetchAll();
    }

    public function obtenerRecibidas($usuario_id)
    {
        $sql = "SELECT 
                    s.*,
                    p.titulo AS publicacion_titulo,
                    u.nombre AS solicitante_nombre,
                    u.apellido AS solicitante_apellido
                FROM solicitudes s
                INNER JOIN publicaciones p ON s.publicacion_id = p.id
                INNER JOIN usuarios u ON s.usuario_solicitante_id = u.id
                WHERE s.usuario_receptor_id = :usuario_id
                ORDER BY s.fecha_creacion DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":usuario_id" => $usuario_id]);

        return $stmt->fetchAll();
    }

    public function cambiarEstado($id, $estado)
    {
        $stmt = $this->db->prepare("UPDATE solicitudes SET estado = :estado WHERE id = :id");

        return $stmt->execute([
            ":id" => $id,
            ":estado" => $estado
        ]);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT 
                    s.*,
                    p.titulo AS publicacion_titulo,
                    p.descripcion AS publicacion_descripcion,
                    p.precio AS publicacion_precio,
                    p.imagen AS publicacion_imagen,
                    us.nombre AS solicitante_nombre,
                    us.apellido AS solicitante_apellido,
                    ur.nombre AS receptor_nombre,
                    ur.apellido AS receptor_apellido
                FROM solicitudes s
                INNER JOIN publicaciones p ON s.publicacion_id = p.id
                INNER JOIN usuarios us ON s.usuario_solicitante_id = us.id
                INNER JOIN usuarios ur ON s.usuario_receptor_id = ur.id
                WHERE s.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);

        return $stmt->fetch();
    }
}
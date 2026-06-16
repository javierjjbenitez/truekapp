<?php

class Mensaje extends Modelo
{
    public function crear($datos)
    {
        $sql = "INSERT INTO mensajes 
                (solicitud_id, emisor_id, receptor_id, mensaje, leido)
                VALUES 
                (:solicitud_id, :emisor_id, :receptor_id, :mensaje, 0)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":solicitud_id" => $datos["solicitud_id"],
            ":emisor_id" => $datos["emisor_id"],
            ":receptor_id" => $datos["receptor_id"],
            ":mensaje" => $datos["mensaje"]
        ]);
    }

    public function obtenerPorSolicitud($solicitud_id)
    {
        $sql = "SELECT 
                    m.*,
                    u.nombre AS emisor_nombre,
                    u.apellido AS emisor_apellido
                FROM mensajes m
                INNER JOIN usuarios u ON m.emisor_id = u.id
                WHERE m.solicitud_id = :solicitud_id
                ORDER BY m.fecha_creacion ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":solicitud_id" => $solicitud_id]);

        return $stmt->fetchAll();
    }

    public function marcarComoLeidos($solicitud_id, $usuario_id)
    {
        $sql = "UPDATE mensajes 
                SET leido = 1 
                WHERE solicitud_id = :solicitud_id 
                AND receptor_id = :usuario_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":solicitud_id" => $solicitud_id,
            ":usuario_id" => $usuario_id
        ]);
    }
}
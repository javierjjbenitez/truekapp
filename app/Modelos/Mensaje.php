<?php

class Mensaje extends Modelo
{
    public function crear($datos)
    {
        $sql = "INSERT INTO mensajes (solicitud_id, emisor_id, receptor_id, mensaje)
                VALUES (:solicitud_id, :emisor_id, :receptor_id, :mensaje)";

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
        $stmt = $this->db->prepare("SELECT * FROM mensajes WHERE solicitud_id = :solicitud_id ORDER BY fecha_creacion ASC");
        $stmt->execute([":solicitud_id" => $solicitud_id]);

        return $stmt->fetchAll();
    }
}
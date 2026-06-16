<?php

class Categoria extends Modelo
{
    public function obtenerTodas()
    {
        $stmt = $this->db->query("SELECT * FROM categorias ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function obtenerActivas()
    {
        $stmt = $this->db->query("SELECT * FROM categorias WHERE estado = 'activo' ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function crear($nombre)
    {
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre) VALUES (:nombre)");
        return $stmt->execute([":nombre" => $nombre]);
    }

    public function obtenerPorId($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id = :id");
        $stmt->execute([":id" => $id]);
        return $stmt->fetch();
    }

    public function cambiarEstado($id, $estado)
    {
        $stmt = $this->db->prepare("UPDATE categorias SET estado = :estado WHERE id = :id");

        return $stmt->execute([
            ":id" => $id,
            ":estado" => $estado
        ]);
    }
}
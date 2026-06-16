<?php

class Publicacion extends Modelo
{
    public function crear($datos)
    {
        $sql = "INSERT INTO publicaciones 
                (usuario_id, categoria_id, titulo, descripcion, tipo, modalidad, precio, intercambio_esperado, imagen)
                VALUES 
                (:usuario_id, :categoria_id, :titulo, :descripcion, :tipo, :modalidad, :precio, :intercambio_esperado, :imagen)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":usuario_id"           => $datos["usuario_id"],
            ":categoria_id"         => $datos["categoria_id"],
            ":titulo"               => $datos["titulo"],
            ":descripcion"          => $datos["descripcion"],
            ":tipo"                 => $datos["tipo"],
            ":modalidad"            => $datos["modalidad"],
            ":precio"               => $datos["precio"] ?: null,
            ":intercambio_esperado" => $datos["intercambio_esperado"] ?? null,
            ":imagen"               => $datos["imagen"] ?? null
        ]);
    }

    public function obtenerTodas()
    {
        $sql = "SELECT 
                    p.*,
                    u.nombre AS usuario_nombre,
                    u.apellido AS usuario_apellido,
                    c.nombre AS categoria_nombre
                FROM publicaciones p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.estado = 'activa'
                ORDER BY p.fecha_creacion DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Trae TODAS sin filtrar por estado — solo para el panel admin
    public function obtenerTodasAdmin()
    {
        $sql = "SELECT 
                    p.*,
                    u.nombre AS usuario_nombre,
                    u.apellido AS usuario_apellido,
                    c.nombre AS categoria_nombre
                FROM publicaciones p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                ORDER BY p.fecha_creacion DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerPorUsuario($usuario_id)
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM publicaciones p
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.usuario_id = :usuario_id
                ORDER BY p.fecha_creacion DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":usuario_id" => $usuario_id]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT 
                    p.*,
                    u.nombre AS usuario_nombre,
                    u.apellido AS usuario_apellido,
                    c.nombre AS categoria_nombre
                FROM publicaciones p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch();
    }

    public function filtrar($datos)
    {
        $sql = "SELECT 
                    p.*,
                    u.nombre AS usuario_nombre,
                    u.apellido AS usuario_apellido,
                    c.nombre AS categoria_nombre
                FROM publicaciones p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.estado = 'activa'";

        $params = [];

        if (!empty($datos["categoria_id"])) {
            $sql .= " AND p.categoria_id = :categoria_id";
            $params[":categoria_id"] = $datos["categoria_id"];
        }

        if (!empty($datos["tipo"])) {
            $sql .= " AND p.tipo = :tipo";
            $params[":tipo"] = $datos["tipo"];
        }

        if (!empty($datos["modalidad"])) {
            $sql .= " AND p.modalidad = :modalidad";
            $params[":modalidad"] = $datos["modalidad"];
        }

        if (!empty($datos["buscar"])) {
            $sql .= " AND (p.titulo LIKE :buscar OR p.descripcion LIKE :buscar)";
            $params[":buscar"] = "%" . $datos["buscar"] . "%";
        }

        $sql .= " ORDER BY p.fecha_creacion DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function actualizar($id, $datos)
    {
        $sql = "UPDATE publicaciones SET
                    categoria_id         = :categoria_id,
                    titulo               = :titulo,
                    descripcion          = :descripcion,
                    tipo                 = :tipo,
                    modalidad            = :modalidad,
                    precio               = :precio,
                    intercambio_esperado = :intercambio_esperado
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id"                   => $id,
            ":categoria_id"         => $datos["categoria_id"],
            ":titulo"               => $datos["titulo"],
            ":descripcion"          => $datos["descripcion"],
            ":tipo"                 => $datos["tipo"],
            ":modalidad"            => $datos["modalidad"],
            ":precio"               => $datos["precio"] ?: null,
            ":intercambio_esperado" => $datos["intercambio_esperado"] ?? null
        ]);
    }

    public function cambiarEstado($id, $estado)
    {
        $sql = "UPDATE publicaciones SET estado = :estado WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id"     => $id,
            ":estado" => $estado
        ]);
    }
}
<?php

class Usuario extends Modelo
{
    public function registrar($datos)
    {
        $sql = "INSERT INTO usuarios (nombre, apellido, correo, contrasena, telefono, rol_id)
                VALUES (:nombre, :apellido, :correo, :contrasena, :telefono, 2)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":nombre"     => $datos["nombre"],
            ":apellido"   => $datos["apellido"] ?? null,
            ":correo"     => $datos["correo"],
            ":contrasena" => password_hash($datos["contrasena"], PASSWORD_DEFAULT),
            ":telefono"   => $datos["telefono"] ?? null
        ]);
    }

    public function registrarDesdeAdmin($datos)
    {
        $sql = "INSERT INTO usuarios (nombre, apellido, correo, contrasena, telefono, rol_id)
                VALUES (:nombre, :apellido, :correo, :contrasena, :telefono, :rol_id)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":nombre"     => $datos["nombre"],
            ":apellido"   => $datos["apellido"] ?? null,
            ":correo"     => $datos["correo"],
            ":contrasena" => password_hash($datos["contrasena"], PASSWORD_DEFAULT),
            ":telefono"   => $datos["telefono"] ?? null,
            ":rol_id"     => $datos["rol_id"]
        ]);
    }

    public function obtenerPorCorreo($correo)
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = :correo LIMIT 1");
        $stmt->execute([":correo" => $correo]);

        return $stmt->fetch();
    }

    public function obtenerPorId($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = :id LIMIT 1");
        $stmt->execute([":id" => $id]);

        return $stmt->fetch();
    }

    public function obtenerTodos()
    {
        $stmt = $this->db->query("SELECT * FROM usuarios ORDER BY fecha_creacion DESC");
        return $stmt->fetchAll();
    }

    public function actualizarPerfil($id, $datos)
    {
        $sql = "UPDATE usuarios 
                SET nombre      = :nombre,
                    apellido    = :apellido,
                    telefono    = :telefono,
                    descripcion = :descripcion,
                    ubicacion   = :ubicacion
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id"          => $id,
            ":nombre"      => $datos["nombre"],
            ":apellido"    => $datos["apellido"],
            ":telefono"    => $datos["telefono"],
            ":descripcion" => $datos["descripcion"],
            ":ubicacion"   => $datos["ubicacion"]
        ]);
    }

    public function cambiarEstado($id, $estado)
    {
        $sql = "UPDATE usuarios SET estado = :estado WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id"     => $id,
            ":estado" => $estado
        ]);
    }

    public function actualizarContrasena($id, $contrasenaPlana)
    {
        $sql = "UPDATE usuarios SET contrasena = :contrasena WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id"         => $id,
            ":contrasena" => password_hash($contrasenaPlana, PASSWORD_DEFAULT)
        ]);
    }

    public function cambiarRol($id, $rol_id)
    {
        $sql = "UPDATE usuarios SET rol_id = :rol_id WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id"     => $id,
            ":rol_id" => $rol_id
        ]);
    }
}
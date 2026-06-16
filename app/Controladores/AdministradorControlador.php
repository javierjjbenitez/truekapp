<?php

class AdministradorControlador extends Controlador
{
    private $usuarioModelo;
    private $publicacionModelo;
    private $categoriaModelo;

    public function __construct()
    {
        Sesion::iniciar();
        $this->usuarioModelo = $this->modelo("Usuario");
        $this->publicacionModelo = $this->modelo("Publicacion");
        $this->categoriaModelo = $this->modelo("Categoria");
    }

    public function panel()
    {
        $this->verificarAdmin();

        $usuarios = $this->usuarioModelo->obtenerTodos();
        $publicaciones = $this->publicacionModelo->obtenerTodasAdmin();
        $categorias = $this->categoriaModelo->obtenerTodas();

        $this->vista("administrador/panel", [
            "usuarios"      => $usuarios,
            "publicaciones" => $publicaciones,
            "categorias"    => $categorias
        ]);
    }

    public function cambiarEstadoUsuario($id, $estado)
    {
        $this->verificarAdmin();

        if (!in_array($estado, ["activo", "inactivo"])) {
            die("Estado no válido.");
        }

        $this->usuarioModelo->cambiarEstado($id, $estado);

        header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios");
        exit;
    }

    public function cambiarRolUsuario($id, $rol_id)
    {
        $this->verificarAdmin();

        if (!in_array($rol_id, ["1", "2"])) {
            die("Rol no válido.");
        }

        $this->usuarioModelo->cambiarRol($id, $rol_id);

        header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios");
        exit;
    }

    public function crearUsuario()
    {
        $this->verificarAdmin();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: " . URL_BASE . "administrador/panel");
            exit;
        }

        $nombre     = trim($_POST["nombre"]     ?? "");
        $apellido   = trim($_POST["apellido"]   ?? "");
        $correo     = trim($_POST["correo"]     ?? "");
        $contrasena = trim($_POST["contrasena"] ?? "");
        $telefono   = trim($_POST["telefono"]   ?? "") ?: null;
        $rol_id     = $_POST["rol_id"] ?? "2";

        if (empty($nombre) || empty($correo) || empty($contrasena)) {
            header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios&error=campos_requeridos");
            exit;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios&error=correo_invalido");
            exit;
        }

        if (strlen($contrasena) < 8) {
            header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios&error=contrasena_corta");
            exit;
        }

        if (!in_array($rol_id, ["1", "2"])) {
            header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios&error=rol_invalido");
            exit;
        }

        if ($this->usuarioModelo->obtenerPorCorreo($correo)) {
            header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios&error=correo_duplicado");
            exit;
        }

        $this->usuarioModelo->registrarDesdeAdmin([
            "nombre"     => $nombre,
            "apellido"   => $apellido,
            "correo"     => $correo,
            "contrasena" => $contrasena,
            "telefono"   => $telefono,
            "rol_id"     => $rol_id
        ]);

        header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios&exito=usuario_creado");
        exit;
    }

    public function resetearContrasena($id)
    {
        $this->verificarAdmin();

        $usuario = $this->usuarioModelo->obtenerPorId($id);

        if (!$usuario) {
            die("Usuario no encontrado.");
        }

        // Generar contraseña aleatoria segura: 4 bloques de 3 caracteres alfanuméricos
        $caracteres  = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $nueva = '';
        for ($i = 0; $i < 4; $i++) {
            for ($j = 0; $j < 3; $j++) {
                $nueva .= $caracteres[random_int(0, strlen($caracteres) - 1)];
            }
            if ($i < 3) $nueva .= '-';
        }
        // Formato: xxxx-xxxx-xxxx-xxxx — fácil de leer y comunicar

        $this->usuarioModelo->actualizarContrasena($id, $nueva);

        header("Location: " . URL_BASE . "administrador/panel?seccion=usuarios&nueva_contrasena=" . urlencode($nueva));
        exit;
    }

    public function cambiarEstadoPublicacion($id, $estado)
    {
        $this->verificarAdmin();

        if (!in_array($estado, ["activa", "inactiva"])) {
            die("Estado no válido.");
        }

        $this->publicacionModelo->cambiarEstado($id, $estado);

        header("Location: " . URL_BASE . "administrador/panel?seccion=publicaciones");
        exit;
    }
}
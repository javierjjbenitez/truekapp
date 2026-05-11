<?php

class PublicacionControlador extends Controlador
{
    private $publicacionModelo;
    private $categoriaModelo;
    private $solicitudModelo;

    public function __construct()
    {
        Sesion::iniciar();
        $this->publicacionModelo = $this->modelo("Publicacion");
        $this->categoriaModelo = $this->modelo("Categoria");
        $this->solicitudModelo = $this->modelo("Solicitud");
    }

    public function inicio()
    {
        $this->verificarSesion();

        $categorias = $this->categoriaModelo->obtenerTodas();

        if (!empty($_GET)) {
            $publicaciones = $this->publicacionModelo->filtrar($_GET);
        } else {
            $publicaciones = $this->publicacionModelo->obtenerTodas();
        }

        $this->vista("marketplace/muro", [
            "publicaciones" => $publicaciones,
            "categorias" => $categorias
        ]);
    }

    public function crear()
    {
        $this->verificarSesion();

        $categorias = $this->categoriaModelo->obtenerTodas();

        $this->vista("publicaciones/crear", [
            "categorias" => $categorias
        ]);
    }

public function guardar()
{
    $this->verificarSesion();

    $usuario = Sesion::get("usuario");

    $nombreImagen = null;

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
        $carpeta = "../public/subidas/";

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $extension = pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION);
        $nombreImagen = uniqid("publicacion_") . "." . $extension;

        $rutaDestino = $carpeta . $nombreImagen;

        move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino);
    }

    $datos = [
        "usuario_id" => $usuario["id"],
        "categoria_id" => $_POST["categoria_id"],
        "titulo" => $_POST["titulo"],
        "descripcion" => $_POST["descripcion"],
        "tipo" => $_POST["tipo"],
        "modalidad" => $_POST["modalidad"],
        "precio" => $_POST["precio"] ?? null,
        "intercambio_esperado" => $_POST["intercambio_esperado"] ?? null,
        "imagen" => $nombreImagen
    ];

    $this->publicacionModelo->crear($datos);

    header("Location: " . URL_BASE);
    exit;
}

    public function detalle($id)
    {
        $this->verificarSesion();

        $publicacion = $this->publicacionModelo->obtenerPorId($id);

        $this->vista("publicaciones/detalle", [
            "publicacion" => $publicacion
        ]);
    }

    public function solicitar($id)
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");
        $publicacion = $this->publicacionModelo->obtenerPorId($id);

        if (!$publicacion) {
            die("Publicación no encontrada.");
        }

        if ($publicacion["usuario_id"] == $usuario["id"]) {
            die("No podés solicitar tu propia publicación.");
        }

        $this->vista("publicaciones/solicitar", [
            "publicacion" => $publicacion
        ]);
    }

    public function guardarSolicitud()
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        $this->solicitudModelo->crear([
            "publicacion_id" => $_POST["publicacion_id"],
            "usuario_solicitante_id" => $usuario["id"],
            "usuario_receptor_id" => $_POST["usuario_receptor_id"],
            "mensaje" => $_POST["mensaje"]
        ]);

        header("Location: " . URL_BASE);
        exit;
    }
}
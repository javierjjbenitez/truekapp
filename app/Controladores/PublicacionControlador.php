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

            $nombreImagen = uniqid("publicacion_") . ".jpg";
            $rutaDestino = $carpeta . $nombreImagen;

            $imagenProcesada = $this->redimensionarImagen(
                $_FILES["imagen"]["tmp_name"],
                $rutaDestino,
                1080
            );

            if (!$imagenProcesada) {
                $nombreImagen = null;
            }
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

    private function redimensionarImagen($origen, $destino, $anchoMaximo = 1080)
    {
        $info = getimagesize($origen);

        if (!$info) {
            return false;
        }

        $anchoOriginal = $info[0];
        $altoOriginal = $info[1];
        $tipo = $info[2];

        $proporcion = $altoOriginal / $anchoOriginal;
        $nuevoAncho = $anchoMaximo;
        $nuevoAlto = intval($nuevoAncho * $proporcion);

        $imagenNueva = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

        if ($tipo == IMAGETYPE_JPEG) {
            $imagenOriginal = imagecreatefromjpeg($origen);
            imagecopyresampled(
                $imagenNueva,
                $imagenOriginal,
                0,
                0,
                0,
                0,
                $nuevoAncho,
                $nuevoAlto,
                $anchoOriginal,
                $altoOriginal
            );
            imagejpeg($imagenNueva, $destino, 85);
        } elseif ($tipo == IMAGETYPE_PNG) {
            $imagenOriginal = imagecreatefrompng($origen);
            imagecopyresampled(
                $imagenNueva,
                $imagenOriginal,
                0,
                0,
                0,
                0,
                $nuevoAncho,
                $nuevoAlto,
                $anchoOriginal,
                $altoOriginal
            );
            imagejpeg($imagenNueva, $destino, 85);
        } else {
            return false;
        }

        imagedestroy($imagenNueva);
        imagedestroy($imagenOriginal);

        return true;
    }

    public function editar($id)
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        $publicacion = $this->publicacionModelo->obtenerPorId($id);

        if (!$publicacion) {
            die("Publicación no encontrada.");
        }

        if ($publicacion["usuario_id"] != $usuario["id"]) {
            die("No tenés permiso para editar esta publicación.");
        }

        $categorias = $this->categoriaModelo->obtenerTodas();

        $this->vista("publicaciones/editar", [
            "publicacion" => $publicacion,
            "categorias" => $categorias
        ]);
    }

    public function actualizar($id)
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        $publicacion = $this->publicacionModelo->obtenerPorId($id);

        if (!$publicacion) {
            die("Publicación no encontrada.");
        }

        if ($publicacion["usuario_id"] != $usuario["id"]) {
            die("No tenés permiso para actualizar esta publicación.");
        }

        $datos = [
            "categoria_id" => $_POST["categoria_id"],
            "titulo" => $_POST["titulo"],
            "descripcion" => $_POST["descripcion"],
            "tipo" => $_POST["tipo"],
            "modalidad" => $_POST["modalidad"],
            "precio" => $_POST["precio"] ?? null,
            "intercambio_esperado" => $_POST["intercambio_esperado"] ?? null
        ];

        $this->publicacionModelo->actualizar($id, $datos);

        header("Location: " . URL_BASE . "usuario/perfil");
        exit;
    }

    public function cambiarEstado($id, $estado)
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        if (!in_array($estado, ["activa", "pausada", "cerrada", "eliminada"])) {
            die("Estado no válido.");
        }

        $publicacion = $this->publicacionModelo->obtenerPorId($id);

        if (!$publicacion) {
            die("Publicación no encontrada.");
        }

        if ($publicacion["usuario_id"] != $usuario["id"]) {
            die("No tenés permiso para cambiar el estado de esta publicación.");
        }

        $this->publicacionModelo->cambiarEstado($id, $estado);

        header("Location: " . URL_BASE . "usuario/perfil");
        exit;
    }



}
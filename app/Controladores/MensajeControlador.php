<?php

class MensajeControlador extends Controlador
{
    private $mensajeModelo;
    private $solicitudModelo;

    public function __construct()
    {
        Sesion::iniciar();
        $this->mensajeModelo = $this->modelo("Mensaje");
        $this->solicitudModelo = $this->modelo("Solicitud");
    }

    public function conversacion($solicitud_id)
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        $solicitud = $this->solicitudModelo->obtenerPorId($solicitud_id);

        if (!$solicitud) {
            die("Solicitud no encontrada.");
        }

        if (
            $solicitud["usuario_solicitante_id"] != $usuario["id"] &&
            $solicitud["usuario_receptor_id"] != $usuario["id"]
        ) {
            die("No tenés permiso para ver esta conversación.");
        }

        $this->mensajeModelo->marcarComoLeidos($solicitud_id, $usuario["id"]);

        $mensajes = $this->mensajeModelo->obtenerPorSolicitud($solicitud_id);

        $this->vista("mensajes/conversacion", [
            "solicitud" => $solicitud,
            "mensajes" => $mensajes,
            "usuario" => $usuario
        ]);
    }

    public function enviar()
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        $solicitud_id = $_POST["solicitud_id"];
        $mensaje = trim($_POST["mensaje"]);

        if ($mensaje == "") {
            header("Location: " . URL_BASE . "mensaje/conversacion/" . $solicitud_id);
            exit;
        }

        $solicitud = $this->solicitudModelo->obtenerPorId($solicitud_id);

        if (!$solicitud) {
            die("Solicitud no encontrada.");
        }

        if ($solicitud["usuario_solicitante_id"] == $usuario["id"]) {
            $receptor_id = $solicitud["usuario_receptor_id"];
        } else {
            $receptor_id = $solicitud["usuario_solicitante_id"];
        }

        $this->mensajeModelo->crear([
            "solicitud_id" => $solicitud_id,
            "emisor_id" => $usuario["id"],
            "receptor_id" => $receptor_id,
            "mensaje" => $mensaje
        ]);

        header("Location: " . URL_BASE . "mensaje/conversacion/" . $solicitud_id);
        exit;
    }


}
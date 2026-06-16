<?php

class SolicitudControlador extends Controlador
{
    private $solicitudModelo;

    public function __construct()
    {
        Sesion::iniciar();
        $this->solicitudModelo = $this->modelo("Solicitud");
    }

    public function misSolicitudes()
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        $enviadas = $this->solicitudModelo->obtenerEnviadas($usuario["id"]);
        $recibidas = $this->solicitudModelo->obtenerRecibidas($usuario["id"]);

        $this->vista("solicitudes/mis_solicitudes", [
            "enviadas" => $enviadas,
            "recibidas" => $recibidas
        ]);
    }

    public function cambiarEstado($id, $estado)
    {
        $this->verificarSesion();

        if ($estado !== "aceptada" && $estado !== "rechazada") {
            die("Estado no válido.");
        }

        $this->solicitudModelo->cambiarEstado($id, $estado);

        header("Location: " . URL_BASE . "solicitud/misSolicitudes");
        exit;
    }
}
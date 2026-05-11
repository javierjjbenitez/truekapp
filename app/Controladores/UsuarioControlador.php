<?php

class UsuarioControlador extends Controlador
{
    private $usuarioModelo;
    private $publicacionModelo;
    private $solicitudModelo;

    public function __construct()
    {
        Sesion::iniciar();
        $this->usuarioModelo = $this->modelo("Usuario");
        $this->publicacionModelo = $this->modelo("Publicacion");
        $this->solicitudModelo = $this->modelo("Solicitud");
    }

    public function perfil()
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");
        $publicaciones = $this->publicacionModelo->obtenerPorUsuario($usuario["id"]);
        $solicitudes = $this->solicitudModelo->obtenerRecibidas($usuario["id"]);

        $this->vista("usuarios/perfil", [
            "usuario" => $usuario,
            "publicaciones" => $publicaciones,
            "solicitudes" => $solicitudes
        ]);
    }

    public function editar()
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        $this->vista("usuarios/editar", [
            "usuario" => $usuario
        ]);
    }

    public function actualizar()
    {
        $this->verificarSesion();

        $usuario = Sesion::get("usuario");

        $this->usuarioModelo->actualizarPerfil($usuario["id"], $_POST);

        $usuarioActualizado = $this->usuarioModelo->obtenerPorId($usuario["id"]);
        Sesion::set("usuario", $usuarioActualizado);

        header("Location: " . URL_BASE . "usuario/perfil");
        exit;
    }
}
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
        $publicaciones = $this->publicacionModelo->obtenerTodas();
        $categorias = $this->categoriaModelo->obtenerTodas();

        $this->vista("administrador/panel", [
            "usuarios" => $usuarios,
            "publicaciones" => $publicaciones,
            "categorias" => $categorias
        ]);
    }
}
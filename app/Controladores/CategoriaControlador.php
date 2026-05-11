<?php

class CategoriaControlador extends Controlador
{
    private $categoriaModelo;

    public function __construct()
    {
        Sesion::iniciar();
        $this->categoriaModelo = $this->modelo("Categoria");
    }

    public function guardar()
    {
        $this->verificarAdmin();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->categoriaModelo->crear($_POST["nombre"]);
        }

        header("Location: " . URL_BASE . "administrador/panel");
        exit;
    }
}
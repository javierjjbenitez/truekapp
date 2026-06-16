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

    public function cambiarEstado($id, $estado)
    {
        $this->verificarAdmin();

        if (!in_array($estado, ["activo", "inactivo"])) {
            die("Estado no válido.");
        }

        $this->categoriaModelo->cambiarEstado($id, $estado);

        header("Location: " . URL_BASE . "administrador/panel");
        exit;
    }


}
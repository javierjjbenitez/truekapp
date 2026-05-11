<?php

class Controlador
{
    public function vista($ruta, $datos = [])
    {
        extract($datos);

        $archivoVista = "../app/Vistas/" . $ruta . ".php";

        if (file_exists($archivoVista)) {
            require_once $archivoVista;
        } else {
            die("La vista no existe: " . $ruta);
        }
    }

    public function modelo($modelo)
    {
        $archivoModelo = "../app/Modelos/" . $modelo . ".php";

        if (file_exists($archivoModelo)) {
            require_once $archivoModelo;
            return new $modelo();
        }

        die("El modelo no existe: " . $modelo);
    }

    protected function verificarSesion()
    {
        Sesion::iniciar();

        if (!Sesion::get("usuario")) {
            header("Location: " . URL_BASE . "autenticacion/login");
            exit;
        }
    }

    protected function verificarAdmin()
    {
        Sesion::iniciar();

        $usuario = Sesion::get("usuario");

        if (!$usuario || $usuario["rol_id"] != 1) {
            header("Location: " . URL_BASE);
            exit;
        }
    }
}
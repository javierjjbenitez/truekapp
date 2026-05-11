<?php

class Enrutador
{
    protected $controlador = "PublicacionControlador";
    protected $metodo = "inicio";
    protected $parametros = [];

    public function __construct()
    {
        $url = $this->obtenerUrl();

        if (isset($url[0])) {
            $controladorArchivo = "../app/Controladores/" . ucfirst($url[0]) . "Controlador.php";

            if (file_exists($controladorArchivo)) {
                $this->controlador = ucfirst($url[0]) . "Controlador";
                unset($url[0]);
            }
        }

        require_once "../app/Controladores/" . $this->controlador . ".php";
        $this->controlador = new $this->controlador;

        if (isset($url[1])) {
            if (method_exists($this->controlador, $url[1])) {
                $this->metodo = $url[1];
                unset($url[1]);
            }
        }

        $this->parametros = $url ? array_values($url) : [];

        call_user_func_array([$this->controlador, $this->metodo], $this->parametros);
    }

    public function obtenerUrl()
    {
        if (isset($_GET["url"])) {
            $url = rtrim($_GET["url"], "/");
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode("/", $url);
        }

        return [];
    }
}
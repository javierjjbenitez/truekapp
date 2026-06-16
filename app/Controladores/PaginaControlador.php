<?php

class PaginaControlador extends Controlador
{
    public function acerca()
    {
        require_once "../app/Vistas/paginas/acerca.php";
    }

    public function contacto()
    {
        require_once "../app/Vistas/paginas/contacto.php";
    }
}
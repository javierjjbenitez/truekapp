<?php

class Sesion
{
    public static function iniciar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($clave, $valor)
    {
        $_SESSION[$clave] = $valor;
    }

    public static function get($clave)
    {
        return $_SESSION[$clave] ?? null;
    }

    public static function existe($clave)
    {
        return isset($_SESSION[$clave]);
    }

    public static function eliminar($clave)
    {
        unset($_SESSION[$clave]);
    }

    public static function destruir()
    {
        session_start();
        session_unset();
        session_destroy();
    }
}
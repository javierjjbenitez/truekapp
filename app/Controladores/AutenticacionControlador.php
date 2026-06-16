<?php

class AutenticacionControlador extends Controlador
{
    private $usuarioModelo;

    public function __construct()
    {
        Sesion::iniciar();
        $this->usuarioModelo = $this->modelo("Usuario");
    }

    public function login()
    {
        $this->vista("autenticacion/login");
    }

    public function registro()
    {
        $this->vista("autenticacion/registro");
    }

    public function guardar()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $correoExistente = $this->usuarioModelo->obtenerPorCorreo($_POST["correo"]);

            if ($correoExistente) {
                die("Este correo ya está registrado.");
            }

            $this->usuarioModelo->registrar($_POST);

            header("Location: " . URL_BASE . "autenticacion/login");
            exit;
        }
    }

    public function autenticar()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $usuario = $this->usuarioModelo->obtenerPorCorreo($_POST["correo"]);

            if ($usuario && password_verify($_POST["contrasena"], $usuario["contrasena"])) {
                Sesion::set("usuario", $usuario);
                header("Location: " . URL_BASE);
                exit;
            }

            header("Location: " . URL_BASE . "autenticacion/login?error=credenciales");
            exit;
        }
    }

    public function logout()
    {
        Sesion::destruir();
        header("Location: " . URL_BASE . "autenticacion/login");
        exit;
    }
}
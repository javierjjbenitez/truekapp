<?php
Sesion::iniciar();
$usuarioSesion = Sesion::get("usuario");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TRUKAPP</title>
    <link rel="stylesheet" href="<?= URL_BASE ?>recursos/css/estilos.css">
</head>
<body>

<header class="navbar">
    <a href="<?= URL_BASE ?>" class="logo">TRUEKAPP</a>

    <nav>
        <?php if ($usuarioSesion): ?>
            <a href="<?= URL_BASE ?>">Muro</a>
            <a href="<?= URL_BASE ?>publicacion/crear">Publicar</a>
            <a href="<?= URL_BASE ?>usuario/perfil">Mi perfil</a>

            <?php if ($usuarioSesion["rol_id"] == 1): ?>
                <a href="<?= URL_BASE ?>administrador/panel">Admin</a>
            <?php endif; ?>

            <a href="<?= URL_BASE ?>autenticacion/logout">Cerrar sesión</a>
        <?php else: ?>
            <a href="<?= URL_BASE ?>autenticacion/login">Login</a>
            <a href="<?= URL_BASE ?>autenticacion/registro">Registro</a>
        <?php endif; ?>
    </nav>
</header>

<main class="contenedor">
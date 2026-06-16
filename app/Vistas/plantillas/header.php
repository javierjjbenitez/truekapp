<?php
Sesion::iniciar();
$usuarioSesion = Sesion::get("usuario");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TRUEKAPP | Plataforma de intercambio de servicios</title>
    <link rel="stylesheet" href="<?= URL_BASE ?>recursos/css/estilos.css">
</head>
<body>

<header class="navbar">
    <a href="<?= URL_BASE ?>" class="logo">
        <img src="<?= URL_BASE ?>recursos/img/logo-truekapp.png" alt="Logo TRUEKAPP">
    </a>

    <nav>
        <?php if ($usuarioSesion): ?>
            <a href="<?= URL_BASE ?>">Muro</a>
            <a href="<?= URL_BASE ?>publicacion/crear">Publicar</a>
            <a href="<?= URL_BASE ?>pagina/acerca">Acerca de</a>
            <a href="<?= URL_BASE ?>pagina/contacto">Contáctenos</a>
            <a href="https://mundoinformaticoua.blogspot.com/" target="_blank" class="blog-link">
                TRUEKAPP Noticias ↗
            </a>
            <a href="<?= URL_BASE ?>solicitud/misSolicitudes">Solicitudes</a>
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
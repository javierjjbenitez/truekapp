<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="login-layout">
    <div class="login-brand">
        <span class="etiqueta">Sumate a TRUEKAPP</span>

        <h1>Creá tu cuenta y empezá a intercambiar servicios.</h1>

        <p>
            Registrate para publicar servicios, encontrar oportunidades,
            contactar usuarios y formar parte de una comunidad basada en el intercambio.
        </p>

        <img src="<?= URL_BASE ?>recursos/img/logo-truekapp.png" alt="Logo TRUEKAPP">
    </div>

    <div class="card login-card">
        <h2>Crear cuenta</h2>
        <p class="texto-ayuda">Completá tus datos para registrarte en la plataforma.</p>

        <form method="POST" action="<?= URL_BASE ?>autenticacion/guardar">
            <div class="campo-doble">
                <div>
                    <label>Nombre</label>
                    <input type="text" name="nombre" placeholder="Tu nombre" required>
                </div>

                <div>
                    <label>Apellido</label>
                    <input type="text" name="apellido" placeholder="Tu apellido">
                </div>
            </div>

            <label>Correo electrónico</label>
            <input type="email" name="correo" placeholder="ejemplo@correo.com" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" placeholder="Ej: 0991 123 456">

            <label>Contraseña</label>
            <input type="password" name="contrasena" placeholder="Creá una contraseña segura" required>

            <button type="submit">Crear cuenta</button>
        </form>

        <p class="login-registro">
            ¿Ya tenés cuenta?
            <a href="<?= URL_BASE ?>autenticacion/login">Iniciar sesión</a>
        </p>
    </div>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
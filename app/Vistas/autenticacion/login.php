<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<div class="card formulario">
    <h2>Iniciar sesión</h2>

    <form method="POST" action="<?= URL_BASE ?>autenticacion/autenticar">
        <label>Correo</label>
        <input type="email" name="correo" required>

        <label>Contraseña</label>
        <input type="password" name="contrasena" required>

        <button type="submit">Ingresar</button>
    </form>

    <p>¿No tenés cuenta? <a href="<?= URL_BASE ?>autenticacion/registro">Registrate</a></p>
</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
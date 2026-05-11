<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<div class="card formulario">
    <h2>Crear cuenta</h2>

    <form method="POST" action="<?= URL_BASE ?>autenticacion/guardar">
        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Apellido</label>
        <input type="text" name="apellido">

        <label>Correo</label>
        <input type="email" name="correo" required>

        <label>Teléfono</label>
        <input type="text" name="telefono">

        <label>Contraseña</label>
        <input type="password" name="contrasena" required>

        <button type="submit">Registrarme</button>
    </form>

    <p>¿Ya tenés cuenta? <a href="<?= URL_BASE ?>autenticacion/login">Ingresar</a></p>
</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
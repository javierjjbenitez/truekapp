<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<div class="card formulario">
    <h2>Enviar solicitud</h2>

    <p>Estás solicitando: <strong><?= htmlspecialchars($publicacion["titulo"]) ?></strong></p>

    <form method="POST" action="<?= URL_BASE ?>publicacion/guardarSolicitud">
        <input type="hidden" name="publicacion_id" value="<?= $publicacion["id"] ?>">
        <input type="hidden" name="usuario_receptor_id" value="<?= $publicacion["usuario_id"] ?>">

        <label>Mensaje</label>
        <textarea name="mensaje" required placeholder="Hola, me interesa tu publicación..."></textarea>

        <button type="submit">Enviar solicitud</button>
    </form>
</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
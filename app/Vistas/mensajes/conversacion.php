<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="chat-hero">
    <div>
        <span class="etiqueta">Conversación</span>
        <h1><?= htmlspecialchars($solicitud["publicacion_titulo"]) ?></h1>
        <p>
            Conversación entre 
            <strong><?= htmlspecialchars($solicitud["solicitante_nombre"] . " " . $solicitud["solicitante_apellido"]) ?></strong>
            y
            <strong><?= htmlspecialchars($solicitud["receptor_nombre"] . " " . $solicitud["receptor_apellido"]) ?></strong>.
        </p>
    </div>

    <div class="chat-resumen">
        <h3>Estado de solicitud</h3>
        <p><?= htmlspecialchars($solicitud["estado"]) ?></p>
    </div>
</section>

<section class="chat-layout">
    <div class="card chat-box">
        <h2>Mensajes</h2>

        <div class="mensajes-lista">
            <?php if (empty($mensajes)): ?>
                <p class="texto-ayuda">Todavía no hay mensajes en esta conversación.</p>
            <?php else: ?>
                <?php foreach ($mensajes as $mensaje): ?>
                    <div class="mensaje-burbuja <?= ($mensaje["emisor_id"] == $usuario["id"]) ? 'mensaje-propio' : 'mensaje-ajeno' ?>">
                        <p><?= htmlspecialchars($mensaje["mensaje"]) ?></p>

                        <span>
                            <?= htmlspecialchars($mensaje["emisor_nombre"] . " " . $mensaje["emisor_apellido"]) ?> ·
                            <?= htmlspecialchars($mensaje["fecha_creacion"]) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <form method="POST" action="<?= URL_BASE ?>mensaje/enviar" class="form-chat">
            <input type="hidden" name="solicitud_id" value="<?= $solicitud["id"] ?>">

            <textarea name="mensaje" placeholder="Escribí tu respuesta..." required></textarea>

            <div class="acciones-formulario">
                <a href="<?= URL_BASE ?>solicitud/misSolicitudes" class="boton-secundario">
                    Volver
                </a>

                <button type="submit">
                    Enviar mensaje
                </button>
            </div>
        </form>
    </div>

    <aside class="card chat-publicacion">
        <h3>Publicación relacionada</h3>

        <?php if (!empty($solicitud["publicacion_imagen"])): ?>
            <img 
                src="<?= URL_BASE ?>subidas/<?= htmlspecialchars($solicitud["publicacion_imagen"]) ?>" 
                alt="Imagen de la publicación"
            >
        <?php endif; ?>

        <h4><?= htmlspecialchars($solicitud["publicacion_titulo"]) ?></h4>
        <p><?= htmlspecialchars($solicitud["publicacion_descripcion"]) ?></p>

        <?php if (!empty($solicitud["publicacion_precio"])): ?>
            <p><strong>Precio:</strong> Gs. <?= number_format($solicitud["publicacion_precio"], 0, ',', '.') ?></p>
        <?php endif; ?>
    </aside>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
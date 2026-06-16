<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="detalle-hero">
    <div>
        <span class="etiqueta">Detalle del servicio</span>
        <h1><?= htmlspecialchars($publicacion["titulo"]) ?></h1>
        <p><?= htmlspecialchars($publicacion["descripcion"]) ?></p>
    </div>

    <div class="detalle-precio-box">
        <span>Precio referencial</span>

        <?php if ($publicacion["precio"]): ?>
            <h2>Gs. <?= number_format($publicacion["precio"], 0, ',', '.') ?></h2>
        <?php else: ?>
            <h2>A convenir</h2>
        <?php endif; ?>
    </div>
</section>

<section class="detalle-layout">
    <div class="card detalle-info-card">
        <h2>Información de la publicación</h2>

        <div class="detalle-datos">
            <div>
                <span>Categoría</span>
                <strong><?= htmlspecialchars($publicacion["categoria_nombre"]) ?></strong>
            </div>

            <div>
                <span>Tipo</span>
                <strong><?= htmlspecialchars($publicacion["tipo"]) ?></strong>
            </div>

            <div>
                <span>Modalidad</span>
                <strong><?= htmlspecialchars($publicacion["modalidad"]) ?></strong>
            </div>

            <div>
                <span>Publicado por</span>
                <strong><?= htmlspecialchars($publicacion["usuario_nombre"]) ?></strong>
            </div>
        </div>

        <?php if ($publicacion["intercambio_esperado"]): ?>
            <div class="detalle-intercambio">
                <h3>¿Qué espera recibir a cambio?</h3>
                <p><?= htmlspecialchars($publicacion["intercambio_esperado"]) ?></p>
            </div>
        <?php endif; ?>

        <div class="detalle-acciones">
            <a class="boton" href="<?= URL_BASE ?>publicacion/solicitar/<?= $publicacion["id"] ?>">
                Me interesa
            </a>

            <a class="boton-secundario" href="<?= URL_BASE ?>">
                Volver al muro
            </a>
        </div>
    </div>

    <?php if (!empty($publicacion["imagen"])): ?>
        <div class="card detalle-imagen-card">
            <span class="badge">Imagen del servicio</span>

            <img 
                src="<?= URL_BASE ?>subidas/<?= htmlspecialchars($publicacion["imagen"]) ?>" 
                alt="<?= htmlspecialchars($publicacion["titulo"]) ?>"
                class="detalle-imagen detalle-imagen-click"
                onclick="abrirImagen(this.src)"
            >

            <p class="texto-ayuda">
                Hacé clic sobre la imagen para verla en tamaño ampliado.
            </p>
        </div>
    <?php endif; ?>
</section>

<section class="detalle-confianza">
    <div class="card">
        <h3>Recomendación</h3>
        <p>Coordiná los detalles del servicio antes de confirmar cualquier acuerdo.</p>
    </div>

    <div class="card">
        <h3>Intercambio seguro</h3>
        <p>TRUEKAPP promueve acuerdos claros, respetuosos y transparentes entre usuarios.</p>
    </div>

    <div class="card">
        <h3>Comunicación</h3>
        <p>Contactá al usuario para resolver dudas sobre tiempos, modalidad y condiciones.</p>
    </div>
</section>

<div id="modalImagen" class="modal-imagen" onclick="cerrarImagen()">
    <span class="cerrar-modal">&times;</span>
    <img id="imagenAmpliada" src="" alt="Imagen ampliada">
</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
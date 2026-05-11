<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<div class="card detalle-publicacion">

    <div class="detalle-info">
        <h2><?= htmlspecialchars($publicacion["titulo"]) ?></h2>

        <p><?= htmlspecialchars($publicacion["descripcion"]) ?></p>

        <p><strong>Categoría:</strong> <?= htmlspecialchars($publicacion["categoria_nombre"]) ?></p>
        <p><strong>Tipo:</strong> <?= htmlspecialchars($publicacion["tipo"]) ?></p>
        <p><strong>Modalidad:</strong> <?= htmlspecialchars($publicacion["modalidad"]) ?></p>

        <?php if ($publicacion["precio"]): ?>
            <p><strong>Precio:</strong> Gs. <?= number_format($publicacion["precio"], 0, ',', '.') ?></p>
        <?php endif; ?>

        <?php if ($publicacion["intercambio_esperado"]): ?>
            <p><strong>Intercambio esperado:</strong> <?= htmlspecialchars($publicacion["intercambio_esperado"]) ?></p>
        <?php endif; ?>

        <p><strong>Publicado por:</strong> <?= htmlspecialchars($publicacion["usuario_nombre"]) ?></p>

        <a class="boton" href="<?= URL_BASE ?>publicacion/solicitar/<?= $publicacion["id"] ?>">Me interesa</a>
    </div>

    <?php if (!empty($publicacion["imagen"])): ?>
        <div class="detalle-imagen-contenedor">
            <img 
                src="<?= URL_BASE ?>subidas/<?= htmlspecialchars($publicacion["imagen"]) ?>" 
                alt="<?= htmlspecialchars($publicacion["titulo"]) ?>"
                class="detalle-imagen"
            >
        </div>
    <?php endif; ?>

</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
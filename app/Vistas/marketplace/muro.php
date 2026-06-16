<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="hero-muro">
    <div>
        <span class="etiqueta">Comunidad TRUEKAPP</span>

        <h1>Intercambiá servicios de forma simple</h1>

        <p>
            Encontrá personas que ofrecen servicios, publicá tus habilidades
            y conectá mediante trueque, dinero o ambas modalidades.
        </p>

        <a href="<?= URL_BASE ?>publicacion/crear" class="boton">
            Crear publicación
        </a>
    </div>

    <div class="hero-logo">
        <img src="<?= URL_BASE ?>recursos/img/logo-truekapp.png" alt="TRUEKAPP">
    </div>
</section>

<div class="section-title">
    <h1>Muro de servicios</h1>
    <!-- <a href="<?= URL_BASE ?>publicacion/crear" class="boton">Publicar servicio</a> -->
</div>

<form method="GET" action="<?= URL_BASE ?>" class="filtros">
    <input type="text" name="buscar" placeholder="Buscar servicio">

    <select name="categoria_id">
        <option value="">Todas las categorías</option>
        <?php foreach ($categorias as $categoria): ?>
            <option value="<?= $categoria["id"] ?>">
                <?= htmlspecialchars($categoria["nombre"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="tipo">
        <option value="">Busco / Ofrezco</option>
        <option value="ofrezco">Ofrezco</option>
        <option value="busco">Busco</option>
    </select>

    <select name="modalidad">
        <option value="">Modalidad</option>
        <option value="trueque">Trueque</option>
        <option value="dinero">Dinero</option>
        <option value="ambos">Ambos</option>
    </select>

    <button type="submit">Filtrar</button>
</form>

<section class="marketplace-grid">

    <?php foreach ($publicaciones as $p): ?>

        <article class="market-card">

            <div class="market-image-container">

                <?php if (!empty($p["imagen"])): ?>
                    <img 
                        src="<?= URL_BASE ?>subidas/<?= htmlspecialchars($p["imagen"]) ?>" 
                        class="market-image imagen-click"
                        alt="Imagen de la publicación"
                        onclick="abrirImagen(this.src)"
                    >
                <?php else: ?>
                    <div class="market-image-placeholder">
                        TRUEKAPP
                    </div>
                <?php endif; ?>

                <span class="market-badge <?= htmlspecialchars($p["tipo"]) ?>">
                    <?= strtoupper(htmlspecialchars($p["tipo"])) ?>
                </span>

            </div>

            <div class="market-content">

                <div class="market-top">
                    <span class="market-category">
                        <?= htmlspecialchars($p["categoria_nombre"]) ?>
                    </span>

                    <span class="market-modalidad">
                        <?= htmlspecialchars($p["modalidad"]) ?>
                    </span>
                </div>

                <h3>
                    <?= htmlspecialchars($p["titulo"]) ?>
                </h3>

                <p class="market-description">
                    <?= htmlspecialchars($p["descripcion"]) ?>
                </p>

                <div class="market-footer">
                    <div>
                        <?php if ($p["precio"]): ?>
                            <span class="market-price">
                                Gs. <?= number_format($p["precio"], 0, ',', '.') ?>
                            </span>
                        <?php else: ?>
                            <span class="market-price-alt">
                                Precio a conversar
                            </span>
                        <?php endif; ?>

                        <small>
                            Publicado por <?= htmlspecialchars($p["usuario_nombre"]) ?>
                        </small>
                    </div>

                    <a 
                        class="market-button"
                        href="<?= URL_BASE ?>publicacion/detalle/<?= $p["id"] ?>"
                    >
                        Ver más
                    </a>
                </div>

            </div>

        </article>

    <?php endforeach; ?>

</section>

<div id="modalImagen" class="modal-imagen" onclick="cerrarImagen()">
    <span class="cerrar-modal">&times;</span>
    <img id="imagenAmpliada" src="" alt="Imagen ampliada">
</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
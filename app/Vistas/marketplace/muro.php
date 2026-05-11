<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<h1>Muro de servicios</h1>

<form method="GET" action="<?= URL_BASE ?>" class="filtros">
    <input type="text" name="buscar" placeholder="Buscar servicio">

    <select name="categoria_id">
        <option value="">Todas las categorías</option>
        <?php foreach ($categorias as $categoria): ?>
            <option value="<?= $categoria["id"] ?>"><?= htmlspecialchars($categoria["nombre"]) ?></option>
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

<div class="grid">
    <?php foreach ($publicaciones as $p): ?>
        <div class="card">
            <span class="badge"><?= htmlspecialchars($p["tipo"]) ?></span>
            <h3><?= htmlspecialchars($p["titulo"]) ?></h3>
            <p><?= htmlspecialchars($p["descripcion"]) ?></p>
            
            <?php if (!empty($p["imagen"])): ?>
                <img src="<?= URL_BASE ?>subidas/<?= htmlspecialchars($p["imagen"]) ?>" class="imagen-publicacion">
            <?php endif; ?>

            <p><strong>Categoría:</strong> <?= htmlspecialchars($p["categoria_nombre"]) ?></p>
            <p><strong>Modalidad:</strong> <?= htmlspecialchars($p["modalidad"]) ?></p>

            <?php if ($p["precio"]): ?>
                <p><strong>Precio:</strong> Gs. <?= number_format($p["precio"], 0, ',', '.') ?></p>
            <?php endif; ?>
            
            <p><small>Publicado por: <?= htmlspecialchars($p["usuario_nombre"]) ?></small></p>

            <a class="boton" href="<?= URL_BASE ?>publicacion/detalle/<?= $p["id"] ?>">Ver detalle</a>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
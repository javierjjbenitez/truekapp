<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<div class="card formulario">
    <h2>Nueva publicación</h2>

    <form method="POST" action="<?= URL_BASE ?>publicacion/guardar" enctype="multipart/form-data">
        <label>Título</label>
        <input type="text" name="titulo" required>

        <label>Descripción</label>
        <textarea name="descripcion" required></textarea>

        <label>Imagen (flyer)</label>
        <input type="file" name="imagen" accept="image/*">

        <label>Categoría</label>
        <select name="categoria_id" required>
            <option value="">Seleccionar</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria["id"] ?>"><?= htmlspecialchars($categoria["nombre"]) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Tipo</label>
        <select name="tipo" required>
            <option value="ofrezco">Ofrezco</option>
            <option value="busco">Busco</option>
        </select>

        <label>Modalidad</label>
        <select name="modalidad" required>
            <option value="trueque">Trueque</option>
            <option value="dinero">Dinero</option>
            <option value="ambos">Ambos</option>
        </select>

        <label>Precio, si aplica</label>
        <input type="number" name="precio">

        <label>¿Qué esperás recibir a cambio?</label>
        <textarea name="intercambio_esperado"></textarea>

        <button type="submit">Publicar</button>
    </form>
</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
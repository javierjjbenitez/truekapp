<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<h1>Panel administrativo</h1>

<div class="grid">
    <div class="card">
        <h3>Usuarios</h3>
        <p><?= count($usuarios) ?></p>
    </div>

    <div class="card">
        <h3>Publicaciones activas</h3>
        <p><?= count($publicaciones) ?></p>
    </div>

    <div class="card">
        <h3>Categorías</h3>
        <p><?= count($categorias) ?></p>
    </div>
</div>

<div class="card formulario">
    <h2>Crear categoría</h2>

    <form method="POST" action="<?= URL_BASE ?>categoria/guardar">
        <input type="text" name="nombre" placeholder="Nombre de categoría" required>
        <button type="submit">Guardar</button>
    </form>
</div>

<h2>Usuarios registrados</h2>

<?php foreach ($usuarios as $u): ?>
    <div class="card">
        <strong><?= htmlspecialchars($u["nombre"]) ?> <?= htmlspecialchars($u["apellido"]) ?></strong>
        <p><?= htmlspecialchars($u["correo"]) ?></p>
        <small>Estado: <?= htmlspecialchars($u["estado"]) ?></small>
    </div>
<?php endforeach; ?>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
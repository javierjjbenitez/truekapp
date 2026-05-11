<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<div class="card formulario">
    <h2>Editar perfil</h2>

    <form method="POST" action="<?= URL_BASE ?>usuario/actualizar">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($usuario["nombre"]) ?>" required>

        <label>Apellido</label>
        <input type="text" name="apellido" value="<?= htmlspecialchars($usuario["apellido"]) ?>">

        <label>Teléfono</label>
        <input type="text" name="telefono" value="<?= htmlspecialchars($usuario["telefono"]) ?>">

        <label>Ubicación</label>
        <input type="text" name="ubicacion" value="<?= htmlspecialchars($usuario["ubicacion"]) ?>">

        <label>Descripción</label>
        <textarea name="descripcion"><?= htmlspecialchars($usuario["descripcion"]) ?></textarea>

        <button type="submit">Guardar cambios</button>
    </form>
</div>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<h1>Mi perfil</h1>

<div class="card">
    <h2><?= htmlspecialchars($usuario["nombre"]) ?> <?= htmlspecialchars($usuario["apellido"]) ?></h2>
    <p><strong>Correo:</strong> <?= htmlspecialchars($usuario["correo"]) ?></p>
    <p><strong>Teléfono:</strong> <?= htmlspecialchars($usuario["telefono"]) ?></p>
    <p><strong>Ubicación:</strong> <?= htmlspecialchars($usuario["ubicacion"]) ?></p>
    <p><?= htmlspecialchars($usuario["descripcion"]) ?></p>

    <a class="boton" href="<?= URL_BASE ?>usuario/editar">Editar perfil</a>
</div>

<h2>Mis publicaciones</h2>

<?php foreach ($publicaciones as $p): ?>
    <div class="card">
        <h3><?= htmlspecialchars($p["titulo"]) ?></h3>
        <p><?= htmlspecialchars($p["descripcion"]) ?></p>
        <small><?= htmlspecialchars($p["categoria_nombre"]) ?> - <?= htmlspecialchars($p["estado"]) ?></small>
    </div>
<?php endforeach; ?>

<h2>Solicitudes recibidas</h2>

<?php foreach ($solicitudes as $s): ?>
    <div class="card">
        <h3><?= htmlspecialchars($s["publicacion_titulo"]) ?></h3>
        <p><strong>Solicitante:</strong> <?= htmlspecialchars($s["solicitante_nombre"]) ?></p>
        <p><?= htmlspecialchars($s["mensaje"]) ?></p>
        <small>Estado: <?= htmlspecialchars($s["estado"]) ?></small>
    </div>
<?php endforeach; ?>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
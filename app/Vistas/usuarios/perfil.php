<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="perfil-hero">
    <div class="perfil-avatar">
        <?= strtoupper(substr($usuario["nombre"], 0, 1)) ?>
    </div>

    <div class="perfil-info">
        <span class="etiqueta">Mi cuenta TRUEKAPP</span>

        <h1><?= htmlspecialchars($usuario["nombre"]) ?> <?= htmlspecialchars($usuario["apellido"]) ?></h1>

        <p>
            <?= !empty($usuario["descripcion"]) 
                ? htmlspecialchars($usuario["descripcion"]) 
                : "Usuario activo de la comunidad TRUEKAPP." ?>
        </p>

        <div class="perfil-datos">
            <span><strong>Correo:</strong> <?= htmlspecialchars($usuario["correo"]) ?></span>
            <span><strong>Teléfono:</strong> <?= htmlspecialchars($usuario["telefono"]) ?></span>
            <span><strong>Ubicación:</strong> <?= htmlspecialchars($usuario["ubicacion"]) ?></span>
        </div>

        <div class="acciones-formulario">
            <a class="boton" href="<?= URL_BASE ?>usuario/editar">Editar perfil</a>
            <a class="boton-secundario" href="<?= URL_BASE ?>solicitud/misSolicitudes">Ver solicitudes</a>
        </div>
    </div>
</section>

<section class="perfil-resumen">
    <div class="card">
        <h3><?= count($publicaciones) ?></h3>
        <p>Publicaciones creadas</p>
    </div>

    <div class="card">
        <h3>Activo</h3>
        <p>Estado del perfil</p>
    </div>

    <div class="card">
        <h3>TRUEKAPP</h3>
        <p>Comunidad de servicios</p>
    </div>
</section>

<section>
    <div class="section-title">
        <h2>Mis publicaciones</h2>
        <a class="boton" href="<?= URL_BASE ?>publicacion/crear">Crear nueva</a>
    </div>

    <?php if (empty($publicaciones)): ?>
        <div class="card">
            <p class="texto-ayuda">Todavía no creaste publicaciones.</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($publicaciones as $p): ?>
                <div class="card perfil-publicacion">
                    <span class="badge"><?= htmlspecialchars($p["estado"]) ?></span>

                    <h3><?= htmlspecialchars($p["titulo"]) ?></h3>

                    <p><?= htmlspecialchars($p["descripcion"]) ?></p>

                    <small>
                        <?= htmlspecialchars($p["categoria_nombre"]) ?>
                    </small>

                    <div class="acciones-formulario">
                        <a class="boton" href="<?= URL_BASE ?>publicacion/detalle/<?= $p["id"] ?>">
                            Ver detalle
                        </a>

                        <a class="boton-secundario" href="<?= URL_BASE ?>publicacion/editar/<?= $p["id"] ?>">
                            Editar
                        </a>

                        <?php if ($p["estado"] == "activa"): ?>
                            <a class="boton-secundario" href="<?= URL_BASE ?>publicacion/cambiarEstado/<?= $p["id"] ?>/pausada">
                                Pausar
                            </a>
                        <?php else: ?>
                            <a class="boton" href="<?= URL_BASE ?>publicacion/cambiarEstado/<?= $p["id"] ?>/activa">
                                Activar
                            </a>
                        <?php endif; ?>
                    </div>


                </div>
            <?php endforeach; ?>

            
        </div>
    <?php endif; ?>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
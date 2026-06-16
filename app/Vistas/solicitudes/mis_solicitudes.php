<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="solicitudes-hero">
    <div>
        <span class="etiqueta">Centro de solicitudes</span>
        <h1>Mis solicitudes</h1>
        <p>
            Consultá el historial de solicitudes que enviaste y los mensajes que recibiste
            de otros usuarios interesados en tus publicaciones.
        </p>
    </div>

    <div class="solicitudes-resumen">
        <h3>Resumen</h3>
        <p><strong><?= count($enviadas) ?></strong> solicitudes enviadas</p>
        <p><strong><?= count($recibidas) ?></strong> solicitudes recibidas</p>
    </div>
</section>

<section class="solicitudes-layout">
    <div class="card">
        <h2>Solicitudes enviadas</h2>

        <?php if (empty($enviadas)): ?>
            <p class="texto-ayuda">Todavía no enviaste solicitudes.</p>
        <?php else: ?>
            <?php foreach ($enviadas as $solicitud): ?>
                <div class="solicitud-item">
                    <span class="badge">Enviada</span>

                    <h3><?= htmlspecialchars($solicitud["publicacion_titulo"]) ?></h3>

                    <p>
                        <strong>Publicado por:</strong>
                        <?= htmlspecialchars($solicitud["receptor_nombre"] . " " . $solicitud["receptor_apellido"]) ?>
                    </p>

                    <p>
                        <strong>Mensaje enviado:</strong><br>
                        <?= htmlspecialchars($solicitud["mensaje"]) ?>
                    </p>

                    <p class="fecha-solicitud">
                        <?= htmlspecialchars($solicitud["fecha_creacion"]) ?>
                    </p>
                </div>
                <p>
                    <a class="boton" href="<?= URL_BASE ?>mensaje/conversacion/<?= $solicitud["id"] ?>">
                        Ver conversación
                    </a>
                </p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    

    <div class="card">
        <h2>Solicitudes recibidas</h2>

        <?php if (empty($recibidas)): ?>
            <p class="texto-ayuda">Todavía no recibiste solicitudes.</p>
        <?php else: ?>
            <?php foreach ($recibidas as $solicitud): ?>
                <div class="solicitud-item">
                    <span class="badge">Recibida</span>

                    <h3><?= htmlspecialchars($solicitud["publicacion_titulo"]) ?></h3>

                    <p>
                        <strong>Usuario interesado:</strong>
                        <?= htmlspecialchars($solicitud["solicitante_nombre"] . " " . $solicitud["solicitante_apellido"]) ?>
                    </p>

                    <p>
                        <strong>Mensaje recibido:</strong><br>
                        <?= htmlspecialchars($solicitud["mensaje"]) ?>
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        <?= htmlspecialchars($solicitud["estado"]) ?>
                    </p>


                    <?php if ($solicitud["estado"] == "pendiente"): ?>
                        <div class="acciones-formulario">
                            <a class="boton" href="<?= URL_BASE ?>solicitud/cambiarEstado/<?= $solicitud["id"] ?>/aceptada">
                                Aceptar
                            </a>

                            <a class="boton-secundario" href="<?= URL_BASE ?>solicitud/cambiarEstado/<?= $solicitud["id"] ?>/rechazada">
                                Rechazar
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="texto-ayuda">
                            Esta solicitud ya fue <?= htmlspecialchars($solicitud["estado"]) ?>.
                        </p>
                    <?php endif; ?>


                    <p class="fecha-solicitud">
                        <?= htmlspecialchars($solicitud["fecha_creacion"]) ?>
                    </p>

                    
                </div>
                <p>
                    <a class="boton" href="<?= URL_BASE ?>mensaje/conversacion/<?= $solicitud["id"] ?>">
                        Ver conversación
                    </a>
                </p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
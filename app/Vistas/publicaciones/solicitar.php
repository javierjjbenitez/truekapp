<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="solicitud-hero">
    <div>
        <span class="etiqueta">Solicitud de intercambio</span>
        <h1>Enviar solicitud</h1>
        <p>
            Estás por contactar al usuario que publicó este servicio. Escribí un mensaje claro,
            respetuoso y con los detalles necesarios para iniciar el acuerdo.
        </p>
    </div>

    <div class="solicitud-resumen">
        <span>Servicio seleccionado</span>
        <h3><?= htmlspecialchars($publicacion["titulo"]) ?></h3>

        <?php if (!empty($publicacion["precio"])): ?>
            <p><strong>Precio:</strong> Gs. <?= number_format($publicacion["precio"], 0, ',', '.') ?></p>
        <?php else: ?>
            <p><strong>Precio:</strong> A convenir</p>
        <?php endif; ?>
    </div>
</section>

<section class="solicitud-layout">
    <div class="card formulario-solicitud">
        <h2>Mensaje para el publicador</h2>

        <p class="texto-ayuda">
            Contale por qué te interesa la publicación, qué necesitás coordinar y cuál sería tu propuesta.
        </p>

        <form method="POST" action="<?= URL_BASE ?>publicacion/guardarSolicitud">
            <input type="hidden" name="publicacion_id" value="<?= $publicacion["id"] ?>">
            <input type="hidden" name="usuario_receptor_id" value="<?= $publicacion["usuario_id"] ?>">

            <label>Mensaje</label>
            <textarea 
                name="mensaje" 
                required 
                placeholder="Hola, me interesa tu publicación. Me gustaría coordinar detalles sobre el servicio, disponibilidad y modalidad de intercambio..."
            ></textarea>

            <div class="acciones-formulario">
                <a href="<?= URL_BASE ?>publicacion/detalle/<?= $publicacion["id"] ?>" class="boton-secundario">
                    Volver al detalle
                </a>

                <button type="submit">
                    Enviar solicitud
                </button>
            </div>
        </form>
    </div>

    <aside class="card solicitud-consejos">
        <h3>Antes de enviar</h3>

        <ul>
            <li>Indicá qué servicio te interesa.</li>
            <li>Comentá tu disponibilidad.</li>
            <li>Consultá condiciones, tiempos o costos.</li>
            <li>Mantené una comunicación respetuosa.</li>
        </ul>

        <div class="mensaje-ejemplo">
            <h4>Ejemplo de mensaje</h4>
            <p>
                Hola, me interesa tu publicación. Quisiera saber si el servicio está disponible
                esta semana y si aceptás trueque o pago en dinero.
            </p>
        </div>
    </aside>
</section>

<section class="solicitud-info-extra">
    <div class="card">
        <h3>Acuerdos claros</h3>
        <p>Confirmá previamente fecha, lugar, modalidad y condiciones del servicio.</p>
    </div>

    <div class="card">
        <h3>Intercambio seguro</h3>
        <p>TRUEKAPP promueve una comunidad basada en respeto, confianza y responsabilidad.</p>
    </div>

    <div class="card">
        <h3>Seguimiento</h3>
        <p>Luego de enviar la solicitud, el usuario podrá revisar tu mensaje y responderte.</p>
    </div>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
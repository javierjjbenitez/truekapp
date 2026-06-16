<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="contacto-hero">
    <div>
        <span class="etiqueta">Centro de ayuda</span>
        <h1>Contáctenos</h1>
        <p>
            En TRUEKAPP queremos que cada usuario pueda publicar, buscar e intercambiar servicios
            de forma simple y segura. Si tenés dudas, sugerencias o necesitás soporte, podés comunicarte
            con nuestro equipo a través de los siguientes canales.
        </p>
    </div>

    <div class="contacto-logo">
        <img src="<?= URL_BASE ?>recursos/img/logo-truekapp.png" alt="Logo TRUEKAPP">
    </div>
</section>

<section class="contacto-grid">
    <div class="card">
        <h2>Canales de atención</h2>

        <p><strong>Correo:</strong> soporte@truekapp.com</p>
        <p><strong>Teléfono:</strong> +595 981 456 789</p>
        <p><strong>WhatsApp:</strong> +595 986 222 333</p>
        <p><strong>Ubicación:</strong> Asunción, Paraguay</p>
        <p><strong>Horario:</strong> Lunes a viernes, de 08:00 a 17:00 hs.</p>
    </div>

    <div class="card">
        <h2>Tipos de consultas</h2>

        <ul class="lista-contacto">
            <li>Problemas para iniciar sesión o registrarse.</li>
            <li>Consultas sobre publicaciones de servicios.</li>
            <li>Reportes de usuarios o publicaciones inapropiadas.</li>
            <li>Sugerencias para mejorar la plataforma.</li>
            <li>Soporte para trueques, pagos o acuerdos entre usuarios.</li>
        </ul>
    </div>
</section>

<section class="card">
    <h2>Enviá tu consulta</h2>

    <form class="formulario-contacto">
        <div class="campo-doble">
            <input type="text" placeholder="Nombre completo">
            <input type="email" placeholder="Correo electrónico">
        </div>

        <div class="campo-doble">
            <input type="text" placeholder="Teléfono o WhatsApp">
            <select>
                <option value="">Tipo de consulta</option>
                <option>Soporte técnico</option>
                <option>Publicaciones</option>
                <option>Cuenta de usuario</option>
                <option>Sugerencias</option>
                <option>Otro</option>
            </select>
        </div>

        <input type="text" placeholder="Asunto">

        <textarea placeholder="Escribí tu mensaje"></textarea>

        <button type="submit">Enviar consulta</button>
    </form>
</section>

<section class="contacto-info-extra">
    <div class="card">
        <h3>Tiempo estimado de respuesta</h3>
        <p>
            Nuestro equipo responde las consultas dentro de las 24 a 48 horas hábiles.
        </p>
    </div>

    <div class="card">
        <h3>Recomendación</h3>
        <p>
            Incluí la mayor cantidad de detalles posibles para que podamos ayudarte mejor.
        </p>
    </div>

    <div class="card">
        <h3>Comunidad TRUEKAPP</h3>
        <p>
            Promovemos una comunidad basada en la confianza, el respeto y el intercambio justo de servicios.
        </p>
    </div>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
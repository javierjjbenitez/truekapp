<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="acerca-hero">
    <div class="acerca-texto">
        <span class="etiqueta">Sobre el proyecto</span>

        <h1>Acerca de TRUEKAPP</h1>

        <p>
            TRUEKAPP es una plataforma web de intercambio de servicios que permite a los usuarios
            publicar, buscar y solicitar servicios mediante trueque, pago en dinero o ambas modalidades.
        </p>
    </div>

    <div class="acerca-logo">
        <img src="<?= URL_BASE ?>recursos/img/logo-truekapp.png" alt="Logo TRUEKAPP">
    </div>
</section>

<section class="card">
    <h2>Integrantes</h2>
    <p> <b><i>Jorge Benítez, Johana Benitez, Jessica Romero, Lucas Paredes</i></b></p>
</section>

<section>
    <h2>Funcionalidades principales</h2>

    <div class="grid">
        <div class="card">
            <h3>Publicar servicios</h3>
            <p>Los usuarios pueden ofrecer o solicitar servicios dentro de la plataforma.</p>
        </div>

        <div class="card">
            <h3>Buscar y filtrar</h3>
            <p>Permite encontrar servicios por categoría, modalidad y tipo de publicación.</p>
        </div>

        <div class="card">
            <h3>Gestionar perfil</h3>
            <p>Cada usuario puede administrar sus datos y publicaciones propias.</p>
        </div>
    </div>
</section>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
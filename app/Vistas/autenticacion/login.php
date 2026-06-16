<?php require_once "../app/Vistas/plantillas/header.php"; ?>

<section class="login-layout">
    <div class="login-brand">
        <span class="etiqueta">Bienvenido a TRUEKAPP</span>

        <h1>Intercambiá servicios, conectá oportunidades.</h1>

        <p>
            Accedé a tu cuenta para publicar servicios, solicitar intercambios,
            responder mensajes y gestionar tus publicaciones.
        </p>

        <img src="<?= URL_BASE ?>recursos/img/logo-truekapp.png" alt="Logo TRUEKAPP">
    </div>

    <div class="card login-card">
        <h2>Iniciar sesión</h2>
        <p class="texto-ayuda">Ingresá tus datos para acceder a la plataforma.</p>

        <form method="POST" action="<?= URL_BASE ?>autenticacion/autenticar">
            <label>Correo electrónico</label>
            <input
                type="email"
                name="correo"
                placeholder="ejemplo@correo.com"
                value="<?= htmlspecialchars($_GET['correo'] ?? '') ?>"
                required
            >

            <label>Contraseña</label>
            <input type="password" name="contrasena" placeholder="Ingresá tu contraseña" required>

            <button type="submit">Ingresar a TRUEKAPP</button>
        </form>

        <p class="login-registro">
            ¿No tenés cuenta?
            <a href="<?= URL_BASE ?>autenticacion/registro">Crear cuenta</a>
        </p>
    </div>
</section>


<?php if (isset($_GET["error"]) && $_GET["error"] === "credenciales"): ?>

<!-- ════════════════
     Modal error de credenciales
     ════════════════ -->
<div class="modal-error-overlay" id="modalError" role="alertdialog" aria-modal="true" aria-labelledby="modalErrorTitulo">
    <div class="modal-error">

        <div class="modal-error-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        </div>

        <h3 id="modalErrorTitulo">Credenciales incorrectas</h3>
        <p>El correo o la contraseña ingresados no son válidos. Revisá tus datos e intentá de nuevo.</p>

        <button class="modal-error-btn" id="btnCerrarError" autofocus>Volver a intentar</button>

    </div>
</div>

<style>
.modal-error-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 999;
    animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}

.modal-error {
    background: #ffffff;
    border-radius: 14px;
    padding: 2rem 1.75rem;
    width: 100%;
    max-width: 380px;
    text-align: center;
    animation: slideUp 0.2s ease;
}

@keyframes slideUp {
    from { transform: translateY(12px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
}

.modal-error-icono {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: #fee2e2;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.1rem;
    color: #dc2626;
}

.modal-error-icono svg {
    width: 26px;
    height: 26px;
}

.modal-error h3 {
    font-size: 16px;
    font-weight: 600;
    color: #111111;
    margin-bottom: 0.5rem;
}

.modal-error p {
    font-size: 13px;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.modal-error-btn {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    background: #111111;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}

.modal-error-btn:hover {
    background: #333333;
}
</style>

<script>
document.getElementById('btnCerrarError').addEventListener('click', function () {
    document.getElementById('modalError').style.display = 'none';
});

document.getElementById('modalError').addEventListener('click', function (e) {
    if (e.target === this) this.style.display = 'none';
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        var m = document.getElementById('modalError');
        if (m) m.style.display = 'none';
    }
});
</script>

<?php endif; ?>

<?php require_once "../app/Vistas/plantillas/footer.php"; ?>
</main><!-- /admin-content -->

    <footer class="admin-footer">
      TRUEKAPP &copy; <?= date('Y') ?> — Panel de administración
    </footer>

  </div><!-- /admin-main -->

</div><!-- /admin-layout -->

<script>
(function () {

  const secciones = {
    resumen:       { title: 'Resumen',       sub: 'Vista general del marketplace' },
    usuarios:      { title: 'Usuarios',      sub: 'Gestioná roles y estados de cuenta' },
    categorias:    { title: 'Categorías',    sub: 'Activá, inactivá o creá nuevas' },
    publicaciones: { title: 'Publicaciones', sub: 'Moderación de contenido publicado' },
  };

  function activarSeccion(id) {
    document.querySelectorAll('.admin-section').forEach(function (s) {
      s.classList.remove('active');
    });
    var target = document.getElementById('section-' + id);
    if (target) target.classList.add('active');

    document.querySelectorAll('.nav-link').forEach(function (a) {
      a.classList.toggle('active', a.dataset.section === id);
      if (a.dataset.section === id) {
        a.setAttribute('aria-current', 'page');
      } else {
        a.removeAttribute('aria-current');
      }
    });

    var meta = secciones[id] || {};
    document.getElementById('topbar-title').textContent = meta.title || '';
    document.getElementById('topbar-sub').textContent   = meta.sub   || '';
  }

  /* Sidebar */
  document.querySelectorAll('.nav-link').forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      activarSeccion(this.dataset.section);
    });
  });

  /* Accesos rápidos del resumen */
  document.querySelectorAll('[data-goto]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      activarSeccion(this.dataset.goto);
    });
  });

  /* Buscador de usuarios */
  var buscadorUsuarios = document.getElementById('buscadorUsuarios');
  if (buscadorUsuarios) {
    buscadorUsuarios.addEventListener('keyup', function () {
      var filtro = this.value.toLowerCase();
      document.querySelectorAll('#tablaUsuarios tbody tr').forEach(function (tr) {
        tr.style.display = tr.textContent.toLowerCase().includes(filtro) ? '' : 'none';
      });
    });
  }

  /* Buscador de publicaciones */
  var buscadorPub = document.getElementById('buscadorPublicaciones');
  if (buscadorPub) {
    buscadorPub.addEventListener('keyup', function () {
      var filtro = this.value.toLowerCase();
      document.querySelectorAll('#tablaPublicaciones tbody tr').forEach(function (tr) {
        tr.style.display = tr.textContent.toLowerCase().includes(filtro) ? '' : 'none';
      });
    });
  }

  /* ── Modal nuevo usuario ── */
  var overlay     = document.getElementById('modalNuevoUsuario');
  var btnAbrir    = document.getElementById('btnNuevoUsuario');
  var btnCerrar   = document.getElementById('btnCerrarModal');
  var btnCancelar = document.getElementById('btnCancelarModal');

  function abrirModal() {
    overlay.classList.add('open');
    document.getElementById('nuevo_nombre').focus();
  }

  function cerrarModal() {
    overlay.classList.remove('open');
    overlay.querySelector('form').reset();
    btnAbrir.focus();
  }

  if (btnAbrir)    btnAbrir.addEventListener('click', abrirModal);
  if (btnCerrar)   btnCerrar.addEventListener('click', cerrarModal);
  if (btnCancelar) btnCancelar.addEventListener('click', cerrarModal);

  if (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) cerrarModal();
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay && overlay.classList.contains('open')) {
      cerrarModal();
    }
  });

  /* ── Alerta contraseña generada ── */
  var btnCopiar       = document.getElementById('btnCopiar');
  var btnCerrarAlerta = document.getElementById('btnCerrarAlerta');
  var alerta          = document.getElementById('alertaContrasena');

  if (btnCopiar) {
    btnCopiar.addEventListener('click', function () {
      var texto = document.getElementById('codigoContrasena').textContent.trim();
      navigator.clipboard.writeText(texto).then(function () {
        var span = document.getElementById('btnCopiarTexto');
        span.textContent = '¡Copiado!';
        setTimeout(function () { span.textContent = 'Copiar'; }, 2000);
      });
    });
  }

  if (btnCerrarAlerta) {
    btnCerrarAlerta.addEventListener('click', function () {
      if (alerta) alerta.style.display = 'none';
    });
  }

  /* Sección inicial — si viene ?nueva_contrasena abre en usuarios */
  var params  = new URLSearchParams(window.location.search);
  var inicial = params.get('seccion') || 'resumen';
  if (!secciones[inicial]) inicial = 'resumen';
  activarSeccion(inicial);

})();
</script>

</body>
</html>
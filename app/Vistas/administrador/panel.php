<?php require_once "../app/Vistas/plantillas/admin_header.php"; ?>

<!-- ════════════════════════════════
     SECCIÓN: Resumen
     ════════════════════════════════ -->
<div class="admin-section active" id="section-resumen">

  <div class="stat-grid">
    <div class="stat-card">
      <div class="stat-label">
        <span class="stat-dot"></span>
        Usuarios registrados
      </div>
      <div class="stat-value"><?= count($usuarios) ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">
        <span class="stat-dot"></span>
        Publicaciones activas
      </div>
      <div class="stat-value"><?= count($publicaciones) ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">
        <span class="stat-dot"></span>
        Categorías
      </div>
      <div class="stat-value"><?= count($categorias) ?></div>
    </div>
  </div>

  <div class="quick-grid">
    <a class="quick-card" href="#" data-goto="usuarios">
      <div class="quick-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
      </div>
      <div>
        <div class="quick-card-title">Gestionar usuarios</div>
        <div class="quick-card-sub">Roles y estados de cuenta</div>
      </div>
    </a>
    <a class="quick-card" href="#" data-goto="categorias">
      <div class="quick-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
          <line x1="7" y1="7" x2="7.01" y2="7"/>
        </svg>
      </div>
      <div>
        <div class="quick-card-title">Gestionar categorías</div>
        <div class="quick-card-sub">Activar, inactivar o crear</div>
      </div>
    </a>
  </div>

</div>


<!-- ════════════════════════════════
     SECCIÓN: Usuarios
     ════════════════════════════════ -->
<div class="admin-section" id="section-usuarios">

  <?php if (!empty($_GET["nueva_contrasena"])): ?>
    <div class="alerta-contrasena" id="alertaContrasena">
      <div class="alerta-contrasena-body">
        <div class="alerta-contrasena-icono">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
        </div>
        <div>
          <div class="alerta-contrasena-titulo">Contraseña reseteada</div>
          <div class="alerta-contrasena-sub">
            Copiá esta contraseña y enviásela al usuario. No se volverá a mostrar.
          </div>
          <div class="alerta-contrasena-valor">
            <code id="codigoContrasena"><?= htmlspecialchars($_GET["nueva_contrasena"]) ?></code>
            <button class="btn-copiar" id="btnCopiar" title="Copiar contraseña">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
              </svg>
              <span id="btnCopiarTexto">Copiar</span>
            </button>
          </div>
        </div>
      </div>
      <button class="alerta-contrasena-cerrar" id="btnCerrarAlerta" aria-label="Cerrar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>
  <?php endif; ?>

  <div class="data-card">
    <div class="data-card-header">
      <h2>Usuarios</h2>
      <div style="display:flex;align-items:center;gap:10px;">
        <input
          type="text"
          id="buscadorUsuarios"
          placeholder="Buscar usuario..."
          class="input-buscar"
          aria-label="Buscar usuario"
        >
        <button class="btn-nuevo" id="btnNuevoUsuario" aria-haspopup="dialog">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
          </svg>
          Nuevo usuario
        </button>
      </div>
    </div>

    <div class="tabla-wrapper">
      <table class="tabla" id="tablaUsuarios">
        <thead>
          <tr>
            <th class="col-nombre">Nombre</th>
            <th class="col-correo">Correo</th>
            <th class="col-rol">Rol</th>
            <th class="col-estado">Estado</th>
            <th class="col-acciones">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($usuarios as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u["nombre"]) ?> <?= htmlspecialchars($u["apellido"]) ?></td>
              <td><?= htmlspecialchars($u["correo"]) ?></td>
              <td>
                <?php if ($u["rol_id"] == 1): ?>
                  <span class="badge badge-admin">Admin</span>
                <?php else: ?>
                  <span class="badge badge-usuario">Usuario</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($u["estado"] == "activo"): ?>
                  <span class="badge badge-activo">Activo</span>
                <?php else: ?>
                  <span class="badge badge-inactivo">Inactivo</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="acciones-fila">
                  <?php if ($u["estado"] == "activo"): ?>
                    <a class="btn btn-danger"
                       href="<?= URL_BASE ?>administrador/cambiarEstadoUsuario/<?= $u["id"] ?>/inactivo">
                      Inactivar
                    </a>
                  <?php else: ?>
                    <a class="btn btn-success"
                       href="<?= URL_BASE ?>administrador/cambiarEstadoUsuario/<?= $u["id"] ?>/activo">
                      Activar
                    </a>
                  <?php endif; ?>

                  <?php if ($u["rol_id"] == 1): ?>
                    <a class="btn"
                       href="<?= URL_BASE ?>administrador/cambiarRolUsuario/<?= $u["id"] ?>/2">
                      Hacer usuario
                    </a>
                  <?php else: ?>
                    <a class="btn btn-success"
                       href="<?= URL_BASE ?>administrador/cambiarRolUsuario/<?= $u["id"] ?>/1">
                      Hacer admin
                    </a>
                  <?php endif; ?>

                  <a class="btn btn-reset"
                     href="<?= URL_BASE ?>administrador/resetearContrasena/<?= $u["id"] ?>"
                     title="Generar nueva contraseña aleatoria"
                     onclick="return confirm('¿Resetear la contraseña de <?= htmlspecialchars($u["nombre"]) ?>? Se generará una nueva automáticamente.')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:12px;height:12px;vertical-align:-1px;">
                      <path d="M23 4v6h-6"/><path d="M1 20v-6h6"/>
                      <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                    </svg>
                    Reset
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>


<!-- ════════════════════════════════
     MODAL: Nuevo usuario
     ════════════════════════════════ -->
<div class="modal-overlay" id="modalNuevoUsuario" role="dialog" aria-modal="true" aria-labelledby="modalTitulo">
  <div class="modal">

    <div class="modal-header">
      <h3 id="modalTitulo">Nuevo usuario</h3>
      <button class="modal-close" id="btnCerrarModal" aria-label="Cerrar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>

    <form method="POST" action="<?= URL_BASE ?>administrador/crearUsuario">
      <div class="form-grid">

        <div class="form-group">
          <label for="nuevo_nombre">Nombre</label>
          <input type="text" id="nuevo_nombre" name="nombre" class="form-input"
                 placeholder="Juan" required autocomplete="given-name">
        </div>

        <div class="form-group">
          <label for="nuevo_apellido">Apellido</label>
          <input type="text" id="nuevo_apellido" name="apellido" class="form-input"
                 placeholder="Pérez" required autocomplete="family-name">
        </div>

        <div class="form-group full">
          <label for="nuevo_correo">Correo electrónico</label>
          <input type="email" id="nuevo_correo" name="correo" class="form-input"
                 placeholder="juan@ejemplo.com" required autocomplete="email">
        </div>

        <div class="form-group full">
          <label for="nuevo_password">Contraseña</label>
          <input type="password" id="nuevo_password" name="contrasena" class="form-input"
                 placeholder="Mínimo 8 caracteres" minlength="8" required autocomplete="new-password">
          <span class="form-hint">El usuario podrá cambiarla desde su perfil.</span>
        </div>

        <div class="form-group">
          <label for="nuevo_telefono">Teléfono</label>
          <input type="tel" id="nuevo_telefono" name="telefono" class="form-input"
                 placeholder="0991234567" autocomplete="tel">
        </div>

        <div class="form-group">
          <label for="nuevo_rol">Rol</label>
          <select id="nuevo_rol" name="rol_id" class="form-input" required>
            <option value="2" selected>Usuario</option>
            <option value="1">Administrador</option>
          </select>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn-cancelar" id="btnCancelarModal">Cancelar</button>
        <button type="submit" class="btn-primary">Crear usuario</button>
      </div>
    </form>

  </div>
</div>


<!-- ════════════════════════════════
     SECCIÓN: Categorías
     ════════════════════════════════ -->
<div class="admin-section" id="section-categorias">

  <div class="data-card">
    <div class="data-card-header">
      <h2>Categorías</h2>
    </div>

    <form method="POST" action="<?= URL_BASE ?>categoria/guardar" class="add-row">
      <input type="text" name="nombre" placeholder="Nombre de nueva categoría"
             class="input-text" required aria-label="Nombre de nueva categoría">
      <button type="submit" class="btn-primary">Crear</button>
    </form>

    <div class="tabla-wrapper">
      <table class="tabla">
        <thead>
          <tr>
            <th class="col-cat-nom">Nombre</th>
            <th class="col-cat-est">Estado</th>
            <th class="col-cat-acc">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categorias as $c): ?>
            <tr>
              <td><?= htmlspecialchars($c["nombre"]) ?></td>
              <td>
                <?php if ($c["estado"] == "activo"): ?>
                  <span class="badge badge-activo">Activo</span>
                <?php else: ?>
                  <span class="badge badge-inactivo">Inactivo</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($c["estado"] == "activo"): ?>
                  <a class="btn btn-danger"
                     href="<?= URL_BASE ?>categoria/cambiarEstado/<?= $c["id"] ?>/inactivo">
                    Inactivar
                  </a>
                <?php else: ?>
                  <a class="btn btn-success"
                     href="<?= URL_BASE ?>categoria/cambiarEstado/<?= $c["id"] ?>/activo">
                    Activar
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>


<!-- ════════════════════════════════
     SECCIÓN: Publicaciones
     ════════════════════════════════ -->
<div class="admin-section" id="section-publicaciones">

  <div class="data-card">
    <div class="data-card-header">
      <h2>Publicaciones</h2>
      <input type="text" id="buscadorPublicaciones" placeholder="Buscar publicación..."
             class="input-buscar" aria-label="Buscar publicación">
    </div>

    <div class="tabla-wrapper">
      <table class="tabla" id="tablaPublicaciones">
        <thead>
          <tr>
            <th class="col-pub-titulo">Título</th>
            <th class="col-pub-autor">Autor</th>
            <th class="col-pub-cat">Categoría</th>
            <th class="col-pub-tipo">Tipo</th>
            <th class="col-pub-estado">Estado</th>
            <th class="col-pub-acc">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($publicaciones as $p): ?>
            <tr>
              <td title="<?= htmlspecialchars($p["titulo"]) ?>">
                <a href="<?= URL_BASE ?>publicacion/detalle/<?= $p["id"] ?>" target="_blank"
                   class="link-titulo"><?= htmlspecialchars($p["titulo"]) ?></a>
              </td>
              <td><?= htmlspecialchars($p["usuario_nombre"]) ?> <?= htmlspecialchars($p["usuario_apellido"]) ?></td>
              <td><?= htmlspecialchars($p["categoria_nombre"]) ?></td>
              <td>
                <?php if ($p["tipo"] === "producto"): ?>
                  <span class="badge badge-tipo-producto">Producto</span>
                <?php else: ?>
                  <span class="badge badge-tipo-servicio">Servicio</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($p["estado"] === "activa"): ?>
                  <span class="badge badge-activo">Activa</span>
                <?php elseif ($p["estado"] === "inactiva"): ?>
                  <span class="badge badge-inactivo">Inactiva</span>
                <?php else: ?>
                  <span class="badge badge-pausada"><?= htmlspecialchars($p["estado"]) ?></span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($p["estado"] === "activa"): ?>
                  <a class="btn btn-danger"
                     href="<?= URL_BASE ?>administrador/cambiarEstadoPublicacion/<?= $p["id"] ?>/inactiva">
                    Desactivar
                  </a>
                <?php else: ?>
                  <a class="btn btn-success"
                     href="<?= URL_BASE ?>administrador/cambiarEstadoPublicacion/<?= $p["id"] ?>/activa">
                    Activar
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php require_once "../app/Vistas/plantillas/admin_footer.php"; ?>
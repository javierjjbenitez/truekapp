<?php
// app/Vistas/plantillas/admin_sidebar.php
// Incluir en todas las vistas del panel admin:
// require_once "../app/Vistas/plantillas/admin_sidebar.php";

$paginaActual = strtolower($paginaActual ?? "");
?>

<aside class="admin-sidebar">
  <div class="sidebar-logo">
    <span>TRUEKAPP</span>
    <small>Panel de administración</small>
  </div>

  <nav>
    <span class="nav-section">Gestión</span>

    <a
      href="<?= URL_BASE ?>administrador/usuarios"
      class="nav-item <?= $paginaActual === 'usuarios' ? 'active' : '' ?>"
    >
      <i class="ti ti-users" aria-hidden="true"></i>
      Usuarios
    </a>

    <a
      href="<?= URL_BASE ?>administrador/categorias"
      class="nav-item <?= $paginaActual === 'categorias' ? 'active' : '' ?>"
    >
      <i class="ti ti-tag" aria-hidden="true"></i>
      Categorías
    </a>

    <a
      href="<?= URL_BASE ?>administrador/publicaciones"
      class="nav-item <?= $paginaActual === 'publicaciones' ? 'active' : '' ?>"
    >
      <i class="ti ti-file-text" aria-hidden="true"></i>
      Publicaciones
    </a>

    <span class="nav-section nav-section-bottom">Sistema</span>

    <a href="<?= URL_BASE ?>" class="nav-item">
      <i class="ti ti-home" aria-hidden="true"></i>
      Ir al sitio
    </a>

    <a href="<?= URL_BASE ?>autenticacion/logout" class="nav-item nav-logout">
      <i class="ti ti-logout" aria-hidden="true"></i>
      Cerrar sesión
    </a>
  </nav>
</aside>

<style>
.admin-sidebar{width:210px;background:#fff;border-right:0.5px solid #e5e5e2;display:flex;flex-direction:column;padding:0;flex-shrink:0;min-height:calc(100vh - 60px)}
.sidebar-logo{padding:18px 16px 14px;border-bottom:0.5px solid #e5e5e2}
.sidebar-logo span{font-size:13px;font-weight:500;color:#1a1a1a;display:block}
.sidebar-logo small{font-size:11px;color:#aaa;margin-top:2px;display:block}
.admin-sidebar nav{display:flex;flex-direction:column;flex:1;padding:8px 0}
.nav-section{font-size:10px;color:#bbb;padding:10px 16px 4px;text-transform:uppercase;letter-spacing:.06em;display:block}
.nav-section-bottom{margin-top:auto}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 16px;font-size:13px;color:#666;text-decoration:none;border-left:2px solid transparent;transition:all .12s}
.nav-item:hover{background:#fafaf8;color:#1a1a1a}
.nav-item.active{background:#f0faf6;color:#1D9E75;border-left:2px solid #1D9E75;font-weight:500}
.nav-item i{font-size:16px}
.nav-logout{color:#A32D2D}
.nav-logout:hover{background:#FCEBEB}
</style>
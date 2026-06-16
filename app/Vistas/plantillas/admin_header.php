<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — TRUEKAPP</title>
  <link rel="stylesheet" href="<?= URL_BASE ?>recursos/css/admin.css">
</head>
<body class="admin-body">

<div class="admin-layout">

  <!-- ════════════════════════════════
       SIDEBAR
       ════════════════════════════════ -->
  <aside class="admin-sidebar">

    <div class="sidebar-brand">
      <div class="brand-name">TRUEKAPP</div>
      
      <div class="brand-sub">Panel de administración</div>
    </div>

    <div class="sidebar-group">
      <div class="sidebar-group-label">General</div>
      <nav class="sidebar-nav">
        <a href="#" class="nav-link active" data-section="resumen" aria-current="page">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
          </svg>
          Resumen
        </a>
      </nav>
    </div>

    <div class="sidebar-group">
      <div class="sidebar-group-label">Gestión</div>
      <nav class="sidebar-nav">
        <a href="#" class="nav-link" data-section="usuarios">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
          Usuarios
        </a>
        <a href="#" class="nav-link" data-section="categorias">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
            <line x1="7" y1="7" x2="7.01" y2="7"/>
          </svg>
          Categorías
        </a>
        <a href="#" class="nav-link" data-section="publicaciones">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
          </svg>
          Publicaciones
        </a>
      </nav>
    </div>

    <div class="sidebar-footer">
      <a href="<?= URL_BASE ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M19 12H5M12 5l-7 7 7 7"/>
        </svg>
        Volver al sitio
      </a>
    </div>

  </aside>

  <!-- ════════════════════════════════
       MAIN
       ════════════════════════════════ -->
  <div class="admin-main">

    <header class="admin-topbar">
      <div class="topbar-info">
        <div class="page-title" id="topbar-title">Resumen</div>
        <div class="page-sub"   id="topbar-sub">Vista general del marketplace</div>
      </div>
    </header>

    <main class="admin-content">
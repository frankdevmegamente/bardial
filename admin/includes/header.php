<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<script>
(function () {
  document.documentElement.classList.add('js');
  var theme = 'light';
  try {
    var saved = localStorage.getItem('bardial-theme');
    if (saved === 'dark' || saved === 'light') {
      theme = saved;
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      theme = 'dark';
    }
  } catch (e) {}
  document.documentElement.setAttribute('data-theme', theme);
})();
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?> — Bardial Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../assets/css/tokens.css">
<link rel="stylesheet" href="../assets/css/base.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
</head>
<body>

<!-- Overlay -->
<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
<div class="sidebar-brand">
<a href="index.php" aria-label="Bardial Admin">
  <img src="../assets/images/logo-curvas-01.png" alt="Bardial" class="brand-logo">
</a>
<small>Panel de Administración</small>
</div>
<nav class="sidebar-nav">
<div class="nav-section">Navegación</div>
<div class="nav-item">
<a class="nav-link <?php echo $activePage === 'dashboard' ? 'active' : ''; ?>" href="index.php">
<i class="bi bi-grid-1x2-fill"></i> Dashboard
</a>
</div>
<div class="nav-item">
<a class="nav-link <?php echo $activePage === 'properties' ? 'active' : ''; ?>" href="properties.php">
<i class="bi bi-building-fill"></i> Propiedades
</a>
</div>
<div class="nav-section">Gestión</div>
<div class="nav-item">
<a class="nav-link <?php echo $activePage === 'create' ? 'active' : ''; ?>" href="create.php">
<i class="bi bi-plus-circle-fill"></i> Añadir Propiedad
</a>
</div>
<div class="nav-section">Herramientas</div>
<div class="nav-item">
<a class="nav-link <?php echo $activePage === 'lonas' ? 'active' : ''; ?>" href="lonas.php">
<i class="bi bi-aspect-ratio"></i> Lonas
</a>
</div>
<div class="nav-item">
<a class="nav-link <?php echo $activePage === 'qr' ? 'active' : ''; ?>" href="qr.php">
<i class="bi bi-qr-code-scan"></i> Códigos QR
</a>
</div>
</nav>
<div class="sidebar-footer">
<a class="nav-link" href="../index.php" target="_blank">
<i class="bi bi-box-arrow-up-right"></i> Ver sitio web
</a>
<a class="nav-link" href="logout.php">
<i class="bi bi-box-arrow-left"></i> Cerrar sesión
</a>
</div>
</aside>

<!-- Main -->
<div class="main-wrapper">
<header class="topbar">
<div class="d-flex align-items-center gap-3">
<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
<h1><?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?></h1>
</div>
<div class="topbar-user">
<button type="button" class="theme-toggle" id="adminThemeToggle" aria-label="Cambiar tema">
  <i class="bi bi-moon-stars icon-moon"></i>
  <i class="bi bi-sun icon-sun"></i>
</button>
<span class="d-none d-md-inline text-muted small fw-medium"><?php echo htmlspecialchars($_SESSION['admin_user'] ?? 'Admin'); ?></span>
<div class="avatar"><?php echo strtoupper(($_SESSION['admin_user'] ?? 'A')[0]); ?></div>
<a href="logout.php" class="btn btn-outline-modern btn-sm px-3 d-none d-md-inline-flex" title="Cerrar sesión" aria-label="Cerrar sesión">
<i class="bi bi-box-arrow-right me-1"></i> Salir
</a>
</div>
</header>

<div class="main-content">

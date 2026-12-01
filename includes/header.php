<?php
$basePath = $basePath ?? './';
$paginaActual = $paginaActual ?? 'inicio';
$tituloPagina = $tituloPagina ?? 'BookManager';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina) ?> | BookManager</title>
    <link href="<?= $basePath ?>assets/css/styles.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .card-kpi { border: none; border-left: 4px solid #0d6efd; box-shadow: 0 0.15rem 1rem rgba(0,0,0,0.08); }
        .card-kpi.kpi-success { border-left-color: #198754; }
        .card-kpi.kpi-info { border-left-color: #0dcaf0; }
    </style>
</head>
<body class="sb-nav-fixed">
    <!-- Barra Superior (SB Admin) -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3 fw-bold" href="<?= $basePath ?>index.php">
            <i class="bi bi-book-half me-2"></i>BookManager
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button">
            <i class="bi bi-list fs-4"></i>
        </button>
        <div class="ms-auto me-3 text-white-50 small d-none d-md-block">
            Sistema de Gestión de Librería
        </div>
    </nav>

    <div id="layoutSidenav">
        <!-- Menú Lateral (SB Admin) -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Principal</div>
                        <a class="nav-link <?= $paginaActual === 'inicio' ? 'active' : '' ?>" href="<?= $basePath ?>index.php">
                            <div class="sb-nav-link-icon"><i class="bi bi-speedometer2"></i></div>
                            Inicio
                        </a>

                        <div class="sb-sidenav-menu-heading">Módulos</div>
                        <a class="nav-link <?= $paginaActual === 'tiendas' ? 'active' : '' ?>" href="<?= $basePath ?>views/tiendas/index.php">
                            <div class="sb-nav-link-icon"><i class="bi bi-shop"></i></div>
                            Tiendas
                        </a>
                        <a class="nav-link <?= $paginaActual === 'titulos' ? 'active' : '' ?>" href="<?= $basePath ?>views/titulos/index.php">
                            <div class="sb-nav-link-icon"><i class="bi bi-journal-bookmark"></i></div>
                            Títulos
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Tecnología:</div>
                    PHP 8 + PDO + MySQL
                </div>
            </nav>
        </div>

        <!-- Contenido Principal -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4 py-4">
                    <h1 class="h3 mb-4 text-gray-800 fw-bold"><?= htmlspecialchars($tituloPagina) ?></h1>
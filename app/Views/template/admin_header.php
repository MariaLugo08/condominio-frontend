<?php
/**
 * @file admin_header.php
 * @description Componente maestro de cabecera y navegación lateral (Sidebar) para el panel administrativo.
 * @version 1.2.0 - Bootstrap 5.3.3 & Arquitectura Camaleónica (Variables CSS).
 */

$color_primario_render = $color_primario_custom ?? '#1F4E56';
$color_acento_render = $color_acento_custom ?? '#C59B4E';
$nombre_condominio_render = $nombre_condominio_custom ?? 'Ágora App';
$logo_condominio_render = $logo_condominio_custom ?? base_url('img/logo-white.png');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - <?= htmlspecialchars($nombre_condominio_render) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --color-primario-custom: <?= $color_primario_render ?>;
        --color-acento-custom: <?= $color_acento_render ?>;
    }
    </style>

    <link rel="stylesheet" href="<?= base_url('css/admin_global.css') ?>">

    <?php if (isset($pagina_actual) && !empty($pagina_actual)): ?>
        <link rel="stylesheet" href="<?= base_url('css/' . $pagina_actual . '.css') ?>">
    <?php endif; ?>
</head>
<body class="bg-light">

    <div class="d-flex min-vh-100 flex-column flex-md-row">
        
        <nav class="sidebar-agora text-white p-3 d-flex flex-column flex-shrink-0" style="width: 100%; max-width: 280px;" aria-label="Navegación principal del panel">
            
            <div class="d-flex align-items-center justify-content-center py-4 border-bottom border-white border-opacity-10 mb-4 gap-2">
                <img src="<?= $logo_condominio_render ?>" alt="Logo Condominio" class="img-fluid" style="max-height: 40px; object-fit: contain;">
                <span class="fs-5 fw-bold tracking-tight text-uppercase text-truncate" style="max-width: 180px;">
                    <?= htmlspecialchars($nombre_condominio_render) ?>
                </span>
            </div>

            <ul class="nav nav-pills flex-column mb-auto gap-1">
                <li class="nav-item">
                    <a href="<?= base_url('index.php/admin/apartamentos') ?>" class="nav-link text-white text-opacity-75 d-flex align-items-center py-2.5 px-3 rounded-3 <?= ($pagina_actual == 'admin_apartamentos') ? 'active custom-active' : ''; ?>">
                        <i class="bi bi-building me-2.5 fs-5"></i> Apartamentos
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('index.php/admin/cartelera') ?>" class="nav-link text-white text-opacity-75 d-flex align-items-center py-2.5 px-3 rounded-3 <?= ($pagina_actual == 'admin_cartelera') ? 'active custom-active' : ''; ?>">
                        <i class="bi bi-megaphone me-2.5 fs-5"></i> Cartelera Digital
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('index.php/admin/finanzas_pago') ?>" class="nav-link text-white text-opacity-75 d-flex align-items-center py-2.5 px-3 rounded-3 <?= ($pagina_actual == 'admin_finanzas_pago') ? 'active custom-active' : ''; ?>">
                        <i class="bi bi-shield-check me-2.5 fs-5"></i> Validar Pagos
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('index.php/admin/finanzas_cobro') ?>" class="nav-link text-white text-opacity-75 d-flex align-items-center py-2.5 px-3 rounded-3 <?= ($pagina_actual == 'admin_finanzas_cobro') ? 'active custom-active' : ''; ?>">
                        <i class="bi bi-receipt me-2.5 fs-5"></i> Generar Cobros
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('index.php/admin/planes') ?>" class="nav-link text-white text-opacity-75 d-flex align-items-center py-2.5 px-3 rounded-3 <?= ($pagina_actual == 'admin_planes') ? 'active custom-active' : ''; ?>">
                        <i class="bi bi-credit-card me-2.5 fs-5"></i> Mi Plan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('index.php/admin/marca_blanca') ?>" class="nav-link text-white text-opacity-75 d-flex align-items-center py-2.5 px-3 rounded-3 <?= ($pagina_actual == 'admin_marca_blanca') ? 'active custom-active' : ''; ?>">
                        <i class="bi bi-palette me-2.5 fs-5"></i> Marca Blanca
                    </a>
                </li>
            </ul>

            <div class="border-top border-white border-opacity-10 pt-3 mt-3">
                <a href="<?= base_url('index.php/auth/logout') ?>" class="nav-link text-white text-opacity-50 d-flex align-items-center py-2 px-3 rounded-3 hover-danger transition-all">
                    <i class="bi bi-box-arrow-left me-2.5"></i> Cerrar Sesión
                </a>
            </div>
        </nav>

        <div class="flex-grow-1 overflow-auto">
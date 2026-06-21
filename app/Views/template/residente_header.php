<?php
/**
 * @file residente_header.php
 * @description Cabecera estructural modular con soporte para variables vivas de Marca Blanca.
 */
$color_primario_render = $color_primario_custom ?? '#1F4E56';
$color_acento_render = $color_acento_custom ?? '#C59B4E';
$logo_condominio_render = $logo_condominio_custom ?? base_url('img/logo-white.png');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ágora - Portal Residencial</title>
    
    <!-- Bootstrap 5.3.3, Fuentes e Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Inyección dinámica de variables CSS para mutación en tiempo real -->
    <style>
    :root {
        --color-primario-custom: <?= $color_primario_render ?>;
        --color-acento-custom: <?= $color_acento_render ?>;
    }
    </style>

    <!-- Hojas de Estilos: Primero la Global, luego la Específica -->
    <link rel="stylesheet" href="<?= base_url('css/residente_global.css') ?>">
    <?php if (isset($pagina_actual) && !empty($pagina_actual)): ?>
        <link rel="stylesheet" href="<?= base_url('css/' . $pagina_actual . '.css') ?>">
    <?php endif; ?>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark py-3 shadow-sm" style="background-color: var(--color-primario-custom) !important;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= base_url('index.php/residente/dashboard') ?>">
                <img src="<?= $logo_condominio_render ?>" alt="Logo" style="max-height: 35px; object-fit: contain;">
                <span class="text-uppercase fs-6 tracking-wider text-white"><?= $nombre_condominio_custom ?? 'Ágora' ?></span>
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <!-- Información de ubicación del residente en sesión -->
                <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-10 px-3 py-2 rounded-pill small">
                    <i class="bi bi-geo-alt-fill me-1"></i> Apto. 4B — Torre A
                </span>
            </div>
        </div>
    </nav>
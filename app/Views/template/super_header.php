<?php
/**
 * @file super_header.php
 * @description Cabecera estructural para el panel de control del Súper Usuario (Ágora Core).
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SúperAdmin - Ágora Core Platform</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="<?= base_url('css/super_global.css') ?>">

    <?php if (isset($pagina_actual) && !empty($pagina_actual)): ?>
        <link rel="stylesheet" href="<?= base_url('css/' . $pagina_actual . '.css') ?>">
    <?php endif; ?>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark navbar-super py-3 shadow">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="#">
            <span class="bg-primary text-white px-2 py-1 rounded fs-6"><i class="bi bi-shield-fill-check"></i></span>
            <span class="tracking-wider">AGORA <span class="text-primary small fw-normal">CORE</span></span>
        </a>
        
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-danger rounded-pill px-3 py-2 small tracking-wide text-uppercase">
                <i class="bi bi-person-badge-fill me-1"></i> Súper Root
            </span>
            <a href="<?= base_url('index.php/auth/logout') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                Salir <i class="bi bi-box-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</nav>

<div class="min-vh-100">
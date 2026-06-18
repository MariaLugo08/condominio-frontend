<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ágora - Portal Residencial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <?php if (isset($pagina_actual)): ?>
        <link rel="stylesheet" href="../../public/css/<?php echo $pagina_actual; ?>.css">
    <?php endif; ?>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-agora py-3" role="navigation">
        <div class="container">
            <a class="navbar-brand brand-agora" href="dashboard.php">
                <span style="color: #D97706;">Á</span>GORA
            </a>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary small">Apto. 4B — Torre A</span>
                </div>
            </div>
        </div>
    </nav>
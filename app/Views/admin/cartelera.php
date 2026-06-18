<?php 
    include 'comandos_cartelera.php';
    $pagina_actual = 'admin_cartelera'; // Llama a public/css/admin_cartelera.css
    include('../template/admin_header.php'); 
?>

<main class="p-5" role="main">
    <header class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-5 border-bottom pb-4">
        <div>
            <h1 class="fw-bold h3 text-dark mb-1">Tablón de Anuncios</h1>
            <p class="text-secondary small mb-0">Gestiona los comunicados activos que visualizan los residentes.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-agora-admin text-white rounded-pill px-4 py-2 small shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoAnuncio">
                <i class="bi bi-plus-lg me-1"></i> Añadir Anuncio
            </button>
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 small" data-bs-toggle="modal" data-bs-target="#modalHistorial">
                <i class="bi bi-clock-history me-1"></i> Ver Historial
            </button>
        </div>
    </header>

    <section class="row g-4" aria-label="Anuncios activos">
        <?php 
        $hay_activos = false;
        foreach ($_SESSION['anuncios'] as $anuncio): 
            if ($anuncio['estado'] === 'publicado'): 
                $hay_activos = true;
        ?>
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card h-100 anuncio-card border-0 border-start border-warning border-3 shadow-sm bg-white rounded-4 overflow-hidden">
                    <a href="?eliminar_id=<?= $anuncio['id'] ?>" class="btn-eliminar" title="Eliminar anuncio">&times;</a>
                    <div class="card-body pt-4 pe-4">
                        <h2 class="h5 fw-bold text-dark pe-3 mb-2"><?= htmlspecialchars($anuncio['titulo']) ?></h2>
                        <p class="text-secondary small lh-base"><?= nl2br(htmlspecialchars($anuncio['descripcion'])) ?></p>
                    </div>
                </article>
            </div>
        <?php 
            endif; 
        endforeach; 

        if (!$hay_activos): 
        ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-megaphone text-muted fs-1 d-block mb-2"></i>
                <p class="text-secondary fs-5">No hay anuncios publicados en este momento.</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<div class="modal fade" id="modalNuevoAnuncio" tabindex="-1" aria-labelledby="modalNuevoAnuncioLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalNuevoAnuncioLabel">Publicar Nuevo Anuncio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body px-4">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="titulo" name="titulo" required placeholder="Título">
                        <label for="titulo">Título del Anuncio *</label>
                    </div>
                    <div class="form-floating mb-2">
                        <textarea class="form-control" id="descripcion" name="descripcion" style="height: 120px" required placeholder="Descripción"></textarea>
                        <label for="descripcion">Descripción detallada *</label>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="submit" name="crear_anuncio" class="btn btn-agora-admin text-white w-100 py-2.5 rounded-3 fw-medium">
                        <i class="bi bi-send me-1"></i> Publicar en Cartelera
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHistorial" tabindex="-1" aria-labelledby="modalHistorialLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modalHistorialLabel">Historial de Anuncios</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4">
                <?php if (empty($_SESSION['anuncios'])): ?>
                    <p class="text-muted text-center py-3">No hay registros guardados en la sesión.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($_SESSION['anuncios'] as $anuncio): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <span class="text-truncate text-dark small fw-medium" style="max-width: 70%;">
                                    <?= htmlspecialchars($anuncio['titulo']) ?>
                                </span>
                                <?php if ($anuncio['estado'] === 'publicado'): ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success px-2.5 py-1 small">Activo</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-danger-subtle text-danger px-2.5 py-1 small">Borrado</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include('../template/admin_footer.php'); ?>
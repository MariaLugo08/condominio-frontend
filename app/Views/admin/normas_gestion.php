<?php 
    /**
     * @file normas_gestion.php
     * @description Panel de administración para redactar, editar y publicar el reglamento interno.
     */
    echo view('template/admin_header', ['pagina_actual' => 'admin_normas']); 
?>

<main class="container my-5" role="main">
    <!-- Enlace de retorno rápido -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="<?= base_url('index.php/admin/dashboard') ?>" class="text-decoration-none text-secondary small d-inline-flex align-items-center mb-3">
                <i class="bi bi-arrow-left me-2"></i> Volver al Panel
            </a>
            <h1 class="fw-bold h3 text-dark">Gestión del Reglamento Interno</h1>
            <p class="text-secondary small">Redacta o actualiza las normas de convivencia. Los cambios se reflejarán inmediatamente en el portal de los residentes.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- FORMULARIO DE EDICIÓN / PUBLICACIÓN -->
        <div class="col-12 col-lg-5">
            <div class="card card-agora-form p-4 shadow-sm">
                <h2 class="fw-bold h5 text-dark mb-4">
                    <i class="bi bi-pencil-square me-2 text-warning"></i>Publicar Nueva Norma
                </h2>
                
                <form action="<?= base_url('index.php/admin/guardar_norma') ?>" method="POST">
                    <!-- Campo oculto por si estás editando una norma existente -->
                    <input type="hidden" id="normaId" name="id_norma" value="">

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="tituloNorma" name="titulo" placeholder="Ej: 1. Horarios de Ruidos" required>
                        <label for="tituloNorma">Título de la Norma / Sección *</label>
                    </div>

                    <div class="form-floating mb-4">
                        <!-- El textarea se deja con buen espacio de altura para redacciones largas -->
                        <textarea class="form-control" id="contenidoNorma" name="contenido" placeholder="Redacte el cuerpo de la norma..." style="height: 200px" required></textarea>
                        <label for="contenidoNorma">Contenido Detallado *</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-agora-primary w-100 py-2.5 rounded-pill shadow-sm fw-medium">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Publicar Norma
                        </button>
                        <button type="reset" onclick="limpiarFormulario()" class="btn btn-light rounded-pill px-3 border" title="Limpiar formulario">
                            <i class="bi bi-eraser-fill text-secondary"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- VISTA PREVIA Y LISTADO DE NORMAS ACTUALES -->
        <div class="col-12 col-lg-7">
            <div class="card card-agora-form p-4 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h2 class="fw-bold h5 text-dark m-0">Reglamento Publicado</h2>
                    <span class="badge bg-light text-dark border px-2.5 py-1 rounded-pill small">Modo Editor</span>
                </div>

                <!-- Lista de normas con acciones de edición y borrado -->
                <div class="d-flex flex-column gap-3">
                    
                    <!-- Tarjeta de ejemplo de norma controlada -->
                    <div class="p-3 border rounded-3 bg-light bg-opacity-50">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="h6 fw-bold text-dark mb-0">1. Horarios de Ruidos y Fiestas</h3>
                            <div class="btn-group shadow-sm rounded-pill bg-white">
                                <!-- Botón para cargar datos en el formulario mediante JS -->
                                <button type="button" onclick="cargarNorma(1, '1. Horarios de Ruidos y Fiestas', 'Se prohíben ruidos molestos, reparaciones y música a alto volumen...')" class="btn btn-sm btn-light border-0 py-1 px-2.5 rounded-start-pill" title="Editar">
                                    <i class="bi bi-pencil text-primary"></i>
                                </button>
                                <a href="<?= base_url('index.php/admin/eliminar_norma/1') ?>" onclick="return confirm('¿Seguro que deseas eliminar esta norma?')" class="btn btn-sm btn-light border-0 py-1 px-2.5 rounded-end-pill" title="Eliminar">
                                    <i class="bi bi-trash text-danger"></i>
                                </a>
                            </div>
                        </div>
                        <p class="text-secondary small mb-0 font-monospace" style="font-size: 0.85rem;">
                            Se prohíben ruidos molestos, reparaciones y música a alto volumen de lunes a viernes desde las 10:00 PM hasta las 8:00 AM...
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>

<script>
/**
 * @function cargarNorma
 * @description Pasa los datos de una norma publicada de vuelta al formulario para su actualización.
 */
function cargarNorma(id, titulo, contenido) {
    document.getElementById('normaId').value = id;
    document.getElementById('tituloNorma').value = titulo;
    document.getElementById('contenidoNorma').value = contenido;
    
    // Cambia el enfoque visual al campo de texto
    document.getElementById('tituloNorma').focus();
}

function limpiarFormulario() {
    document.getElementById('normaId').value = '';
}
</script>

<?php echo view('template/admin_footer'); ?>
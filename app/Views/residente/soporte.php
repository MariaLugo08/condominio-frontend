<?php 
    /**
     * @file soporte.php
     * @description Gestión y reporte de incidencias o fallas en áreas comunes del condominio.
     */
    echo view('template/residente_header', ['pagina_actual' => 'residente_soporte']); 
?>

<main class="container my-5" role="main">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold h3 text-dark">Soporte y Reportes</h1>
            <p class="text-secondary small">Informa sobre averías o incidencias en las instalaciones para coordinar su reparación con el administrador.</p>
        </div>
    </div>

    <div class="row g-4">
        <section class="col-12 col-lg-4" aria-labelledby="crear-ticket">
            <div class="card-agora-form p-4 shadow-sm">
                <h2 id="crear-ticket" class="fw-bold h5 text-dark mb-4">
                    <i class="bi bi-patch-exclamation me-2 text-danger"></i>Nueva Incidencia
                </h2>
                
                <form action="<?= base_url('index.php/residente/procesar_ticket') ?>" method="POST">
                    <div class="form-floating mb-3">
                        <select class="form-select" id="categoriaIncidencia" name="categoria" required>
                            <option value="" selected disabled>Selecciona una opción</option>
                            <option value="1">Ascensores / Elevadores</option>
                            <option value="2">Infraestructura / Fachada</option>
                            <option value="3">Iluminación Áreas Comunes</option>
                            <option value="4">Sistemas Hidráulicos</option>
                        </select>
                        <label for="categoriaIncidencia">Área del Problema *</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="asuntoTicket" name="asunto" placeholder="Asunto" required>
                        <label for="asuntoTicket">Asunto Breve *</label>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <textarea class="form-control" id="detallesTicket" name="descripcion" placeholder="Detalles" style="height: 120px" required></textarea>
                        <label for="detallesTicket">Descripción Detallada *</label>
                    </div>
                    
                    <button type="submit" class="btn btn-agora-primary w-100 py-2.5 rounded-pill shadow-sm fw-medium">
                        <i class="bi bi-send-plus me-1"></i> Abrir Ticket
                    </button>
                </form>
            </div>
        </section>

        <section class="col-12 col-lg-8" aria-labelledby="historial-tickets">
            <div class="card-agora-form p-4 shadow-sm">
                <h2 id="historial-tickets" class="fw-bold h5 text-dark mb-4">Tus Reportes Enviados</h2>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-dark mb-0">
                        <thead class="table-light small text-uppercase text-secondary opacity-75">
                            <tr>
                                <th scope="col" class="ps-3 border-0">ID</th>
                                <th scope="col" class="border-0">Asunto / Incidencia</th>
                                <th scope="col" class="border-0">Estatus</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <tr class="transition-all">
                                <td class="fw-bold ps-3">#0421</td>
                                <td>
                                    <span class="d-block text-dark fw-medium">Falla en la botonera del Ascensor B</span>
                                    <span class="text-secondary fs-8">Área: Ascensores — Reportado el 19/06/2026</span>
                                </td>
                                <td><span class="badge rounded-pill bg-warning-subtle text-warning text-dark px-2.5 py-1.5 fw-semibold">Abierto</span></td>
                            </tr>
                            <tr class="transition-all">
                                <td class="fw-bold ps-3">#0394</td>
                                <td>
                                    <span class="d-block text-dark fw-medium">Filtración de agua en estacionamiento S1</span>
                                    <span class="text-secondary fs-8">Área: Infraestructura — Resuelto el 12/06/2026</span>
                                </td>
                                <td><span class="badge rounded-pill bg-success-subtle text-success px-2.5 py-1.5 fw-semibold">Resuelto</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</main>

<?php echo view('template/residente_footer'); ?>
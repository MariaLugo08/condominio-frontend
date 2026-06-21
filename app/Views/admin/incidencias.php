<?php 
    /**
     * @file incidencias.php
     * @description Consola de administración de reclamos y soporte técnico del edificio.
     */
    echo view('template/admin_header', ['pagina_actual' => 'admin_incidencias']); 
?>
<main class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold h3 text-dark">Gestión de Incidencias</h1>
            <p class="text-secondary small">Monitorea, actualiza y resuelve los reportes de infraestructura hechos por los residentes.</p>
        </div>
    </div>

    <div class="card card-agora-form p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase opacity-75">
                    <tr>
                        <th>Residente</th>
                        <th>Incidencia</th>
                        <th>Estatus Actual</th>
                        <th class="text-end">Acciones de Gestión</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <!-- Fila de Ticket Nuevo -->
                    <tr>
                        <td>
                            <span class="d-block fw-bold text-dark">María Lugo</span>
                            <span class="text-muted fs-8">Apto. 4B — Torre A</span>
                        </td>
                        <td>
                            <span class="badge bg-danger mb-1">Nuevo</span>
                            <strong class="d-block text-dark">Falla en la botonera del Ascensor B</strong>
                            <span class="text-secondary d-block text-truncate" style="max-width: 300px;">El botón del piso 4 no enciende y se salta las paradas.</span>
                        </td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1.5 fw-semibold">Abierto</span>
                        </td>
                        <td class="text-end">
                            <form action="<?= base_url('index.php/admin/actualizar_ticket') ?>" method="POST" class="d-inline-flex gap-2">
                                <input type="hidden" name="ticket_id" value="421">
                                <button type="submit" name="nuevo_estado" value="proceso" class="btn btn-sm btn-warning text-dark rounded-pill px-3">
                                    <i class="bi bi-gear-fill me-1"></i> Atender
                                </button>
                                <button type="submit" name="nuevo_estado" value="resuelto" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="bi bi-check-lg me-1"></i> Resolver
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php echo view('template/admin_footer'); ?>
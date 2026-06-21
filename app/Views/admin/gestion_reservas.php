<?php 
    echo view('template/admin_header', ['pagina_actual' => 'admin_gestion_reservas']); 
?>
<main class="container my-5" role="main">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold h3 text-dark"><i class="bi bi-calendar-event-fill me-2 text-primary"></i>Control de Áreas Comunes</h1>
            <p class="text-secondary small">Aprueba o rechaza solicitudes de eventos de manera preventiva.</p>
        </div>
    </div>
    <div class="card card-agora-form p-4 shadow-sm border-0 bg-white rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-secondary opacity-75">
                    <tr>
                        <th class="ps-3">Residente / Unidad</th>
                        <th>Área Solicitada</th>
                        <th>Fecha del Evento</th>
                        <th>Estado</th>
                        <th class="text-end pe-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <tr>
                        <td class="ps-3">
                            <strong class="text-dark d-block">Carlos Mendoza</strong>
                            <span class="text-muted fs-8">Torre A — Apto 4B</span>
                        </td>
                        <td class="fw-semibold text-secondary">🎉 Salón de Fiesta Principal</td>
                        <td class="fw-medium text-dark">Sábado, 27 de Junio 2026</td>
                        <td><span class="badge bg-warning bg-opacity-10 text-warning px-2.5 py-1 rounded-pill fw-semibold">Pendiente</span></td>
                        <td class="text-end pe-3">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="javascript:void(0);" onclick="confirmarAccionReserva('<?= base_url('index.php/admin/aprobar_reserva/1') ?>', 'aprobar')" class="btn btn-sm btn-success rounded-pill px-3 fw-medium">Aprobar</a>
                                <a href="javascript:void(0);" onclick="confirmarAccionReserva('<?= base_url('index.php/admin/rechazar_reserva/1') ?>', 'rechazar')" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-medium">Rechazar</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php echo view('template/admin_footer'); ?>
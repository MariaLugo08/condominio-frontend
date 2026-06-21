<?php 
    /**
     * @file soporte_recibido.php
     * @description Consola de Súper Usuario para atender los tickets de soporte B2B con prioridades por plan.
     */
    echo view('template/super_header', ['pagina_actual' => 'super_soporte_recibido']); 
?>

<main class="container my-5" role="main">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="fw-bold h3 text-dark"><i class="bi bi-inboxes-fill me-2 text-primary"></i>Tickets de Soporte Global</h1>
            <p class="text-secondary small">Bandeja de entrada maestra. Los casos se atienden en orden estricto de prioridad según el plan de suscripción.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <select class="form-select rounded-pill shadow-sm" id="filtroPrioridad">
                <option value="todos">🔍 Mostrar todos los planes</option>
                <option value="oro">🥇 Prioridad Alta (Plan Oro)</option>
                <option value="plata">🥈 Prioridad Media (Plan Plata)</option>
                <option value="bronce">🥉 Prioridad Estándar (Plan Bronce)</option>
            </select>
        </div>
    </div>

    <div class="card card-agora-form p-4 shadow-sm border-0 bg-white rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaTicketsSoporte">
                <thead class="table-light small text-uppercase text-secondary opacity-75">
                    <tr>
                        <th class="ps-3">Condominio / Remitente</th>
                        <th>Prioridad de Plan</th>
                        <th>Caso / Requerimiento</th>
                        <th class="text-end pe-3">Acción</th>
                    </tr>
                </thead>
                <tbody class="small">
                    
                    <tr class="fila-ticket" data-plan="oro">
                        <td class="ps-3">
                            <strong class="text-dark d-block">Residencias El Ávila</strong>
                            <span class="text-muted fs-8">Admin: Ing. Alejandro Silva</span>
                        </td>
                        <td>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1.5 fw-bold">🥇 ORO VIP (24/7)</span>
                        </td>
                        <td>
                            <span class="badge bg-danger bg-opacity-10 text-danger mb-1 small fw-semibold">Bug Técnico</span>
                            <strong class="d-block text-dark">Caída del módulo de pasarela de pago</strong>
                            <p class="text-secondary mb-0 text-truncate" style="max-width: 300px;">Los residentes reportan que al subir el capture la página da error 500.</p>
                        </td>
                        <td class="text-end pe-3">
                            <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 fw-semibold shadow-sm"
                                    onclick="abrirModalAtencion(101, 'Residencias El Ávila', 'Caída del módulo de pasarela de pago')">
                                <i class="bi bi-lightning-charge-fill me-1 text-warning"></i> Atender ya
                            </button>
                        </td>
                    </tr>

                    <tr class="fila-ticket" data-plan="plata">
                        <td class="ps-3">
                            <strong class="text-dark d-block">Chacao Suites Condominio</strong>
                            <span class="text-muted fs-8">Admin: Lic. Elena Pérez</span>
                        </td>
                        <td>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1.5 fw-semibold">🥈 PLATA (Prioritaria)</span>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary mb-1 small fw-semibold">Duda de Registro</span>
                            <strong class="d-block text-dark">¿Cómo borro un apartamento duplicado?</strong>
                            <p class="text-secondary mb-0 text-truncate" style="max-width: 300px;">Registré dos veces la torre B apto 2 y no veo la opción de eliminar.</p>
                        </td>
                        <td class="text-end pe-3">
                            <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3"
                                    onclick="abrirModalAtencion(102, 'Chacao Suites Condominio', '¿Cómo borro un apartamento duplicado?')">
                                <i class="bi bi-reply-fill me-1"></i> Responder
                            </button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</main>

<div class="modal fade" id="modalResponderTicket" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white rounded-top-4 border-0 py-3">
                <h5 class="modal-title fw-bold h6"><i class="bi bi-chat-left-text-fill me-2 text-primary"></i>Mesa de Resolución de Conflictos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('index.php/superadmin/guardar_resolucion_ticket') ?>" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" id="ticketIdInput" name="ticket_id">
                    
                    <div class="mb-3 bg-light p-3 rounded-3 border">
                        <span class="text-muted fs-8 d-block">Cliente afectando:</span>
                        <strong id="modalClienteName" class="text-dark"></strong>
                        <span class="text-muted fs-8 d-block mt-2">Asunto:</span>
                        <span id="modalAsuntoText" class="text-secondary small fw-medium"></span>
                    </div>

                    <div class="form-floating">
                        <textarea class="form-control" id="respuestaSoporte" name="respuesta_texto" placeholder="Escribe la solución..." style="height: 140px" required></textarea>
                        <label for="respuestaSoporte">Escribe la respuesta oficial o solución técnica... *</label>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4 py-3">
                    <button type="button" class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">Enviar Solución Directa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php echo view('template/super_footer'); ?>
<?php 
    /**
     * @file reservar_area.php
     * @description Portal para que el residente solicite la reserva de áreas comunes con control de choque horario.
     */
    echo view('template/residente_header', ['pagina_actual' => 'residente_reservar_area']); 
?>

<main class="container my-5" role="main">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold h3 text-dark"><i class="bi bi-calendar2-check-fill me-2 text-primary"></i>Reservación de Áreas Comunes</h1>
            <p class="text-secondary small">Disfruta de las instalaciones de tu condominio. Selecciona el espacio y agenda tu evento.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="row row-cols-1 row-cols-md-2 g-3">
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white overflow-hidden card-area-seleccionable" data-area-id="1">
                        <div class="p-4 bg-primary bg-opacity-10 text-primary text-center">
                            <i class="bi bi-house-heart-fill display-5"></i>
                        </div>
                        <div class="card-body p-3">
                            <h3 class="h6 fw-bold text-dark mb-1">Salón de Fiesta Principal</h3>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0.5 fs-8 mb-2">Disponible</span>
                            <p class="text-muted small mb-0">Capacidad: 80 personas. Incluye aire acondicionado y baños privados.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white overflow-hidden card-area-seleccionable" data-area-id="2">
                        <div class="p-4 bg-warning bg-opacity-10 text-warning text-center">
                            <i class="bi bi-fire display-5"></i>
                        </div>
                        <div class="card-body p-3">
                            <h3 class="h6 fw-bold text-dark mb-1">Área de Parrilleras</h3>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0.5 fs-8 mb-2">Disponible</span>
                            <p class="text-muted small mb-0">Capacidad: 25 personas. Incluye mesones, caney y freezer corporativo.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-agora-form p-4 shadow-sm border-0 bg-white rounded-4">
                <h2 class="h6 fw-bold text-dark mb-4"><i class="bi bi-clock-history me-2 text-primary"></i>Solicitar una Fecha</h2>
                
                <div class="alert alert-danger d-none small rounded-3" id="alertaOcupado" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>¡Espacio Ocupado!</strong> Este día/horario ya fue reservado por otro apartamento.
                </div>

                <form action="<?= base_url('index.php/residente/guardar_reserva') ?>" method="POST" id="formReserva">
                    <div class="row g-3">
                        <div class="col-12 form-floating">
                            <select class="form-select" id="areaComun" name="area_id" required>
                                <option value="" selected disabled>¿Qué área deseas apartar?</option>
                                <option value="1">Salón de Fiesta Principal</option>
                                <option value="2">Área de Parrilleras</option>
                            </select>
                            <label for="areaComun" class="ms-2">Selecciona el Espacio *</label>
                        </div>

                        <div class="col-12 form-floating">
                            <input type="date" class="form-control" id="fechaReserva" name="fecha_evento" required>
                            <label for="fechaReserva" class="ms-2">Fecha del Evento *</label>
                        </div>

                        <div class="col-12 ps-3 my-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="switchTodoElDia" name="todo_el_dia" checked>
                                <label class="form-check-label small fw-semibold text-secondary" for="switchTodoElDia">Reservar todo el día</label>
                            </div>
                        </div>

                        <div class="col-12 d-none" id="bloqueHoras">
                            <div class="row g-2">
                                <div class="col-6 form-floating">
                                    <input type="time" class="form-control" id="horaInicio" name="hora_inicio">
                                    <label for="horaInicio" class="ms-2">Hora Inicio</label>
                                </div>
                                <div class="col-6 form-floating">
                                    <input type="time" class="form-control" id="horaFin" name="hora_fin">
                                    <label for="horaFin" class="ms-2">Hora Fin</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 form-floating">
                            <textarea class="form-control" id="motivo" name="observaciones" placeholder="Ej: Cumpleaños" style="height: 90px"></textarea>
                            <label for="motivo" class="ms-2">Breve descripción</label>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" id="btnEnviarReserva" class="btn btn-primary w-100 py-2.5 rounded-pill fw-semibold shadow-sm">
                                Enviar Solicitud de Reserva 📅
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php echo view('template/residente_footer'); ?>
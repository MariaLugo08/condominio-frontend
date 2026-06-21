<?php 
    /**
     * @file soporte.php
     * @description Panel de atención al cliente y soporte técnico para el Administrador según su plan.
     */
    // Simulamos que el backend nos pasa el plan actual del administrador logueado
    // Por ahora lo dejamos quemado en 'plata' para ver los estilos, luego ellos lo hacen dinámico
    $plan_actual = 'plata'; 
    
    echo view('template/admin_header', ['pagina_actual' => 'admin_soporte']); 
?>

<main class="container my-5" role="main">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold h3 text-dark"><i class="bi bi-headset me-2 text-primary"></i>Centro de Soporte Ágora</h1>
            <p class="text-secondary small">¿Tienes alguna duda con el sistema o un problema técnico? Envía un ticket directo al equipo Core.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- COLUMNA DEL FORMULARIO -->
        <div class="col-lg-7">
            <div class="card card-agora-form p-4 p-md-5 shadow-sm border-0 bg-white rounded-4">
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                    <h2 class="h5 fw-bold text-dark mb-0">Crear Ticket de Asistencia</h2>
                    
                    <!-- Badge dinámico basado en el plan -->
                    <?php if($plan_actual == 'bronce'): ?>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-semibold">🥉 Plan Bronce</span>
                    <?php elseif($plan_actual == 'plata'): ?>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-semibold">🥈 Plan Plata</span>
                    <?php elseif($plan_actual == 'oro'): ?>
                        <span class="badge bg-warning bg-opacity-15 text-warning-dark rounded-pill px-3 py-2 fw-semibold">🥇 Plan Oro VIP</span>
                    <?php endif; ?>
                </div>

                <form action="<?= base_url('index.php/admin/enviar_soporte') ?>" method="POST" class="needs-validation" novalidate>
                    <div class="row g-3">
                        
                        <!-- Categoría del Problema -->
                        <div class="col-12 form-floating">
                            <select class="form-select" id="categoria" name="categoria" required>
                                <option value="" selected disabled>Selecciona el motivo de tu consulta</option>
                                <option value="facturacion">Problema con mi Facturación / Plan</option>
                                <option value="bug">Falla técnica en la plataforma (Bug)</option>
                                <option value="registro">Duda con el registro de Residentes</option>
                                <option value="sugerencia">Sugerencia de nueva función</option>
                            </select>
                            <label for="categoria" class="ms-2">Motivo del Contacto *</label>
                            <div class="invalid-feedback small ps-2">Por favor, selecciona una categoría.</div>
                        </div>

                        <!-- Asunto Corto -->
                        <div class="col-12 form-floating">
                            <input type="text" class="form-control" id="asunto" name="asunto" placeholder="Ej: Error al cargar pago" required>
                            <label for="asunto" class="ms-2">Asunto Breve *</label>
                            <div class="invalid-feedback small ps-2">Escribe un asunto para tu mensaje.</div>
                        </div>

                        <!-- Mensaje Detallado -->
                        <div class="col-12 form-floating">
                            <textarea class="form-control" id="mensaje" name="mensaje" placeholder="Describe tu problema" style="height: 150px" required></textarea>
                            <label for="mensaje" class="ms-2">Describe detalladamente tu requerimiento... *</label>
                            <div class="invalid-feedback small ps-2">El mensaje no puede estar vacío.</div>
                        </div>

                        <!-- Botón de Envío -->
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-semibold shadow-sm">
                                Enviar Ticket al Equipo Core 🚀
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- COLUMNA DE INFORMACIÓN DEL NIVEL DE SOPORTE -->
        <div class="col-lg-5">
            <div class="card p-4 border-0 shadow-sm rounded-4 bg-light mb-4">
                <h3 class="h6 fw-bold text-dark mb-3"><i class="bi bi-shield-shaded me-2 text-primary"></i>Tu Acuerdo de Servicio (SLA)</h3>
                
                <div class="p-3 rounded-3 bg-white mb-3 border-start border-4 <?= ($plan_actual == 'bronce') ? 'border-secondary' : (($plan_actual == 'plata') ? 'border-success' : 'border-warning') ?>">
                    <span class="small text-muted d-block">Tiempo estimado de respuesta</span>
                    <span class="fw-bold text-dark fs-5">
                        <?php 
                            if($plan_actual == 'bronce') echo "Hasta 48 horas hábiles";
                            elseif($plan_actual == 'plata') echo "Menos de 24 horas";
                            else echo "Soporte VIP Inmediato (24/7)";
                        ?>
                    </span>
                </div>
                <p class="text-secondary small mb-0">Los Súper Usuarios atienden las solicitudes en cola dando prioridad estricta según el nivel del plan de tu condominio.</p>
            </div>

            <!-- Card de Historial Rápido (Simulado) -->
            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <h3 class="h6 fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2 text-secondary"></i>Últimos Tickets</h3>
                <div class="list-group list-group-flush small">
                    <div class="list-group-item px-0 py-2.5 bg-transparent border-0 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="d-block fw-semibold text-dark">Error en Reporte de Recibo</span>
                            <span class="text-muted fs-8">Enviado: Ayer</span>
                        </div>
                        <span class="badge bg-warning bg-opacity-10 text-warning px-2.5 py-1 rounded-pill">En Revisión</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Script rápido para activar las validaciones de Bootstrap -->
<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>

<?php echo view('template/admin_footer'); ?>
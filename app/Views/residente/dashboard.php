<?php 
    /**
     * @file dashboard.php
     * @description Panel principal de bienvenida e indicadores clave para el portal del residente.
     */
    echo view('template/residente_header', ['pagina_actual' => 'residente_dashboard']); 
?>

<main class="container my-5" role="main">
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="fw-bold text-dark h3">¡Hola, María!</h1>
            <p class="text-secondary small mb-0">Bienvenida al portal de copropietarios. Aquí tienes el resumen de tu propiedad al día de hoy.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card-estado-cuenta p-4 text-white mb-4 position-relative overflow-hidden shadow-sm">
                <div class="position-absolute end-0 bottom-0 opacity-10 me-n3 mb-n3" style="font-size: 8rem; line-height: 1;">
                    <i class="bi bi-wallet2"></i>
                </div>
                <span class="text-white text-opacity-75 small text-uppercase tracking-wider d-block mb-1">Monto Total a Pagar</span>
                <h2 class="fw-bold display-6 mb-3">$125.50</h2>
                <div class="pt-3 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center small">
                    <span class="text-white text-opacity-50">Próximo Vencimiento:</span>
                    <span class="fw-semibold bg-danger bg-opacity-25 text-warning px-2.5 py-1 rounded-pill">30 Jun, 2026</span>
                </div>
            </div>

            <h3 class="h6 fw-bold text-secondary text-uppercase tracking-wider mb-3">Acciones Disponibles</h3>
            <div class="d-flex flex-column gap-2">
                <a href="<?= base_url('index.php/residente/reportar_pago') ?>" class="btn-acceso-rapido d-flex align-items-center justify-content-between p-3 text-decoration-none shadow-sm transition-all">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-shape bg-light text-primary rounded-3 p-2"><i class="bi bi-credit-card-2-back fs-5"></i></div>
                        <span class="fw-medium text-dark">Reportar Transferencia</span>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
                
                <a href="<?= base_url('index.php/residente/soporte') ?>" class="btn-acceso-rapido d-flex align-items-center justify-content-between p-3 text-decoration-none shadow-sm transition-all">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-shape bg-light text-danger rounded-3 p-2"><i class="bi bi-exclamation-triangle fs-5"></i></div>
                        <span class="fw-medium text-dark">Reportar Incidencia Común</span>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h3 class="h6 fw-bold text-secondary text-uppercase tracking-wider m-0">Últimos Comunicados</h3>
                <span class="badge bg-light text-secondary border px-2.5 py-1 rounded-pill small">Cartelera</span>
            </div>

            <div class="d-flex flex-column gap-3">
                <article class="card-comunicado p-4 shadow-sm border-start border-danger border-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge rounded-pill badge-urgente px-2.5 py-1 font-semibold small">Corte Programado</span>
                        <time class="text-secondary small">Hoy, 2:30 PM</time>
                    </div>
                    <h4 class="h5 fw-bold text-dark">Mantenimiento de Bombas Hidroneumáticas</h4>
                    <p class="text-secondary small mb-0">Se informa que el suministro de agua se suspenderá temporalmente desde las 8:00 AM hasta las 12:00 PM debido a labores preventivas en la bomba principal de la Torre A.</p>
                </article>

                <article class="card-comunicado p-4 shadow-sm border-start border-warning-custom border-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge rounded-pill badge-comunidad px-2.5 py-1 font-semibold small">Asamblea</span>
                        <time class="text-secondary small">Ayer</time>
                    </div>
                    <h4 class="h5 fw-bold text-dark">Convocatoria a Junta Extraordinaria</h4>
                    <p class="text-secondary small mb-0">Estimados copropietarios, se les invita a la reunión presencial este viernes a las 7:00 PM en el salón de fiestas para discutir la actualización de las normas de convivencia del condominio.</p>
                </article>
            </div>
        </div>
    </div>
</main>

<?php echo view('template/residente_footer'); ?>
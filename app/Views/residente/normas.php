<?php 
    /**
     * @file normas.php
     * @description Visualización del reglamento interno en formato scannable.
     */
    echo view('template/residente_header', ['pagina_actual' => 'residente_normas']); 
?>
<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="mb-4 text-center">
                <i class="bi bi-journal-bookmark-fill text-warning fs-1"></i>
                <h1 class="fw-bold h3 text-dark mt-2">Normas de Convivencia</h1>
                <p class="text-secondary small">Reglamento interno oficial para garantizar la armonía en nuestra comunidad.</p>
            </div>

            <!-- Acordeón Bootstrap para lectura cómoda -->
            <div class="accordion shadow-sm rounded-4 overflow-hidden" id="accordionNormas">
                <div class="accordion-item border-0 mb-2 shadow-sm rounded-4">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#norma1">
                            <i class="bi bi-volume-mute me-2 text-danger"></i> 1. Horarios de Ruidos y Fiestas
                        </button>
                    </h2>
                    <div id="norma1" class="accordion-collapse collapse show" data-bs-parent="#accordionNormas">
                        <div class="accordion-body text-secondary small bg-white">
                            Se prohíben ruidos molestos, reparaciones y música a alto volumen de lunes a viernes desde las 10:00 PM hasta las 8:00 AM. Los fines de semana el horario de tranquilidad se extiende hasta las 10:00 AM.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item border-0 mb-2 shadow-sm rounded-4">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#norma2">
                            <i class="bi bi-p-circle me-2 text-primary"></i> 2. Uso del Estacionamiento
                        </button>
                    </h2>
                    <div id="norma2" class="accordion-collapse collapse" data-bs-parent="#accordionNormas">
                        <div class="accordion-body text-secondary small bg-white">
                            Cada copropietario debe usar exclusivamente su puesto asignado. Los puestos de visitantes son de uso temporal (máximo 4 horas continuas) y no pueden ser pernoctados sin autorización previa del Admin.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php echo view('template/residente_footer'); ?>
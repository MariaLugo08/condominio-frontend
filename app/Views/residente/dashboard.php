<?php 
    $pagina_actual = 'residente_dashboard'; // Conecta automáticamente con dashboard.css y dashboard.js
    include('../template/residente_header.php'); 
?>

<main class="container my-5" role="main">
    <div class="row g-5">
        
        <section class="col-12 col-lg-8" aria-labelledby="titulo-cartelera">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 id="titulo-cartelera" class="fw-bold h3 text-dark">Cartelera Comunitaria</h1>
                    <p class="text-secondary mb-0">Entérate de las últimas novedades de tu edificio.</p>
                </div>
                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-filter me-1"></i> Ver todo</button>
            </div>

            <div class="d-flex flex-column gap-4">
                
                <article class="card-comunicado p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge badge-urgente px-3 py-2 rounded-pill fw-semibold small">Urgente</span>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> Hoy, 09:30 AM</small>
                    </div>
                    <h2 class="h5 fw-bold text-dark mb-2">Corte programado de agua por mantenimiento</h2>
                    <p class="text-secondary small lh-base">
                        El servicio estará suspendido temporalmente mañana de 8:00 AM a 2:00 PM por limpieza de tanques hidroneumáticos. Agradecemos tomar sus previsiones.
                    </p>
                    <hr class="text-light-grid my-3">
                    <span class="text-dark small fw-medium"><i class="bi bi-person me-1"></i> Administración</span>
                </article>

                <article class="card-comunicado p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge badge-comunidad px-3 py-2 rounded-pill fw-semibold small">Comunidad</span>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> Hace 2 días</small>
                    </div>
                    <h2 class="h5 fw-bold text-dark mb-2">Convocatoria a Asamblea General Extraordinaria</h2>
                    <p class="text-secondary small lh-base">
                        Se convoca a todos los copropietarios a la reunión mensual que se llevará a cabo en el salón de fiestas este viernes a las 7:00 PM para votar el nuevo presupuesto de seguridad.
                    </p>
                    <hr class="text-light-grid my-3">
                    <span class="text-dark small fw-medium"><i class="bi bi-person me-1"></i> Junta de Condominio</span>
                </article>

            </div>
        </section>

        <aside class="col-12 col-lg-4" aria-labelledby="titulo-accesos">
            <h2 id="titulo-accesos" class="fw-bold h4 text-dark mb-4">Trámites y Consultas</h2>
            
            <div class="d-flex flex-column gap-3">
                <a href="reportar_pago.php" class="btn-acceso-rapido text-decoration-none d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-cash-coin me-2 text-warning"></i> Reportar un Pago</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>

                <a href="soporte.php" class="btn-acceso-rapido text-decoration-none d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-exclamation-triangle me-2 text-danger"></i> Crear Ticket de Soporte</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
            </div>

            <div class="card-estado-cuenta mt-4 p-4 text-white">
                <p class="text-uppercase small fw-bold text-white-50 mb-1">Tu Estado de Cuenta</p>
                <h3 class="fw-bold mb-3" style="color: #F59E0B;">$ 0.00</h3>
                <span class="badge bg-success rounded-pill px-3 py-1.5"><i class="bi bi-check-circle-fill me-1"></i> Al día</span>
            </div>
        </aside>

    </div>
</main>

<?php include('../template/residente_footer.php'); ?>
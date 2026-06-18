<?php 
    $pagina_actual = 'admin_finanzas_pago'; // Conecta con public/css/admin_finanzas_pago.css
    include('../template/admin_header.php'); 
?>

<main class="p-5" role="main">
    <div class="mb-4">
        <h1 class="fw-bold h3 text-dark">Administración de Pagos</h1>
        <p class="text-secondary mb-0">Valida los comprobantes de transferencias bancarias enviados por los residentes.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase small fw-bold text-secondary">
                        <tr>
                            <th class="ps-4 py-3">Propietario</th>
                            <th>Datos de Transferencia</th>
                            <th class="text-center">Comprobante</th>
                            <th class="text-center pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php include 'comandos_pago.php'; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include('../template/admin_footer.php'); ?>
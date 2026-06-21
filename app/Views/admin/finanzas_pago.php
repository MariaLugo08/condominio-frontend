<?php 
    /**
     * @file finanzas_pagos.php
     * @description Vista modular para la validación y auditoría de comprobantes de pago emitidos por los copropietarios.
     */
    echo view('template/admin_header', ['pagina_actual' => 'admin_finanzas_pago']); 
?>

<main class="p-5" role="main">
    <div class="mb-5 border-bottom pb-4">
        <h1 class="fw-bold h3 text-dark mb-1">Administración de Pagos</h1>
        <p class="text-secondary small mb-0">Valida los comprobantes de transferencias bancarias enviados por los residentes de la comunidad.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden border border-light">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 custom-table-admin">
                    <thead class="table-light text-uppercase small fw-bold text-secondary border-bottom">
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

<?php 
    echo view('template/admin_footer'); 
?>
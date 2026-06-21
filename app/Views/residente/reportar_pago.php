<?php 
    /**
     * @file reportar_pago.php
     * @description Formulario premium de carga de comprobantes.
     */
    echo view('template/residente_header', ['pagina_actual' => 'residente_reportar_pago']); 
?>

<main class="container my-5" role="main">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <a href="<?= base_url('index.php/residente/dashboard') ?>" class="text-decoration-none text-secondary small d-inline-flex align-items-center mb-4 transition-all">
                <i class="bi bi-arrow-left me-2"></i> Volver al Dashboard
            </a>

            <div class="mb-4">
                <h1 class="fw-bold h3 text-dark">Reportar Pago Mensual</h1>
                <p class="text-secondary">Adjunta la información correspondiente a tu transferencia bancaria para la auditoría del administrador.</p>
            </div>

            <div class="card-agora-form p-4 p-md-5">
                <form action="<?= base_url('index.php/residente/procesar_pago') ?>" method="POST" enctype="multipart/form-data">
                    <div class="row g-4">
                        <div class="col-12 col-md-6 form-floating">
                            <select class="form-select" id="bancoOrigen" name="banco" required>
                                <option value="" selected disabled>Selecciona tu banco</option>
                                <option value="1">Ágora Digital Bank</option>
                            </select>
                            <label for="bancoOrigen" class="ms-2">Banco Emisor</label>
                        </div>
                        <div class="col-12 col-md-6 form-floating">
                            <input type="text" class="form-control" id="numReferencia" name="referencia" placeholder="0000" required>
                            <label for="numReferencia" class="ms-2">Número de Referencia</label>
                        </div>
                        <div class="col-12">
                            <div class="dropzone-agora p-5 text-center shadow-sm" id="dropzoneContainer">
                                <i class="bi bi-cloud-arrow-up fs-1 text-secondary mb-2 d-block"></i>
                                <span class="d-block text-dark small fw-medium" id="dropzoneText">Arrastra tu captura aquí o haz clic para buscar</span>
                                <input type="file" id="fileComprobante" name="comprobante" class="d-none" accept="image/*,application/pdf" required>
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-agora-primary w-100 py-3 rounded-pill fs-5 shadow-sm">Enviar Reporte de Pago</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php echo view('template/residente_footer'); ?>
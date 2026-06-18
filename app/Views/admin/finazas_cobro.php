<?php 
    include 'comandos_cobro.php'; 
    $pagina_actual = 'admin_finanzas_cobro'; // Conecta con public/css/admin_finanzas_cobro.css
    include('../template/admin_header.php'); 
?>

<main class="p-5" role="main">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            
            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-<?php echo $tipo_alerta; ?> alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                    <i class="bi <?php echo ($tipo_alerta == 'success') ? 'bi-check-circle-fill me-2' : 'bi-exclamation-triangle-fill me-2'; ?>"></i>
                    <?php echo $mensaje; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h1 class="fw-bold h3 text-dark mb-2">Generar Cobro</h1>
                        <p class="text-secondary small">Rellene los datos para efectuar la facturación masiva del mes.</p>
                    </div>
                    
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        
                        <div class="form-floating mb-3">
                            <select class="form-select" id="mes" name="mes" required>
                                <option value="" disabled selected>Selecciona el mes</option>
                                <option value="Enero">Enero</option>
                                <option value="Febrero">Febrero</option>
                                <option value="Marzo">Marzo</option>
                                <option value="Abril">Abril</option>
                                <option value="Mayo">Mayo</option>
                                <option value="Junio">Junio</option>
                                <option value="Julio">Julio</option>
                                <option value="Agosto">Agosto</option>
                                <option value="Septiembre">Septiembre</option>
                                <option value="Octubre">Octubre</option>
                                <option value="Noviembre">Noviembre</option>
                                <option value="Diciembre">Diciembre</option>
                            </select>
                            <label for="mes">Mes de Cobro *</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" id="año" name="año" min="2026" max="2035" value="2026" required>
                            <label for="año">Año *</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="condominio" name="condominio" placeholder="Residencia" required>
                            <label for="condominio">Condominio / Edificio *</label>
                        </div>

                        <div class="input-group mb-4">
                            <span class="input-group-text bg-light text-secondary border-end-0" style="border-radius: 10px 0 0 10px;">$</span>
                            <div class="form-floating flex-grow-1">
                                <input type="number" step="0.01" class="form-control border-start-0" id="monto_base" name="monto_base" placeholder="0.00" style="border-radius: 0 10px 10px 0;" required>
                                <label for="monto_base">Monto Base de Gastos Globales *</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-agora-admin w-100 py-3 rounded-3 fw-medium fs-5 text-white shadow-sm">
                            <i class="bi bi-wallet2 me-2"></i> Efectuar Facturación Masiva
                        </button>

                    </form>
                </div>
            </div>
            
        </div>
    </div>
</main>

<?php include('../template/admin_footer.php'); ?>
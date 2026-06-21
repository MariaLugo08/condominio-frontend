<?php
/**
 * @file admin_footer.php
 * @description Cierre de etiquetas HTML y carga del script dinámico para el panel administrativo.
 */
?>
        </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if (isset($pagina_actual) && !empty($pagina_actual)): ?>
        <script src="<?= base_url('js/' . $pagina_actual . '.js') ?>"></script>
    <?php endif; ?>
</body>
</html>
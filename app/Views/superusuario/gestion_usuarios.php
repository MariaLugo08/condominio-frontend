<?php 
    /**
     * @file gestion_usuarios.php
     * @description Panel maestro para auditar, modificar y dar de baja Residentes, Administradores y Súper Usuarios.
     */
    echo view('template/super_header', ['pagina_actual' => 'super_gestion_usuarios']); 
?>

<main class="container my-5" role="main">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h1 class="fw-bold h3 text-dark"><i class="bi bi-people-fill me-2 text-primary"></i>Panel de Control de Cuentas</h1>
            <p class="text-secondary small">Administra los accesos globales del ecosistema. Modifica datos o da de baja perfiles del sistema.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="input-group shadow-sm rounded-pill overflow-hidden">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" id="searchGlobal" placeholder="Buscar por nombre, cédula o condominio...">
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4 border-bottom-0" id="gestionTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold text-secondary px-4 py-2.5" id="list-residente-tab" data-bs-toggle="tab" data-bs-target="#tab-residentes" type="button" role="tab">
                Residentes
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold text-secondary px-4 py-2.5" id="list-admin-tab" data-bs-toggle="tab" data-bs-target="#tab-administradores" type="button" role="tab">
                Administradores / Clientes
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold text-secondary px-4 py-2.5" id="list-super-tab" data-bs-toggle="tab" data-bs-target="#tab-superusuarios" type="button" role="tab">
                Súper Usuarios (Equipo)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="gestionTabsContent">
        
        <div class="tab-pane fade show active" id="tab-residentes" role="tabpanel">
            <div class="card card-agora-form p-4 shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 tabla-busqueda">
                        <thead class="table-light small text-uppercase text-secondary opacity-75">
                            <tr>
                                <th class="ps-3">Residente / Contacto</th>
                                <th>Identificación</th>
                                <th>Ubicación / Condominio</th>
                                <th class="text-end pe-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <tr>
                                <td class="ps-3">
                                    <span class="d-block fw-bold text-dark">Carlos Mendoza</span>
                                    <span class="text-muted fs-8"><i class="bi bi-envelope me-1"></i>carlos@email.com | <i class="bi bi-telephone me-1"></i>0412-5555555</span>
                                </td>
                                <td class="fw-medium text-secondary">V-12.345.678</td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2.5 py-1 mb-1 d-inline-block">Residencias El Ávila</span>
                                    <span class="d-block text-dark fw-medium">Torre A — Apto 4B</span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group shadow-sm rounded-pill bg-white">
                                        <button type="button" class="btn btn-sm btn-light border-0 py-2 px-3" 
                                                onclick="abrirModalEdicion('residente', 1, 'Carlos Mendoza', '12345678', '0412-5555555', 'carlos@email.com', 'Torre A — Apto 4B', '', '')" title="Modificar Datos">
                                            <i class="bi bi-pencil-square text-primary fs-6"></i>
                                        </button>
                                        <a href="<?= base_url('index.php/superadmin/eliminar_residente/1') ?>" onclick="return confirm('🚨 ¿Eliminar permanentemente a este residente?')" class="btn btn-sm btn-light border-0 py-2 px-3" title="Dar de Baja">
                                            <i class="bi bi-person-x-fill text-danger fs-6"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-administradores" role="tabpanel">
            <div class="card card-agora-form p-4 shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 tabla-busqueda">
                        <thead class="table-light small text-uppercase text-secondary opacity-75">
                            <tr>
                                <th class="ps-3">Administrador / Contacto</th>
                                <th>Identificación</th>
                                <th>Condominio / Suscripción</th>
                                <th class="text-end pe-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <tr>
                                <td class="ps-3">
                                    <span class="d-block fw-bold text-dark">Alejandro Silva</span>
                                    <span class="text-muted fs-8"><i class="bi bi-envelope me-1"></i>silva@email.com | <i class="bi bi-telephone me-1"></i>0424-1112233</span>
                                </td>
                                <td class="fw-medium text-secondary">V-15.666.777</td>
                                <td>
                                    <span class="d-block text-dark fw-bold">Residencias El Ávila</span>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-0.5">Plan Plata</span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group shadow-sm rounded-pill bg-white">
                                        <button type="button" class="btn btn-sm btn-light border-0 py-2 px-3" 
                                                onclick="abrirModalEdicion('admin', 12, 'Alejandro Silva', '15666777', '0424-1112233', 'silva@email.com', '', 'Residencias El Ávila', 'plata')" title="Modificar Datos">
                                            <i class="bi bi-pencil-square text-primary fs-6"></i>
                                        </button>
                                        <a href="<?= base_url('index.php/superadmin/eliminar_admin/12') ?>" onclick="return confirm('🚨 ¿Eliminar permanentemente esta administración? Se perderá el acceso de todo el edificio.')" class="btn btn-sm btn-light border-0 py-2 px-3" title="Eliminar Cliente">
                                            <i class="bi bi-building-dash text-danger fs-6"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-superusuarios" role="tabpanel">
            <div class="card card-agora-form p-4 shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 tabla-busqueda">
                        <thead class="table-light small text-uppercase text-secondary opacity-75">
                            <tr>
                                <th class="ps-3">Nombre / Contacto</th>
                                <th>Identificación</th>
                                <th>Área Operativa</th>
                                <th class="text-end pe-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <tr>
                                <td class="ps-3">
                                    <span class="d-block fw-bold text-dark">María Gómez</span>
                                    <span class="text-muted fs-8"><i class="bi bi-envelope me-1"></i>maria@agora.com</span>
                                </td>
                                <td class="fw-medium text-secondary">V-20.111.222</td>
                                <td><span class="badge bg-dark rounded-pill px-2.5 py-1">Front-End Architecture</span></td>
                                <td class="text-end pe-3">
                                    <div class="btn-group shadow-sm rounded-pill bg-white">
                                        <button type="button" class="btn btn-sm btn-light border-0 py-2 px-3" 
                                                onclick="abrirModalEdicion('super', 5, 'María Gómez', '20111222', '0414-9998877', 'maria@agora.com', '', '', '', 'Front-End Architecture')" title="Modificar Datos">
                                            <i class="bi bi-pencil-square text-primary fs-6"></i>
                                        </button>
                                        <button type="button" onclick="alert('No puedes auto-eliminarte del sistema por seguridad.')" class="btn btn-sm btn-light border-0 py-2 px-3 text-muted" title="Protegido">
                                            <i class="bi bi-lock-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>

<div class="modal fade" id="modalEditarUsuarioUniversal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white rounded-top-4 border-0 py-3">
                <h5 class="modal-title fw-bold h6" id="modalEdicionTitulo"><i class="bi bi-pencil-square me-2"></i>Modificar Perfil</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('index.php/superadmin/actualizar_usuario_global') ?>" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" id="editId" name="id_usuario">
                    <input type="hidden" id="editTipoRol" name="tipo_rol">
                    
                    <div class="row g-3">
                        <div class="col-12 form-floating">
                            <input type="text" class="form-control" id="editNombre" name="nombre" required>
                            <label class="ms-2">Nombre y Apellido Completo</label>
                        </div>
                        <div class="col-12 form-floating">
                            <input type="text" class="form-control" id="editCedula" name="cedula" required>
                            <label class="ms-2">Cédula de Identidad</label>
                        </div>
                        <div class="col-md-6 form-floating">
                            <input type="tel" class="form-control" id="editTelefono" name="telefono" required>
                            <label class="ms-2">Teléfono</label>
                        </div>
                        <div class="col-md-6 form-floating">
                            <input type="email" class="form-control" id="editCorreo" name="correo" required>
                            <label class="ms-2">Correo Electrónico</label>
                        </div>

                        <div class="col-12 form-floating" id="divInputApto">
                            <input type="text" class="form-control" id="editApto" name="departamento">
                            <label class="ms-2">Unidad / Apartamento</label>
                        </div>
                        <div class="col-12 form-floating" id="divInputCondominio">
                            <input type="text" class="form-control" id="editCondominio" name="nombre_condominio">
                            <label class="ms-2">Nombre del Condominio</label>
                        </div>
                        <div class="col-12 form-floating" id="divInputPlan">
                            <select class="form-select" id="editPlan" name="plan_id">
                                <option value="bronce">🥉 Plan Bronce</option>
                                <option value="plata">🥈 Plan Plata</option>
                                <option value="oro">🥇 Plan Oro</option>
                            </select>
                            <label class="ms-2">Plan Comercial</label>
                        </div>
                        <div class="col-12 form-floating" id="divInputArea">
                            <input type="text" class="form-control" id="editArea" name="area_desempeno">
                            <label class="ms-2">Área de Desempeño</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4 py-3">
                    <button type="button" class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php echo view('template/super_footer'); ?>
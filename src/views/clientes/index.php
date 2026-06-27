<?php $titulo = 'Clientes'; ?>

<?php require_once __DIR__ . '/../layout/header_admin.php'; ?>

<style>
    /* Overlay */
    .dir-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    /* Modal */
    .dir-modal {
        background: #fff;
        width: 95%;
        max-width: 900px;
        border-radius: 1rem;
        overflow: hidden;
        animation: dirFadeIn .25s ease;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    /* Header */
    .dir-modal-header {
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: #fff;
        padding: 1rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
    }

    .dir-modal-title {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .dir-modal-close {
        background: none;
        border: none;
        color: #fff;
        font-size: 1.2rem;
        cursor: pointer;
    }

    /* Body */
    .dir-modal-body {
        padding: 1.25rem;
        overflow-y: auto;
    }

    /* Footer */
    .dir-modal-footer {
        padding: 1rem 1.25rem;
        background: #f8f9fa;
        display: flex;
        justify-content: flex-end;
        gap: .5rem;
        flex-shrink: 0;
    }

    /* Cards */
    .dir-card-info {
        background: #f8f9fa;
        border: none;
        border-radius: .75rem;
    }

    .dir-card-info small {
        font-size: .7rem;
        color: #6c757d;
        text-transform: uppercase;
    }

    .dir-card-cliente {
        border-left: 5px solid #0d6efd;
        background: #f8f9fa;
        border-radius: .75rem;
    }

    /* Animación */
    @keyframes dirFadeIn {
        from {
            transform: scale(.95);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* Responsive */
    @media (max-width: 360px) {
        .dir-modal {
            height: auto;
            border-radius: 1rem;
            margin: 1rem;
        }
    }
</style>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php
    require_once __DIR__ . '/../layout/menu_admin.php';
    ?>

    <div class="contenido-main">

        <div id="div-contenido" class="container-fluid flex-grow-1">

            <div class="row">
                <div class="col-lg-2 mx-auto text-center">
                    <h2>Clientes</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <div class="row mb-1 border-bottom border-primary border-opacity-25">
                        <div class="col-lg-2 mb-1 align-items-center">
                            <button class="btncrear" onclick="open_popup('create')">Crear Cliente</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <div class="row mb-1 border-bottom border-primary border-opacity-25">
                        <div class="mb-1 d-flex align-items-center justify-content-end">
                            <div class="dropdown">
                                <button class="btn-exportar dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="bi bi-download me-2"></i>
                                    Exportar
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="exportar('pdf')">
                                            <i class="bi bi-file-earmark-pdf me-2"></i>
                                            Exportar a PDF
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="exportar('excel')">
                                            <i class="bi bi-file-earmark-excel me-2"></i>
                                            Exportar a Excel
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="table-contenido" class="row justify-content-center align-items-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <!-- Primera fila -->
                    <div class="row g-4">
                        <div class="col-lg-8 d-flex align-items-center">
                            <label for="num_registros" class="me-2">Mostrar:</label>
                            <select name="num_registros" id="num_registros" class="form-select select-ancho">
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <div class="ms-2">Registro</div>
                        </div>

                        <div class="col-lg-4 d-flex align-items-center justify-content-end">
                            <label for="campo" class="me-2">Buscar:</label>
                            <input type="text" name="campo" id="campo" class="form-control validar-contenido"
                                style="height: 35px !important;" maxlength="40">
                        </div>
                    </div>

                    <!-- Segunda fila -->
                    <div class="row py-4">
                        <div class="table-responsive">
                            <table id="table"
                                class="table-bordered table table-striped table-sm border-primary border-opacity-25">
                                <thead>
                                    <th class="text-nowrap sort asc">Nombre <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Apellido paterno <span class="sort-arrow">▼</span>
                                    </th>
                                    <th class="text-nowrap sort asc">Apellido materno <span class="sort-arrow">▼</span>
                                    </th>
                                    <th class="text-nowrap sort asc">RFC <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Dirección <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Teléfono <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Email <span class="sort-arrow">▼</span></th>
                                    <th></th>
                                </thead>

                                <!--cuerpo de la tabla. -->
                                <tbody id="tabla-tbody"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tercera fila -->
                    <div class="row">
                        <div class="col-lg-6 col-md-12 mb-2">
                            <p id="lbl-total"></p>
                        </div>
                        <div class="col-lg-6 col-md-12" id="nav-paginacion"></div>

                        <input type="hidden" id="pagina" value="1">
                        <input type="hidden" id="orderCol" value="0">
                        <input type="hidden" id="orderType" value="asc">
                    </div>
                </div>
            </div>

            <!--formulario-->
            <div id="custom-popup" class="popup">
                <div id="custom-alert-container"></div>
                <div id="contenedor-formulario" class="row justify-content-center mb-3">
                    <div class="col-lg-8 col-md-8 col-sm-10">
                        <div class="text-end mb-0">
                            <button type="button" onclick="close_popup()"
                                style="border: none; background: transparent; color: red; font-size: 3rem; cursor: pointer;">
                                &times; <!--símbolo de la 'X' -->
                            </button>
                        </div>
                        <form id="form" class="shadow">
                            <input type="hidden" id="id" name="id" value=''>
                            <input type="hidden" id="csrfToken" name="csrfToken"
                                value="<?= $_SESSION['csrf_token']; ?>">
                            <div class="mb-3">
                                <h6>Datos Personales</h6>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="nombre"
                                            name="nombre" required placeholder="" pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ ]{3,20}"
                                            maxlength="20">
                                        <label for="nombre">Nombre:</label>
                                        <div class="invalid-feedback">Ingresa un nombre válido (solo letras)</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="apellidoPaterno"
                                            name="apellidoPaterno" required placeholder=""
                                            pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ ]{3,20}" maxlength="20">
                                        <label for="apellidoPaterno">Apellido Paterno:</label>
                                        <div class="invalid-feedback">Ingresa un apellido paterno válido
                                            (solo letras)</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="apellidoMaterno"
                                            name="apellidoMaterno" required placeholder=""
                                            pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ ]{3,20}" maxlength="20">
                                        <label for="apellidoMaterno">Apellido Materno:</label>
                                        <div class="invalid-feedback">Ingresa un apellido materno válido
                                            (solo letras)</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="rfc" name="rfc"
                                            required placeholder=""
                                            pattern="^[A-ZÑ&]{3,4}[0-9]{2}(0[1-9]|1[0-2])(0[1-9]|[1-2][0-9]|3[0-1])[A-Z0-9]{3}$"
                                            minlength="12" maxlength="13">
                                        <label for="rfc">RFC:</label>
                                        <div class="invalid-feedback">Ingresa un RFC válido</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <h6>Dirección</h6>
                            </div>
                            <div class="row mb-2">

                                <div class="col-md-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="calle"
                                            name="calle" required placeholder=""
                                            pattern="^[a-zA-ZñÑáéíóúÁÉÍÓÚ0-9 ]{3,30}$" maxlength="30">
                                        <label for="calle">Calle:</label>
                                        <div class="invalid-feedback">Ingresa una calle válida</div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="numero"
                                            name="numero" required placeholder="" pattern="\d{1,4}" maxlength="4">
                                        <label for="numero">Número:</label>
                                        <div class="invalid-feedback">Ingresa un número válido</div>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="colonia"
                                            name="colonia" required placeholder="" pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ ]{3,30}"
                                            maxlength="30">
                                        <label for="colonia">Colonia:</label>
                                        <div class="invalid-feedback">Ingresa una colonia válida</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="municipio"
                                            name="municipio" required placeholder=""
                                            pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ ]{3,20}" maxlength="20">
                                        <label for="municipio">Municipio:</label>
                                        <div class="invalid-feedback">Ingresa un municipio válido</div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="estado"
                                            name="estado" required placeholder="" pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ ]{3,20}"
                                            maxlength="20">
                                        <label for="estado">Estado:</label>
                                        <div class="invalid-feedback">Ingresa un estado válido</div>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="cp" name="cp"
                                            required placeholder="" pattern="\d{5}" maxlength="5">
                                        <label for="cp">Código Postal:</label>
                                        <div class="invalid-feedback">Ingresa un código postal válido</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <h6>Datos de contacto</h6>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control validar-contenido" id="telefono"
                                            name="telefono" required placeholder="" pattern="\d{10}" maxlength="10">
                                        <label for="telefono">Teléfono:</label>
                                        <div class="invalid-feedback">Ingresa un teléfono válido</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" required
                                            placeholder="" pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$">
                                        <label for="email">Email:</label>
                                        <div class="invalid-feedback">Ingresa un email válido</div>
                                    </div>
                                </div>

                            </div>
                            <div class="d-flex gap-2 justify-content-end mt-4 mb-3">
                                <button id="btn-cancelar"
                                    class="btn btn-danger px-4 py-2 rounded-pill w-25">Cancelar</button>
                                <button type="submit" id="btn-submit"
                                    class="btn btn-primary px-4 py-2 rounded-pill w-25">Guardar</button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="dir-modal-overlay" id="dirModal">
            <div class="dir-modal">

                <div class="dir-modal-header">
                    <div class="dir-modal-title">
                        <i class="bi bi-geo-alt-fill"></i>
                        Dirección del cliente
                    </div>
                    <button class="dir-modal-close btn btn-outline-danger" onclick="cerrarDireccion()">✕</button>
                </div>


                <div class="dir-modal-body">
                    <!-- Cliente -->
                    <div class="card dir-card-cliente mb-3">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-person-circle text-primary fs-3 me-3"></i>
                            <div>
                                <small class="text-muted">Cliente</small>
                                <div class="fw-bold" id="modal-nombre-cliente"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Dirección -->
                    <div class="row g-3">
                        <div class="col-md-8 col-sm-8">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-signpost-2 text-primary me-2"></i>
                                        <small class="text-muted">Calle y Número</small>
                                    </div>
                                    <p class="mb-0 fw-medium">
                                        <span id="modal-calle"></span> <span id="modal-numero"
                                            class="text-primary fw-bold"></span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-4">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-mailbox text-primary me-2"></i>
                                        <small class="text-muted">CP</small>
                                    </div>
                                    <p class="mb-0 fw-bold text-primary fs-5" id="modal-cp"></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-building text-primary me-2"></i>
                                        <small class="text-muted">Colonia</small>
                                    </div>
                                    <p class="mb-0 fw-medium" id="modal-colonia"></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-pin-map text-primary me-2"></i>
                                        <small class="text-muted">Municipio</small>
                                    </div>
                                    <p class="mb-0 fw-medium" id="modal-municipio"></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-12">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-geo text-primary me-2"></i>
                                        <small class="text-muted">Estado</small>
                                    </div>
                                    <p class="mb-0 fw-medium" id="modal-estado"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="dir-modal-footer">
                    <button class="btn btn-outline-danger" onclick="cerrarDireccion()">Cerrar</button>

                </div>

            </div>
        </div>


    </div><!--fin contenedor principal-->

    <!--mantener fuera de cualquier otro div la ventana popup-->
    <div id="alert-popup" class="divPopup">

    </div>
    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>



    <!-- ... (carga de los scripts ) ... -->
    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/fetchForm.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/form_validation.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/clientes.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/dropdown.js"></script>



    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>
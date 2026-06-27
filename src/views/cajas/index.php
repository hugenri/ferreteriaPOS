<?php $titulo = 'Cajas'; ?>

<?php require_once __DIR__ . '/../layout/header_admin.php'; ?>


</head>

<body class="d-flex flex-column min-vh-100">
    <?php
    require_once __DIR__ . '/../layout/menu_admin.php';
    ?>

    <div class="contenido-main">

        <div id="div-contenido" class="container-fluid flex-grow-1">

            <div class="row">
                <div class="col-lg-2 mx-auto text-center">
                    <h2>Cajas</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <div class="row mb-1 border-bottom border-primary border-opacity-25">
                        <div class="col-lg-2 mb-1 align-items-center">
                            <button class="btncrear" onclick="open_popup()">Crear Caja</button>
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
                                style="height: 35px !important;" maxlength="20">
                        </div>
                    </div>

                    <!-- Segunda fila -->
                    <div class="row py-4">
                        <div class="table-responsive">
                            <table id="table"
                                class="table-bordered table table-striped table-sm border-primary border-opacity-25">
                                <thead>
                                    <th class="text-nowrap sort asc">Nombre <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Ubicación <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Observaciones <span class="sort-arrow">▼</span>
                                    </th>
                                    <th class="text-nowrap sort asc">Estado <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Fecha de creación <span class="sort-arrow">▼</span>
                                    </th>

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
                                &times; <!-- Botón de cierre -->
                            </button>
                        </div>
                        <form id="form" class="shadow">
                            <input type="hidden" id="id" name="id" value=''>
                            <input type="hidden" id="csrfToken" name="csrfToken"
                                value="<?= $_SESSION['csrf_token']; ?>">

                            <div class="mb-3">
                                <h4>Datos de la Caja</h4>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="nombreCaja"
                                            name="nombreCaja" required placeholder=""
                                            pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ0-9 ]{5,30}" maxlength="30">
                                        <label for="nombreCaja">Nombre de la Caja:</label>
                                        <div class="invalid-feedback">Ingresa un nombre válido (Solo Letras,
                                            números, entre 5 y 30 caracteres).</div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="ubicacion"
                                            name="ubicacion" required placeholder=""
                                            pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ ]{7,35}" maxlength="35">
                                        <label for="ubicacion">Ubicación:</label>
                                        <div class="invalid-feedback">Ingresa una ubicación válida (entre 7 y 35
                                            letras).</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control validar-contenido" id="descripcion"
                                            name="descripcion" required placeholder="" minlength="10" maxlength="100"
                                            rows="3"></textarea>
                                        <label for="descripcion">Descripción:</label>
                                        <div class="invalid-feedback">Ingresa una descripción válida (entre 10 y 100
                                            caracteres).</div>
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

            <div id="cash-register">
                <div class="row justify-content-center mb-3">
                    <div class="col-lg-8 col-md-8 col-sm-10">
                        <div class="text-end mb-0">
                            <button type="button" onclick="cerrar_formulario_apertura_caja()"
                                style="border: none; background: transparent; color: red; font-size: 3rem; cursor: pointer;">
                                &times; <!-- Botón de cierre -->
                            </button>
                        </div>

                        <!-- Pestañas -->
                        <ul class="nav nav-tabs mb-4" id="cashRegisterTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="open-tab" data-bs-toggle="tab"
                                    data-bs-target="#open" type="button" role="tab" aria-controls="open"
                                    aria-selected="true">Apertura de Caja</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="close-tab" data-bs-toggle="tab" data-bs-target="#close"
                                    type="button" role="tab" aria-controls="close" aria-selected="false">Cierre de
                                    Caja</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="movements-tab" data-bs-toggle="tab"
                                    data-bs-target="#movements" type="button" role="tab" aria-controls="movements"
                                    aria-selected="false">Registro de Movimientos</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history"
                                    type="button" role="tab" aria-controls="history" aria-selected="false">Historial de
                                    Movimientos</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="historial-arqueo-tab" data-bs-toggle="tab"
                                    data-bs-target="#historial-arqueo" type="button" role="tab"
                                    aria-controls="historial-arqueo" aria-selected="false">Historial de Apertura y
                                    Cierre</button>
                            </li>
                        </ul>

                        <!-- Contenido de las pestañas -->
                        <div class="tab-content" id="cashRegisterTabsContent">
                            <input type="hidden" id="idCaja" name="idCaja" value=''>
                            <input type="hidden" name="csrfToken" value="<?= $_SESSION['csrf_token']; ?>">
                            <!-- Pestaña de Apertura de Caja -->
                            <div class="tab-pane fade show active" id="open" role="tabpanel" aria-labelledby="open-tab">
                                <?php require_once __DIR__ . '/formCashRegister.php' ?>
                            </div>

                            <!-- Pestaña de Cierre de Caja -->
                            <div class="tab-pane fade" id="close" role="tabpanel" aria-labelledby="close-tab">
                                <?php require_once __DIR__ . '/formCloseCashRegister.php' ?>
                            </div>

                            <!-- Pestaña de Movimientos -->
                            <div class="tab-pane fade" id="movements" role="tabpanel" aria-labelledby="movements-tab">
                                <div class="row">
                                    <!-- Columna 1: Formulario de Nuevo Movimiento -->
                                    <div class="col-md-6">
                                        <div class="card shadow mb-4">
                                            <div class="card-body">
                                                <h5 class="card-title">Nuevo Movimiento</h5>
                                                <form id="formRegisterMovement">
                                                    <!-- Tipo de Movimiento -->
                                                    <div class="form-floating mb-3">
                                                        <select class="form-select" id="tipo_movimiento"
                                                            name="tipo_movimiento" required>
                                                            <option value="ingreso">Ingreso</option>
                                                            <option value="egreso">Egreso</option>
                                                        </select>
                                                        <label for="tipo_movimiento">Tipo de Movimiento:</label>
                                                        <div class="invalid-feedback">Selecciona un tipo de movimiento.
                                                        </div>
                                                    </div>

                                                    <!-- Monto -->
                                                    <div class="form-floating mb-4">
                                                        <input type="text" class="form-control validar-contenido"
                                                            id="monto_movimiento" name="monto_movimiento"
                                                            placeholder="Referencia" pattern="^\d{2,5}(\.\d{1,2})?$"
                                                            required>
                                                        <label for="monto_movimiento">Monto:</label>
                                                        <div class="invalid-feedback">Ingresa un monto válido.</div>
                                                    </div>

                                                    <!-- Concepto -->
                                                    <div class="form-floating mb-4">
                                                        <textarea class="form-control validar-contenido"
                                                            id="concepto_movimiento" name="concepto_movimiento" rows="3"
                                                            required placeholder="" minlength="10" maxlength="50"
                                                            pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ ]{10,50}"></textarea>
                                                        <label for="concepto_movimiento">Concepto:</label>
                                                        <div class="invalid-feedback">Ingresa una concepto válido (entre
                                                            10 y 50 letras).</div>
                                                    </div>

                                                    <!-- Referencia -->
                                                    <div class="form-floating mb-4">
                                                        <input type="text" class="form-control validar-contenido"
                                                            id="referencia_movimiento" name="referencia_movimiento"
                                                            minlength="10" maxlength="30" placeholder=""
                                                            pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ0-9 ]{10,30}" required>
                                                        <label for="referencia_movimiento">Referencia:</label>
                                                        <div class="invalid-feedback">Ingresa una referencia válida
                                                            (entre 10 y 30 letras y números).

                                                        </div>
                                                    </div>

                                                    <!-- Botón de Registrar movimiento en caja-->
                                                    <div class="d-grid mt-2">
                                                        <button type="button" id="btn-register-movement"
                                                            class="btn btn-primary rounded-pill"
                                                            onclick="registrarMovimientoEnCaja()">Registrar
                                                            Movimiento</button>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- Columna 2: Historial de Movimientos -->
                                    <div class="col-md-6">
                                        <div class="card shadow mb-4">
                                            <div class="card-body">
                                                <h5 class="card-title">Movimientos del Día</h5>
                                                <div style="max-height: 400px; overflow-y: auto;">
                                                    <!-- Contenedor con scroll -->
                                                    <ul class="list-group" id="movementsList">
                                                        <!-- Aquí se insertarán los elementos de la lista dinámicamente -->
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Pestaña de Historial del Día -->
                            <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                                <!-- Tabla de Historial del Día -->
                                <div class="row justify-content-center">
                                    <div class="col-lg-10 col-md-10 col-sm-10">
                                        <div class="row mb-1 border-bottom">
                                            <div class="mb-1 d-flex align-items-center justify-content-end">
                                                <div class="dropdown">
                                                    <button class="btn-exportar dropdown-toggle" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-download me-2"></i>
                                                        Exportar
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="#"
                                                                onclick="exportarMovimientosCaja('pdf')">
                                                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                                                Exportar a PDF
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="#"
                                                                onclick="exportarMovimientosCaja('excel')">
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

                                <div id="table-contenido-movimientos"
                                    class="row justify-content-center align-items-center">
                                    <div class="col-lg-10 col-md-10 col-sm-10">
                                        <!-- Primera fila -->
                                        <div class="row g-4">
                                            <div class="col-lg-8 d-flex align-items-center">
                                                <label for="num_registros-movimientos" class="me-2">Mostrar:</label>
                                                <select name="num_registros-movimientos" id="num_registros-movimientos"
                                                    class="form-select select-ancho">
                                                    <option value="5" selected>5</option>
                                                    <option value="10">10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                </select>
                                                <div class="ms-2">Registro</div>
                                            </div>

                                            <div class="col-lg-4 d-flex align-items-center justify-content-end">
                                                <label for="campo-busqueda-movimientos" class="me-2">Buscar:</label>
                                                <input type="text" name="campo-busqueda-movimientos"
                                                    id="campo-busqueda-movimientos" class="form-control"
                                                    style="height: 35px !important;">
                                            </div>
                                        </div>

                                        <!-- Segunda fila -->
                                        <div class="row py-4">
                                            <div class="table-responsive">
                                                <table id="table-movimientos"
                                                    class="table-bordered table table-striped table-sm">
                                                    <thead>
                                                        <th class="text-nowrap sort asc">Tipo Movimiento <span
                                                                class="sort-arrow">▼</span></th>
                                                        <th class="text-nowrap sort asc">Monto <span
                                                                class="sort-arrow">▼</span></th>
                                                        <th class="text-nowrap sort asc">Concepto <span
                                                                class="sort-arrow">▼</span></th>
                                                        <th class="text-nowrap sort asc">Fecha Movimiento <span
                                                                class="sort-arrow">▼</span></th>
                                                        <th class="text-nowrap sort asc">Empleado <span
                                                                class="sort-arrow">▼</span></th>
                                                        <th class="text-nowrap sort asc">Código Venta <span
                                                                class="sort-arrow">▼</span></th>
                                                        <th class="text-nowrap sort asc">Referencia <span
                                                                class="sort-arrow">▼</span></th>
                                                    </thead>

                                                    <!--cuerpo de la tabla. -->
                                                    <tbody id="tabla-tbody-movimientos"></tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Tercera fila -->
                                        <div class="row">
                                            <div class="col-lg-6 col-md-12 mb-2">
                                                <p id="lbl-total-movimientos"></p>
                                            </div>
                                            <div class="col-lg-6 col-md-12" id="nav-paginacion-movimientos"></div>

                                            <input type="hidden" id="pagina-movimientos" value="1">
                                            <input type="hidden" id="orderCol-movimientos" value="0">
                                            <input type="hidden" id="orderType-movimientos" value="desc">
                                        </div>
                                    </div>
                                </div>

                                <!-- Fin de la tabla de historial del día -->
                            </div>
                            <!-- Pestaña de Historial de Arqueos -->
                            <div class="tab-pane fade" id="historial-arqueo" role="tabpanel"
                                aria-labelledby="historial-arqueo-tab">
                                <!-- Filtro por fecha -->
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill"
                                        onclick="setFechaCierreCaja(-1)">Ayer</button>
                                    <button class="btn btn-outline-primary btn-sm rounded-pill"
                                        onclick="setFechaCierreCaja(0)">Hoy</button>
                                    <input type="date" id="fecha-arqueo" class="form-control form-control-sm"
                                        style="max-width: 180px;" onchange="cargarHistorialAperturaCierreCaja()">
                                    <span id="lbl-count-arqueos" class="text-secondary ms-auto"
                                        style="font-size:0.85rem;"></span>
                                </div>
                                <div id="contenedor-arqueos" class="row"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


    </div><!--fin contenedor principal-->

    <!--mantener fuera de cualquier otro div la ventana popup-->
    <!-- popup -->
    <div id="alert-popup" class="divPopup">

    </div>

    <div id="descripcion-modal" class="modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mb-0">Descripción de la categoria</h5>
                    <div class="text-end mb-0">
                        <button onclick="close_descripcion()"
                            style="border: none; background: transparent; color: red; font-size: 3rem; cursor: pointer;">
                            &times; <!--símbolo de la 'X' -->
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <p id="caja_description"></p>
                </div>
            </div>
        </div>
    </div>
    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>


    <!-- ... (carga de los scripts ) ... -->
    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/fetchForm.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/form_validation.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/cajas.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/dropdown.js"></script>
    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>
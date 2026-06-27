<?php $titulo = 'Presentaciones de Productos'; ?>

<?php require_once __DIR__ . '/../layout/header_admin.php'; ?>

</head>

<body class="d-flex flex-column min-vh-100">
    <?php
    require_once __DIR__ . '/../layout/menu_admin.php';
    ?>

    <div class="contenido-main">
        <div id="div-contenido" class="container-fluid flex-grow-1">
            <nav class="breadcrumb-container">
                <ol class="breadcrumb-custom">
                    <li>
                        <a href="<?= $_ENV['URL'] . $_SESSION['route'] . '/index'; ?>">
                            <i class="bi bi-house-door"></i> Inicio
                        </a>
                    </li>
                    <li>
                        Catálogos Generales
                    </li>
                    <li class="active">
                        Presentaciones de Productos
                    </li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 mx-auto text-center">
                    <h2>Presentaciones de Productos</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <div class="row mb-1 border-bottom border-primary border-opacity-25">
                        <div class="col-lg-2 mb-1 align-items-center">
                            <button id="btn-crear" class="btncrear">Crear Presentación</button>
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
                                style="height: 35px !important;" maxlength="35">
                        </div>
                    </div>

                    <!-- Segunda fila -->
                    <div class="row py-4">
                        <div class="table-responsive">
                            <table id="table"
                                class="table-bordered table table-striped table-sm border-primary border-opacity-25">
                                <thead>
                                    <th>Nombre</th>
                                    <th>Nombre Corto</th>
                                    <th>Descripción</th>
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


            <div id="custom-popup" class="popup">
                <div id="custom-alert-container"></div>
                <div id="contenedor-formulario" class="row justify-content-center mb-3">
                    <div class="col-lg-8 col-md-8 col-sm-10">
                        <div class="text-end mb-0">
                            <button type="button" onclick="close_popup()"
                                style="border: none; background: transparent; color: red; font-size: 3rem; cursor: pointer;">&times;</button>
                        </div>
                        <form id="form" class="shadow">
                            <input type="hidden" id="csrfToken" name="csrfToken"
                                value="<?= $_SESSION['csrf_token']; ?>">
                            <input type="hidden" id="id" name="id" value=''>
                            <div class="mb-3">
                                <h6>Datos Presentación de Productos</h6>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="nombre"
                                            name="nombre" required placeholder="" pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]{4,15}"
                                            maxlength="15">
                                        <label for="nombre">Nombre:</label>
                                        <div class="invalid-feedback">Ingresa un nombre válido (solo letras,
                                            mínimo 4, máximo 15 letras)</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="nombre_corto"
                                            name="nombre_corto" required placeholder="" pattern="[a-zA-Z\s]{2,4}"
                                            maxlength="4">
                                        <label for="nombre_corto">Nombre Corto:</label>
                                        <div class="invalid-feedback">Ingresa un nombre corto válido (solo
                                            letras,
                                            mínimo 2, máximo 4 letras)</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-12 mb-2">
                                    <div class="form-floating">
                                        <textarea class="form-control validar-contenido" id="descripcion"
                                            name="descripcion" required minlength="10" maxlength="155" placeholder=""
                                            pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ0-9.,()- ]{10,155}"></textarea>
                                        <label for="descripcion">Descripción:</label>
                                        <div class="invalid-feedback">Ingresa una descripción válida (solo
                                            letras,
                                            números, puntos, comas y espacios. Mínimo 10, máximo 155 caracteres)</div>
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
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/presentacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/dropdown.js"></script>


    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>




</body>

</html>
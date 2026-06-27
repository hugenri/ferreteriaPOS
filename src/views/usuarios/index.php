<?php $titulo = 'Usuarios'; ?>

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
                    <h2>Usuarios</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <div class="row mb-1  border-bottom border-primary border-opacity-25">
                        <div class="col-lg-2 mb-1 align-items-center">
                            <button class="btncrear" onclick="abrirformulario()">Crear Usuario</button>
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
                                style="height: 35px !important;" maxlength="50">
                        </div>
                    </div>

                    <!-- Segunda fila -->
                    <div class="row py-4">
                        <div class="table-responsive">
                            <table id="table"
                                class="table-bordered border-primary border-opacity-25 table table-striped table-sm">
                                <thead>
                                    <th class="text-nowrap sort asc">Nombre <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Apellido paterno <span class="sort-arrow">▼</span>
                                    </th>
                                    <th class="text-nowrap sort asc">Apellido materno <span class="sort-arrow">▼</span>
                                    </th>
                                    <th class="text-nowrap sort asc">Email <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Perfil <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Estatus <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Ultimo acceso <span class="sort-arrow">▼</span>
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
                        <div class="col-6">
                            <p id="lbl-total"></p>
                        </div>
                        <div class="col-6" id="nav-paginacion"></div>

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

                        <div class="text-end mb-1">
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
                                            name="nombre" required placeholder="" minlength="3" maxlength="20"
                                            pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]{3,20}">
                                        <label for="nombre">Nombre:</label>
                                        <div class="invalid-feedback">Ingresa un nombre válido</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="apellidoPaterno"
                                            name="apellidoPaterno" required placeholder="" minlength="3" maxlength="20"
                                            pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]{3,20}">
                                        <label for="apellidoPaterno">Apellido Paterno:</label>
                                        <div class="invalid-feedback">Ingresa un apellido paterno válido</div>
                                    </div>
                                </div>


                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="apellidoMaterno"
                                            name="apellidoMaterno" required placeholder="" minlength="3" maxlength="20"
                                            pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]{3,20}">
                                        <label for="apellidoMaterno">Apellido Materno:</label>
                                        <div class="invalid-feedback">Ingresa un apellido materno válido</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <select id="perfil" name="perfil" class="form-control form-select" required>
                                        <option value="" disabled selected>Seleccionar perfil de usuario</option>
                                        <option value="administrador">Administrador</option>
                                        <option value="ventas">Ventas</option>
                                        <option value="compras">Compras</option>
                                    </select>
                                    <div class="invalid-feedback">El perfil de usuario es obligatorio.</div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="email" required pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$">
                                        <label for="email">Correo electronico:</label>
                                        <div class="invalid-feedback">Ingresa un correo electrónico válido</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-2">
                                        <input type="password" class="form-control" id="password" name="password"
                                            placeholder="" minlength="8" maxlength="16"
                                            pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\d\s])[A-Za-z\d\W\S]{8,16}$">
                                        <label for="password">Contraseña:</label>
                                        <div class="invalid-feedback">
                                            La contraseña debe tener mínimo 8 y máximo 16 caracteres, incluir al menos
                                            una letra mayúscula, una letra minúscula, un número y al menos un carácter
                                            especial.
                                        </div>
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
    </div>

    </div><!--fin contenedor principal-->

    <!--mantener fuera de cualquier otro div la ventana popup-->
    <div id="alert-popup" class="divPopup"></div>

    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>

    <!-- ... (carga de los scripts ) ... -->
    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/fetchForm.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/form_validation.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/users.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/dropdown.js"></script>


    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
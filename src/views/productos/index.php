<?php $titulo = 'Productos'; ?>

<?php require_once __DIR__ . '/../layout/header_admin.php'; ?>
<style>
    .pagination-list li.disabled a {
        color: #6c757d;
        pointer-events: none;
    }

    /* Estilos para el modal de detalle de producto */

    #modalDetalleProducto.modal.fade {
        z-index: 1500;
    }

    #modalDetalleProducto .modal-backdrop {
        z-index: 1499;
    }

    #modalDetalleProducto .modal-dialog {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 900px;
        width: 90%;
        margin: 0;
        z-index: 1500;
    }

    #modalDetalleProducto .modal-content {
        max-height: 90vh;
        overflow-y: auto;
    }

    /* Estilos personalizados para las tarjetas de información */
    #modalDetalleProducto .card.border-0.bg-light {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    #modalDetalleProducto .card.border-0.bg-light:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Scrollbar personalizado para el modal */
    #modalDetalleProducto .modal-content::-webkit-scrollbar {
        width: 8px;
    }

    #modalDetalleProducto .modal-content::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    #modalDetalleProducto .modal-content::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    #modalDetalleProducto .modal-content::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* Responsive */
    @media (max-width: 768px) {
        #modalDetalleProducto .modal-dialog {
            width: 95%;
        }

        #modalDetalleProducto .modal-content {
            max-height: 95vh;
        }
    }

    /* Backdrop con z-index alto */
    .modal-backdrop.show {
        z-index: 1499 !important;
    }

    #modalDetalleProducto.show {
        z-index: 1500 !important;
    }
</style>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php require_once __DIR__ . '/../layout/menu_admin.php'; ?>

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
                        Productos
                    </li>
                </ol>
            </nav>
            <div class="row">
                <div class="col-lg-2 mx-auto text-center">
                    <h2>Productos</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <div class="row mb-1 border-bottom border-primary border-opacity-25">
                        <div class="col-lg-2 mb-1 align-items-center">
                            <button id="btn-crear" class="btncrear">Crear Producto</button>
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
                                    <th class="text-nowrap sort asc">Codigo <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Nombre <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Precio venta <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Stock<span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Estado<span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Descuento<span class="sort-arrow">▼</span></th>
                                    <th>Imagen</th>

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
                            <input type="hidden" id="csrfToken" name="csrfToken"
                                value="<?= $_SESSION['csrf_token']; ?>">
                            <div class="mb-3">
                                <h6>Datos Producto</h6>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-8 mb-2">
                                    <input type="hidden" id="id" name="id" value=''>
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="nombre"
                                            name="nombre" required placeholder="" minlength="10" maxlength="50"
                                            pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ0-9 .\/\-]{10,50}">
                                        <label for="nombre">Nombre:</label>
                                        <div class="invalid-feedback"> Ingresa un nombre de producto válido (solo
                                            letras,
                                            números, . / y -, entre 10 y 50 caracteres)</div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control validar-contenido" id="codigo"
                                            name="codigo" required placeholder="" maxlength="9" pattern="[0-9]+">
                                        <label for="codigo">Código:</label>
                                        <div class="invalid-feedback">Ingresa un código válido (solo números)
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Select para Categoría -->
                            <div class="row mb-3">
                                <div class="col-md-4 mb-2">
                                    <select id="categoria" name="categoria" class="form-control form-select" required>
                                        <option value="" value="">Seleccionar una categoría</option>
                                        <!-- Aquí se llenarán dinámicamente las categorías -->
                                    </select>
                                    <div class="invalid-feedback">La categoría es obligatoria.</div>
                                </div>

                                <!-- Select para Subcategoría -->
                                <div class="col-md-4 mb-2">
                                    <select id="subcategoria" name="subcategoria" class="form-control form-select"
                                        required>
                                        <option value="">Seleccionar una subcategoría</option>
                                        <!-- Aquí se llenarán dinámicamente las subcategorías -->
                                    </select>
                                    <div class="invalid-feedback">La subcategoría es obligatoria.</div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <select id="unidadMedida" name="unidadMedida" class="form-control form-select"
                                        required>
                                        <option value="">Seleccionar una presentación</option>
                                        <!-- Aquí se llenarán dinámicamente las subcategorías -->
                                    </select>
                                    <div class="invalid-feedback">La presentación del producto es obligatoria.</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-8 mb-2">
                                    <div class="form-floating">
                                        <textarea class="form-control validar-contenido" id="descripcion"
                                            name="descripcion" required placeholder="" minlength="10" maxlength="150"
                                            rows="10" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ0-9.,() -]{10,150}"></textarea>

                                        <label for="descripcion">Descripción:</label>
                                        <div class="invalid-feedback">Ingresa una descripción válida
                                            (solo letras,
                                            números,
                                            ., () y - entre 10 y 150 caracteres).</div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <input type="file" class="form-control custom-file-input" name="image" id="image"
                                        accept="image/*">
                                    <div class="invalid-feedback">Selecciona una imagen.</div>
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
                        <p id="product-description"></p>
                    </div>
                </div>
            </div>
        </div>
        <!--#######################-->
        <!-- Modal para Editar Descuento -->
        <div class="popup" id="modalEditarDescuento">
            <div
                style="background: white; max-width: 500px; margin: 80px auto; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">

                <!-- Header -->
                <div
                    style="background-color: #1e3a5f; color: white; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
                    <h5 style="margin: 0;">Editar Descuento</h5>
                    <button onclick="cerrarPopupDescuento()"
                        style="background: none; border: none; color: red; font-size: 20px; cursor: pointer; line-height: 1;">&#x2715;</button>
                </div>

                <!-- Body -->
                <div style="padding: 20px;">
                    <input type="hidden" id="idProductoDescuento" name="id_producto">
                    <div style="margin-bottom: 16px;">
                        <label for="nuevoDescuento" style="display: block; margin-bottom: 6px; font-weight: 500;">Nuevo
                            Descuento (%)</label>
                        <input type="number" step="1" min="0" max="100" id="nuevoDescuento" name="descuento"
                            placeholder="Ej. 10"
                            style="width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 14px;">
                    </div>
                </div>

                <!-- Footer -->
                <div
                    style="padding: 12px 20px; display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #dee2e6;">
                    <button onclick="cerrarPopupDescuento()"
                        class="btn btn-danger px-4 py-2 rounded-pill w-25">Cancelar</button>
                    <button onclick="guardarDescuento()"
                        class="btn btn-primary px-4 py-2 rounded-pill w-25">Guardar</button>
                </div>

            </div>
        </div>

        <div id="divModal-detalles-producto" class="div-modal-detalles-producto">

        </div>

    </div><!--fin contenedor principal-->

    <!--mantener fuera de cualquier otro div la ventana popup-->
    <div id="alert-popup" class="divPopup">

    </div>

    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>


    <!-- ... (carga de los scripts ) ... -->
    <script src="<?= $_ENV['URL']; ?>public/js/supplierSelect.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/fetchForm.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/form_validation.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/productos.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/dropdown.js"></script>


    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
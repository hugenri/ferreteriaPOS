<?php $titulo = 'Ventas'; ?>

<?php require_once __DIR__ . '/../layout/header_admin.php'; ?>

<style>
    #datosFactura-container {
        max-width: 1100px;
        margin: 0 auto;
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        margin-top: 88px;
    }

    /* Botón de cerrar */
    .factura-btn-close {
        background-color: #dc3545;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .factura-btn-close:hover {
        background-color: #bb2d3b;
        transform: scale(1.05);
    }

    /* Card principal */
    .factura-main-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
    }

    /* Header del modal */
    .factura-invoice-header {
        background-color: #0d6efd;
        color: white;
        padding: 30px;
        border-bottom: 4px solid #0a58ca;
    }

    .factura-invoice-header h1 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .factura-invoice-header p {
        margin-bottom: 0;
        font-size: 1rem;
    }

    .factura-invoice-header strong {
        background-color: rgba(255, 255, 255, 0.2);
        padding: 4px 12px;
        border-radius: 6px;
        font-weight: 600;
    }

    /* Logo container */
    .factura-logo-box {
        background-color: rgb(31, 123, 12);
        padding: 10px;
        border-radius: 8px;
        display: inline-block;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* Body del invoice */
    .factura-invoice-body {
        background-color: #f8f9fa;
        padding: 30px;
    }

    /* Sección de información superior */
    .factura-info-top {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        border: 1px solid #dee2e6;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .factura-info-top p {
        margin-bottom: 8px;
        color: #495057;
        font-size: 0.95rem;
    }

    /* Badge de estado */
    .factura-status-badge {
        background-color: #198754;
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
        display: inline-block;
    }

    /* Sección de datos del cliente */
    .factura-client-section {
        background-color: white;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        border: 1px solid #dee2e6;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .factura-client-section h5 {
        color: #0d6efd;
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 3px solid #e9ecef;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .factura-client-section p {
        margin-bottom: 12px;
        color: #495057;
        font-size: 0.95rem;
    }

    .factura-client-section strong {
        color: #212529;
        font-weight: 600;
        display: inline-block;
        min-width: 120px;
    }

    /* Box de dirección */
    .factura-address-box {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border-left: 4px solid #0d6efd;
        margin-top: 10px;
    }

    .factura-address-box p {
        margin-bottom: 5px;
        font-size: 0.9rem;
    }

    /* Sección de tabla de productos */
    .factura-products-section {
        background-color: white;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        border: 1px solid #dee2e6;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    /* Tabla de productos */
    .factura-table-responsive {
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .factura-products-table {
        margin-bottom: 0;
    }

    .factura-products-table thead {
        background-color: #0d6efd;
        color: white;
    }

    .factura-products-table thead th {
        padding: 16px;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .factura-products-table tbody td {
        padding: 16px;
        vertical-align: middle;
        color: #495057;
        border-bottom: 1px solid #e9ecef;
    }

    .factura-products-table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .factura-products-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Sección de totales */
    .factura-totals-section {
        background-color: white;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #dee2e6;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    /* Tabla de totales */
    .factura-tabla-totales {
        max-width: 450px;
        margin-left: auto;
        margin-bottom: 0;
    }

    .factura-tabla-totales tbody tr td {
        padding: 12px 20px;
        font-size: 1rem;
        border: none;
    }

    .factura-tabla-totales tbody tr td:first-child {
        color: #6c757d;
        font-weight: 500;
    }

    .factura-tabla-totales tbody tr td:last-child {
        text-align: right;
        color: #212529;
        font-weight: 600;
    }

    /* Fila del total principal */
    .factura-total-main-row {
        border-top: 3px solid #0d6efd !important;
        font-size: 1.3rem !important;
    }

    .factura-total-main-row td {
        color: #0d6efd !important;
        font-weight: 700 !important;
        padding-top: 18px !important;
    }

    /* Box del total en texto */
    .factura-total-texto-box {
        background-color: #e7f1ff;
        padding: 15px 20px;
        border-radius: 8px;
        color: #0d6efd !important;
        font-weight: 600;
        text-align: center;
        border: 2px solid #0d6efd;
        font-size: 0.95rem;
        margin-top: 5px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        #datosFactura-container {
            margin: 10px;
        }

        .factura-invoice-header {
            padding: 20px;
        }

        .factura-invoice-header h1 {
            font-size: 1.4rem;
        }

        .factura-invoice-body {
            padding: 20px;
        }

        .factura-client-section,
        .factura-products-section,
        .factura-totals-section {
            padding: 20px;
        }

        .factura-tabla-totales {
            max-width: 100%;
        }
    }

    @media (max-width: 768px) {
        #datosFactura-modal {
            padding: 10px 0;
        }

        .factura-invoice-header,
        .factura-invoice-body,
        .factura-client-section,
        .factura-products-section,
        .factura-totals-section {
            padding: 15px;
        }

        .factura-products-table thead th,
        .factura-products-table tbody td {
            padding: 12px 8px;
            font-size: 0.85rem;
        }

        .factura-tabla-totales tbody tr td {
            padding: 10px;
            font-size: 0.9rem;
        }

        .factura-total-main-row {
            font-size: 1.1rem !important;
        }
    }

    /* fin atosFactura-modal */
</style>

</head>

<body class="d-flex flex-column min-vh-100">
    <?php require_once __DIR__ . '/../layout/menu_admin.php'; ?>

    <div class="contenido-main">
        <div id="div-contenido" class="container-fluid flex-grow-1">

            <div class="row mb-2">
                <div class="col-lg-2 mx-auto text-center">
                    <h2>Ventas</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <div class="row mb-1 border-bottom border-primary border-opacity-25">
                        <div class="col-lg-2 mb-1 align-items-center">
                            <button id="btn-crear" class="btncrear" onclick="nueva_venta()">Nueva Venta</button>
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
                                class="table-bordered table table-striped table-sm border-primary border-opacity-25">
                                <thead>
                                    <th class="text-nowrap sort asc">Codigo <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Cliente <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Fecha Venta <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Subtotal <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">IVA<span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Total<span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Estado<span class="sort-arrow">▼</span></th>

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

            <!--venta-->
            <div id="custom-popup" class="popup">

                <?php require_once __DIR__ . '/../layout/datosFactura.php'; ?>


            </div>

        </div>
    </div><!--fin contenedor principal-->

    <!--mantener fuera de cualquier otro div la ventana popup-->
    <div id="alert-popup" class="divPopup"></div>

    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>

    <!-- ... (carga de los scripts ) ... -->
    <script src="<?= $_ENV['URL']; ?>public/js/supplierSelect.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/ventas.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/dropdown.js"></script>





    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
<?php $titulo = 'Compra de Productos'; ?>

<?php require_once __DIR__ . '/../layout/header_compra.php'; ?>
<style>
    /* Quitar flechas en los campos tipo número excepto en 'product-qty' */
    input[type="number"].no-arrow::-webkit-outer-spin-button,
    input[type="number"].no-arrow::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type="number"].no-arrow {
        -moz-appearance: textfield;
        /* Para Firefox */
    }

    /* Borde inferior únicamente */
    .form-control {
        border-top: none;
        border-left: none;
        border-right: none;
        box-shadow: none;
    }

    /* Quitar el borde resaltado al hacer clic en el campo */
    input:focus {
        outline: none;
        box-shadow: none;
        border-color: inherit;
        /* Mantener el color original */
    }

    /*estilo ver detalles de compra */
    /* OPCIÓN 1: Azul Profesional (Descomenta para usar) */
    :root {
        --primary-color: #1e40af;
        --secondary-color: #1e3a8a;
        --accent-color: #3b82f6;
        --gradient-start: #1e40af;
        --gradient-end: #3b82f6;
        --light-bg: #f8fafc;
        --dark-text: #1e293b;
        --border-color: #e2e8f0;
        --success-color: #10b981;
    }

    /* OPCIÓN 2: Verde Esmeralda (Comenta la anterior y descomenta esta)
        :root {
            --primary-color: #059669;
            --secondary-color: #047857;
            --accent-color: #10b981;
            --gradient-start: #059669;
            --gradient-end: #34d399;
            --light-bg: #f0fdf4;
            --dark-text: #1e293b;
            --border-color: #d1fae5;
            --success-color: #10b981;
        }
        */

    /* OPCIÓN 3: Naranja/Ámbar Cálido (Comenta las anteriores y descomenta esta)
        :root {
            --primary-color: #ea580c;
            --secondary-color: #c2410c;
            --accent-color: #f97316;
            --gradient-start: #ea580c;
            --gradient-end: #fb923c;
            --light-bg: #fff7ed;
            --dark-text: #1e293b;
            --border-color: #fed7aa;
            --success-color: #10b981;
        }
        */

    /* OPCIÓN 4: Azul Turquesa (Comenta las anteriores y descomenta esta)
        :root {
            --primary-color: #0891b2;
            --secondary-color: #0e7490;
            --accent-color: #06b6d4;
            --gradient-start: #0891b2;
            --gradient-end: #22d3ee;
            --light-bg: #ecfeff;
            --dark-text: #1e293b;
            --border-color: #a5f3fc;
            --success-color: #10b981;
        }
        */

    /* OPCIÓN 5: Rojo Corporativo (Comenta las anteriores y descomenta esta)
        :root {
            --primary-color: #dc2626;
            --secondary-color: #b91c1c;
            --accent-color: #ef4444;
            --gradient-start: #dc2626;
            --gradient-end: #f87171;
            --light-bg: #fef2f2;
            --dark-text: #1e293b;
            --border-color: #fecaca;
            --success-color: #10b981;
        }
        */

    .invoice-modal {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        padding: 2px;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .invoice-content {
        background: white;
        border-radius: 14px;
        padding: 2.5rem;
        position: relative;
    }

    .close-btn-invoice {
        position: absolute;
        top: 1rem;
        right: 1rem;
        border: none;
        background: linear-gradient(135deg, #f06262ff 0%, #dc2626 100%);
        background: #ef4444;
        /*
        background: var(--primary-color);*/
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .close-btn-invoice:hover {
        transform: rotate(90deg) scale(1.1);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .invoice-header {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .invoice-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .header-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .info-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .info-badge strong {
        display: block;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.25rem;
        opacity: 0.9;
    }

    .info-badge span {
        font-size: 1rem;
        font-weight: 600;
    }

    .section-card {
        background: var(--light-bg);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid var(--border-color);
    }

    .section-title {
        color: var(--primary-color);
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title::before {
        content: '';
        width: 4px;
        height: 24px;
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        border-radius: 2px;
    }

    .info-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-bottom: 0.75rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
    }

    .info-item strong {
        color: #64748b;
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .info-item span {
        color: var(--dark-text);
        font-size: 1rem;
        font-weight: 500;
    }

    .table-wrapper {
        background: white;
        border-radius: 12px;
        /* overflow: hidden;*/
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid var(--border-color);
    }

    .custom-table {
        margin-bottom: 0;
    }

    .custom-table thead {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
    }

    .custom-table thead th {
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.875rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
    }

    .custom-table tbody tr {
        transition: all 0.2s ease;
    }

    .custom-table tbody tr:hover {
        background-color: #f1f5f9;
        transform: scale(1.01);
    }

    .custom-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        color: var(--dark-text);
        border-bottom: 1px solid var(--border-color);
    }

    .total-section {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        text-align: right;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .total-label {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .total-amount {
        font-size: 2.5rem;
        font-weight: 800;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 768px) {
        .invoice-content {
            padding: 1.5rem;
        }

        .invoice-header h2 {
            font-size: 1.5rem;
        }

        .total-amount {
            font-size: 2rem;
        }

        .header-info {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php require_once __DIR__ . '/../layout/menu_admin.php'; ?>

    <div class="contenido-main">
        <div id="div-contenido" class="container-fluid flex-grow-1">

            <div class="row">
                <div class="col-lg-4 mx-auto text-center mb-3">
                    <h2>Campras de Productos</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-10 col-sm-10">
                    <div class="row mb-1 border-bottom border-primary border-opacity-25">
                        <div class="col-lg-2 mb-1 align-items-center">
                            <button id="btn-crear"
                                onclick="window.location.href='<?php echo $_ENV['URL'] . 'compras/registrar_compra'; ?>'"
                                class="btncrear btn btn-primary">
                                Registrar Compra
                            </button>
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
                                    <th class="text-nowrap sort asc">No. Factura <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Fecha de registro <span class="sort-arrow">▼</span>
                                    </th>
                                    <th class="text-nowrap sort asc">Empresa <span class="sort-arrow">▼</span></th>
                                    <th class="text-nowrap sort asc">Total <span class="sort-arrow">▼</span></th>

                                    <th></th>

                                </thead>

                                <!--cuerpo de la tabla. -->
                                <tbody id="tabla-tbody"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tercera fila -->
                    <div class="row">
                        <div class="col-lg-6 col-md-12">
                            <p id="lbl-total"></p>
                        </div>
                        <div class="col-lg-6 col-md-12" id="nav-paginacion"></div>

                        <input type="hidden" id="pagina" value="1">
                        <input type="hidden" id="orderCol" value="0">
                        <input type="hidden" id="orderType" value="asc">
                    </div>
                </div>
            </div>




            <?php require_once "compra.php" ?>

            <div id="productos-modalPopup" class="modal-productos">
                <div class="container-fluid">
                    <div class="col-12 d-flex justify-content-end">
                        <button type="button" onclick="close_modal('productos-modalPopup')" class="btn btn-danger"
                            style="font-size: 15px;">
                            <i class="bi bi-x"></i> <!-- Icono de "X" -->
                        </button>
                    </div>
                    <?php require_once __DIR__ . '/../layout/catalogo_productos.php' ?>
                </div>
            </div>

            <div id="proveedor-modalPopup" class="modal-productos">
                <div class="container-fluid">
                    <?php require_once "proveedor.php" ?>
                </div>
            </div>
            <div id="verCompra-modal" class="modal-compra">
                <div class="container-fluid" style="margin-top: 65px;">
                    <?php require_once "verCompra.php" ?>
                </div>
            </div>

        </div><!--fin contenedor principal-->

        <!--mantener fuera de cualquier otro div la ventana popup-->
        <div id="alert-popup" class="divPopup">

        </div>

        <script>
            const baseUrl = "<?= $_ENV['URL']; ?>";
            const csrfToken = "<?= $_SESSION['csrf_token']; ?>";
        </script>

        <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
        <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
        <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
        <script src="<?= $_ENV['URL']; ?>public/js/compra.js"></script>
        <script src="<?= $_ENV['URL']; ?>public/js/dropdown.js"></script>
        <script src="<?= $_ENV['URL']; ?>public/js/registro_compra.js"></script>



        <!-- Bootstrap core JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>
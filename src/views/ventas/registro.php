<?php $titulo = 'Venta de Productos'; ?>

<?php require_once __DIR__ . '/../layout/header_admin1.php'; ?>

<style>
    :root {
        --primary-color: #2563eb;
        --secondary-color: #64748b;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --bg-light: #f8fafc;
        --border-color: #e2e8f0;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --gradient-start: #4a90e2;
        --gradient-end: #357abd;
    }

    body {
        background-color: var(--bg-light);
    }

    .venta-header {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
    }

    .caja-badge {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: var(--shadow-md);
    }

    .fecha-display {
        background: var(--bg-light);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 500;
        color: var(--secondary-color);
        border: 1px solid var(--border-color);
    }

    .form-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-sm);
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .form-control,
    .form-select {
        border: 2px solid var(--border-color);
        border-radius: 8px;
        padding: 0.625rem 1rem;
        transition: all 0.2s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .search-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-sm);
        border: 2px dashed var(--border-color);
        transition: all 0.3s;
    }

    .search-section:hover {
        border-color: var(--primary-color);
        box-shadow: var(--shadow-md);
    }

    .search-input-wrapper {
        position: relative;
    }

    .search-input-wrapper i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--secondary-color);
    }

    .search-input-wrapper input {
        padding-left: 2.75rem;
    }

    .empty-state {
        background: linear-gradient(135deg, rgba(74, 144, 226, 0.08) 0%, rgba(53, 122, 189, 0.08) 100%);
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        padding: 3rem 2rem;
        text-align: center;
        margin-bottom: 1rem;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--secondary-color);
        opacity: 0.3;
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        color: var(--secondary-color);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: var(--secondary-color);
        opacity: 0.7;
    }

    .products-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-sm);
    }

    .invoice-table-container {
        border-radius: 8px;
    }

    #invoice_table {
        margin-bottom: 0;
    }

    #invoice_table thead {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        color: white;
    }

    #invoice_table thead th {
        padding: 1rem;
        font-weight: 600;
        border: none;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    #invoice_table tbody tr {
        border-bottom: 1px solid var(--border-color);
    }

    #invoice_table tbody tr:hover {
        background-color: var(--bg-light);
    }

    #invoice_table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }

    .sidebar-panel {
        position: sticky;
        top: 100px;
    }

    .totales-card {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        color: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-lg);
    }

    .totales-card h5 {
        font-weight: 700;
        margin-bottom: 1.5rem;
        font-size: 1.25rem;
        border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        padding-bottom: 0.75rem;
    }

    .total-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        font-size: 0.95rem;
    }

    .total-item.main {
        border-top: 2px solid rgba(255, 255, 255, 0.3);
        margin-top: 0.75rem;
        padding-top: 1rem;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .action-buttons-sidebar {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }

    .btn-pagar-main {
        background: var(--success-color);
        color: white;
        font-size: 1.1rem;
        padding: 1rem;
    }

    .btn-pagar-main:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    .modal-pago {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1150;
        align-items: center;
        justify-content: center;
    }

    .modal-pago.active {
        display: flex;
    }

    .modal-pago-content {
        background: white;
        border-radius: 16px;
        max-width: 500px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: var(--shadow-lg);
        animation: slideUp 0.3s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 16px 16px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h4 {
        margin: 0;
        font-weight: 700;
    }

    .modal-body {
        padding: 2rem;
    }

    .resumen-pago {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .resumen-pago h6 {
        font-weight: 700;
        margin-bottom: 1rem;
        color: #1e293b;
    }

    .resumen-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--border-color);
    }

    .resumen-item:last-child {
        border-bottom: none;
    }

    .resumen-item.total {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--gradient-start);
        margin-top: 0.5rem;
        padding-top: 1rem;
        border-top: 2px solid var(--border-color);
    }

    .pago-inputs {
        margin-bottom: 1.5rem;
    }

    .pago-inputs .form-group {
        margin-bottom: 1rem;
    }

    .pago-inputs label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
        display: block;
        font-size: 0.875rem;
        text-transform: uppercase;
    }

    .pago-inputs input {
        width: 100%;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .pago-inputs input:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .pago-inputs input[readonly] {
        background-color: var(--bg-light);
        color: var(--success-color);
    }

    .modal-actions {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 1rem;
    }


    .btn-venta {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .btn-venta-primary {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        color: white;
    }

    .btn-venta-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .btn-venta-danger {
        background: var(--danger-color);
        color: white;
    }

    .btn-venta-danger:hover {
        background: #dc2626;
        transform: translateY(-2px);
    }

    .btn-venta-success {
        background: var(--success-color);
        color: white;
    }

    .btn-venta-success:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    .btn-venta-secondary {
        background: var(--secondary-color);
        color: white;
    }

    .btn-venta-secondary:hover {
        background: #475569;
    }


    @media (max-width: 991px) {


        .sidebar-panel {
            position: relative;
            top: auto;
            bottom: auto;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            padding: 1rem;
            margin-top: 1.5rem;
            max-height: none;
            overflow: visible;
        }

        /* Ahorra espacio: botones en 2 columnas */
        .action-buttons-sidebar {
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        /* Ajusta el card */
        .totales-card {
            margin-bottom: 1rem;
            padding: 1rem;
        }

        .total-item.main {
            font-size: 1.25rem;
        }



        .modal-pago-content {
            max-width: 100%;
            border-radius: 20px 20px 0 0;
            max-height: 95vh;
        }

        .modal-header {
            border-radius: 20px 20px 0 0;
        }
    }

    @media (max-width: 768px) {
        .venta-header {
            padding: 1rem;
        }

        .caja-badge {
            font-size: 0.875rem;
            padding: 0.375rem 1rem;
        }

        .form-section,
        .search-section,
        .products-section {
            padding: 1rem;
        }

        .empty-state {
            padding: 2rem 1rem;
        }

        .empty-state i {
            font-size: 3rem;
        }

        #invoice_table {
            font-size: 0.875rem;
        }

        #invoice_table thead th,
        #invoice_table tbody td {
            padding: 0.75rem 0.5rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-actions {
            grid-template-columns: 1fr;
        }
    }

    .alert {
        border-radius: 8px;
        border: none;
        padding: 1rem 1.25rem;
    }

    .alert-warning {
        background: #fef3c7;
        color: #92400e;
        border-left: 4px solid var(--warning-color);
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid var(--danger-color);
    }

    .dropdown-container-ventas {
        position: relative;
        /* OBLIGATORIO */
    }


    .dropdown-busqueda-ventas {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        /* Ahora sí funciona y NO toma el ancho del layout */
        z-index: 2000;

        max-height: 300px;
        overflow-y: auto;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-lg);
        background: white;
        display: none;
    }


    #resultadoBusqueda .table {
        margin-bottom: 0;
    }

    #resultadoBusqueda tbody tr {
        cursor: pointer;
    }

    #resultadoBusqueda tbody tr:hover {
        background-color: var(--bg-light);
    }

    .modalPopup {
        border-radius: 12px;
        box-shadow: var(--shadow-lg);
    }

    .btn-close-modal {
        background: transparent;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 0.5rem;
        line-height: 1;
    }

    .btn-close-modal:hover {
        opacity: 0.8;
    }

    /* Solo en esta página: menú oculto por defecto */
    /* Ocultar botón agregado en mobile, el hamburguesa original lo maneja */
    #btnToggleVentas {
        display: inline-flex !important;
    }

    @media screen and (max-width: 992px) {
        #btnToggleVentas {
            display: none !important;
        }

        #verticalMenu {
            display: none !important;
            position: fixed !important;
            left: 0 !important;
            top: 46px !important;
            width: 100% !important;
            height: 40vh !important;
            z-index: 1900 !important;
            margin-top: 0 !important;
        }

        #verticalMenu.show {
            display: block !important;
            top: 78px !important;
            margin-top: 0 !important;
        }

       
    }

    #verticalMenu {
        display: none !important;
        position: fixed !important;
        left: 0 !important;
        top: 78px !important;
        width: 200px !important;
        height: 100vh !important;
        z-index: 1050 !important;
    }

    #verticalMenu.menu-visible {
        display: block !important;
    }

    /* UNA SOLA VEZ — sin !important para que el JS pueda sobreescribir */
    .contenido-main {
        margin-left: 0;
        transition: margin-left 0.25s ease;
    }
</style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once __DIR__ . '/../layout/menu_admin.php'; ?>

    <div class="contenido-main">
        <div class="container-fluid" style="margin-top: 84px; padding: 0 2rem; padding-bottom: 200px;">

            <div class="venta-header">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                        <h3 class="mb-0" style="color: #1e293b; font-weight: 700;">
                            <i class="bi bi-file-earmark-text"></i> Registro de Venta
                        </h3>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3 mb-lg-0 text-center">
                        <span class="caja-badge">
                            <i class="bi bi-box"></i>
                            Caja Abierta: <span id="nombreCajaTexto"></span>
                        </span>
                        <input type="hidden" id="idCaja" />
                    </div>
                    <div class="col-lg-4 text-lg-end text-center">
                        <div class="fecha-display d-inline-block">
                            <i class="bi bi-calendar3"></i>
                            <input type="text" id="fecha" value="getFormattedDate()"
                                style="border: none; background: transparent; width: auto;" disabled>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-9 col-xl-9">
                    <!-- Token CSRF -->
                    <input type="hidden" name="csrfToken" id="csrfToken" value="<?= $_SESSION['csrf_token']; ?>">
                    <div class="form-section">
                        <div class="row">
                            <div class="col-md-7 mb-3 mb-md-0">
                                <label for="cliente" class="form-label">
                                    <i class="bi bi-person"></i> Cliente
                                </label>
                                <input type="text" class="form-control dropdown-toggle" id="cliente"
                                    data-bs-toggle="dropdown" aria-expanded="false" readonly
                                    placeholder="Seleccionar cliente..." value="" />
                                <input type="hidden" id="idCliente" />
                            </div>
                            <div class="col-md-5">
                                <label for="tipo-comprobante" class="form-label">
                                    <i class="bi bi-file-text"></i> Tipo de Comprobante
                                </label>
                                <select class="form-select" id="tipo-comprobante" required>
                                    <option value="">Seleccione un comprobante</option>
                                    <option value="factura">Factura</option>
                                    <option value="ticket">Ticket de Venta</option>
                                </select>
                                <div class="invalid-feedback">El tipo de comprobante es obligatorio.</div>
                            </div>
                        </div>
                    </div>

                    <div class="search-section">
                        <h6 style="color: #1e293b; font-weight: 600; margin-bottom: 1rem;">
                            <i class="bi bi-search"></i> Buscar y Agregar Productos
                        </h6>
                        <div class="row">
                            <div class="col-md-8 mb-3 mb-md-0">
                                <div class="dropdown-container-ventas">
                                    <div class="search-input-wrapper">
                                        <i class="bi bi-search"></i>
                                        <input type="text" id="buscarProducto" class="form-control validar-contenido"
                                            maxlength="50" placeholder="Código o nombre del producto..."
                                            onkeyup="buscarProducto()" required>
                                        <div class="invalid-feedback">
                                            Ingresa un código o nombre de producto válido.
                                        </div>
                                    </div>
                                    <div id="resultadoBusqueda" class="dropdown-busqueda-ventas">
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0" id="tablaProductos">
                                                <thead>
                                                    <tr>
                                                        <th>Código</th>
                                                        <th>Nombre</th>
                                                        <th>Stock</th>
                                                        <th>Imagen</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="resultadosProductos"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button onclick="get_productos()" class="btn-venta btn-venta-primary w-100"
                                    id="add-product">
                                    <i class="bi bi-grid"></i> Ver Catálogo
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="productosContainer">
                        <div class="empty-state" id="emptyState">
                            <i class="bi bi-box"></i>
                            <h4>No hay productos agregados</h4>
                        </div>

                        <div class="products-section" id="productsTable" style="display: none;">
                            <h6 style="color: #1e293b; font-weight: 600; margin-bottom: 1rem;">
                                <i class="bi bi-list-check"></i> Productos en la Venta
                            </h6>
                            <div class="table-responsive invoice-table-container">
                                <table class="table table-sm" id="invoice_table">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cantidad</th>
                                            <th>Presentación</th>
                                            <th class="text-nowrap">Precio Unitario</th>
                                            <th class="text-nowrap">Precio Descuento</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="invoice_body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div id="mensajeAbrirCaja" class="alert alert-warning" style="display: none;">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Atención:</strong> No hay cajas abiertas para este usuario. Por favor, abre una caja
                        para poder registrar la venta.
                    </div>
                </div>

                <div class="col-lg-3 col-xl-3">
                    <div class="sidebar-panel">

                        <div class="totales-card">
                            <h5><i class="bi bi-calculator"></i> Resumen</h5>
                            <div class="total-item">
                                <span>Subtotal:</span>
                                <span>$<span class="invoice-sub-total">0.00</span></span>
                            </div>
                            <div class="total-item">
                                <span>Descuento:</span>
                                <span>$<span class="invoice-descuento">0.00</span></span>
                            </div>
                            <div class="total-item">
                                <span>IVA:</span>
                                <span>$<span class="invoice-iva">0.00</span></span>
                            </div>
                            <div class="total-item main">
                                <span>TOTAL:</span>
                                <span>$<span class="invoice-total">0.00</span></span>
                            </div>
                            <div class="total-item">
                                <span class="invoice-total-letras"></span>
                            </div>
                        </div>

                        <div class="action-buttons-sidebar">
                            <button onclick="abrirFormularioPago()" class="btn-venta btn-pagar-main"
                                id="create-invoice">
                                <i class="bi bi-cash-coin"></i> Procesar Venta
                            </button>
                            <button onclick="eliminarVenta()" class="btn-venta btn-venta-danger" id="cancel-invoice">
                                <i class="bi bi-trash"></i> Cancelar Venta
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div> <!-- fin modal main -->
    <?php require_once __DIR__ . '/../layout/alert_popup.php'; ?>

    <div class="modal-pago" id="modalPago">
        <div class="modal-pago-content">
            <div class="modal-header">
                <h4><i class="bi bi-cash-stack"></i> Procesar Cobro</h4>
                <button class="btn-close-modal" onclick="cerrarModalPago()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="resumen-pago">
                    <!-- Resumen de la Venta 
                    <h6><i class="bi bi-receipt"></i> Resumen de la Venta</h6>
                    <div class="resumen-item">
                        <span>Subtotal:</span>
                        <span>$<span class="invoice-sub-total-modal">0.00</span></span>
                    </div>
                    <div class="resumen-item">
                        <span>Descuento:</span>
                        <span>$<span class="invoice-descuento-modal">0.00</span></span>
                    </div>
                    <div class="resumen-item">
                        <span>IVA:</span>
                        <span>$<span class="invoice-iva-modal">0.00</span></span>
                    </div>
                     -->
                    <div class="resumen-item total">
                        <span>TOTAL A COBRAR:</span>
                        <span>$<span class="invoice-total-modal">0.00</span></span>
                    </div>
                    <div
                        style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color); font-size: 0.875rem; font-style: italic; color: var(--secondary-color);">
                        <span class="invoice-total-letras-modal"></span>
                    </div>
                </div>

                <div class="pago-inputs">
                    <div class="form-group">
                        <label for="dinero-recibido">
                            <i class="bi bi-wallet2"></i> Dinero Recibido
                        </label>
                        <input type="text" class="form-control" id="dinero-recibido" placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="cambio">
                            <i class="bi bi-arrow-return-left"></i> Cambio
                        </label>
                        <input type="text" class="form-control" id="cambio" placeholder="0.00" readonly>
                    </div>
                    <div id="mensaje-error" class="alert alert-danger" style="display: none; margin-top: 1rem;"></div>
                </div>

                <div class="modal-actions">
                    <button onclick="cerrarModalPago()" class="btn-venta btn-venta-danger">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button onclick="registrarventa()" class="btn-venta btn-venta-success">
                        <i class="bi bi-check-circle"></i> Confirmar Venta
                    </button>
                </div>
            </div>
        </div>
    </div>



    <div class="modalOverlay"></div>

    <div id="productos-modal" class="modalPopup">
        <div class="col-12 d-flex justify-content-end mb-3">
            <button type="button" onclick="close_modal('productos-modal')" class="btn btn-danger">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../layout/catalogo_productos.php'; ?>
        </div>
    </div>

    <div id="clientes-modal" class="modalPopup">
        <div class="container-fluid">
            <?php require_once "clientes.php" ?>
        </div>
    </div>

    <div id="datosFactura-modal" class="datosFactura-modal">
        <?php require_once "datos_factura.php" ?>
    </div>

    <script>

        const baseUrl = "<?= $_ENV['URL']; ?>";

    </script>


    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/venta_productos.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/catalogoProductos.js"></script>
    <script>
        (function () {
            const menu = document.getElementById('verticalMenu');
            const contenido = document.querySelector('.contenido-main');

            function aplicarEstadoMenu() {
                if (window.innerWidth > 992) {
                    menu.classList.add('menu-visible');
                    contenido.style.marginLeft = '200px';
                } else {
                    menu.classList.remove('menu-visible');
                    contenido.style.marginLeft = '0';
                }
            }

            // Aplicar al cargar
            aplicarEstadoMenu();

            // Aplicar al redimensionar
            window.addEventListener('resize', aplicarEstadoMenu);

            // Botón en el contenido
            const btnWrapper = document.createElement('div');
            btnWrapper.style.cssText = 'margin-bottom:6px;';
            btnWrapper.innerHTML = `
    <button id="btnToggleVentas" style="
        display:inline-flex; align-items:center; justify-content:center;
        width:36px; height:36px; border-radius:6px;
        background:#34495e; border:none; color:#fff; cursor:pointer;
    ">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none"
             stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="18" rx="1"/>
            <path d="M14 3h7M14 8h7M14 13h7M14 18h7"/>
        </svg>
    </button>
`;
            const container = contenido.querySelector('.container-fluid');
            container.insertBefore(btnWrapper, container.firstChild);

            document.getElementById('btnToggleVentas').addEventListener('click', function () {
                const isOpen = menu.classList.contains('menu-visible');
                const esDesktop = window.innerWidth > 992;

                if (isOpen) {
                    menu.classList.remove('menu-visible');
                    contenido.style.marginLeft = '0';
                } else {
                    menu.classList.add('menu-visible');
                    contenido.style.marginLeft = esDesktop ? '200px' : '0';
                }
            });

        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>

</html>
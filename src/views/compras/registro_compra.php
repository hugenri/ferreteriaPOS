<?php $titulo = 'Venta de Productos'; ?>

<?php require_once __DIR__ . '/../layout/header_compra.php'; ?>

<style>
    body {
        background-color: var(--bg-light);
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

    /*sin !important para que el JS pueda sobreescribir */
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

            <!-- Header Section -->
            <div class="compra-header">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6 mb-3 mb-lg-0">
                        <h3 class="mb-0" style="color: #1e293b; font-weight: 700;">
                            <i class="bi bi-box-seam"></i> Registro de Compra
                        </h3>
                    </div>
                    <div class="col-lg-6 text-lg-end text-center">
                        <div class="fecha-display d-inline-block">
                            <i class="bi bi-calendar3"></i>
                            <input type="text" id="fecha" style="border: none; background: transparent; width: auto;"
                                disabled>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Main Content Area -->
                <div class="col-lg-9 col-xl-9">

                    <!-- Supplier & Invoice Info -->
                    <div class="form-section">
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="proveedor" class="form-label">
                                    <i class="bi bi-building"></i> Proveedor
                                </label>
                                <input type="text" class="form-control" id="proveedor"
                                    placeholder="Nombre del proveedor" required>
                                <div class="invalid-feedback">
                                    Ingresa un proveedor válido.
                                </div>
                                <input type="hidden" id="proveedor-id" />

                            </div>
                            <div class="col-md-6">
                                <label for="numero-factura" class="form-label">
                                    <i class="bi bi-receipt"></i> Número de Factura
                                </label>
                                <input type="text" class="form-control validar-contenido" id="numero-factura"
                                    minlength="5" maxlength="20" placeholder="Número de factura"
                                    pattern="[A-Za-z0-9\-]{5,20}" required>
                                <div class="invalid-feedback">
                                    Ingresa un número de factura válido (letras, números y puede llevar guiones).
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Search Section -->
                    <div class="search-section">
                        <h6 style="color: #1e293b; font-weight: 600; margin-bottom: 1rem;">
                            <i class="bi bi-search"></i> Buscar y Agregar Productos
                        </h6>
                        <div class="row">
                            <div class="col-md-8 mb-3 mb-md-0">
                                <div class="dropdown-container-compras">

                                    <div class="search-input-wrapper">
                                        <i class="bi bi-search"></i>
                                        <input type="text" id="buscarProducto" class="form-control validar-contenido"
                                            minlength="2" maxlength="50" placeholder="Código o nombre del producto..."
                                            onkeyup="buscarProducto()" required>
                                        <div class="invalid-feedback">
                                            Ingresa un código o nombre de producto válido.
                                        </div>
                                    </div>
                                    <div id="resultadoBusqueda" class="dropdown-busqueda-compras">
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
                                <button onclick="get_productos()" class="btn-compra btn-compra-primary w-100"
                                    id="add-product">
                                    <i class="bi bi-grid"></i> Ver Catálogo
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Products Table or Empty State -->
                    <div id="productosContainer">
                        <!-- Empty State -->
                        <div class="empty-state" id="emptyState">
                            <i class="bi bi-box"></i>
                            <h4>No hay productos agregados</h4>
                        </div>

                        <!-- Products Table -->
                        <div class="products-section" id="productsTable" style="display: none;">
                            <h6 style="color: #1e293b; font-weight: 600; margin-bottom: 1rem;">
                                <i class="bi bi-list-check"></i> Productos en la Compra
                            </h6>
                            <div class="table-responsive invoice-table-container">
                                <table class="table  table-sm" id="invoice_table">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cantidad</th>
                                            <th>Unidad</th>
                                            <th class="text-nowrap">Precio Compra</th>
                                            <th class="text-nowrap">Precio Venta</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="invoice_body">
                                        <!-- Las filas de productos se agregarán dinámicamente aquí -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Sidebar Panel (Desktop) / Bottom Sheet (Mobile) -->
                <div class="col-lg-3 col-xl-3">
                    <div class="sidebar-panel">

                        <!-- Totales Card -->
                        <div class="totales-card">
                            <h5><i class="bi bi-calculator"></i> Resumen</h5>
                            <div class="total-item">
                                <span>Subtotal:</span>
                                <span>$<span class="invoice-sub-total">0.00</span></span>
                            </div>
                            <div class="total-item main">
                                <span>TOTAL:</span>
                                <span>$<span class="invoice-total">0.00</span></span>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="action-buttons-sidebar">
                            <button onclick="registrar_compra_productos()" class="btn-compra btn-compra-success"
                                id="create-invoice">
                                <i class="bi bi-check-circle"></i> Guardar Compra
                            </button>
                            <button onclick="cancelar_compra()" class="btn-compra btn-compra-danger"
                                id="cancel-invoice">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Productos -->
    <div id="productos-modalPopup" class="modal-productos">
        <div class="container-fluid">
            <div class="col-12 d-flex justify-content-end mb-3">
                <button type="button" onclick="close_modal('productos-modalPopup')" class="btn btn-danger">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <?php require_once __DIR__ . '/../layout/catalogo_productos.php' ?>
        </div>
    </div>

    <!-- Modal Proveedor -->
    <div id="proveedor-modalPopup" class="modal-productos">
        <div class="container-fluid">

            <?php require_once "proveedor.php" ?>
        </div>
    </div>

    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";
        const csrfToken = "<?= $_SESSION['csrf_token']; ?>";

    </script>

    <?php require_once __DIR__ . '/../layout/alert_popup.php'; ?>

    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/popup.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/dropdown.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/registro_compra.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>

    <script>
        (function () {
            const menu = document.getElementById('verticalMenu');
            const contenido = document.querySelector('.contenido-main');

            function aplicarEstadoMenu() {
                if (window.innerWidth > 992) {
                    // Desktop: mostrar menú con margen
                    menu.classList.add('menu-visible');
                    contenido.style.marginLeft = '200px';
                } else {
                    // Mobile: ocultar menú, sin margen
                    menu.classList.remove('menu-visible');
                    contenido.style.marginLeft = '0';
                }
            }

            // Aplicar al cargar
            aplicarEstadoMenu();

            // Aplicar al redimensionar la ventana
            window.addEventListener('resize', aplicarEstadoMenu);

            // Botón toggle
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
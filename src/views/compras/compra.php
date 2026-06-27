<div id="compra-modalPopup" class="modal-compra">
    <div class="container-fluid" style="margin-top: 64px; background-color: var(--bg-light);">
        <div class="row w-100">

            <!-- Botón de cerrar a la derecha -->
            <div class="col-lg-12 d-flex justify-content-end align-items-center">
                <button type="button" onclick="cerrar()" class="btn btn-danger mb-2"
                    style="font-size: 20px; padding: 5px 10px;">
                    <i class="bi bi-x"></i> <!-- Icono de "X" de Bootstrap Icons -->
                </button>

            </div>
        </div>

        <div class="container" style="background-color:  #f8fafc">
            <!-- Header Section -->
            <div class="compra-header">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6 mb-3 mb-lg-0">
                        <h3 class="mb-0" style="color: #1e293b; font-weight: 700;">
                            <i class="bi bi-box-seam"></i> Actualizar Compra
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
                <div class="col-lg-8 col-xl-9">

                    <!-- Supplier & Invoice Info -->
                    <div class="form-section">
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="proveedor" class="form-label">
                                    <i class="bi bi-building"></i> Proveedor
                                </label>
                                <input type="text" class="form-control" id="proveedor"
                                    placeholder="Nombre del proveedor" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{7,30}" required>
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
                                            placeholder="Código o nombre  del producto..." onkeyup="buscarProducto()"
                                            required>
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
                                <table class="table" id="invoice_table">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cantidad</th>
                                            <th>Unidad</th>
                                            <th>P. Compra</th>
                                            <th>P. Venta</th>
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
                <div class="col-lg-4 col-xl-3">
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

                        <!-- Action Buttons -->
                        <div class="action-buttons-sidebar">
                            <button onclick="actualizar_compra_productos()" class="btn-compra btn-compra-success"
                                id="create-invoice">
                                <i class="bi bi-check-circle"></i> Actualizar Compra
                            </button>
                            <button onclick="cerrar()" class="btn-compra btn-compra-danger" id="cancel-invoice">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
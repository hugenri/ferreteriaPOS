<div class="container mt-4 mb-4">
    <div class="invoice-modal">
        <div class="invoice-content">
            <button class="close-btn-invoice" onclick="close_modal_popup('verCompra-modal')">
                &times;
            </button>

            <!-- Header con información principal -->
            <div class="invoice-header">
                <h2>📦 Detalles de Compra</h2>
                <div class="header-info">
                    <div class="info-badge">
                        <strong>Compra N°</strong>
                        <span id="codigo-compra">106</span>
                    </div>
                    <div class="info-badge">
                        <strong>Factura N°</strong>
                        <span id="numero_factura">78956</span>
                    </div>
                    <div class="info-badge">
                        <strong>Registrado por</strong>
                        <span id="nombre-empleado">Enrique Chap Ronqu</span>
                    </div>
                    <div class="info-badge">
                        <strong>Fecha</strong>
                        <span id="fecha_compra">21 December 2025</span>
                    </div>
                </div>
            </div>

            <!-- Información del Proveedor -->
            <div class="section-card">
                <div class="section-title">
                    👤 Información del Proveedor
                </div>
                <div class="info-row">
                    <div class="info-item">
                        <strong>Nombre del Proveedor</strong>
                        <span id="nombre_proveedor">Juan Gómez Martínez</span>
                    </div>
                    <div class="info-item">
                        <strong>Empresa</strong>
                        <span id="nombre_empresa">Gómez innovatech</span>
                    </div>
                    <div class="info-item">
                        <strong>Correo Electrónico</strong>
                        <span id="email_proveedor">juan.gomez@live.com</span>
                    </div>
                </div>
            </div>

            <!-- Tabla de Productos -->
            <div class="section-card">
                <div class="section-title">
                    📋 Productos Comprados
                </div>
                <div class="table-wrapper table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Imagen</th>
                                <th>Cantidad</th>
                                <th class="text-nowrap">Precio de Compra</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="productos_table">
                            <!-- Aquí se insertarán los productos dinámicamente -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Total -->
            <div class="total-section">
                <div class="total-label">Total de Compra</div>
                <div class="total-amount">$<span id="total_compra">789.00</span></div>
            </div>
        </div>
    </div>
</div>
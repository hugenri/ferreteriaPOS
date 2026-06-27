<div id="datosFactura-container" class="container">
    <!-- Botón de cerrar -->
    <div class="row">
        <div class="col-12 d-flex justify-content-end mt-3 mb-3">
            <button type="button" onclick="cerrar_ventana_modal('datosFactura-modal')" class="factura-btn-close">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>

    <!-- Card principal -->
    <div class="row">
        <div class="col-12">
            <div class="factura-main-card">
                <!-- Header -->
                <div class="factura-invoice-header">
                    <div class="row align-items-center">
                        <div class="col-lg-10 col-md-8">
                            <h4>
                                <i class="bi bi-receipt"></i>
                                DATOS PARA LA FACTURA
                            </h4>
                            <p>Código de Venta: <strong id="codigo-venta"></strong></p>
                        </div>
                        
                    </div>
                </div>

                <!-- Body -->
                <div class="factura-invoice-body">
                    <!-- Información superior -->
                    <div class="factura-info-top">
                        <div class="row">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <p><strong>Fecha de venta:</strong> <span id="fecha-venta"></span></p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p><strong>Estado:</strong> <span class="factura-status-badge" id="estado-venta"></span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Datos del Cliente -->
                    <div class="factura-client-section">
                        <h5>
                            <i class="bi bi-person-circle"></i>
                            Datos del Cliente
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nombre:</strong> <span id="nombre-cliente"></span></p>
                                <p><strong>RFC:</strong> <span id="rfc-cliente"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Teléfono:</strong> <span id="telefono-cliente"></span></p>
                                <p><strong>Email:</strong> <span id="email-cliente"></span></p>
                            </div>
                        </div>

                        <p class="mt-3 mb-2"><strong><i class="bi bi-geo-alt-fill"></i> Dirección:</strong></p>
                        <div class="factura-address-box">
                            <p id="direccion-cliente">

                            </p>
                        </div>
                    </div>

                    <!-- Productos -->
                    <div class="factura-products-section">
                        <h5
                            style="color: #0d6efd; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                            <i class="bi bi-file-earmark-text"></i>
                            Productos
                        </h5>
                        <div class="factura-table-responsive table-responsive">
                            <table class="table table-striped factura-products-table">
                                <thead>
                                    <tr>
                                        <th class="text-nowrap">Descripción</th>
                                        <th class="text-end">Precio</th>
                                        <th class="text-center">Cantidad</th>
                                        <th class="text-end text-nowrap">Precio Descuento</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="productos-venta">
                                    <!-- Productos se insertarán dinámicamente aquí -->

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Totales -->
                    <div class="factura-totals-section">
                        <table class="table table-borderless factura-tabla-totales">
                            <tbody>
                                <tr>
                                    <td>Subtotal:</td>
                                    <td id="subtotal-venta"></td>
                                </tr>
                                <tr>
                                    <td>Descuento:</td>
                                    <td id="descuento-venta"></td>
                                </tr>
                                <tr>
                                    <td>IVA (16%):</td>
                                    <td id="iva-venta"></td>
                                </tr>
                                <tr class="factura-total-main-row">
                                    <td>Total:</td>
                                    <td id="total-venta"></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="factura-total-texto-box" id="total-venta-texto">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
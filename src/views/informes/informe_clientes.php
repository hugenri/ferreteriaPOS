<div class="card">
    <div class="card-header bg-success text-white">
        <h4><i class="bi bi-people-fill"></i> Informe de Clientes con Más Compras</h4>
    </div>
    <div class="card-body">
        <!-- Filtros -->
        <div class="row mb-3 justify-content-center">
            <div class="col-10 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-filtrar-fechas" data-informe="cli"
                        data-callback="getTopClientes" data-color="success">
                        <i class="bi bi-funnel"></i> Filtrar por Fecha
                    </button>
                    <!-- AGREGADO d-none -->
                    <button type="button" class="btn btn-outline-secondary btn-limpiar-filtros d-none"
                        data-informe="cli">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </button>
                </div>
                <button type="button" class="btn btn-success" onclick="exportar('clientes')">
                    <i class="bi bi-file-excel"></i> Exportar
                </button>
            </div>
        </div>

        <!-- Indicador de filtros activos -->
        <div class="row mb-3 justify-content-center">
            <div class="col-10">
                <div id="filtros-activos-cli" class="alert alert-info alert-dismissible fade show d-none" role="alert">
                    <i class="bi bi-info-circle"></i>
                    <strong>Filtros activos:</strong> <span class="texto-filtros-activos"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <!-- Inputs ocultos para guardar fechas -->
        <input type="hidden" id="fecha_inicio_cli" value="">
        <input type="hidden" id="fecha_fin_cli" value="">

        <!-- Resumen -->
        <!--
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="text-muted">Total Ventas Clientes Top</h6>
                        <h3 class="mb-0" id="total-ventas-clientes">$0.00</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="text-muted">Promedio por Cliente</h6>
                        <h3 class="mb-0" id="promedio-cliente">$0.00</h3>
                    </div>
                </div>
            </div>
        </div>
        -->
        <!-- Aquí se cargará el contenido de cada informe -->
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <div class="row mb-1 border-bottom">

                </div>
            </div>
        </div>

        <div id="table-contenido" class="row justify-content-center align-items-center">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <!-- Primera fila -->
                <div class="row g-4">
                    <div class="col-lg-8 d-flex align-items-center">
                        <label for="num_registros_clientes" class="me-2">Mostrar:</label>
                        <select name="num_registros" id="num_registros_clientes"
                            onchange="get_numero_registros_clientes()" class="form-select" style="width: 70px;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <div class="ms-2">Registro</div>
                    </div>

                    <div class="col-lg-4 d-flex align-items-center justify-content-end">
                        <label for="datoBusquedaClientes" class="me-2">Buscar:</label>
                        <input type="text" name="datoBusquedaClientes" id="datoBusquedaClientes" class="form-control"
                            style="height: 35px !important;">
                    </div>
                </div>

                <!-- Segunda fila -->
                <div class="row py-4">
                    <div class="table-responsive">
                        <table id="table" class="table-bordered table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Teléfono</th>
                                    <th class="text-nowrap">Total Comprado</th>
                                    <th>Frecuencia</th>
                                    <th class="text-nowrap">Promedio por Compra</th>
                                    <th class="text-nowrap">Última Compra</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <!--cuerpo de la tabla. -->
                            <tbody id="tablaBodyClientes"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Tercera fila -->
                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-2">
                        <span id="total-clientes"></span>
                    </div>
                    <div class="col-lg-6 col-md-12" id="nav-paginacion-clientes"></div>

                    <input type="hidden" id="pagina_clientes" value="1">
                    <input type="hidden" id="orderCol-clientes" value="0">
                    <input type="hidden" id="orderType-clientes" value="asc">
                </div>
            </div>
        </div>


        <!-- detalles -->

        <!-- Modal Detalle Cliente -->
        <div class="modal fade" id="modalDetalleCliente" tabindex="-1" aria-labelledby="modalDetalleClienteLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="modalDetalleClienteLabel">
                            <i class="bi bi-person-circle"></i> Detalle del Cliente
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Información del Cliente -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <h6 class="text-muted">Nombre:</h6>
                                                <p class="fw-bold" id="detalle-nombre"></p>
                                            </div>
                                            <div class="col-md-3">
                                                <h6 class="text-muted">Teléfono:</h6>
                                                <p id="detalle-telefono"></p>
                                            </div>
                                            <div class="col-md-3">
                                                <h6 class="text-muted">Email:</h6>
                                                <p id="detalle-email"></p>
                                            </div>
                                            <div class="col-md-3">
                                                <h6 class="text-muted">Dirección:</h6>
                                                <p id="detalle-direccion"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Estadísticas -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card text-center bg-primary text-white">
                                    <div class="card-body">
                                        <h6>Total Comprado</h6>
                                        <h3 id="detalle-total-comprado">$0.00</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center bg-info text-white">
                                    <div class="card-body">
                                        <h6>Frecuencia</h6>
                                        <h3 id="detalle-frecuencia">0</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center bg-success text-white">
                                    <div class="card-body">
                                        <h6>Promedio/Compra</h6>
                                        <h3 id="detalle-promedio">$0.00</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center bg-warning">
                                    <div class="card-body">
                                        <h6>Última Compra</h6>
                                        <h3 id="detalle-ultima-compra">-</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Historial de Compras -->
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="mb-3">
                                    <i class="bi bi-file-earmark-text"></i> Historial de Compras
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Productos</th>
                                                <th>Cantidad Items</th>
                                                <th>Total</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="detalle-historial-compras">
                                            <tr>
                                                <td colspan="5" class="text-center">Cargando...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Productos Más Comprados -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="mb-3">
                                    <i class="bi bi-clipboard-data"></i> Productos Más Comprados
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead class="table-secondary">
                                            <tr>
                                                <th>Producto</th>
                                                <th>Cantidad Total</th>
                                                <th>Total Gastado</th>
                                            </tr>
                                        </thead>
                                        <tbody id="detalle-productos-favoritos">
                                            <tr>
                                                <td colspan="3" class="text-center">Cargando...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
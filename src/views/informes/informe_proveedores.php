<div class="card">
    <div class="card-header bg-warning text-dark">
        <h4><i class="bi bi-truck"></i> Informe de Ventas por Proveedor</h4>
    </div>
    <div class="card-body">
        <!-- Filtros -->
        <div class="row mb-3 justify-content-center">
            <div class="col-10 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-filtrar-fechas" data-informe="prov"
                        data-callback="getInformeProveedores" data-color="warning">
                        <i class="bi bi-funnel"></i> Filtrar por Fecha
                    </button>
                    <!-- AGREGADO d-none -->
                    <button type="button" class="btn btn-outline-secondary btn-limpiar-filtros d-none"
                        data-informe="prov">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </button>
                </div>
                <button type="button" class="btn btn-success" onclick="exportar('proveedores')">
                    <i class="bi bi-file-excel"></i> Exportar
                </button>
            </div>
        </div>

        <!-- Indicador de filtros activos -->
        <div class="row mb-3 justify-content-center">
            <div class="col-10">
                <div id="filtros-activos-prov" class="alert alert-info alert-dismissible fade show d-none" role="alert">
                    <i class="bi bi-info-circle"></i>
                    <strong>Filtros activos:</strong> <span class="texto-filtros-activos"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <!-- Inputs ocultos para guardar fechas -->
        <input type="hidden" id="fecha_inicio_prov" value="">
        <input type="hidden" id="fecha_fin_prov" value="">




        <div id="table-contenido" class="row justify-content-center align-items-center">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <!-- Primera fila -->
                <div class="row g-4">
                    <div class="col-lg-8 d-flex align-items-center">
                        <label for="num_registros_proveedores" class="me-2">Mostrar:</label>
                        <select name="num_registros" id="num_registros_proveedores"
                            onchange="get_numero_registros_proveedores()" class="form-select" style="width: 70px;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <div class="ms-2">Registro</div>
                    </div>

                    <div class="col-lg-4 d-flex align-items-center justify-content-end">
                        <label for="datoBusquedaProveedores" class="me-2">Buscar:</label>
                        <input type="text" name="datoBusquedaProveedores" id="datoBusquedaProveedores"
                            class="form-control" style="height: 35px !important;">
                    </div>
                </div>

                <!-- Segunda fila -->
                <div class="row py-4">
                    <div class="table-responsive">
                        <table id="table" class="table-bordered table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Proveedor</th>
                                    <th>Total Vendido</th>
                                    <th>Unidades</th>
                                    <th>Margen Ganancia</th>
                                    <th>% Participación</th>
                                </tr>
                            </thead>

                            <!--cuerpo de la tabla. -->
                            <tbody id="tablaBodyProveedores"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Tercera fila -->
                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-2">
                        <span id="total-proveedores"></span>
                    </div>
                    <div class="col-lg-6 col-md-12" id="nav-paginacion-proveedores"></div>

                    <input type="hidden" id="pagina_proveedores" value="1">
                    <input type="hidden" id="orderCol-proveedores" value="0">
                    <input type="hidden" id="orderType-proveedores" value="asc">
                </div>
            </div>
        </div>
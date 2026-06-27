<div class="card">
    <div class="card-header bg-primary text-white">
        <h4><i class="bi bi-graph-up"></i> Informe de Margen de Ganancia por Producto</h4>
    </div>
    <div class="card-body">
        <!-- Filtros -->
        <div class="row mb-3 justify-content-center">
            <div class="col-10 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-filtrar-fechas" data-informe="margen"
                        data-callback="getMargenGanancia" data-color="primary">
                        <i class="bi bi-funnel"></i> Filtrar por Fecha
                    </button>
                    <!-- AGREGADO d-none para ocultar por defecto -->
                    <button type="button" class="btn btn-outline-secondary btn-limpiar-filtros d-none"
                        data-informe="margen">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </button>
                </div>
                <button type="button" class="btn btn-success" onclick="exportar('margenGanancia')">
                    <i class="bi bi-file-excel"></i> Exportar
                </button>
            </div>
        </div>

        <!-- Indicador de filtros activos -->
        <div id="filtros-activos-margen" class="alert alert-info alert-dismissible fade show d-none" role="alert">
            <i class="bi bi-info-circle"></i>
            <strong>Filtros activos:</strong> <span class="texto-filtros-activos"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <!-- Inputs ocultos para guardar fechas -->
        <input type="hidden" id="fecha_inicio_margen" value="">
        <input type="hidden" id="fecha_fin_margen" value="">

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
                        <label for="num_registros_margen" class="me-2">Mostrar:</label>
                        <select name="num_registros" id="num_registros_margen" onchange="cambiarNumeroRegistrosMargen()"
                            class="form-select" style="width: 70px;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <div class="ms-2">Registro</div>
                    </div>

                    <div class="col-lg-4 d-flex align-items-center justify-content-end">
                        <label for="datoBusquedaMargen" class="me-2">Buscar:</label>
                        <input type="text" name="datoBusquedaMargen" id="datoBusquedaMargen" class="form-control"
                            style="height: 35px !important;">
                    </div>
                </div>

                <!-- Segunda fila -->
                <div class="row py-4">
                    <div class="table-responsive">
                        <table id="table" class="table-bordered table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th class="text-nowrap">Código</th>
                                    <th class="text-nowrap">Producto</th>
                                    <th class="text-nowrap">Presentación</th>
                                    <th class="text-nowrap">Costo</th>
                                    <th class="text-nowrap">Precio Venta</th>
                                    <th class="text-nowrap">Margen Ganancia</th>
                                    <th class="text-nowrap">% Margen</th>
                                    <th class="text-nowrap">Unidades Vendidas</th>
                                    <th class="text-nowrap">Margen Total</th>
                                </tr>
                            </thead>

                            <!--cuerpo de la tabla. -->
                            <tbody id="tablaBodyMargen"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Tercera fila -->
                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-2">
                        <span id="total-margen"></span>
                    </div>
                    <div class="col-lg-6 col-md-12" id="nav-paginacion-margen"></div>

                    <input type="hidden" id="pagina_margen" value="1">
                    <input type="hidden" id="orderCol-margen" value="0">
                    <input type="hidden" id="orderType-margen" value="asc">
                </div>
            </div>
        </div>
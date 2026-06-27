<div class="card">
    <div class="card-header bg-info text-white">
        <h4><i class="bi bi-arrow-repeat"></i> Informe de Rotación de Inventario</h4>
    </div>
    <div class="card-body">
        <!-- Filtros -->
        <div class="row mb-3 justify-content-center">
            <div class="col-10 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary text-white btn-filtrar-fechas" data-informe="rot"
                        data-callback="getRotacionInventario" data-color="info">
                        <i class="bi bi-funnel"></i> Filtrar por Fecha
                    </button>
                    <!-- OCULTO POR DEFECTO con d-none -->
                    <button type="button" class="btn btn-outline-secondary btn-limpiar-filtros d-none"
                        data-informe="rot">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </button>
                </div>
                <button type="button" class="btn btn-success" onclick="exportar('rotacion')">
                    <i class="bi bi-file-excel"></i> Exportar
                </button>
            </div>
        </div>

        <!-- Indicador de filtros activos -->
        <div class="row mb-3 justify-content-center">
            <div class="col-10">
                <div id="filtros-activos-rot" class="alert alert-info alert-dismissible fade show d-none" role="alert">
                    <i class="bi bi-info-circle"></i>
                    <strong>Filtros activos:</strong> <span class="texto-filtros-activos"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <!-- Inputs ocultos para guardar fechas -->
        <input type="hidden" id="fecha_inicio_rot" value="">
        <input type="hidden" id="fecha_fin_rot" value="">


        <!-- Alertas de inventario -->
        <div class="row mb-3 justify-content-center">
            <div class=" col-lg-10 col-md-10 col-sm-10 alert alert-warning" role="alert" id="alerta-inventario"
                style="display: none;">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Atención:</strong> <span id="texto-alerta"></span>
            </div>
        </div>


        <div id="table-contenido" class="row justify-content-center align-items-center">
            <div class="col-lg-10 col-md-10 col-sm-10">
                <!-- Primera fila -->
                <div class="row g-4">
                    <div class="col-lg-8 d-flex align-items-center">
                        <label for="num_registros_rotacion" class="me-2">Mostrar:</label>
                        <select name="num_registros" id="num_registros_rotacion"
                            onchange="get_numero_registros_rotacion()" class="form-select" style="width: 70px;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <div class="ms-2">Registro</div>
                    </div>

                    <div class="col-lg-4 d-flex align-items-center justify-content-end">
                        <label for="datoBusquedaRotacion" class="me-2">Buscar:</label>
                        <input type="text" name="datoBusquedaRotacion" id="datoBusquedaRotacion" class="form-control"
                            style="height: 35px !important;">
                    </div>
                </div>

                <!-- Segunda fila -->
                <div class="row py-4">
                    <div class="table-responsive">
                        <table id="table" class="table-bordered table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Producto</th>
                                    <th>Inventario Actual</th>
                                    <th>Total Comprado</th>
                                    <th>Total Vendido</th>
                                    <th>Rotación</th>
                                    <th>Días de Inventario</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>

                            <!--cuerpo de la tabla. -->
                            <tbody id="tablaBodyRotacion"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Tercera fila -->
                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-2">
                        <span id="total-rotacion"></span>
                    </div>
                    <div class="col-lg-6 col-md-12" id="nav-paginacion-rotacion"></div>

                    <input type="hidden" id="pagina_rotacion" value="1">
                    <input type="hidden" id="orderCol-rotacion" value="0">
                    <input type="hidden" id="orderType-rotacion" value="asc">
                </div>
            </div>
        </div>
<div class="row">
    <!-- Botón de Cerrar (con "X" roja) -->
    <div class="col-12 d-flex justify-content-end">
        <button type="button" onclick="close_modal('clientes-modal')" class="btn btn-danger mb-5"
            style="font-size: 20px; padding: 5px 10px;">
            <i class="bi bi-x"></i> <!-- Icono de "X" -->
        </button>
    </div>
    <div class="col-lg-2 mx-auto text-center mb-3">
        <h2>Clientes</h2>
    </div>
</div>

<div id="table-contenido" class="row justify-content-center align-items-center">
    <div class="col-lg-10 col-md-12 col-sm-12">
        <!-- Primera fila -->
        <div class="row g-4">
            <div class="col-lg-5 d-flex align-items-center">
                <label for="num_registros" class="me-2">Mostrar:</label>
                <select name="num_registros" id="num_registros" class="form-select" style="width: 70px;">
                    <option value="5" selected>5</option>
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <div class="ms-2">Registro</div>
            </div>

            <div class="col-lg-7 d-flex align-items-center justify-content-end">
                <label for="campo" class="me-2">Buscar:</label>
                <input type="text" name="campo" id="campo" class="form-control validar-contenido"
                    placeholder="Buscar cliente por nombre, correo o teléfono..." style="height: 40px !important;"
                    maxlength="50">
            </div>
        </div>

        <!-- Segunda fila -->
        <div class="row py-4">
            <div class="table-responsive">
                <table id="table" class="table-bordered table table-striped table-sm">
                    <thead>
                        <th class="text-nowrap sort asc">Nombre <span class="sort-arrow">▼</span></th>
                        <th class="text-nowrap sort asc">Teléfono <span class="sort-arrow">▼</span></th>
                        <th class="text-nowrap sort asc">Email <span class="sort-arrow">▼</span></th>
                        <th></th>
                    </thead>

                    <!--cuerpo de la tabla. -->
                    <tbody id="tabla-tbody-clientes"></tbody>
                </table>
            </div>
        </div>

        <!-- Tercera fila -->
        <div class="row">
            <div class="col-lg-6 col-md-12 mb-2">
                <p id="lbl-total"></p>
            </div>
            <div class="col-lg-6 col-md-12" id="nav-paginacion"></div>

            <input type="hidden" id="pagina" value="1">
            <input type="hidden" id="orderCol" value="0">
            <input type="hidden" id="orderType" value="asc">
        </div>
    </div>
</div>
</div>
</div>
</div>
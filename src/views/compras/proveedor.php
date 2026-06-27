<div class="row mb-2">
    <!-- Botón de Cerrar (con "X" roja) -->
    <div class="col-12 d-flex justify-content-end">
        <button type="button" onclick="close_modal_popup('proveedor-modalPopup')" class="btn btn-danger mb-5"
            style="font-size: 20px; padding: 5px 10px;">
            <i class="bi bi-x"></i> <!-- Icono de "X" -->
        </button>
    </div>
    <div class="col-lg-2 mx-auto text-center">
        <h2>Proveedores</h2>
    </div>
</div>

<!-- Contenedor para Proveedores -->
<div id="table-contenido-proveedores" class="row justify-content-center align-items-center">
    <div class="col-lg-10 col-md-10 col-sm-10">
        <!-- Primera fila -->
        <div class="row g-4">
            <div class="col-lg-8 d-flex align-items-center">
                <label for="proveedor-num-registros" class="me-2">Mostrar:</label>
                <select name="proveedor-num-registros" id="proveedor-num-registros" class="form-select"
                    style="width: 70px;">
                    <option value="5" selected>5</option>
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <div class="ms-2">Registro</div>
            </div>

            <div class="col-lg-4 d-flex align-items-center justify-content-end">
                <label for="campo-busqueda" class="me-2">Buscar:</label>
                <input type="text" name="campo-busqueda" id="campo-busqueda" class="form-control validar-contenido"
                    style="height: 35px !important;"
                    oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '')" maxlength="40">
            </div>
        </div>

        <!-- Segunda fila -->
        <div class="row py-4">
            <div class="table-responsive">
                <table id="table_proveedores" class="table-bordered table table-striped table-sm">
                    <thead>
                        <th class="text-nowrap sortCol asc">Nombre del contacto <span class="sortArrow">▼</span></th>
                        <th class="text-nowrap sortCol asc">Empresa <span class="sortArrow">▼</span></th>
                        <th></th>
                    </thead>

                    <tbody id="tabla-tbody-proveedores"></tbody>
                </table>
            </div>
        </div>

        <!-- Tercera fila -->
        <div class="row">
            <div class="col-lg-6 col-md-12 mb-2">
                <p id="lbl-total-proveedores"></p>
            </div>
            <div class="col-lg-6 col-md-12" id="nav-paginacion-proveedores"></div>

            <input type="hidden" id="pagina-proveedores" value="1">
            <input type="hidden" id="orderCol-proveedores" value="0">
            <input type="hidden" id="orderType-proveedores" value="asc">
        </div>
    </div>
</div>
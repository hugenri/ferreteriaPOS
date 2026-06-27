<form id="formCashRegister" class="custom-form shadow">
    <div class="row mb-2">
        <div class="col-md-6 mb-2">
            <div class="mb-3">
                <h4 id="title">Apertura de Caja</h4>
            </div>
        </div>
    </div>
    <input type="hidden" id="id_caja" name="id_caja" value="">
    <input type="hidden" name="csrfToken" value="<?= $_SESSION['csrf_token']; ?>">

    <div class="row mb-2">
        <div id="empleadoContainer" class="col-md-6 mb-2">
            <div class="form-floating position-relative">
                <input type="text" class="form-control" id="empleado" name="empleado" placeholder="" autocomplete="off"
                    onclick="toggleDropdown()" required>
                <label for="empleado">Empleado:</label>
                <div class="invalid-feedback">Selecciona un empleado válido.</div>

                <!-- Dropdown personalizado -->
                <div class="dropdown-menu w-100" id="empleadoDropdown" style="max-height: 200px; overflow-y: auto;">
                    <!-- Opciones se cargarán aquí -->
                </div>

                <input type="hidden" id="idEmpleado" name="idEmpleado">
            </div>
        </div>

        <div class="col-md-6 mb-2">
            <div class="form-floating">
                <input type="datetime-local" class="form-control" id="date" name="fecha" value="" required readonly>
                <label for="date">Fecha de Apertura:</label>
            </div>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6 mb-2">
            <div class="form-floating">
                <input type="text" class="form-control validar-contenido" id="monto" name="monto" placeholder=""
                    pattern="^\d{2,5}(\.\d{1,2})?$" required>
                <label for="monto">Monto de Apertura:</label>
                <div class="invalid-feedback">Ingresa un monto válido.</div>
            </div>
        </div>

        <div class="col-md-6 mb-2">
            <div class="form-floating">
                <textarea class="form-control validar-contenido" id="observations" name="observaciones" placeholder=""
                    minlength="10" maxlength="70"></textarea>
                <label for="observations">Observaciones:</label>
                <div class="invalid-feedback">Ingresa observaciones si es necesario (entre 10 y 70 caracteres).</div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end mt-4 mb-3">
        <button type="button" id="btn-close-cashRegister" class="btn btn-danger px-4 py-2 rounded-pill w-25"
            onclick="cerrar_formulario_apertura_caja()">Cancelar</button>
        <button type="button" id="btn-open-cashRegister" class="btn btn-primary px-4 py-2 rounded-pill w-25"
            onclick="abrirCaja()">Apertura de Caja</button>

    </div>
</form>
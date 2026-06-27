<form id="formCloseCashRegister" class="custom-form shadow">
    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="mb-0">Cierre de Caja</h4>
        </div>
    </div>

    <!-- Información del Cierre -->
    <div class="row mb-3">
        <div class="col-lg-6">
            <div class="form-floating">
                <input type="text" class="form-control" id="empleado_cierre" name="empleado_cierre" placeholder=""
                    readonly>
                <label for="empleado_cierre">Empleado:</label>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-floating">
                <input type="datetime-local" class="form-control" id="fecha_cierre" name="fecha_cierre" required
                    readonly>
                <label for="fecha_cierre">Fecha y Hora de Cierre:</label>
            </div>
        </div>
    </div>

    <!-- Monto en Caja (Input Principal) -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="form-floating">
                <input type="text" class="form-control validar-contenido" id="monto_caja_cierre"
                    name="monto_caja_cierre" placeholder="" maxlength="10"
                    pattern="^(\d{1,3}(,\d{3})*|\d+)(\.\d{1,2})?$" required oninput="calcularMontoCaja()">
                <label for="monto_caja_cierre">Monto en Caja:</label>
                <div class="invalid-feedback">Ingresa un monto válido.</div>
            </div>
        </div>
        <div class="col-lg-6">
            <!-- Espacio reservado o podría ir aquí otro campo si lo necesitas -->
        </div>
    </div>

    <!-- Comparación: Monto Sistema vs Diferencia (Destacado) -->
    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="border border-2 border-primary rounded p-3 bg-light">
                <div class="row">
                    <div class="col-6">
                        <p class="mb-0 fw-semibold">Monto Sistema: <span class="text-primary fs-5">$<span
                                    id="monto-ventas-sistema">0.00</span></span></p>
                    </div>
                    <div class="col-6">
                        <p class="mb-0 fw-semibold">Diferencia: <span class="text-danger fs-5"><span
                                    id="diferencia-caja">$0.00</span></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detalles del Efectivo -->
    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="border border-2 border-primary rounded p-3">
                <div class="row">
                    <div class="col-md-4">
                        <p class="mb-2 mb-md-0">Efectivo Inicial: <span class="fw-semibold">$<span
                                    id="efectivo_inicial">0.00</span></span></p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-2 mb-md-0">Entradas de Dinero: <span class="fw-semibold text-success">$<span
                                    id="entradas_dinero">0.00</span></span></p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-0">Salida de Dinero: <span class="fw-semibold text-danger">$<span
                                    id="salida_dinero">0.00</span></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Observaciones -->
    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="form-floating">
                <textarea class="form-control validar-contenido" id="observaciones_cierre" name="observaciones_cierre"
                    placeholder="" minlength="10" maxlength="100" style="height: 100px"></textarea>
                <label for="observaciones_cierre">Observaciones:</label>
                <div class="invalid-feedback">Ingresa observaciones si es necesario (al menos 10 y maximo 100
                    caracteres).</div>
            </div>
        </div>
    </div>

    <!-- Botones -->
    <div class="d-flex gap-2 justify-content-end mt-4 mb-2">
        <button type="button" class="btn btn-danger px-4 py-2 rounded-pill" style="min-width: 140px;"
            onclick="close_formCashRegister()">Cancelar</button>
        <button type="button" id="btn-close-cash-register" class="btn btn-primary px-4 py-2 rounded-pill"
            style="min-width: 140px;" onclick="cerrarCaja()">Cerrar Caja</button>
    </div>
</form>
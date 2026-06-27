<div id="recuperacionPasswordContainer" class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recuperar Contraseña</h5>
                    <button type="button" onclick="closePopup('recuperacionPassword')"
                        style="border: none; background: transparent; color: red; font-size: 3rem; cursor: pointer;">
                        &times; <!-- símbolo de la 'X' -->
                    </button>
                </div>
                <div class="card-body">
                    <form id="recoveryPassword" class="formulario">
                <p class="text-muted mb-3">Ingrese su correo de inicio de sesión</p>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="emailUser" name="emailUser" placeholder=""
                                required pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$">
                            <label for="emailUser">Correo Electrónico:</label>
                            <div class="invalid-feedback">Ingresa un correo electrónico válido</div>
                        </div>
                        <div class="d-grid">
                            <button type="button" class="btn btn-primary rounded-pill"
                                onclick="solicitarRestablecimientoPasword()">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="cambioPasswordContainer" class="container mt-5" style="display: none;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="alert alert-info text-center" role="alert">
                Se ha enviado un correo electrónico con un código. Por favor, verifica tu correo e ingresa el código a
                continuación junto con tu nueva contraseña.
            </div>
            <div class="card">
                <div class="card-header text-center">
                    <h3>Cambio de contraseña</h3>
                </div>
                <div class="card-body">
                    <form id="passwordRecovery-form" class="formulario">
                        <input type="hidden" id="email-user" name="email_user" value="" />
                        <!-- Campo oculto para el ID del cliente -->
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="code" name="code"
                                placeholder="Ingrese el código" required pattern="\d{1,6}" maxlength="6">
                            <label for="code" class="form-label">Código:</label>
                            <div class="invalid-feedback">Ingresa un código válido</div>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="newPassword" name="newPassword"
                                placeholder="Ingrese su nueva contraseña" required minlength="8" maxlength="16"
                                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\d\s])[A-Za-z\d\W\S]{8,16}$">
                            <label for="newPassword" class="form-label">Nueva Contraseña:</label>
                            <div class="invalid-feedback">
                                La contraseña debe tener mínimo 8 y máximo 16 caracteres, incluir al menos
                                una letra mayúscula, una letra minúscula, un número y al menos un carácter
                                especial.
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary w-100 rounded-pill"
                            onclick="restablecerPasword()">Enviar</button>
                    </form>
                    <div id="message" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</div>
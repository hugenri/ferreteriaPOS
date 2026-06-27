<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <!-- Incluir los estilos de Bootstrap 5 -->
    <script src="https://www.google.com/recaptcha/api.js?render=<?= $_ENV['RECAPTCHA_PUBLIC_KEY'] ?>"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="<?= $_ENV['URL']; ?>public/css/style.css" rel="stylesheet">
    <link href="<?= $_ENV['URL']; ?>public/css/alert.css" rel="stylesheet">

</head>

<body class="d-flex flex-column min-vh-100">
    <div class="container-fluid flex-grow-1">



        <div id="containerFormLogin" class="container">

            <div class="row justify-content-center mb-3">
                <div class="col-lg-5 col-md-5 col-sm-8">
                    <form id="formLogin" class="formulario shadow">

                        <div class="image-container d-flex justify-content-center mb-4">
                            <!--  contenedor div para la imagen -->
                            <img src="<?= $_ENV['URL']; ?>public/images/lock2.png" alt="Imagen">
                        </div>
                        <div class="row">
                            <!-- campos ocultos del token reCaptcha-->
                            <input type="hidden" id="recaptchaToken" name="token">
                            <input type="hidden" id="recaptchaAction" name="action">
                            <input type="hidden" id="redirectUrl" name="redirectUrl">
                            <!-- Campo oculto para la URL de redirección -->
                            <div class="col-12">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <img src="<?= $_ENV['URL']; ?>public/images/email.png" alt="Email Icon">
                                    </span>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email"
                                        required pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$">
                                    <div class="invalid-feedback">Ingresa un correo electrónico válido</div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <img src="<?= $_ENV['URL']; ?>public/images/key.png" alt="Password Icon">
                                    </span>
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Password" required
                                        pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\d\s])[A-Za-z\d\W\S]{8,16}">
                                    <div class="invalid-feedback">
                                        La contraseña debe tener mínimo 8 y máximo 16 caracteres, incluir al menos una
                                        letra mayúscula, una letra minúscula, un número y al menos un carácter especial.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Checkbox para mostrar la contraseña -->
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="showPassword">
                            <label class="form-check-label" for="showPassword">Mostrar Contraseña</label>
                        </div>

                        <div id="validationMessage-div">
                            <p id="validationMessages"></p>
                        </div>
                        <div class="form-group row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 mt-3 mb-2 rounded-pill"
                                    onclick="login(event)">Acceder</button>

                            </div>
                        </div>
                        <div class="row">

                            <div class="col-6">
                                <a href="javascript:void(0);" class="btn btn-link w-100 mt-3 mb-2"
                                    onclick="openRecuperacionPassword()">¿Olvidaste tu contraseña?</a>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Contenedor para el formulario de recuperacion de contraseña -->
        <div id="recuperacionPassword" class="modalPopup">
            <!-- Contenido del formulario de recuperacion de contraseña  se cargará aquí -->
            <?php include_once 'recuperacionPassword.php'; ?>
        </div>

    </div>
    <!--mantener fuera del contenedor principal la ventana popup-->
    <?php include_once __DIR__ . '/../layout/alert_popup.php'; ?>

    <!-- es requerido -->
    <script>
        let recaptchaPublicKey = "<?= $_ENV['RECAPTCHA_PUBLIC_KEY'] ?>";
        const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>

    <script src="<?= $_ENV['URL']; ?>public/js/login.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function submitOnEnter(event) {
            if (event.key === 'Enter') {
                event.preventDefault(); // Evita la acción predeterminada
                document.getElementById('formLogin').submit(); // Envía el formulario
            }
        }
    </script>

    <script>
        // Script para mostrar/ocultar la contraseña al marcar/desmarcar el checkbox
        document.getElementById('showPassword').addEventListener('change', function () {
            const passwordField = document.getElementById('password');
            if (this.checked) {
                passwordField.type = 'text'; // Cambiar tipo de input a texto para mostrar la contraseña
            } else {
                passwordField.type = 'password'; // Volver a ocultar la contraseña
            }
        });
    </script>

    <script>
        let formularios = document.querySelectorAll('form');

        formularios.forEach(function (formulario) {
            // Buscar TODOS los botones dentro del formulario
            // const submitButton = formulario.querySelector('.submitBtn');

            // Función para validar todo el formulario
            function validarFormulario() {
                const inputs = formulario.querySelectorAll(
                    'input:not([type="hidden"]'
                );

                let todosValidos = true;

                inputs.forEach(input => {
                    // Ignorar campos deshabilitados
                    if (input.disabled) return;

                    //Si es required y está vacío -> inválido
                    if (input.required && !input.value) {
                        todosValidos = false;
                        return;
                    }

                    //Si tiene valor y no cumple validación -> inválido
                    if (input.value && !input.checkValidity()) {
                        todosValidos = false;
                    }
                });
                /*
                if (submitButton) {
                    submitButton.disabled = !todosValidos;
                }
                */
                return todosValidos;
            }




            // Validación al salir del campo
            formulario.addEventListener('blur', function (event) {
                const input = event.target;
                if (!input.matches("input")) return;

                //Si está vacío, no mostrar nada
                if (!input.value) {
                    input.classList.remove('is-valid', 'is-invalid');
                    validarFormulario();
                    return;
                }

                //Si tiene valor, validar
                if (input.checkValidity()) {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                }

                validarFormulario();
            }, true);

            // Validación al enviar
            formulario.addEventListener('submit', function (event) {
                if (!formulario.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                formulario.classList.add('was-validated');
            });

            // Validación inicial
            validarFormulario();
        });
    </script>

    <!-- Pie de página -->
    <?php require_once __DIR__ . '/../layout/footer.php'; ?>

</body>

</html>
<?php
namespace src\controllers;

use src\core\Controller;
use src\core\Session;
use src\core\Seguridad;
use src\utils\validation\ValidarDatos;
use src\core\ReCaptcha;
use src\models\UsuarioModel;
use src\models\CodigoModel;
use src\utils\validation\Validacion_datos_entrada_user;
use src\services\mail\Emailer;
use src\utils\paginacion\Paginator;
use src\utils\pdf\UsuariosPDF;
use src\utils\excel\ExcelExporter;

class UsuarioController extends Controller
{
    protected $userModel;
    protected $emailer;
    protected $codigoModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UsuarioModel();
        $this->emailer = new Emailer();
        $this->codigoModel = new CodigoModel();
    }

    public function index()
    {
        $this->view->loadView("usuarios/index");
    }

    public function create()
    {
        $this->validarCsrf(); //validar csrf

        // Obtener datos del formulario
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $apellidoP = ucfirst(strtolower($this->request->getPost('apellidoPaterno')));
        $apellidoM = ucfirst(strtolower($this->request->getPost('apellidoMaterno')));
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $perfil = $this->request->getPost('perfil');

        // Validar que los datos no estén vacíos
        $data = [$nombre, $apellidoP, $apellidoM, $email, $password, $perfil];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Obtener y ejecutar validaciones
        $validations = Validacion_datos_entrada_user::getValidaciones(
            $nombre,
            $apellidoP,
            $apellidoM,
            $perfil,
            $email,
            $password
        );
        ValidarDatos::validar($validations);

        // Verificar si el email ya existe
        if ($this->userModel->existsByEmail($email)) {
            return $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El usuario no se puede registrar porque el email ya está registrado'
            ]);
        }
        // Configurar el modelo con los datos
        $this->userModel
            ->setNombre($nombre)
            ->setApellidoPaterno($apellidoP)
            ->setApellidoMaterno($apellidoM)
            ->setEmail($email)
            ->setPassword(password_hash($password, PASSWORD_DEFAULT))
            ->setPerfil($perfil)
            ->setFoto('lnmb.png')
            ->setEstatus('activo');

        // Crear usuario
        $result = $this->userModel->create();

        if ($result > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Usuario registrado con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El usuario no se pudo registrar!'
            ]);
        }
    }

    public function update()
    {
        $this->validarCsrf(); //validar csrf


        // Obtener datos del formulario
        $id = $this->request->getPost('id');
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $apellidoP = ucfirst(strtolower($this->request->getPost('apellidoPaterno')));
        $apellidoM = ucfirst(strtolower($this->request->getPost('apellidoMaterno')));
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $perfil = $this->request->getPost('perfil');


        // Validar datos no vacíos
        $data = [$id, $nombre, $apellidoP, $apellidoM, $email, $perfil];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Validaciones
        $validations = Validacion_datos_entrada_user::getValidaciones(
            $nombre,
            $apellidoP,
            $apellidoM,
            $perfil,
            $email,
            $password,
            $id
        );
        $validations = array_filter($validations);
        ValidarDatos::validar($validations);
        // Verificar si el email ya está en uso por otro usuario
        if ($this->userModel->existsByEmailExcludingId($email, $id)) {
            return $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El email ya está registrado, no se puede actualizar los datos del usuario'
            ]);
        }
        // Configurar el modelo
        $this->userModel
            ->setIdUsuario($id)
            ->setNombre($nombre)
            ->setApellidoPaterno($apellidoP)
            ->setApellidoMaterno($apellidoM)
            ->setEmail($email)
            ->setPerfil($perfil);

        // Si hay contraseña, hashearla
        if (!empty($password)) {
            $this->userModel->setPassword(password_hash($password, PASSWORD_DEFAULT));
        }

        // Actualizar usuario
        $resultado_consulta = $this->userModel->update();

        $this->returnResponse($resultado_consulta);
    }

    public function show()
    {
        $datos_consulta = $this->userModel->show();
        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($datos_consulta['columns'], $datos_consulta['table'], $datos_consulta['idUsuario']);
        if ($output == null) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se encontraron datos'
            ]);
        }
        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function delete()
    {
        $this->validarCsrf(); //validar csrf


        $id = $this->request->getPost('id');

        if (!ValidarDatos::validarDatosNoVacios([$id])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        $validations = [
            'numerosEnteros' => [
                'data' => $id,
                'type' => 'number',
                'variable' => 'id usuario',
                'message' => 'Ingrese un número entero en'
            ]
        ];
        ValidarDatos::validar($validations);

        $resultado_consulta = $this->userModel->setIdUsuario($id)->delete();


        $this->returnResponse($resultado_consulta);

    }

    public function updateStatus()
    {
        $this->validarCsrf(); //validar csrf

        $userId = $this->request->getPost('id');
        $newStatus = $this->request->getPost('newStatus');

        if (!ValidarDatos::validarDatosNoVacios([$userId, $newStatus])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        $resultado_consulta = $this->userModel->setIdUsuario($userId)->setEstatus($newStatus)->updateStatus();

        $this->returnResponse($resultado_consulta);
    }

    public function solicitarRestablecerPassword()
    {
        $email = $this->request->getPost('emailUser');
        $reCaptchaToken = $_POST['token'];
        $reCaptchaAction = $_POST['action'];

        // Validación del reCAPTCHA
        if (empty($reCaptchaToken) || empty($reCaptchaAction)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => '¡Error! No se obtuvieron los datos del recaptcha'
            ]);
        }

        if (!ReCaptcha::verificarToken($reCaptchaToken, $reCaptchaAction)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => '¡Error en la validación del recaptcha!'
            ]);
        }

        // Validar formato de email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El correo electrónico no es válido.'
            ]);
        }

        $resultado_consulta = $this->userModel->existsActiveUserByEmail($email);
        // Verificar si el usuario existe y está activo
        if (!$resultado_consulta) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Usted no está registrado o no está activo en el sistema.'
            ]);
        }

        // Generar código de recuperación
        $codigo = random_int(100000, 999999);
        $hashedCode = password_hash($codigo, PASSWORD_BCRYPT);

        $expiryDate = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $result = $this->codigoModel
            ->setEmail($email)
            ->setCodigo($hashedCode)
            ->setTipo('recuperacion')
            ->setFechaExpiracion($expiryDate)
            ->create();

        if ($result) {
            $asunto = 'Recuperación de Contraseña';
            $correoEnviado = $this->emailer->enviarCorreo($email, $codigo, $asunto, 'recuperacion');

            if ($correoEnviado) {
                $this->returnResponse([
                    'estatus' => true,
                    'mensaje' => 'Se ha enviado un enlace de recuperación al correo electrónico.',
                    'email' => $email,
                    'codigo' => $codigo
                ]);
            } else {
                $this->returnResponse([
                    'estatus' => false,
                    'mensaje' => 'Hubo un error al enviar el correo de recuperación.'
                ]);
            }
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se pudo generar el código de recuperación.'
            ]);
        }
    }

    public function restablecer_password()
    {
        $codigo = $this->request->getPost('code');
        $newPassword = $this->request->getPost('newPassword');
        $email = $this->request->getPost('email_user');
        $reCaptchaToken = $_POST['token'];
        $reCaptchaAction = $_POST['action'];

        // Validación del reCAPTCHA
        if (empty($reCaptchaToken) || empty($reCaptchaAction)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => '¡Error! No se obtuvieron los datos del recaptcha'
            ]);
        }

        if (!ReCaptcha::verificarToken($reCaptchaToken, $reCaptchaAction)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => '¡Error en la validación del recaptcha!'
            ]);
        }

        // Validación de datos
        if (!ValidarDatos::validarDatosNoVacios([$codigo, $newPassword, $email])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos'
            ]);
        }

        $validations = [
            'password' => [
                'data' => $newPassword,
                'type' => 'format_password',
                'message' => 'La contraseña debe tener mínimo 8 y máximo 16 caracteres, incluir al menos una letra mayúscula, una letra minúscula, un número y al menos un carácter especial.'
            ],
            'numerosEnteros' => [
                'data' => $codigo,
                'type' => 'number',
                'variable' => 'id_cliente',
                'message' => 'Ingrese un número entero en'
            ],
            'email' => [
                'data' => $email,
                'type' => 'email',
                'variable' => 'email',
                'message' => 'Ingrese un email válido'
            ]
        ];
        ValidarDatos::validar($validations);

        // Control de intentos
        if (!isset($_SESSION['intentos_verificacion'])) {
            $_SESSION['intentos_verificacion'] = 0;
        }

        if ($_SESSION['intentos_verificacion'] >= 3) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Has excedido el número máximo de intentos. Intenta más tarde.',
                'maximoIntentos' => true
            ]);
        }

        // Verificar código
        $result = $this->codigoModel->verifyRecoveryCode($email);

        if (!$result || !password_verify($codigo, $result['codigo'])) {
            $_SESSION['intentos_verificacion'] += 1;
            $intentosRestantes = 3 - $_SESSION['intentos_verificacion'];

            if ($_SESSION['intentos_verificacion'] >= 3) {

                $this->codigoModel->setEmail($email)->setTipo('recuperacion')->deleteByEmailAndType();
                unset($_SESSION['intentos_verificacion']);

                $this->returnResponse([
                    'estatus' => false,
                    'mensaje' => 'Has excedido el número máximo de intentos. Intenta más tarde.',
                    'maximoIntentos' => true
                ]);
            }

            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Código de verificación inválido o expirado. Te quedan ' . $intentosRestantes . ' intentos.'
            ]);
        }

        // Actualizar contraseña usando el modelo
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $consulta = $this->userModel->setEmail($email)->setPassword($passwordHash)->updatePassword();

        if ($consulta > 0) {
            // Eliminar código y reiniciar intentos
            $this->codigoModel->setEmail($email)->setTipo('recuperacion')->deleteByEmailAndType();
            unset($_SESSION['intentos_verificacion']);

            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Contraseña actualizada con éxito.'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Ocurrió un error. Inténtelo de nuevo.'
            ]);
        }
    }

    public function getUsers()
    {
        $resultado = $this->userModel->getAllActive();

        if ($resultado) {
            $this->returnResponse([
                'estatus' => true,
                'data' => $resultado
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Ocurrió un error. Inténtelo de nuevo.'
            ]);
        }
    }

    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'u.nombre',
            'u.apellidoPaterno',
            'u.apellidoMaterno',
            'u.email',
            'u.perfil',
            'u.estatus',
            'u.ultimoLogin'
        ];

        $table = "usuarios u";
        $joins = ""; // No hay joins necesarios para usuarios
        $id_usuario = "u.idUsuario";

        // IMPORTANTE: No incluir el campo password en la exportación por seguridad
        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_usuario, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new UsuariosPDF();
            $pdf->generarPDFCatalogo($data);
        } elseif ($action == "excel" && !empty($data)) {
            $excel = new ExcelExporter();
            $excel->exportToExcel($data, "CatalogoUsuarios");
        } else {
            exit();
        }
    }


}



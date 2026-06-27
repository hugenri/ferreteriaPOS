<?php

namespace src\controllers;

use src\core\Controller;
use src\core\Session;
use src\core\Seguridad;
use src\utils\validation\ValidarDatos;
use src\core\ReCaptcha;
use src\models\UsuarioModel; // Importar el modelo
use src\services\mail\Emailer; // Importar el servicio de correo

class LoginController extends Controller
{

  protected $userModel;
  protected $emailer;

  function __construct()
  {
    parent::__construct();
    $this->userModel = new UsuarioModel(); 
    $this->emailer = new Emailer();

  }

  public function index()
  {
    $this->view->loadView("login/index");


  }

  public function login()
  {
    // Obtener la dirección IP del usuario
    $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]
      ?: ($_SERVER['REMOTE_ADDR'] ?? 'Desconocida');
    $ip = trim($ip);
    // Fecha y hora actual
    $ahora = new \DateTime('now', new \DateTimeZone('America/Mexico_City'));


    $userData = null;

    $respuestaJson = array();
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $reCaptchaToken = $_POST['token']; //se obtiene el  token recaptcha
    $reCaptchaAction = $_POST['action']; //se obtiene el  action del token recaptcha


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


    $data = [$email, $password];

    $datos = ValidarDatos::validarDatosNoVacios($data);

    if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.

      $respuestaJson = ['estatus' => false, 'mensaje' => 'Faltan datos en el formulario'];
      $this->returnResponse($respuestaJson);
    } else {

      $validations = [
        'letras' => [
          'data' => $email,
          'type' => 'email',
          'variable' => 'usuario',
          'message' => 'El email no es válido'
        ],
        'password' => [
          'data' => $password,
          'type' => 'format_password',
          'message' => 'La contraseña no cumple con los requisitos',
          'options' => ['min' => 8, 'max' => 16]
        ]
      ];
      ValidarDatos::validar($validations);

      $intentos_login = $this->userModel->getIntentos($email, $ip);


      if (!empty($intentos_login) && !empty($intentos_login['bloqueadoHasta'])) {

        if (strtotime($intentos_login['bloqueadoHasta']) > time()) {

          $segundos = strtotime($intentos_login['bloqueadoHasta']) - time();
          $minutos = ceil($segundos / 60);


          $this->returnResponse([
            'estatus' => false,
            'mensaje' => "Demasiados intentos fallidos. Inicio de sesión bloqueada temporalmente. Intente nuevamente en {$minutos} minutos."
          ]);
        }
      }
      // consulta SQL a la base de datos
      $this->userModel->setEmail($email);
      $userData = $this->userModel->getUser();


      if (empty($userData)) {
        //si el usuario no existe

        $this->userModel->registrarIntentoFallido($email, $ip);
        $intentos_login = $this->userModel->getIntentos($email, $ip);


        if (!empty($intentos_login) && !empty($intentos_login['bloqueadoHasta'])) {
          if (strtotime($intentos_login['bloqueadoHasta']) > time()) {

            $this->returnResponse([
              'estatus' => false,
              'mensaje' => "Demasiados intentos fallidos. Inicio de sesión bloqueada temporalmente. Intente nuevamente en 3 minutos."
            ]);
          }
        }
        // Si el usuario no existe o la contraseña es incorrecta
        $respuestaJson = ['estatus' => false, 'mensaje' => 'Verifique sus datos de acceso'];
        $this->returnResponse($respuestaJson);
      }
      if (isset($userData['estatus'])) {
        if ($userData['estatus'] === 'inactivo') {
          // Si el usuario no esta activo
          $respuestaJson = ['estatus' => false, 'mensaje' => 'Usuario no se encuenta activo!'];
          $this->returnResponse($respuestaJson);
        }
      }

      if (!empty($userData) && password_verify($password, $userData['password'])) { //si el usuario existe

        // Verifica si la clave 'idUsuario' está definida en el arreglo $params
        if (isset($userData['idUsuario'])) {
          // Actualizar último acceso (Login usuario) en la base de datos
          $this->userModel->setIdUsuario($userData['idUsuario']);
          $lastLogin = $this->userModel->updateLastLogin();
          if ($lastLogin != true) {
            $respuestaJson = ['estatus' => false, 'mensaje' => 'error!'];
            $this->returnResponse($respuestaJson);
          }

        }
        // Generar un token único y guardarlo en la sesión
        $csrf_token = bin2hex(random_bytes(32));
        $rol = $userData['perfil'];
        $session = new Session();
        //se guarda el usuario en la variable de session
        //se guarda el rol en la variable de session
        $sessionData = [
          'id' => $userData['idUsuario'],
          'user' => $userData['nombre'],
          'rol' => $rol,
          'csrf_token' => $csrf_token
        ];
        $redirec = true;
        $session->startSessionData($sessionData);
        if ($rol == "administrador") { //ruta base segun el rol del usuario
          $session->startSessionData(['route' => 'admin']);
        } elseif ($rol == "ventas") {
          $session->startSessionData(['route' => 'home']);
        } elseif ($rol == "compras") {
          $session->startSessionData(['route' => 'home']);

        }
        $URL = $_ENV['URL'];

        // Enviar notificación de inicio de sesión al administrador
        $datosLogin = [
          'usuario' => $userData['nombre'],
          'ip' => $ip,
          'fecha' => $ahora->format('d/m/Y'),
          'hora' => $ahora->format('H:i:s'),
        ];

        // Enviar notificación al administrador (correo definido en .env)
        $this->emailer->enviarNotificacionLogin('hugron09@gmail.com', $datosLogin);
        $this->userModel->limpiarIntentos($email, $ip);

        $respuestaJson = ['estatus' => true, 'url' => $URL, 'redirec' => $redirec]; //se manda la respuesta con la ruta
        $this->returnResponse($respuestaJson);
      } else { //si el usuario no existe
        $this->userModel->registrarIntentoFallido($email, $ip);
        $intentos_login = $this->userModel->getIntentos($email, $ip);

        if (!empty($intentos_login) && !empty($intentos_login['bloqueadoHasta'])) {
          if (strtotime($intentos_login['bloqueadoHasta']) > time()) {

            $this->returnResponse([
              'estatus' => false,
              'mensaje' => "Demasiados intentos fallidos. Inicio de sesión bloqueada temporalmente. Intente nuevamente en 3 minutos."
            ]);
          }
        }
        $respuestaJson = ['estatus' => false, 'mensaje' => 'Verifique sus datos de acceso'];
        $this->returnResponse($respuestaJson);
      }
    }
  }
}

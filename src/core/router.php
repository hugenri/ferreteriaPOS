<?php

namespace src\core;

use src\utils\middleware\PermissionChecker;
use src\core\Session;
use src\controllers\ErrorController;

class Router
{
    private $userRole = '';

    function __construct()
    {
        $permissionChecker = new PermissionChecker();
        $session = new Session();
        $isAuthenticated = $session->isAuthenticated('rol');

        if ($isAuthenticated) {
            $this->userRole = $session->getRole();
        }

        $url = $this->getUrl();
        $this->assignController($url, $isAuthenticated, $permissionChecker);
    }

    /**
     * Obtiene y procesa la URL desde la solicitud.
     *
     * @return array Componentes de la URL.
     */
    private function getUrl()
    {
        $url = isset($_GET['url']) ? $_GET['url'] : null;
        return explode('/', $url !== null ? trim($url, '/') : '');
    }

    /**
     * Asigna el controlador y la acción con base en la URL y los permisos.
     *
     * @param array $requestUri Partes de la URL.
     * @param bool $isAuthenticated Indica si el usuario está autenticado.
     * @param PermissionChecker $permissionChecker Clase para verificar permisos.
     */
    private function assignController($requestUri, $isAuthenticated, $permissionChecker)
    {
        // Obtener el controlador y la acción desde la URL
        $controller_url = isset($requestUri[0]) && !empty($requestUri[0]) ? $requestUri[0] : 'login';

        // Determinar el nombre del controlador
        $controller = $permissionChecker->getController($controller_url);

        // Obtener la acción de la URL 
        $action = isset($requestUri[1]) && !empty($requestUri[1]) ? $requestUri[1] : 'index';

        // Verificar la existencia del archivo del controlador
        $controllerFile = "src/controllers/{$controller}.php";

        if (file_exists($controllerFile)) {
            require_once($controllerFile);
            $controllerClass = "\\src\\controllers\\{$controller}";
            $controllerInstance = new $controllerClass();
            if ($isAuthenticated) {
                $this->handleAuthenticatedUser($controller, $action, $controllerInstance, $permissionChecker);
            } else {
                $this->handlePublicAccess($controller, $action, $controllerInstance, $permissionChecker);

            }
        } else {
            $this->handleNotFound();
        }
    }

    /**
     * Maneja las solicitudes de usuarios autenticados.
     *
     * @param string $controller Nombre del controlador.
     * @param string $action Nombre de la acción.
     * @param object $controllerInstance Instancia del controlador.
     * @param PermissionChecker $permissionChecker Clase para verificar permisos.
     */
    private function handleAuthenticatedUser($controller, $action, $controllerInstance, $permissionChecker)
    {
        if ($controller === 'LoginController') {
            $defaultController = $permissionChecker->getDefaultController($this->userRole);
            $defaultAction = 'index';
            $defaultControllerFile = "src/controllers/{$defaultController}.php";
            require_once($defaultControllerFile);
            $defaultController_instance = "src\\controllers\\" . $defaultController; // Agregar el namespace
            $controllerInstance = new $defaultController_instance();

            if (method_exists($controllerInstance, $defaultAction)) {
                call_user_func_array([$controllerInstance, $defaultAction], []);

            } else {
                $this->handleNotFound();
            }

        } else {

            if (method_exists($controllerInstance, $action)) {

                if ($permissionChecker->hasPermission($this->userRole, $controller, $action)) {
                    $this->executeAction($controllerInstance, $action);
                } else {
                    $this->handleForbidden();  //no autorizados (403).
                }
            } else {

                $this->handleNotFound();

            }
        }
    }

    /**
     * Maneja las solicitudes públicas (usuarios no autenticados).
     *
     * @param string $controller Nombre del controlador.
     * @param string $action Nombre de la acción.
     * @param object $controllerInstance Instancia del controlador.
     * @param PermissionChecker $permissionChecker Clase para verificar permisos.
     */
    private function handlePublicAccess($controller, $action, $controllerInstance, $permissionChecker)
    {
        if ($permissionChecker->hasPermission('public', $controller, $action)) {
            $this->executeAction($controllerInstance, $action);
        } else {
            $this->handleForbidden();

        }
    }

    /**
     * Ejecuta una acción en un controlador si existe.
     *
     * @param object $controllerInstance Instancia del controlador.
     * @param string $action Nombre de la acción.
     */
    private function executeAction($controllerInstance, $action)
    {
        if (method_exists($controllerInstance, $action)) {
            call_user_func_array([$controllerInstance, $action], []);
        } else {
            $this->handleNotFound();
        }
    }

    /**
     * Maneja rutas no encontradas (404).
     */
    private function handleNotFound()
    {
        $controller = new ErrorController();
        $controller->error404();
    }

    /**
     * Maneja accesos no autorizados (403).
     */
    
    private function handleForbidden()
    {

        if ($this->isJsonRequest()) {
            // Respuesta JSON para fetch()
            http_response_code(403);

            echo json_encode([
                'estatus' => false,
                'mensaje' => 'Acceso no autorizado'
            ]);

            exit;
        }

        // Respuesta HTML para navegación normal
        $controller = new ErrorController();
        $controller->error403();
    }

    private function isJsonRequest()
    {
        // fetch siempre envía: X-Requested-With: fetch o XMLHttpRequest
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            return true;
        }

        // Si la petición dice que espera JSON
        if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
            return true;
        }

        return false;
    }

}


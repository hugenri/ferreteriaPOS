<?php

namespace src\core;

use src\core\ViewController;
use src\core\RequestValidator;

class Controller
{

    protected $models = [];
    protected $view;
    protected $request;



    function __construct()
    {

        $this->view = new ViewController();
        $this->request = new RequestValidator();

    }
    /**
     * function loadModel():
     * Carga un modelo en la aplicación.
     *
     * Esta función carga un modelo en la aplicación PHP y crea una instancia del mismo.
     * Primero, verifica si el archivo del modelo existe en la ruta especificada.
     * Luego, verifica si la clase del modelo existe en el archivo.
     * Si ambas comprobaciones son exitosas, se crea una instancia del modelo y se asigna
     * a una propiedad del controlador con el mismo nombre que el modelo.
     *
     */

    public function loadModel($modelName)
    {
        // Verificar si el archivo del modelo existe
        $modelFile = 'models/' . ucfirst($modelName) . 'Model.php';
        if (file_exists($modelFile)) {
            // Incluir el archivo del modelo
            require_once($modelFile);

            // Verificar si la clase del modelo existe
            $modelClass = ucfirst($modelName) . 'Model';
            if (class_exists($modelClass)) {
                // Crear una instancia del modelo y devolverla
                $this->models[$modelName] = new $modelClass();
            } else {
                // La clase del modelo no existe
                throw new \Exception('Clase del modelo no encontrada: ' . $modelClass);
            }
        } else {
            // El archivo del modelo no existe
            throw new \Exception('Archivo del modelo no encontrado: ' . $modelFile);
        }
    }
    /**
     *la función forwardTo se utiliza para redirigir al usuario a otra página web, a menudo después 
     *de haber realizado una acción en la página 
     *actual o para pasar datos adicionales a la página de destino a través de la cadena de consulta
     *Uso:
     *$this->forwardTo('controlador-de-destino', ['parametro1' => 'valor1', 'parametro2' => 'valor2']);
     */

    function redirect($url, $messages = [])
    {
        // Construir la cadena de consulta a partir del arreglo de mensajes
        $query = http_build_query($messages);

        // Agregar la cadena de consulta a la URL si hay mensajes
        if (!empty($query)) {
            $url .= '?' . $query;
        }

        // Realizar la redirección
        header('Location:' . $_ENV['URL'] . $url);
        exit();
    }

    function returnResponse($response)
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit(); // Asegúrate de detener la ejecución
    }

    protected function validarCsrf()
    {
        if (
            !isset($_POST['csrfToken']) ||
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrfToken'])
        ) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Error de seguridad: Token CSRF no válido'
            ]);
            exit; // IMPORTANTE
        }
    }


}




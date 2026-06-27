<?php


//++++++ eliminar en produccion 
ini_set('display_errors', 1);
error_reporting(E_ALL);
//+++++

//Cargar archivos de autoloading
spl_autoload_register(function ($class) {
    // Convertimos el nombre de clase con namespace a una ruta de archivo
    $file = str_replace('\\', '/', $class) . '.php';
    // Comprobamos si el archivo existe y lo incluimos
    if (file_exists($file)) {
        require_once $file;
    }

});

use src\core\Router;
use src\core\DotEnv;


// Obtener la instancia única de Dotenv (esto cargará las variables de entorno automáticamente)
$dotenv = Dotenv::getInstance();

//establecer timezone
date_default_timezone_set($_ENV['APP_TIMEZONE']);

$app = new Router();//Iniciar el router

<?php

namespace src\core;

class ViewController
{
    function __construct()
    {


    }
    public function loadView($viewName, $data = [])
    {
        // Comprueba si el archivo de vista existe
        $viewPath = dirname(__DIR__) . '/views/' . $viewName . '.php';
        if (file_exists($viewPath)) {
            // Extrae los datos pasados a la vista
            extract($data);
            // Incluye la vista
            include $viewPath;
        } else {
            // Maneja el caso en el que la vista no existe
            die("Vista no encontrada: $viewName");
        }
    }
}

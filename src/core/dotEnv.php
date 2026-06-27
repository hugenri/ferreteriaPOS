<?php

namespace src\core;

class DotEnv
{
    // Instancia única para el Singleton
    private static $instance = null;

    // Constructor privado para evitar que se creen instancias desde fuera de la clase
    private function __construct()
    {
        $this->load(); // Cargar las variables de entorno al crear la instancia
    }

    // Método estático para obtener la instancia única
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    // Método para cargar las variables de entorno desde el archivo .env
    private function load()
    {
        // Si las variables ya se cargaron, no hacer nada
        if (defined('ENV_LOADED') && ENV_LOADED) {
            return;
        }

        $path = __DIR__ . '/../../.env'; // Ruta al archivo .env

        if (file_exists($path)) {
            // Usar parse_ini_file para cargar el archivo de forma más eficiente
            $envVariables = parse_ini_file($path);

            if ($envVariables === false) {
                throw new \RuntimeException("No se pudo leer el archivo '$path'.");
            }

            // Almacena las variables de entorno
            foreach ($envVariables as $key => $value) {
                $key = trim($key);
                $value = trim($value);
                if (!empty($key)) {
                    $_ENV[$key] = $value; // Almacena en $_ENV
                }
            }

            // Definir que las variables ya fueron cargadas para evitar cargas duplicadas
            define('ENV_LOADED', true);
        } else {
            throw new \RuntimeException("El archivo '$path' no existe.");
        }
    }
}

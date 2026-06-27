<?php

namespace src\core;

class Session
{

    private $sessionName = "";


    function __construct()
    {

        if (session_status() == PHP_SESSION_NONE) {

            session_start();

        }

    }

    // Método para verificar si el usuario está autenticado
    public function isAuthenticated($sessionName)
    {
        // Verificar si existe una variable de sesión que indique la autenticación del usuario
        if (isset($_SESSION[$sessionName])) {
            return true;
        } else {
            return false;
        }
    }

    function getRole()
    {
        // Verificar si existe una variable de sesión que almacene el rol del usuario
        if (isset($_SESSION['rol'])) {
            return $_SESSION['rol'];
        } else {
            // Si la variable de sesión no existe, puedes devolver un valor predeterminado o null
            return null;
        }

    }

    public function closeSession()
    {

        if (session_status() === PHP_SESSION_ACTIVE) {
            // Elimina todas las variables de sesión
            // Destruye la sesión
            session_unset();
            session_destroy();
        }
    }

    /**
     * Esta función  permite crear o actualizar una variable de sesión.
     *
     * @param string $nombre El nombre de la variable de sesión.
     * @param mixed $valor El valor que se asignará a la variable de sesión.
     *
     * @return void
     */
    function setSessionVariable($name, $value)
    {
        $_SESSION[$name] = $value;
    }

    public function startSessionData($sessionData)
    {
        foreach ($sessionData as $sessionName => $value) {
            $_SESSION[$sessionName] = $value;
        }
    }


}



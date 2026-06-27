<?php

namespace src\core;


class Conexion_DB
{
    private static $instancia = null;     // La única instancia de la clase
    private $conexion;
    private $dbHost;
    private $dbName;
    private $dbUser;
    private $dbPass;
    private $charset;

    private function __construct()
    {
        // Inicializar las variables de entorno en el constructor
        $this->dbHost = $_ENV['DB_HOST'];
        $this->dbName = $_ENV['DB_DATABASE'];
        $this->dbUser = $_ENV['DB_USERNAME'];
        $this->dbPass = $_ENV['DB_PASSWORD'];
        $this->charset = $_ENV['CHARSET'];

        $this->crearConexion();
    }

    private function crearConexion(): void
    {
        $dsn = "mysql:host=" . $this->dbHost . ";dbname=" . $this->dbName . ";charset=" . $this->charset;
        $opciones = [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->conexion = new \PDO($dsn, $this->dbUser, $this->dbPass, $opciones);
        } catch (\PDOException $e) {
            error_log("Error de conexión: " . $e->getMessage());
            throw new \Exception("No se puede conectar a la base de datos.");
        }
    }


    // Obtener la instancia única de la clase
    public static function obtenerInstancia(): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    // Obtener la conexión PDO
    public function obtenerConexion(): \PDO
    {
        if ($this->conexion === null) {
            $this->crearConexion();
        }
        return $this->conexion;
    }

    // Cerrar la conexión a la base de datos
    public function desconectar()
    {
        $this->conexion = null;
    }

    // Evitar la clonación de la instancia
    private function __clone()
    {
    }

    // Evitar la deserialización de la instancia
    public function __wakeup()
    {
        throw new \Exception("No se puede deserializar una instancia de " . get_class($this));
    }
}

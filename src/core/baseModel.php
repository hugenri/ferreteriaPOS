<?php

namespace src\core;

use src\core\Conexion_DB;

class BaseModel
{

    /**
     * Cierra la conexión a la base de datos.
     *
     * Este método cierra la conexión establecida por la clase al establecerla a null.
     */
    protected function closeConnection()
    {
        Conexion_DB::obtenerInstancia()->desconectar(); // Llama al método para desconectar
    }

    protected function obtenerInstancia()
    {
        return Conexion_DB::obtenerInstancia();
    }

    protected function obtenerConexion()
    {
        return Conexion_DB::obtenerInstancia()->obtenerConexion();
    }

    /**
     * Ejecuta una consulta directa en la base de datos.
     *
     * @param string $query La consulta SQL a ejecutar.
     * @return mixed El resultado de la consulta o false en caso de error.
     */
    protected function query($query)
    {
        return Conexion_DB::obtenerInstancia()->obtenerConexion()->query($query);
    }

    /**
     * Prepara una consulta SQL para su ejecución y devuelve un objeto de sentencia.
     *
     * @param string $query La consulta SQL a preparar.
     * @return PDOStatement|false El objeto de sentencia PDO o false en caso de error.
     */
    protected function prepare($query)
    {
        return Conexion_DB::obtenerInstancia()->obtenerConexion()->prepare($query);
    }

    /**
     * Prepara una consulta SQL con parámetros vinculados y devuelve un objeto de sentencia.
     *
     * @param string $query La consulta SQL a preparar con marcadores de posición.
     * @param array $params Un array asociativo de parámetros para vincular a la consulta.
     * @return PDOStatement|false El objeto de sentencia PDO o false en caso de error.
     */
    protected function prepareBlindParam($query, $params = [])
    {
        $stmt = Conexion_DB::obtenerInstancia()->obtenerConexion()->prepare($query);

        foreach ($params as $param => &$value) {
            if (is_array($value)) {
                $placeholders = implode(',', array_fill(0, count($value), '?'));
                foreach ($value as $key => &$val) {
                    $stmt->bindParam($param . '_' . ($key + 1), $val);
                }
                $stmt->bindParam($param, $placeholders);
            } else {
                $stmt->bindParam($param, $value);
            }
        }

        return $stmt;
    }

    /**
     * Ejecuta una consulta con parámetros y maneja el resultado.
     */
    protected function executeQuery($sql, $params = [], $fetchMode = null)
    {
        try {
            $query = empty($params) ? $this->prepare($sql) : $this->prepareBlindParam($sql, $params);
            $result = $query->execute();

            if ($fetchMode) {
                switch ($fetchMode) {
                    case 'fetch':
                        return $query->fetch(\PDO::FETCH_ASSOC) ?: null;
                    case 'fetchAll':
                        return $query->fetchAll(\PDO::FETCH_ASSOC) ?: null;
                }
            }

            if (strpos($sql, 'INSERT') === 0) {
                return Conexion_DB::obtenerInstancia()->obtenerConexion()->lastInsertId();
            }

            return $query->rowCount();
        } catch (\PDOException $ex) {
            //  echo "Error: " . $ex->getMessage();
            return null;
            //throw $ex;
        } //finally {
        //$this->closeConnection();
        // }
    }

    protected function ejecutarConsulta($sql, $params = [], $fetchMode = null)
    {
        try {
            $query = empty($params) ? $this->prepare($sql) : $this->prepareBlindParam($sql, $params);
            $result = $query->execute();

            if ($fetchMode) {
                switch ($fetchMode) {
                    case 'fetch':
                        return $query->fetch(\PDO::FETCH_ASSOC) ?: null;
                    case 'fetchAll':
                        return $query->fetchAll(\PDO::FETCH_ASSOC) ?: null;
                }
            }

            if (strpos($sql, 'INSERT') === 0) {
                return Conexion_DB::obtenerInstancia()->obtenerConexion()->lastInsertId();
            }

            return $query->rowCount();
        } catch (\PDOException $ex) {

            throw $ex;
        }
    }

    protected function execute_query($sql, $params = [], $fetchMode = null)
    {
        try {
            $query = empty($params) ? $this->prepare($sql) : $this->prepareBlindParam($sql, $params);
            $result = $query->execute();

            if ($fetchMode) {
                switch ($fetchMode) {
                    case 'fetch':
                        return $query->fetch(\PDO::FETCH_ASSOC) ?: null;
                    case 'fetchAll':
                        return $query->fetchAll(\PDO::FETCH_ASSOC) ?: null;
                }
            }

            if (strpos($sql, 'INSERT') === 0) {
                return Conexion_DB::obtenerInstancia()->obtenerConexion()->lastInsertId();
            }

            return $query->rowCount();
        } catch (\PDOException $ex) {
           // echo "Error: " . $ex->getMessage();
            return null;
        }
    }


    protected function withTransaction(callable $callback)
    {
        $conexion = $this->obtenerConexion();
        $conexion->beginTransaction();

        try {
            $result = $callback($conexion);
            $conexion->commit();
            return $result;
        } catch (\Exception $e) {
            $conexion->rollBack();
            throw $e;
        } //finally {
        //$this->closeConnection();
        // }
    }
}
<?php

namespace src\models;
use src\core\BaseModel;



class PresentacionModel extends BaseModel
{

    private $idPresentacion;
    private $nombre;
    private $nombreCorto;
    private $descripcion;

    public function setIdPresentacion($idPresentacion)
    {
        $this->idPresentacion = $idPresentacion;
        return $this;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function setNombreCorto($nombreCorto)
    {
        $this->nombreCorto = $nombreCorto;
        return $this;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getIdPresentacion()
    {
        return $this->idPresentacion;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getNombreCorto()
    {
        return $this->nombreCorto;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }


    public function create()
    {
        $sql = "INSERT INTO presentaciones (
                nombre, nombre_corto, descripcion) 
                VALUES (:nombre, :nombre_corto, :descripcion);";
        $params = [
            ':nombre' => $this->getNombre(),
            ':nombre_corto' => $this->getNombreCorto(),
            ':descripcion' => $this->getDescripcion()
        ];
        // Ejecutar la consulta con los parámetros
        return $this->executeQuery($sql, $params);
    }

    public function query($sql, $params = [], $fetch = null)
    {
        return $this->executeQuery($sql, $params, $fetch);
    }

    public function update()
    {
        // Construcción dinámica de la consulta SQL
        $sql = "UPDATE presentaciones
                SET nombre = :nombre, nombre_corto = :nombre_corto, descripcion = :descripcion
                WHERE id_presentacion = :id_presentacion;";
        $params = [
            ':nombre' => $this->getNombre(),
            ':nombre_corto' => $this->getNombreCorto(),
            ':descripcion' => $this->getDescripcion(),
            ':id_presentacion' => $this->getIdPresentacion()
        ];
        // Ejecutar la consulta con los parámetros  y devolver el resultado
        return $this->executeQuery($sql, $params);
    }

    public function delete()
    {
        try {
            // Construcción dinámica de la consulta SQL
            $sql = "DELETE FROM presentaciones WHERE id_presentacion = :id_presentacion;";
            $params = [
                ':id_presentacion' => $this->getIdPresentacion()
            ];
            $resultado_consulta = $this->ejecutarConsulta($sql, $params);

            if ($resultado_consulta > 0) {
                return [
                    'estatus' => true,
                    'mensaje' => 'La presentacion fue eliminada!'
                ];
            } else {
                return [
                    'estatus' => false,
                    'mensaje' => 'La presentacion no se pudo eliminar'
                ];
            }
        } catch (\PDOException $e) {
            // Verificar si es error de clave foránea
            if ($e->getCode() == '23000') {
                return [
                    'estatus' => false,
                    'mensaje' => 'No se puede eliminar la presentacion porque tiene registros asociados (productos).'
                ];
            } else {
                // Otro tipo de error de base de datos
                return [
                    'estatus' => false,
                    'mensaje' => 'Error al intentar eliminar la presentacion'
                ];
            }
        } catch (\Exception $e) {
            // Cualquier otro error inesperado
            return [
                'estatus' => false,
                'mensaje' => 'Ocurrió un error inesperado al eliminar la presentacion.'
            ];
        }

    }

    public function existePresentacionPorNombre($nombre, $idPresentacion = null)
    {

        $sql = "SELECT COUNT(*) AS total FROM presentaciones WHERE nombre = :nombre";
        $params = [':nombre' => $nombre];

        if ($idPresentacion) {
            $sql .= " AND id_presentacion != :id_presentacion";
            $params[':id_presentacion'] = $idPresentacion;
        }

        $result = $this->executeQuery($sql, $params, 'fetch');
        return isset($result['total']) && $result['total'] > 0;
    }

    public function getUnidadesMedida()
    {
        $sql_query = "SELECT id_presentacion, nombre_corto, nombre FROM presentaciones";
        $params = [];
        return $this->executeQuery($sql_query, $params, 'fetchAll');
    }

}

<?php

namespace src\models;

use src\core\BaseModel;


class CategoriaModel extends BaseModel
{
    // Propiedades privadas
    private $idCategoria;
    private $nombre;
    private $descripcion;
    private $imagen;



    // ==================== GETTERS ====================

    public function getIdCategoria()
    {
        return $this->idCategoria;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getImagen()
    {
        return $this->imagen;
    }

    // ==================== SETTERS ====================

    public function setIdCategoria($idCategoria)
    {
        $this->idCategoria = $idCategoria;
        return $this;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function setImagen($imagen)
    {
        $this->imagen = $imagen;
        return $this;
    }

//funcion para crear una nueva categoría
    public function create()
    {
        $sql = "INSERT INTO categorias (nombre, descripcion, imagen) 
                VALUES (:nombre, :descripcion, :imagen)";

        $params = [
            ':nombre' => $this->getNombre(),
            ':descripcion' => $this->getDescripcion(),
            ':imagen' => $this->getImagen()
        ];

        return $this->executeQuery($sql, $params);
    }

    /**
     * Consultas genéricas (mantiene compatibilidad)
     */
    public function query($sql, $params = [], $fetch = '')
    {
        return $this->executeQuery($sql, $params, $fetch);
    }

    //funcion para actualizar una categoría existente
    public function update()
    {

        if ($this->getImagen() == null) {


            $sql = 'UPDATE categorias 
                SET nombre = :nombre, 
                    descripcion = :descripcion
                WHERE id_categoria = :id';

            $params = [
                ':nombre' => $this->getNombre(),
                ':descripcion' => $this->getDescripcion(),
                ':id' => $this->getIdCategoria()
            ];
        } else {
            $sql = 'UPDATE categorias 
                SET nombre = :nombre, 
                    descripcion = :descripcion, 
                    imagen = :imagen
                WHERE id_categoria = :id';

            $params = [
                ':nombre' => $this->getNombre(),
                ':descripcion' => $this->getDescripcion(),
                ':imagen' => $this->getImagen(),
                ':id' => $this->getIdCategoria()
            ];
        }
        return $this->executeQuery($sql, $params);
    }
//funcion para eliminar una categoría existente
    public function delete()
    {
        try {
            $sql = 'DELETE FROM categorias WHERE id_categoria = :id';
            $params = [
                ':id' => $this->getIdCategoria()
            ];
            $resultado_consulta = $this->ejecutarConsulta($sql, $params);
            if ($resultado_consulta > 0) {
                return [
                    'estatus' => true,
                    'mensaje' => 'La categoría se eliminó correctamente!'
                ];
            } else {
                return [
                    'estatus' => false,
                    'mensaje' => 'La categoría no se pudo eliminar'
                ];
            }
        } catch (\PDOException $e) {
            // Verificar si es error de clave foránea
            if ($e->getCode() == '23000') {
                return [
                    'estatus' => false,
                    'mensaje' => 'No se puede eliminar la categoría porque tiene registros asociados (Subcategorías de productos).'
                ];
            } else {
                // Otro tipo de error de base de datos
                return [
                    'estatus' => false,
                    'mensaje' => 'Error al intentar eliminar la categoría'
                ];
            }
        } catch (\Exception $e) {
            // Cualquier otro error inesperado
            return [
                'estatus' => false,
                'mensaje' => 'Ocurrió un error inesperado al eliminar la categoría.'
            ];
        }
    }

   // Obtener todas las categorías
    public function getCategorias()
    {
        $sql = 'SELECT id_categoria, nombre FROM categorias';
        return $this->executeQuery($sql, [], 'fetchAll');
    }

    // Obtener todas las categorías con sus subcategorías
    public function getCategoriaAndSubcategoria()
    {
        $sql = "SELECT DISTINCT c.id_categoria, c.nombre AS categoria_nombre,
                       s.id_subcategoria, s.nombre AS subcategoria_nombre
                FROM categorias c
                JOIN subcategorias s ON c.id_categoria = s.id_categoria
                JOIN productos p ON s.id_subcategoria = p.id_subcategoria";

        return $this->executeQuery($sql, [], 'fetchAll');
    }



   //funcion para verificar si una categoría con el mismo nombre ya existe
    public function existsByNombre($nombre)
    {
        $sql = 'SELECT COUNT(*) as total FROM categorias WHERE nombre = :nombre';
        $params = [':nombre' => $nombre];
        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] > 0;
    }

    public function existsByNombreExcludingId($nombre, $id)
    {
        $sql = 'SELECT COUNT(*) as total FROM categorias 
                WHERE nombre = :nombre AND id_categoria != :id';
        $params = [
            ':nombre' => $nombre,
            ':id' => $id
        ];
        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] > 0;
    }


}
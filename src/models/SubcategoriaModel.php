<?php
namespace src\models;
use src\core\BaseModel;


class SubcategoriaModel extends BaseModel
{

    private $nombre;
    private $id_categoria;
    private $id_subcategoria;

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }
    public function setIdCategoria($id_categoria)
    {
        $this->id_categoria = $id_categoria;
        return $this;
    }
    public function setIdSubcategoria($id_subcategoria)
    {
        $this->id_subcategoria = $id_subcategoria;
        return $this;
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getIdCategoria()
    {
        return $this->id_categoria;
    }
    public function getIdSubcategoria()
    {
        return $this->id_subcategoria;
    }

     //funcion para crear una subcategoria
    public function create()
    {
        // la consulta SQL
        $sql = "INSERT INTO subcategorias (nombre, id_categoria) VALUES (:nombre, :id_categoria);";
        $params = [
            ':nombre' => $this->getNombre(),
            ':id_categoria' => $this->getIdCategoria()
        ];
        // Ejecutar la consulta con los parámetros
        return $this->executeQuery($sql, $params);
    }

    public function getSubcategorias()
    {
        $sql = 'SELECT id_subcategoria, nombre FROM subcategorias WHERE id_categoria = :idCategoria;';
        $params = [':idCategoria' => $this->getIdCategoria()];
        return $this->executeQuery($sql, $params, 'fetchAll');
    }


    public function query($sql, $params = [], $fetch = '')
    {
        return $this->executeQuery($sql, $params, $fetch);

    }

    public function update()
    {
        $sql = "UPDATE subcategorias
            SET nombre = :nombre, 
                id_categoria = :id_categoria
            WHERE id_subcategoria = :id;";
        $params = [
            ':nombre' => $this->getNombre(),
            ':id_categoria' => $this->getIdCategoria(),
            ':id' => $this->getIdSubcategoria()
        ];
        return $this->executeQuery($sql, $params);

    }
    
    public function delete()
    {
        try {
            $sql = 'DELETE FROM subcategorias  WHERE id_subcategoria = :id;';

            $params = [
                ':id' => $this->getIdSubcategoria()
            ];
            $resultado_consulta = $this->ejecutarConsulta($sql, $params);

            if ($resultado_consulta > 0) {
                return [
                    'estatus' => true,
                    'mensaje' => 'La Subcategoria fue eliminada!'
                ];
            } else {
                return [
                    'estatus' => false,
                    'mensaje' => 'La Subcategoria no se pudo eliminar'
                ];
            }
        } catch (\PDOException $e) {
            // Verificar si es error de clave foránea
            if ($e->getCode() == '23000') {
                return [
                    'estatus' => false,
                    'mensaje' => 'No se puede eliminar la subcategoria porque tiene registros asociados (productos).'
                ];
            } else {
                // Otro tipo de error de base de datos
                return [
                    'estatus' => false,
                    'mensaje' => 'Error al intentar eliminar la subcategoria'
                ];
            }
        } catch (\Exception $e) {
            // Cualquier otro error inesperado
            return [
                'estatus' => false,
                'mensaje' => 'Ocurrió un error inesperado al eliminar la subcategoria.'
            ];
        }

    }



    public function existeSubcategoriaPorNombre($nombre, $idSubcategoria = null)
    {
        $sql = "SELECT COUNT(*) AS total
            FROM subcategorias 
            WHERE nombre = :nombre";

        $params = [
            ':nombre' => $nombre
        ];

        // Si viene un ID, excluirlo (caso UPDATE)
        if ($idSubcategoria !== null) {
            $sql .= " AND id_subcategoria != :id";
            $params[':id'] = $idSubcategoria;
        }

        $consulta = $this->executeQuery($sql, $params, 'fetch');

        return $consulta['total'] > 0;
    }

}
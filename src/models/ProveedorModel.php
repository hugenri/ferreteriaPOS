<?php
namespace src\models;

use src\core\BaseModel;

class ProveedorModel extends BaseModel
{
    // Propiedades privadas
    private $idProveedor;
    private $nombre;
    private $apellidoPaterno;
    private $apellidoMaterno;
    private $email;
    private $telefono;
    private $nombreEmpresa;
    private $estado;
    private $fechaRegistro;



    // ==================== GETTERS ====================

    public function getIdProveedor()
    {
        return $this->idProveedor;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getApellidoPaterno()
    {
        return $this->apellidoPaterno;
    }

    public function getApellidoMaterno()
    {
        return $this->apellidoMaterno;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getTelefono()
    {
        return $this->telefono;
    }

    public function getNombreEmpresa()
    {
        return $this->nombreEmpresa;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getFechaRegistro()
    {
        return $this->fechaRegistro;
    }

    // ==================== SETTERS ====================

    public function setIdProveedor($idProveedor)
    {
        $this->idProveedor = $idProveedor;
        return $this;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function setApellidoPaterno($apellidoPaterno)
    {
        $this->apellidoPaterno = $apellidoPaterno;
        return $this;
    }

    public function setApellidoMaterno($apellidoMaterno)
    {
        $this->apellidoMaterno = $apellidoMaterno;
        return $this;
    }

    public function setEmail($email)
    {
        $this->email = $email;
        return $this;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
        return $this;
    }

    public function setNombreEmpresa($nombreEmpresa)
    {
        $this->nombreEmpresa = $nombreEmpresa;
        return $this;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
        return $this;
    }

    public function setFechaRegistro($fechaRegistro)
    {
        $this->fechaRegistro = $fechaRegistro;
        return $this;
    }


    //Crear un nuevo proveedor 
     
    public function create()
    {
        $sql = 'INSERT INTO proveedores (nombre, apellidoPaterno, apellidoMaterno, email, telefono, nombre_empresa, fecha_registro)
                VALUES (:nombre, :apellidoPaterno, :apellidoMaterno, :email, :telefono, :nombre_empresa, CURDATE())';

        $params = [
            ':nombre' => $this->getNombre(),
            ':apellidoPaterno' => $this->getApellidoPaterno(),
            ':apellidoMaterno' => $this->getApellidoMaterno(),
            ':email' => $this->getEmail(),
            ':telefono' => $this->getTelefono(),
            ':nombre_empresa' => $this->getNombreEmpresa()
        ];

        return $this->executeQuery($sql, $params);
    }

    //Actualizar proveedor 

    public function update()
    {
        $sql = 'UPDATE proveedores 
                SET nombre = :nombre, 
                    apellidoPaterno = :apellidoPaterno, 
                    apellidoMaterno = :apellidoMaterno, 
                    email = :email, 
                    telefono = :telefono,
                    nombre_empresa = :nombre_empresa
                WHERE id_proveedor = :id';

        $params = [
            ':id' => $this->getIdProveedor(),
            ':nombre' => $this->getNombre(),
            ':apellidoPaterno' => $this->getApellidoPaterno(),
            ':apellidoMaterno' => $this->getApellidoMaterno(),
            ':email' => $this->getEmail(),
            ':telefono' => $this->getTelefono(),
            ':nombre_empresa' => $this->getNombreEmpresa()
        ];

        return $this->executeQuery($sql, $params);
    }

    //Eliminar proveedor por ID
     
    public function delete()
    {
        try {
            $sql = 'DELETE FROM proveedores WHERE id_proveedor = :id';
            $params = [':id' => $this->getIdProveedor()];
            $resultado_consulta = $this->ejecutarConsulta($sql, $params);

            if ($resultado_consulta > 0) {
                return [
                    'estatus' => true,
                    'mensaje' => 'El Proveedor fue eliminado!'
                ];
            } else {
                return [
                    'estatus' => false,
                    'mensaje' => 'El Proveedor no se pudo eliminar'
                ];
            }
        } catch (\PDOException $e) {
            // Verificar si es error de clave foránea
            if ($e->getCode() == '23000') {
                return [
                    'estatus' => false,
                    'mensaje' => 'No se puede eliminar el proveedor porque tiene registros asociados (compras).'
                ];
            } else {
                // Otro tipo de error de base de datos
                return [
                    'estatus' => false,
                    'mensaje' => 'Error al intentar eliminar el proveedor'
                ];
            }
        } catch (\Exception $e) {
            // Cualquier otro error inesperado
            return [
                'estatus' => false,
                'mensaje' => 'Ocurrió un error inesperado al eliminar el proveedor.'
            ];
        }
    }

    //Cambiar estado de un proveedor
     
    public function updateStatus()
    {
        $sql = 'UPDATE proveedores 
                SET estado = :nuevo_estado
                WHERE id_proveedor = :id';

        $params = [
            ':id' => $this->getIdProveedor(),
            ':nuevo_estado' => $this->getEstado()
        ];

        return $this->executeQuery($sql, $params);
    }

    //Obtener todos los proveedores (para select/dropdown)
    
    public function getAll()
    {
        $sql = 'SELECT id_proveedor, nombre_empresa FROM proveedores ORDER BY nombre_empresa ASC';
        return $this->executeQuery($sql, [], 'fetchAll');
    }





    //Verificar si existe un proveedor por email
     
    public function existsByEmail($email, $idProveedor = null)
    {
        $sql = 'SELECT COUNT(*) as total 
            FROM proveedores 
            WHERE email = :email';

        $params = [':email' => $email];

        // Si es actualización, excluir el registro actual
        if ($idProveedor !== null) {
            $sql .= ' AND id_proveedor != :id';
            $params[':id'] = $idProveedor;
        }

        $resultado_consulta = $this->executeQuery($sql, $params, 'fetch');

        return $resultado_consulta['total'] > 0;
    }

    public function getproveedoresActivos()
    {
        // Consulta para obtener el número total de proveedores activos
        $sql_proveedores = "
        SELECT COUNT(*) AS total_proveedores
        FROM proveedores
        WHERE estado = 'activo';
        ";

        // Ejecutar la consulta
        $datos_proveedores = $this->execute_query($sql_proveedores, [], 'fetch');

        // Obtener el número total de proveedores activos
        $total_proveedores = intval($datos_proveedores['total_proveedores']);

        // Consulta para obtener el número de proveedores nuevos este mes
        $sql_proveedores_nuevos = "
        SELECT COUNT(*) AS nuevos_este_mes
        FROM proveedores
        WHERE fecha_registro >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
        AND estado = 'activo';
        ";
        $datos_proveedores_nuevos = $this->execute_query($sql_proveedores_nuevos, [], 'fetch');

        // Obtener el número de proveedores nuevos este mes
        $nuevos_este_mes = intval($datos_proveedores_nuevos['nuevos_este_mes']);

        return [
            'total_proveedores' => $total_proveedores,
            'nuevos_este_mes' => $nuevos_este_mes
        ];
    }




}
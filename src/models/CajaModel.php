<?php

namespace src\models;

use src\core\BaseModel;

class CajaModel extends BaseModel
{
    // Propiedades privadas
    private $idCaja;
    private $nombre;
    private $ubicacion;
    private $descripcion;
    private $estado;
    private $fechaRegistro;
    private $ultimaModificacion;


    // ==================== GETTERS ====================

    public function getIdCaja()
    {
        return $this->idCaja;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getUbicacion()
    {
        return $this->ubicacion;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getFechaRegistro()
    {
        return $this->fechaRegistro;
    }

    public function getUltimaModificacion()
    {
        return $this->ultimaModificacion;
    }

    // ==================== SETTERS ====================

    public function setIdCaja($idCaja)
    {
        $this->idCaja = $idCaja;
        return $this;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function setUbicacion($ubicacion)
    {
        $this->ubicacion = $ubicacion;
        return $this;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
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

    public function setUltimaModificacion($ultimaModificacion)
    {
        $this->ultimaModificacion = $ultimaModificacion;
        return $this;
    }


    //crear caja
    public function create()
    {
        $sql = "INSERT INTO cajas (nombre, ubicacion, descripcion, estado) 
                VALUES (:nombre, :ubicacion, :descripcion, :estado)";
        $params = [
            ':nombre' => $this->getNombre(),
            ':ubicacion' => $this->getUbicacion(),
            ':descripcion' => $this->getDescripcion(),
            ':estado' => $this->getEstado()
        ];
        return $this->executeQuery($sql, $params);
    }


    //actualizar caja
    public function update()
    {
        $sql = "UPDATE cajas 
                SET nombre = :nombre, 
                    ubicacion = :ubicacion, 
                    descripcion = :descripcion
                WHERE id_caja = :id_caja";

        $params = [
            ':nombre' => $this->getNombre(),
            ':ubicacion' => $this->getUbicacion(),
            ':descripcion' => $this->getDescripcion(),
            ':id_caja' => $this->getIdCaja()
        ];
        return $this->executeQuery($sql, $params);
    }

    //Eliminar caja
     
    public function delete()
    {
        try {

            $sql = "DELETE FROM cajas WHERE id_caja = :id";
            $params = [
                ':id' => $this->getIdCaja()
            ];
            $resultado_consulta = $this->ejecutarConsulta($sql, $params);

            if ($resultado_consulta > 0) {
                return [
                    'estatus' => true,
                    'mensaje' => 'La caja fue eliminada!'
                ];
            } else {
                return [
                    'estatus' => false,
                    'mensaje' => 'La caja no se pudo eliminar'
                ];
            }
        } catch (\PDOException $e) {
            // Verificar si es error de clave foránea
            if ($e->getCode() == '23000') {
                return [
                    'estatus' => false,
                    'mensaje' => 'No se puede eliminar la caja porque tiene registros asociados (movimientos de caja).'
                ];
            } else {
                // Otro tipo de error de base de datos
                return [
                    'estatus' => false,
                    'mensaje' => 'Error al intentar eliminar la caja'
                ];
            }
        } catch (\Exception $e) {
            // Cualquier otro error inesperado
            return [
                'estatus' => false,
                'mensaje' => 'Ocurrió un error inesperado al eliminar la caja.'
            ];
        }

    }

    //Cambiar estado de la caja
     
    public function changeStatus()
    {
        $sql = "UPDATE cajas SET estado = :estado WHERE id_caja = :id";
        $params = [
            ':estado' => $this->getEstado(),
            ':id' => $this->getIdCaja()
        ];
        return $this->executeQuery($sql, $params);
    }

    //Obtener información de caja con control y movimientos
     
    public function get_caja()
    {
        $sql = "
    SELECT 
        cc.id_control, 
        cc.id_caja, 
        cc.id_usuario, 
        CONCAT(u.nombre, ' ', u.apellidoPaterno, ' ', u.apellidoMaterno) AS nombre_empleado,  
        cc.fecha_apertura, 
        cc.monto_apertura, 
        cc.estado AS estado_caja, 
        cc.observaciones,
        -- Sumar total de ventas
        IFNULL(SUM(v.total), 0) AS monto_total_ventas, 
        -- Sumar ingresos
        SUM(CASE WHEN cm.tipo_movimiento = 'ingreso' THEN cm.monto ELSE 0 END) AS total_ingresos,
        -- Sumar egresos
        SUM(CASE WHEN cm.tipo_movimiento = 'egreso' THEN cm.monto ELSE 0 END) AS total_egresos
    FROM 
        caja_control cc
    LEFT JOIN 
        usuarios u ON cc.id_usuario = u.idUsuario
    LEFT JOIN 
        caja_movimientos cm ON cm.id_control = cc.id_control  -- JOIN a caja_movimientos
    LEFT JOIN 
        ventas v ON v.id_venta = cm.id_venta  -- JOIN con ventas para el monto total de ventas
    WHERE 
        cc.id_caja = :id_caja
        AND cc.estado = 'abierta'  -- Caja abierta
        AND DATE(cc.fecha_apertura) <= CURDATE() -- Fecha de apertura hoy o anterior
    GROUP BY 
        cc.id_control, 
        cc.id_caja, 
        cc.id_usuario, 
        cc.fecha_apertura, 
        cc.monto_apertura, 
        cc.estado, 
        cc.observaciones, 
        u.nombre, 
        u.apellidoPaterno, 
        u.apellidoMaterno  -- Todas las columnas de la SELECT deben estar en GROUP BY
    ORDER BY 
        cc.id_control DESC
    LIMIT 1;
";

        $params = [
            ':id_caja' => $this->getIdCaja()
        ];

        return $this->executeQuery($sql, $params, 'fetch');
    }

// Verificar si el usuario tiene una caja abierta
    public function tieneCajaAbiertaUsuario()
    {
        $id_usuario = $_SESSION['id'];
        $sql = "SELECT cc.id_caja, c.nombre AS nombre_caja, cc.id_usuario, cc.fecha_apertura, cc.estado
                FROM caja_control cc
                JOIN cajas c ON cc.id_caja = c.id_caja
                WHERE cc.id_usuario = :id_usuario AND cc.estado = 'abierta' AND cc.id_caja = :id_caja
                ORDER BY cc.fecha_apertura DESC
                LIMIT 1;";

        $params = [':id_usuario' => $id_usuario, ':id_caja' => $this->getIdCaja()];

        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result;
    }



    //Verificar si existe caja por nombre
     
    public function existeCajaPorNombre()
    {
        $idCaja = $this->getIdCaja() ?? null;

        if ($idCaja) {
            $sql = "SELECT COUNT(*) AS total FROM cajas WHERE nombre = :nombre AND id_caja != :id_caja";
            $params = [':nombre' => $this->getNombre(), ':id_caja' => $idCaja];
        } else {
            $sql = "SELECT COUNT(*) AS total FROM cajas WHERE nombre = :nombre";
            $params = [':nombre' => $this->getNombre()];
        }

        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] > 0;
    }


}
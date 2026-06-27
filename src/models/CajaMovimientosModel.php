<?php

namespace src\models;

use src\core\BaseModel;


class CajaMovimientosModel extends BaseModel
{
    // Propiedades privadas
    private $idMovimiento;
    private $idControl;
    private $idUsuario;
    private $tipoMovimiento;
    private $monto;
    private $concepto;
    private $fechaMovimiento;
    private $idVenta;
    private $referencia;

    // Constructor vacío
    public function __construct()
    {

    }

    // ==================== GETTERS ====================

    public function getIdMovimiento()
    {
        return $this->idMovimiento;
    }

    public function getIdControl()
    {
        return $this->idControl;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function getTipoMovimiento()
    {
        return $this->tipoMovimiento;
    }

    public function getMonto()
    {
        return $this->monto;
    }

    public function getConcepto()
    {
        return $this->concepto;
    }

    public function getFechaMovimiento()
    {
        return $this->fechaMovimiento;
    }

    public function getIdVenta()
    {
        return $this->idVenta;
    }

    public function getReferencia()
    {
        return $this->referencia;
    }

    // ==================== SETTERS ====================

    public function setIdMovimiento($idMovimiento)
    {
        $this->idMovimiento = $idMovimiento;
        return $this;
    }

    public function setIdControl($idControl)
    {
        $this->idControl = $idControl;
        return $this;
    }

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
        return $this;
    }

    public function setTipoMovimiento($tipoMovimiento)
    {
        $this->tipoMovimiento = $tipoMovimiento;
        return $this;
    }

    public function setMonto($monto)
    {
        $this->monto = $monto;
        return $this;
    }

    public function setConcepto($concepto)
    {
        $this->concepto = $concepto;
        return $this;
    }

    public function setFechaMovimiento($fechaMovimiento)
    {
        $this->fechaMovimiento = $fechaMovimiento;
        return $this;
    }

    public function setIdVenta($idVenta)
    {
        $this->idVenta = $idVenta;
        return $this;
    }

    public function setReferencia($referencia)
    {
        $this->referencia = $referencia;
        return $this;
    }


    //Registrar movimiento
     
    public function registrarMovimiento()
    {
        $sql = "CALL registrar_movimiento_caja(:id_caja, :id_usuario, :tipo_movimiento, :monto, :concepto, :referencia)";

        $params = [
            ':id_caja' => $this->getIdControl(),
            ':id_usuario' => $this->getIdUsuario(),
            ':tipo_movimiento' => $this->getTipoMovimiento(),
            ':monto' => $this->getMonto(),
            ':concepto' => $this->getConcepto(),
            ':referencia' => $this->getReferencia()
        ];

        return $this->executeQuery($sql, $params);
    }

    //Obtener movimientos del día actual
     
    public function getMovimientosHoy($id_caja)
    {
        $sql = "SELECT 
                    cm.id_movimiento, 
                    cm.tipo_movimiento, 
                    cm.monto, 
                    cm.concepto, 
                    cm.fecha_movimiento,  
                    DATE_FORMAT(cm.fecha_movimiento, '%H:%i') AS hora_movimiento,
                    u.nombre AS usuario, 
                    v.codigo_venta AS venta_codigo, 
                    cm.referencia
                FROM caja_movimientos cm
                JOIN usuarios u ON cm.id_usuario = u.idUsuario
                LEFT JOIN ventas v ON cm.id_venta = v.id_venta
                JOIN caja_control cc ON cm.id_control = cc.id_control

                WHERE DATE(cm.fecha_movimiento) = CURDATE() 
                AND cc.id_caja = :id_caja
                ORDER BY cm.fecha_movimiento DESC";

        $params = [
            'id_caja' => $id_caja
        ];

        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    //Obtener movimientos por rango de fechas
     
    public function getMovimientosPorFecha($fechaInicio, $fechaFin)
    {
        $sql = "SELECT 
                    cm.id_movimiento, 
                    cm.tipo_movimiento, 
                    cm.monto, 
                    cm.concepto, 
                    cm.fecha_movimiento,
                    u.nombre AS usuario, 
                    v.codigo_venta AS venta_codigo, 
                    cm.referencia
                FROM caja_movimientos cm
                JOIN usuarios u ON cm.id_usuario = u.idUsuario
                LEFT JOIN ventas v ON cm.id_venta = v.id_venta
                WHERE DATE(cm.fecha_movimiento) BETWEEN :fecha_inicio AND :fecha_fin
                ORDER BY cm.fecha_movimiento DESC";

        $params = [
            ':fecha_inicio' => $fechaInicio,
            ':fecha_fin' => $fechaFin
        ];

        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    //Obtener movimientos por control de caja
     
    public function getMovimientosPorControl($idControl)
    {
        $sql = "SELECT 
                    cm.*,
                    u.nombre AS usuario,
                    v.codigo_venta
                FROM caja_movimientos cm
                JOIN usuarios u ON cm.id_usuario = u.idUsuario
                LEFT JOIN ventas v ON cm.id_venta = v.id_venta
                WHERE cm.id_control = :id_control
                ORDER BY cm.fecha_movimiento DESC";

        $params = [':id_control' => $idControl];
        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    //Obtener totales por tipo de movimiento
     
    public function getTotalesPorTipo($idControl)
    {
        $sql = "SELECT 
                    tipo_movimiento,
                    SUM(monto) as total
                FROM caja_movimientos
                WHERE id_control = :id_control
                GROUP BY tipo_movimiento";

        $params = [':id_control' => $idControl];
        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    //Obtener resumen de movimientos del día
     
    public function getResumenDia()
    {
        $sql = "SELECT 
                    COUNT(*) as total_movimientos,
                    SUM(CASE WHEN tipo_movimiento = 'ingreso' THEN monto ELSE 0 END) as total_ingresos,
                    SUM(CASE WHEN tipo_movimiento = 'egreso' THEN monto ELSE 0 END) as total_egresos
                FROM caja_movimientos
                WHERE DATE(fecha_movimiento) = CURDATE()";

        return $this->executeQuery($sql, [], 'fetch');
    }

    /**
     * Consulta genérica (para compatibilidad)
     */
    public function query($sql, $params = [], $fetch = null)
    {
        return $this->executeQuery($sql, $params, $fetch);
    }

    // Obtener historial de cierre de caja por fecha
    public function getHistorialCierreCaja($fecha = null)
    {
        $sql = "SELECT 
    cc.id_control,
    CONCAT(u.nombre, ' ', u.apellidoPaterno) AS empleado,
    cc.fecha_apertura,
    cc.monto_apertura,
    cc.fecha_cierre,
    cc.monto_cierre,
    cc.monto_sistema AS monto_esperado,
    cc.diferencia,
    cc.estado,
    cc.observaciones,
    -- Calcula la duración del turno en formato HH:mm
       IF(cc.fecha_cierre IS NOT NULL, 
       TIME_FORMAT(TIMEDIFF(cc.fecha_cierre, cc.fecha_apertura), '%Hh %im'), 
       'En curso') AS duracion_turno
        FROM caja_control cc
        INNER JOIN usuarios u ON cc.id_usuario = u.idUsuario
         WHERE DATE(cc.fecha_apertura) = :fecha
        ORDER BY cc.fecha_apertura DESC;";

        return $this->executeQuery($sql, [':fecha' => $fecha], 'fetchAll');
    }
}
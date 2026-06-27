<?php

namespace src\models;

use src\core\BaseModel;

class CajaControlModel extends BaseModel
{
    // Propiedades privadas
    private $idControl;
    private $idCaja;
    private $idUsuario;
    private $fechaApertura;
    private $montoApertura;
    private $fechaCierre;
    private $montoCierre;
    private $montoSistema;
    private $diferencia;
    private $estado;
    private $observaciones;



    // ==================== GETTERS ====================

    public function getIdControl()
    {
        return $this->idControl;
    }

    public function getIdCaja()
    {
        return $this->idCaja;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function getFechaApertura()
    {
        return $this->fechaApertura;
    }

    public function getMontoApertura()
    {
        return $this->montoApertura;
    }

    public function getFechaCierre()
    {
        return $this->fechaCierre;
    }

    public function getMontoCierre()
    {
        return $this->montoCierre;
    }

    public function getMontoSistema()
    {
        return $this->montoSistema;
    }

    public function getDiferencia()
    {
        return $this->diferencia;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getObservaciones()
    {
        return $this->observaciones;
    }

    // ==================== SETTERS ====================

    public function setIdControl($idControl)
    {
        $this->idControl = $idControl;
        return $this;
    }

    public function setIdCaja($idCaja)
    {
        $this->idCaja = $idCaja;
        return $this;
    }

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
        return $this;
    }

    public function setFechaApertura($fechaApertura)
    {
        $this->fechaApertura = $fechaApertura;
        return $this;
    }

    public function setMontoApertura($montoApertura)
    {
        $this->montoApertura = $montoApertura;
        return $this;
    }

    public function setFechaCierre($fechaCierre)
    {
        $this->fechaCierre = $fechaCierre;
        return $this;
    }

    public function setMontoCierre($montoCierre)
    {
        $this->montoCierre = $montoCierre;
        return $this;
    }

    public function setMontoSistema($montoSistema)
    {
        $this->montoSistema = $montoSistema;
        return $this;
    }

    public function setDiferencia($diferencia)
    {
        $this->diferencia = $diferencia;
        return $this;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
        return $this;
    }

    public function setObservaciones($observaciones)
    {
        $this->observaciones = $observaciones;
        return $this;
    }


    //registro de apertura de caja
    public function abrirCaja()
    {
        $sql = "INSERT INTO caja_control (id_caja, id_usuario, fecha_apertura, monto_apertura, estado, observaciones) 
                VALUES (:id_caja, :id_usuario, :fecha_apertura, :monto_apertura, 'abierta', :descripcion)";

        $params = [
            ':id_caja' => $this->getIdCaja(),
            ':id_usuario' => $this->getIdUsuario(),
            ':fecha_apertura' => $this->getFechaApertura(),
            ':monto_apertura' => $this->getMontoApertura(),
            ':descripcion' => $this->getObservaciones()
        ];

        return $this->executeQuery($sql, $params);
    }

    /**
     * Verificar si la caja está abierta
     */
    public function verificarEstadoCaja()
    {
        $sql = "SELECT estado FROM caja_control 
                WHERE id_caja = :id_caja 
                ORDER BY id_control DESC 
                LIMIT 1";

        $params = [':id_caja' => $this->getIdCaja()];
        return $this->executeQuery($sql, $params, 'fetch');
    }

    // Cerrar caja
    
    public function cerrarCaja()
    {
        $sql = "UPDATE caja_control 
                SET estado = 'cerrada', 
                    fecha_cierre = :fecha_cierre, 
                    monto_cierre = :monto_cierre, 
                    monto_sistema = :monto_sistema, 
                    diferencia = :diferencia, 
                    observaciones = :descripcion 
                WHERE id_caja = :id_caja 
                AND estado = 'abierta'";

        $params = [
            ':id_caja' => $this->getIdCaja(),
            ':fecha_cierre' => $this->getFechaCierre(),
            ':monto_cierre' => $this->getMontoCierre(),
            ':monto_sistema' => $this->getMontoSistema(),
            ':diferencia' => $this->getDiferencia(),
            ':descripcion' => $this->getObservaciones()
        ];

        return $this->executeQuery($sql, $params);
    }

    //Obtener cajas abiertas
     
    public function getCajasAbiertasPorUsuario()
    {
        $sql = "SELECT cc.id_caja, 
                       cc.id_usuario, 
                       CONCAT(u.nombre, ' ', u.apellidoPaterno, ' ', u.apellidoMaterno) AS nombre_empleado,  
                       cc.fecha_apertura, 
                       cc.monto_apertura, 
                       cc.estado AS estado_caja,
                       c.nombre AS nombre_caja 
                FROM caja_control cc
                LEFT JOIN usuarios u ON cc.id_usuario = u.idUsuario
                LEFT JOIN cajas c ON cc.id_caja = c.id_caja
                WHERE cc.id_usuario = :id_usuario
                  AND cc.estado = 'abierta'
                  AND DATE(cc.fecha_apertura) <= CURDATE()
                ORDER BY cc.id_control DESC
                LIMIT 1";

        $params = [':id_usuario' => $this->getIdUsuario()];
        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    // Obtener historial de una caja
     
    public function getHistorialCaja($idCaja, $fechaInicio = null, $fechaFin = null)
    {
        $sql = "SELECT cc.*, 
                       CONCAT(u.nombre, ' ', u.apellidoPaterno) AS nombre_empleado
                FROM caja_control cc
                LEFT JOIN usuarios u ON cc.id_usuario = u.idUsuario
                WHERE cc.id_caja = :id_caja";

        $params = [':id_caja' => $this->getIdCaja()];

        if ($fechaInicio && $fechaFin) {
            $sql .= " AND DATE(cc.fecha_apertura) BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fechaInicio;
            $params[':fecha_fin'] = $fechaFin;
        }

        $sql .= " ORDER BY cc.fecha_apertura DESC";

        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    // Obtener último control de caja
     
    public function getUltimoControl($idCaja)
    {
        $sql = "SELECT * FROM caja_control 
                WHERE id_caja = :id_caja 
                ORDER BY id_control DESC 
                LIMIT 1";

        $params = [':id_caja' => $this->getIdCaja()];
        return $this->executeQuery($sql, $params, 'fetch');
    }


}
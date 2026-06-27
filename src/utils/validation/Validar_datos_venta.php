<?php

namespace src\utils\validation;

class Validar_datos_venta
{

    /**
     * Obtiene las validaciones para los datos de entrada de una venta.
     *
     * @param mixed $idCaja
     * @param mixed $idCliente
     * @param mixed $dineroRecibido
     * @param mixed $cambio
     * @param mixed $totalVenta
     * @param mixed $tipoComprobante
     * @return array
     */
    public static function getValidations($idCaja, $idCliente, $dineroRecibido, $cambio, $totalVenta, $tipoComprobante)
    {
        $validations = [
            'idCaja' => [
                'data' => $idCaja,
                'type' => 'number',
                'variable' => 'ID de caja',
                'message' => 'El ID de caja debe ser un número entero'
            ],
            'idCliente' => [
                'data' => $idCliente,
                'type' => 'number',
                'variable' => 'ID de cliente',
                'message' => 'El ID de cliente debe ser un número entero'
            ],
            'dineroRecibido' => [
                'data' => $dineroRecibido,
                'type' => 'float',
                'variable' => 'Dinero recibido',
                'message' => 'El dinero recibido debe ser un número válido'
            ],
            'cambio' => !empty($cambio) ? [
                'data' => $cambio,
                'type' => 'float',
                'variable' => 'Cambio',
                'message' => 'El cambio debe ser un número válido'
            ] : [],
            'totalVenta' => [
                'data' => $totalVenta,
                'type' => 'float',
                'variable' => 'Total de la venta',
                'message' => 'El total de la venta debe ser un número válido'
            ],
            'tipoComprobante' => [
                'data' => $tipoComprobante,
                'type' => 'letters',
                'variable' => 'Tipo de comprobante',
                'message' => 'El tipo de comprobante debe ser "factura" o "ticket"'
            ]
        ];

        return array_filter($validations);
    }
}
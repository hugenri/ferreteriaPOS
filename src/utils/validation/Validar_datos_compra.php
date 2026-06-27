<?php

namespace src\utils\validation;

class Validar_datos_compra
{


    public static function validateInput(): array
    {
        // Obtener los datos de la entrada
        $input = json_decode(file_get_contents('php://input'), true);

        // Verificar si hubo un error en el JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'estatus' => false,
                'mensaje' => 'Error al procesar los datos JSON'
            ];
        }

        // Validar campos requeridos
        $camposRequeridos = ['subtotal', 'total', 'products', 'numeroFactura', 'proveedorId', 'fecha'];
        foreach ($camposRequeridos as $campo) {
            if (!isset($input[$campo]) || empty($input[$campo])) {
                return [
                    'estatus' => false,
                    'mensaje' => "El campo {$campo} es requerido"
                ];
            }
        }

        // Sanitizar datos antes de continuar
        $input['numeroFactura'] = htmlspecialchars(trim($input['numeroFactura']));
        $input['fecha'] = trim($input['fecha']);
        $input['total'] = filter_var($input['total'], FILTER_VALIDATE_FLOAT);
        $input['proveedorId'] = filter_var($input['proveedorId'], FILTER_VALIDATE_INT);
        $id_compra = $input['id_compra'];

        // Validar el id compra
        if ($id_compra != null) {

            if (filter_var($id_compra, FILTER_VALIDATE_INT) === false) {
                return [
                    'estatus' => false,
                    'mensaje' => 'El campo id compra debe ser un número válido'
                ];
            }

        }


        // Validar que el total y proveedorId sean válidos
        if ($input['total'] === false) {
            return [
                'estatus' => false,
                'mensaje' => 'El campo total debe ser un número válido'
            ];
        }

        if ($input['proveedorId'] === false) {
            return [
                'estatus' => false,
                'mensaje' => 'El campo proveedorId debe ser un número entero válido'
            ];
        }

        $fecha = \DateTime::createFromFormat('d/m/Y', trim($input['fecha']));

        if (!$fecha || $fecha->format('d/m/Y') !== trim($input['fecha'])) {
            return [
                'estatus' => false,
                'mensaje' => 'Formato de fecha inválido: ' . trim($input['fecha']),
            ];
        }



        // Validar los productos
        if (!is_array($input['products']) || empty($input['products'])) {
            return [
                'estatus' => false,
                'mensaje' => 'Debe incluir al menos un producto'
            ];
        }

        foreach ($input['products'] as $producto) {
            // Verificar que los datos del producto sean válidos
            if (!isset($producto['productId'], $producto['cantidad'], $producto['buyPrice'])) {
                return [
                    'estatus' => false,
                    'mensaje' => 'Datos de producto incompletos.'
                ];
            }
            $producto['productId'] = filter_var($producto['productId'], FILTER_VALIDATE_INT);
            $producto['cantidad'] = filter_var($producto['cantidad'], FILTER_VALIDATE_FLOAT);
            $producto['buyPrice'] = filter_var($producto['buyPrice'], FILTER_VALIDATE_FLOAT);
            $producto['sellPrice'] = filter_var($producto['sellPrice'], FILTER_VALIDATE_FLOAT);


            if ($producto['productId'] === false || $producto['cantidad'] === false || $producto['buyPrice'] === false) {
                return [
                    'estatus' => false,
                    'mensaje' => 'Datos de producto inválidos.'
                ];
            }
        }

        // Si todas las validaciones pasan, devolver los datos limpios
        return [
            'estatus' => true,
            'data' => [
                'total' => (float) $input['total'],
                'proveedorId' => (int) $input['proveedorId'],
                'fecha' => $fecha->format('Y-m-d'),
                'numeroFactura' => trim($input['numeroFactura']),
                'productos' => $input['products'],
                'id_compra' => $id_compra,

            ]
        ];
    }




}
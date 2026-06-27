<?php

namespace src\models;

use src\core\BaseModel;
use src\utils\cantidadLetras\CantidadLetras;

class VentaModel  extends BaseModel
{


    public function crear($params)
    {
        $conexion = $this->obtenerConexion();
        $conexion->beginTransaction();

        try {
            // Paso 1: Verificar si hay una caja abierta
            $sql = "SELECT id_control 
                FROM caja_control 
                WHERE id_caja = :id_caja AND estado = 'abierta' 
                ORDER BY fecha_apertura DESC 
                LIMIT 1";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':id_caja' => $params['id_caja']]);
            $id_control = $stmt->fetchColumn(); // Obtener el id_control de la caja abierta

            if (!$id_control) {
                throw new \Exception("No hay una caja abierta.");
            }

            // Paso 2: SQL para insertar la venta
            $sql_venta = "INSERT INTO ventas (codigo_venta, id_cliente, fecha_Venta, subtotal, iva, total, estado, tipo_comprobante, hora_venta)
                      VALUES (:codigo_venta, :id_cliente, NOW(), :subtotal, :iva, :total, 'Pagado', :tipo_comprobante, CURTIME())";

            $saleParams = [
                ':id_cliente' => $params['id_cliente'],
                ':subtotal' => $params['subtotal'],
                ':iva' => $params['iva'],
                ':total' => $params['total'],
                ':codigo_venta' => $params['codigo_venta'],
                ':tipo_comprobante' => $params['tipo_comprobante']
            ];

            // Ejecutar la consulta y obtener el id de la venta
            $id_venta = $this->execute_query($sql_venta, $saleParams);

            if (!$id_venta) {
                throw new \Exception("Error en la consulta: ventas");
            }

            // Paso 3: Registrar los productos de la venta
            foreach ($params['productos'] as $producto) {
                // Actualizar el stock del producto
                $sql_update_stock = "UPDATE productos 
                 SET stock = stock - :cantidad 
                 WHERE id_producto = :id_producto AND stock >= :cantidadP;";

                $params_stock = [
                    ':id_producto' => $producto['id'],
                    ':cantidad' => $producto['cantidad'],
                    ':cantidadP' => $producto['cantidad']
                ];

                // Ejecutar la actualización del stock
                $stmt_stock = $conexion->prepare($sql_update_stock);
                $stmt_stock->execute($params_stock);

                // Verificar si la actualización del stock fue exitosa
                if ($stmt_stock->rowCount() == 0) {
                    throw new \Exception("No hay suficiente stock para el producto: " . $producto['id']);
                }


                $sql_detalle = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, 
                                                         porcentaje_descuento, precio_unitario_descuento)
                            VALUES (:id_venta, :id_producto, :cantidad, :precio_unitario, 
                                    :porcentaje_descuento, :precio_unitario_descuento)";
                $params_detalle = [
                    ':id_venta' => $id_venta,
                    ':id_producto' => $producto['id'],
                    ':cantidad' => $producto['cantidad'],
                    ':precio_unitario' => str_replace(',', '', $producto['precio']),
                    ':porcentaje_descuento' => $producto['descuento'],
                    ':precio_unitario_descuento' => str_replace(',', '', $producto['precio_descuento'])
                ];
                $this->execute_query($sql_detalle, $params_detalle);
            }

            // Paso 4: Registrar el movimiento en la caja
            $sql_movimiento = "INSERT INTO caja_movimientos (id_control, id_usuario, tipo_movimiento, monto, concepto, id_venta, referencia)
                           VALUES (:id_control, :id_usuario, 'ingreso', :monto, 'Venta de productos', :id_venta, 'Pago en efectivo')";
            $params_movimiento = [
                ':id_control' => $id_control,
                ':id_usuario' => $_SESSION['id'], // ID del usuario, encargado de venta, se obtiene de la sesión
                ':monto' => str_replace(',', '', $params['total']),
                ':id_venta' => $id_venta
            ];

            $stmt_movimiento = $conexion->prepare($sql_movimiento);
            $stmt_movimiento->execute($params_movimiento);

            // Paso 5: Confirmar la transacción
            $conexion->commit();

            return [
                'estatus' => true,
                'mensaje' => 'La venta se registró con éxito!',
                'id_venta' => $id_venta
            ];
        } catch (\PDOException $pdoEx) {
            // Si hay un error en la consulta, hacer rollback y retornar mensaje de error
            $conexion->rollBack();
            return [
                'estatus' => false,
                'mensaje' => 'Error en la consulta!'
            ];
        } catch (\Exception $e) {
            // Si ocurre cualquier otro error, hacer rollback y retornar mensaje de error
            $conexion->rollBack();
            return [
                'estatus' => false,
                'mensaje' => $e->getMessage()
            ];
        }
    }



    public function mostrar($sql, $params)
    {
        return $this->executeQuery($sql, $params, 'fetchAll');
    }


    public function query($sql, $params = [], $fetch = 'fetch')
    {

        return $this->executeQuery($sql, $params, $fetch);
    }


    public function delete($params)
    {
        $sql = 'DELETE FROM ventas  WHERE id_venta = :id;';

        return $this->executeQuery($sql, $params);
    }

    public function getVenta($params)
    {




        $sql_query = "SELECT DISTINCT
                    CONCAT(c.nombre, ' ', c.apellidoPaterno, ' ', c.apellidoMaterno)  AS nombre_cliente, c.email, c.telefono,
                    c.calle, c.numero, c.colonia, c.municipio, c.estado, c.cp, c.rfc,
                    FORMAT(v.total, 2, 'en_US') AS total_venta, v.codigo_venta,
                    DATE_FORMAT(v.fecha_venta, '%d %M %Y') AS fecha_venta,
                    v.estado AS estado_venta, v.id_venta, FORMAT(v.iva, 2, 'en_US') AS IVA,
                    FORMAT(v.subtotal, 2, 'en_US') AS subtotal,
                    p.nombre_producto,
                    dv.cantidad,
                     dv.precio_Unitario, 
                     dv.precio_unitario_descuento, 
                     dv.porcentaje_descuento,
                     cm.concepto, 
                    cm.referencia,
                    CONCAT(u.nombre, ' ', u.apellidoPaterno, ' ', u.apellidoMaterno )AS nombre_vendedor,
                    cc.id_caja AS caja

                    FROM 
                       ventas v
                    JOIN 
                        clientes c ON v.id_cliente = c.idCliente
                    JOIN 
                        detalle_ventas dv ON v.id_venta = dv.id_venta
                    JOIN 
                        productos p ON dv.id_producto = p.id_producto
                    LEFT JOIN 
                       caja_movimientos cm ON v.id_venta = cm.id_venta
                    LEFT JOIN 
                      caja_control cc ON cm.id_control = cc.id_control
                    LEFT JOIN 
                       usuarios u ON cc.id_usuario = u.idUsuario    
                    WHERE 
                    v.id_venta = :id_venta;";

        $resultado_consulta = $this->executeQuery($sql_query, $params, 'fetchAll');

        if (!empty($resultado_consulta)) {
            $datos_venta = [];
            $productos = [];
            $total_descuento = 0; // Variable para acumular el total de descuento
            // Iterar sobre los resultados de la consulta
            foreach ($resultado_consulta as $row) {
                // Si no se ha asignado datos_venta aún (se asigna solo una vez)
                if (empty($datos_venta)) {

                    // Convierte el número a letras
                    $total_venta_letras = CantidadLetras::convertirA_Letras($row['total_venta']);
                    $datos_venta = [
                        'codigo_venta' => $row['codigo_venta'],
                        'nombre_cliente' => $row['nombre_cliente'],
                        'rfc' => $row['rfc'],
                        'email' => $row['email'],
                        'telefono' => $row['telefono'],
                        'calle' => $row['calle'],
                        'numero' => $row['numero'],
                        'colonia' => $row['colonia'],
                        'municipio' => $row['municipio'],
                        'estado' => $row['estado'],
                        'cp' => $row['cp'],
                        'fecha_venta' => $row['fecha_venta'],
                        'total_venta' => $row['total_venta'],
                        'estado_venta' => $row['estado_venta'],
                        'IVA' => $row['IVA'],
                        'subtotal' => $row['subtotal'],
                        'total_venta_letras' => $total_venta_letras,
                        'nombre_vendedor' => $row['nombre_vendedor'],
                        'caja' => $row['caja'],
                        'concepto' => $row['concepto'],
                        'referencia' => $row['referencia']

                    ];
                }
                $precio_unitario_original = floatval($row['precio_Unitario']);
                $precio_unitario_descuento = floatval($row['precio_unitario_descuento']);
                $cantidad = is_numeric($row['cantidad']) ? (int) $row['cantidad'] : 0;

                // Calcular el descuento por producto
                $descuento_por_unidad = $precio_unitario_original - $precio_unitario_descuento;
                $descuento_total_producto = $descuento_por_unidad * $cantidad;
                $total_descuento += $descuento_total_producto;

                // Calcular el subtotal con el precio final (ya con descuento si aplica)
                $subtotal_producto = $precio_unitario_descuento > 0 ?
                    ($precio_unitario_descuento * $cantidad) : ($precio_unitario_original * $cantidad);

                $productos[] = [
                    'nombre_producto' => $row['nombre_producto'],
                    'cantidad' => $row['cantidad'],
                    'precio_unitario' => number_format($precio_unitario_original, 2, '.', ','),
                    'precio_unitario_descuento' => number_format($precio_unitario_descuento, 2, '.', ','),
                    'porcentaje_descuento' => $row['porcentaje_descuento'],
                    'descuento_producto' => number_format($descuento_total_producto, 2, '.', ','),
                    'subtotal_producto' => number_format($subtotal_producto, 2, '.', ',')
                ];
            }

            $datos_venta['productos'] = $productos;
            $datos_venta['total_descuento'] = number_format($total_descuento, 2, '.', ',');


            return ['estatus' => true, 'datos_venta' => $datos_venta];
        } else {
            return ['estatus' => false, 'mensaje' => 'No hay datos!'];
        }
    }

    public function getDatosVentas()
    {

        $sql = "
        SELECT
          COALESCE(SUM(CASE WHEN fecha_venta = CURDATE() THEN total END), 0) AS total_hoy,
          COALESCE(SUM(CASE WHEN fecha_venta = CURDATE() - INTERVAL 1 DAY THEN total END), 0) AS total_ayer
        FROM ventas
        WHERE estado = 'Pagado';
        ";

        $data = $this->query($sql, [], 'fetch');

        return $data;
    }


    public function getDatosTransacciones()
    {


        $fechaHoy = date('Y-m-d');
        $fechaAyer = date('Y-m-d', strtotime('-1 day'));


        // Total de transacciones hoy
        $sqlHoy = "SELECT COUNT(*) AS total FROM ventas WHERE fecha_venta = :fecha";
        $paramsHoy = [':fecha' => $fechaHoy];
        $totalHoy_result = $this->query($sqlHoy, $paramsHoy, 'fetch');

        // Total de transacciones ayer
        $sqlAyer = "SELECT COUNT(*) AS total FROM ventas WHERE fecha_venta = :fecha";
        $paramsAyer = [':fecha' => $fechaAyer];
        $totalAyer_result = $this->query($sqlAyer, $paramsAyer, 'fetch');


        // Devolver los resultados como un array
        return [
            'total_hoy' => $totalHoy_result['total'],
            'total_ayer' => $totalAyer_result['total']
        ];
    }

    public function getDatosProductosVendidos()
    {
        $sql = "SELECT
        COALESCE(SUM(CASE WHEN fecha_venta = CURDATE() THEN dv.cantidad ELSE 0 END), 0) AS productos_hoy,
        COALESCE(SUM(CASE WHEN fecha_venta = CURDATE() - INTERVAL 1 DAY THEN dv.cantidad ELSE 0 END), 0) AS productos_ayer
        FROM ventas v
J        OIN detalle_ventas dv ON v.id_venta = dv.id_venta";

        $resultado_consulta = $this->query($sql, [], 'fetch');

        return $resultado_consulta;
    }

    public function getTicketPromedio()
    {
        // Consulta para obtener los ticket promedio de hoy y ayer
        $sql = "
            SELECT 
                IFNULL(SUM(CASE WHEN fecha_venta = CURDATE() THEN total ELSE 0 END) / 
                       NULLIF(COUNT(DISTINCT CASE WHEN fecha_venta = CURDATE() THEN id_venta END), 0), 0) AS ticket_promedio_hoy,
                IFNULL(SUM(CASE WHEN fecha_venta = CURDATE() - INTERVAL 1 DAY THEN total ELSE 0 END) / 
                       NULLIF(COUNT(DISTINCT CASE WHEN fecha_venta = CURDATE() - INTERVAL 1 DAY THEN id_venta END), 0), 0) AS ticket_promedio_ayer
            FROM ventas;
        ";

        // Ejecutamos la consulta
        $resultado = $this->query($sql, [], 'fetch');

        // Obtenemos los valores
        $ticketPromedioHoy = $resultado['ticket_promedio_hoy'];
        $ticketPromedioAyer = $resultado['ticket_promedio_ayer'];

        // Calculamos el porcentaje de cambio
        $porcentaje = $ticketPromedioAyer > 0 ? (($ticketPromedioHoy - $ticketPromedioAyer) / $ticketPromedioAyer) * 100 : 0;

        // Establecemos la dirección (si es positivo o negativo)
        $direccion = $porcentaje >= 0 ? "up" : "down";

        // Devolvemos los resultados como array
        return [
            "ticket_promedio_hoy" => number_format($ticketPromedioHoy, 2), // Formateado a 2 decimales
            "ticket_promedio_ayer" => number_format($ticketPromedioAyer, 2), // Formateado a 2 decimales
            "porcentaje" => round($porcentaje, 2),
            "direccion" => $direccion
        ];
    }

    public function getUltimasVentasHoraActual()
    {

        $sql = "
    SELECT v.id_venta, 
           GROUP_CONCAT(p.nombre_producto SEPARATOR ' + ') AS nombre_producto, 
    CONCAT(c.nombre, ' ', c.apellidoPaterno, ' ', c.apellidoMaterno) AS cliente,
           v.total,
            v.hora_venta
    FROM ventas v
    JOIN detalle_ventas dv ON dv.id_venta = v.id_venta
    JOIN productos p ON p.id_producto = dv.id_producto
    JOIN clientes c ON c.idCliente = v.id_cliente
    WHERE v.fecha_venta = CURDATE()
     AND v.hora_venta >= MAKETIME(HOUR(NOW()), 0, 0)
     AND v.hora_venta < MAKETIME(HOUR(NOW()) + 1, 0, 0)
    GROUP BY v.id_venta
    ORDER BY v.fecha_venta DESC
    LIMIT 5";

        $resultado_consulta = $this->query($sql, [], 'fetchAll');



        return $resultado_consulta;
    }

    //mostrar ventas por categoria
    public function mostrarVentasPorCategoria()
    {

        $sql = "SELECT 
                c.nombre as categoria,
                COUNT(DISTINCT dv.id_venta) as num_ventas,
                SUM(dv.cantidad) as productos_vendidos,
                SUM(dv.cantidad * COALESCE(NULLIF(dv.precio_unitario_descuento, 0), dv.precio_Unitario)) as total_ventas
            FROM detalle_ventas dv
            JOIN productos p ON dv.id_producto = p.id_producto
            JOIN subcategorias s ON p.id_subcategoria = s.id_subcategoria
            JOIN categorias c ON s.id_categoria = c.id_categoria
            JOIN ventas v ON dv.id_venta = v.id_venta
            WHERE MONTH(v.fecha_venta) = MONTH(CURDATE())
            GROUP BY c.id_categoria
            ORDER BY total_ventas DESC";

        $datos_consulta = $this->executeQuery($sql, [], 'fetchAll');
        return $datos_consulta;
    }
}

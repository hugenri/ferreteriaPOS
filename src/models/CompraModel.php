<?php
namespace src\models;
use src\core\BaseModel;

use src\exceptions\BusinessException;
use src\exceptions\DuplicateEntryException;


class CompraModel extends BaseModel
{



    public function create($params)
    
    {
        return $this->withTransaction(function ($conexion) use ($params) {
            
        if (!isset($_SESSION['id'])) {
            throw new \Exception('Usuario no autenticado');
        }

            // Verificar número de factura duplicado
            $sqlCheck = "SELECT COUNT(*) as total FROM compras WHERE numero_factura = :numeroFactura";
            $result = $this->execute_query($sqlCheck, [':numeroFactura' => $params['numeroFactura']], 'fetch');

            if ($result['total'] > 0) {
                throw new DuplicateEntryException("El número de factura ya está registrado.");
            }

            // Insertar la compra
            $sqlCompra = "INSERT INTO compras (id_proveedor,id_usuario, fecha_compra, numero_factura, total) 
                              VALUES (:id_proveedor, :id_usuario, :fecha, :numeroFactura, :total);";

            $idCompra = $this->execute_query($sqlCompra, [
                ':id_proveedor' => $params['proveedorId'],
                ':id_usuario' => $_SESSION['id'],
                ':fecha' => $params['fecha'],
                ':numeroFactura' => $params['numeroFactura'],
                ':total' => $params['total']
            ]);

           


            // Validar y procesar cada producto
            $totalCalculado = 0;
            foreach ($params['productos'] as $producto) {
                if (!isset($producto['productId'], $producto['cantidad'], $producto['buyPrice'])) {
                    throw new \InvalidArgumentException("Datos de producto incompletos");
                }

                // Insertar detalle de compra
                $sqlDetalle = "INSERT INTO detalles_compras (id_compra, id_producto, cantidad, precio_compra) 
                                   VALUES (:id_compra, :id_producto, :cantidad, :precio_compra)";

                $this->execute_query($sqlDetalle, [
                    ':id_compra' => $idCompra,
                    ':id_producto' => $producto['productId'],
                    ':cantidad' => $producto['cantidad'],
                    ':precio_compra' => $producto['buyPrice']
                ]);

                // Actualizar precio_compra, precio_venta y stock en productos
                $sqlUpdateProducto = "UPDATE productos 
                                      SET costo = :precio_compra, 
                                      precio_venta = :precio_venta, 
                                      stock = stock + :cantidad 
                                      WHERE id_producto = :id_producto";

                $this->execute_query($sqlUpdateProducto, [
                    ':precio_compra' => $producto['buyPrice'],
                    ':precio_venta' => $producto['sellPrice'],
                    ':cantidad' => $producto['cantidad'],
                    ':id_producto' => $producto['productId']
                ]);

                $totalCalculado += ($producto['cantidad'] * $producto['buyPrice']);
            }

            // Verificar que el total coincida
            if (abs($totalCalculado - $params['total']) > 0.01) {
                throw new \InvalidArgumentException("El total calculado no coincide con el total proporcionado");
            }

            return [
                'estatus' => true,
                'mensaje' => 'Compra registrada exitosamente'
            ];
        });
    }


    public function executeSqlQuery($sql, $params, $fetch)
    {

        return $this->execute_query($sql, $params, $fetch);
    }

    //Obtener detalles de una compra específica
    public function get_compra($params)
    {

    $sql = "SELECT 
    c.id_compra,
    DATE_FORMAT(c.fecha_compra, '%d %M %Y') AS fecha_compra,
    c.numero_factura,
    FORMAT(c.total, 2, 'en_US') as total_compra,
   CONCAT(p.nombre, ' ', p.apellidoPaterno, ' ', p.apellidoMaterno) AS proveedor,
    p.nombre_empresa,
    p.email,
    dc.id_producto,
    pr.nombre_producto,
    dc.cantidad,
    FORMAT(dc.precio_compra, 2, 'en_US') as precio_compra,
    FORMAT(pr.precio_venta, 2, 'en_US') as precio_venta, 
    ps.nombre AS unidad_medida,
    FORMAT(SUM(dc.cantidad * dc.precio_compra), 2, 'en_US') AS subtotal,
    pr.imageName,
    CONCAT(
            u.nombre, ' ',
            u.apellidoPaterno, ' ',
            u.apellidoMaterno
        ) AS empleado
    FROM 
    compras c
    JOIN usuarios u ON c.id_usuario = u.idUsuario
    JOIN proveedores p ON c.id_proveedor = p.id_proveedor
    JOIN detalles_compras dc ON c.id_compra = dc.id_compra
    LEFT JOIN productos pr ON dc.id_producto = pr.id_producto
    LEFT JOIN presentaciones ps ON pr.idPresentacion = ps.id_presentacion
WHERE 
    c.id_compra = :id
GROUP BY 
    c.id_compra, 
    c.fecha_compra, 
    c.numero_factura,
    p.nombre,
    p.apellidoPaterno,
    p.apellidoMaterno,
    p.nombre_empresa,
    p.email,
    dc.id_producto,
    pr.nombre_producto,
    pr.imageName,
    dc.cantidad,
    dc.precio_compra,
    dc.subtotal,
    pr.precio_venta,
    ps.nombre,
    u.nombre,
    u.apellidoPaterno,
    u.apellidoMaterno"; 


        return $this->executeQuery($sql, $params, 'fetchAll');
        
    }

    
    public function update($params)
    {
        // Actualizar los datos de la compra
        $sqlActualizarCompra = "UPDATE compras 
                               SET id_proveedor = :id_proveedor, 
                                   fecha_compra = :fecha, 
                                   numero_factura = :numeroFactura, 
                                   total = :total
                             WHERE id_compra = :id_compra";

        $this->execute_query($sqlActualizarCompra, [
            ':id_proveedor' => $params['proveedorId'],
            ':fecha' => $params['fecha'],
            ':numeroFactura' => $params['numeroFactura'],
            ':total' => $params['total'],
            ':id_compra' => $params['id_compra']
        ]);

        // Obtener los detalles actuales de la compra
        $sqlObtenerDetalles = "SELECT id_producto, cantidad 
                             FROM detalles_compras 
                            WHERE id_compra = :id_compra";
        $detallesActuales = $this->execute_query($sqlObtenerDetalles, [':id_compra' => $params['id_compra']], 'fetchAll');

        // Crear un mapa para buscar rápidamente las cantidades actuales por producto
        $cantidadActual = [];
        foreach ($detallesActuales as $detalle) {
            $cantidadActual[$detalle['id_producto']] = $detalle['cantidad'];
        }

        // Eliminar los detalles de la compra anteriores
        $sqlEliminarDetalles = "DELETE FROM detalles_compras WHERE id_compra = :id_compra";
        $this->execute_query($sqlEliminarDetalles, [':id_compra' => $params['id_compra']]);

        // Procesar los nuevos productos y ajustar stock según la diferencia
        $totalCalculado = 0;
        foreach ($params['productos'] as $producto) {
            if (!isset($producto['productId'], $producto['cantidad'], $producto['buyPrice'])) {
                throw new \InvalidArgumentException("Datos de producto incompletos");
            }

            // Obtener la cantidad anterior para este producto (si existe)
            $idProducto = $producto['productId'];
            $cantidadAnterior = $cantidadActual[$idProducto] ?? 0;

            // Calcular la diferencia entre la nueva cantidad y la cantidad anterior
            $diferenciaCantidad = $producto['cantidad'] - $cantidadAnterior;

            // Ajustar el stock del producto según la diferencia
            $sqlActualizarStock = "UPDATE productos 
                                  SET stock = stock + :diferencia, 
                                      costo = :precio_compra, 
                                      precio_venta = :precio_venta
                                WHERE id_producto = :id_producto";
            $this->execute_query($sqlActualizarStock, [
                ':diferencia' => $diferenciaCantidad,
                ':precio_compra' => $producto['buyPrice'],
                ':precio_venta' => $producto['sellPrice'],
                ':id_producto' => $idProducto
            ]);

            // Insertar el nuevo detalle de compra
            $sqlDetalle = "INSERT INTO detalles_compras (id_compra, id_producto, cantidad, precio_compra) 
                           VALUES (:id_compra, :id_producto, :cantidad, :precio_compra)";
            $this->execute_query($sqlDetalle, [
                ':id_compra' => $params['id_compra'],
                ':id_producto' => $idProducto,
                ':cantidad' => $producto['cantidad'],
                ':precio_compra' => $producto['buyPrice']
            ]);

            $totalCalculado += ($producto['cantidad'] * $producto['buyPrice']);
        }

        // Verificar que el total calculado coincida
        if (abs($totalCalculado - $params['total']) > 0.01) {
            throw new \InvalidArgumentException("El total calculado no coincide con el total proporcionado");
        }

        return [
            'estatus' => true,
            'mensaje' => 'Compra actualizada exitosamente'
        ];
    }
    
    //function para eliminar una compra y ajustar el stock de los productos
    function delete($params)
    {

        // Verificar si la compra existe
        $sqlCheck = "SELECT COUNT(*) as total FROM compras WHERE id_compra = :id_compra";
        $result = $this->execute_query($sqlCheck, $params, 'fetch');

        // Si no existe la compra, retornar un mensaje sin lanzar excepción
        if ($result['total'] == 0) {
            return [
                'estatus' => false,
                'mensaje' => 'El número de factura no está registrado.'
            ];
        }

        // Obtener los productos de la compra
        $sqlObtenerDetalles = "SELECT id_producto, cantidad FROM detalles_compras WHERE id_compra = :id_compra";
        $detalles = $this->execute_query($sqlObtenerDetalles, $params, 'fetchAll');


        // Decrementar el stock
        foreach ($detalles as $detalle) {
            $sqlActualizarStock = "UPDATE productos SET stock = stock - :cantidad WHERE id_producto = :id_producto";
            $this->execute_query($sqlActualizarStock, [
                ':cantidad' => $detalle['cantidad'],
                ':id_producto' => $detalle['id_producto']
            ]);
        }

        // Eliminar detalles de la compra
        $sqlDeleteDetails = "DELETE FROM detalles_compras WHERE id_compra = :id_compra";
        $this->execute_query($sqlDeleteDetails, [':id_compra' => $params['id_compra']]);

        // Eliminar la compra
        $sqlDeleteCompra = "DELETE FROM compras WHERE id_compra = :id_compra";
        $this->execute_query($sqlDeleteCompra, [':id_compra' => $params['id_compra']]);


        // Eliminar los detalles de la compra
        $sqlDeleteDetails = "DELETE FROM detalles_compras WHERE id_compra IN (SELECT id_compra FROM compras WHERE id_compra = :id_compra)";
        $this->execute_query($sqlDeleteDetails, $params);

        // Eliminar la compra
        $sqlDeleteCompra = "DELETE FROM compras WHERE id_compra = :id_compra";
        $this->execute_query($sqlDeleteCompra, $params);

        return [
            'estatus' => true,
            'mensaje' => 'Compra eliminada exitosamente'
        ];
    }
    

    public function getComprasDelMes(){

        $sql = "SELECT
    COALESCE(SUM(CASE WHEN fecha_compra >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                     AND fecha_compra < DATE_FORMAT(CURDATE() + INTERVAL 1 MONTH, '%Y-%m-01')
                     THEN total END), 0) AS total_mes_actual,

    COALESCE(SUM(CASE WHEN fecha_compra >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
                     AND fecha_compra < DATE_FORMAT(CURDATE(), '%Y-%m-01')
                     THEN total END), 0) AS total_mes_pasado,

    -- Calcular porcentaje de crecimiento
    CASE
        WHEN COALESCE(SUM(CASE WHEN fecha_compra >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
                               AND fecha_compra < DATE_FORMAT(CURDATE(), '%Y-%m-01')
                               THEN total END), 0) = 0 THEN 0
        ELSE ROUND(
            (COALESCE(SUM(CASE WHEN fecha_compra >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                              AND fecha_compra < DATE_FORMAT(CURDATE() + INTERVAL 1 MONTH, '%Y-%m-01')
                              THEN total END), 0) -
            COALESCE(SUM(CASE WHEN fecha_compra >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
                              AND fecha_compra < DATE_FORMAT(CURDATE(), '%Y-%m-01')
                              THEN total END), 0)) /
            COALESCE(SUM(CASE WHEN fecha_compra >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
                              AND fecha_compra < DATE_FORMAT(CURDATE(), '%Y-%m-01')
                              THEN total END), 0) * 100, 2)
    END AS porcentaje_crecimiento
    FROM compras;";

        $data = $this->execute_query($sql, [], 'fetch');
        return $data;
    }

     public function getstockCritico(){
        $sql_stock_critico = "
        SELECT COUNT(*) AS total_critico
        FROM productos p
        WHERE p.stock <= 5 AND p.estado = 'activo';
        ";

        $data = $this->execute_query($sql_stock_critico, [], 'fetch');
        return $data;

     }

  

    public function getUltimasCompras()
    {
        $sql = "SELECT c.id_compra, 
                GROUP_CONCAT(p.nombre_producto SEPARATOR ' + ') AS nombre_producto, 
                pr.nombre_empresa,
                c.total,
                DATE_FORMAT(c.fecha_compra, '%d/%m/%Y') AS fecha_compra
                FROM compras c
                JOIN detalles_compras dc ON dc.id_compra = c.id_compra
                JOIN productos p ON p.id_producto = dc.id_producto
                JOIN proveedores pr ON pr.id_proveedor = c.id_proveedor
                WHERE c.fecha_compra >= CURDATE() - INTERVAL 5 DAY
                GROUP BY c.id_compra
                ORDER BY c.fecha_compra DESC
                LIMIT 5";

        $resultado_consulta = $this->execute_query($sql, [], 'fetchAll');
        return $resultado_consulta;
    }

}

<?php
namespace src\models;

use src\core\BaseModel;
use src\utils\paginacion\Paginable;

class InformeModel extends BaseModel
{

    private Paginable $paginable; // Declarar la propiedad

    function __construct()
    {

        $this->paginable = new Paginable();
    }

    //Informe de Margen de Ganancia con Paginación
     
    public function getInformeMargenGanancia($params = [])
    {
        // Definir los parámetros para la consulta SQL
        $registrosPorPagina = $params['registros_por_pagina'];
        $paginaActual = $params['pagina'];
        $paramsSQL = [];

        // SQL para la consulta de los informes
        $sql = "SELECT 
                p.id_producto,
                p.codigo_producto,
                p.nombre_producto,
                p.costo,
                p.precio_venta,
                (p.precio_venta - p.costo) AS margen_ganancia_bruta,
                COALESCE(ROUND(((p.precio_venta - p.costo) / NULLIF(p.precio_venta, 0)) * 100, 2), 0) AS porcentaje_margen, 
                COALESCE(SUM(dv.cantidad), 0) AS unidades_vendidas,
                COALESCE(SUM(dv.cantidad * (p.precio_venta - p.costo)), 0) AS margen_total,
                pr.nombre_corto AS presentacion
            FROM productos p
            LEFT JOIN presentaciones pr ON p.idPresentacion = pr.id_presentacion
            LEFT JOIN detalle_ventas dv ON p.id_producto = dv.id_producto
            LEFT JOIN ventas v ON dv.id_venta = v.id_venta
            WHERE p.costo > 0
            AND p.precio_venta > 0";

        // Agregar los filtros de fecha si están definidos
        if (!empty($params['fecha_inicio'])) {
            $sql .= " AND DATE(v.fecha_venta) >= :fecha_inicio";
            //se pasan solo los parámetros relacionados con la consulta SQL
            $paramsSQL[':fecha_inicio'] = $params['fecha_inicio'];

        }
        if (!empty($params['fecha_fin'])) {
            $sql .= " AND DATE(v.fecha_venta) <= :fecha_fin";
            //se pasan solo los parámetros relacionados con la consulta SQL
            $paramsSQL[':fecha_fin'] = $params['fecha_fin'];

        }

        // Agregar el GROUP BY y ORDER BY
        $sql .= " GROUP BY p.id_producto, p.codigo_producto, p.nombre_producto, 
              p.costo, p.precio_venta, pr.nombre_corto
              ORDER BY margen_total DESC";

        //se pasan solo los parámetros relacionados con la consulta SQL
        return $this->paginable->executeQueryWithPagination($sql, $paramsSQL, $registrosPorPagina, $paginaActual);
    }

    //Informe de Rotación de Inventario con Paginación

    public function getInformeRotacion($params = [])
    {
    $registrosPorPagina = $params['registros_por_pagina'] ?? 10;
    $paginaActual = $params['pagina'] ?? 1;

    // Calcular días del periodo
    $diasPeriodo = 30;
    if (!empty($params['fecha_inicio']) && !empty($params['fecha_fin'])) {
        $inicio = new \DateTime($params['fecha_inicio']);
        $fin = new \DateTime($params['fecha_fin']);
        $diasPeriodo = $fin->diff($inicio)->days + 1;
    }

    $paramsSQL = [];
    $paramsSQL[':dias_periodo'] = $diasPeriodo;

    $sql = "SELECT 
            p.id_producto,
            p.codigo_producto,
            p.nombre_producto,
            p.stock AS inventario_actual,

            COALESCE(compras.total_comprado, 0) AS total_comprado,
            COALESCE(ventas.total_vendido, 0) AS total_vendido,

            -- ROTACIÓN
            CASE 
                WHEN COALESCE(compras.total_comprado, 0) > 0 
                THEN ROUND(COALESCE(ventas.total_vendido, 0) / compras.total_comprado, 2)
                ELSE 0 
            END AS rotacion_inventario,

            COALESCE(ventas.promedio_diario, 0) AS promedio_diario,

            -- dias de inventario (con límite máximo de 90 días para evitar valores extremos)
            CASE 
                WHEN COALESCE(ventas.promedio_diario, 0) > 0 
                THEN LEAST(ROUND(p.stock / ventas.promedio_diario, 0), 90)
                ELSE NULL
            END AS dias_inventario,

            -- Estado del inventario basado en rotación y días de inventario
            CASE
                WHEN COALESCE(ventas.total_vendido, 0) = 0 
                     AND p.stock > 0
                THEN 'Sin ventas'

                WHEN COALESCE(ventas.total_vendido, 0) = 0 
                     AND p.stock = 0
                THEN 'Sin movimiento'

                WHEN (p.stock / ventas.promedio_diario) <= 30
                THEN 'Buena'

                WHEN (p.stock / ventas.promedio_diario) <= 90
                THEN 'Regular'

                ELSE 'Baja'
            END AS estado_inventario,

            pr.nombre_corto AS presentacion

        FROM productos p
        LEFT JOIN presentaciones pr ON p.idPresentacion = pr.id_presentacion

        LEFT JOIN (
            SELECT 
                dc.id_producto,
                SUM(dc.cantidad) AS total_comprado
            FROM detalles_compras dc
            JOIN compras c ON dc.id_compra = c.id_compra
            WHERE 1=1";

    if (!empty($params['fecha_inicio'])) {
        $sql .= " AND DATE(c.fecha_compra) >= :fecha_inicio";
        $paramsSQL[':fecha_inicio'] = $params['fecha_inicio'];
    }

    if (!empty($params['fecha_fin'])) {
        $sql .= " AND DATE(c.fecha_compra) <= :fecha_fin";
        $paramsSQL[':fecha_fin'] = $params['fecha_fin'];
    }

    $sql .= " GROUP BY dc.id_producto
        ) compras ON p.id_producto = compras.id_producto

        LEFT JOIN (
            SELECT 
                dv.id_producto,
                SUM(dv.cantidad) AS total_vendido,
                ROUND(SUM(dv.cantidad) / :dias_periodo, 2) AS promedio_diario
            FROM detalle_ventas dv
            JOIN ventas v ON dv.id_venta = v.id_venta
            WHERE v.estado IN ('Pendiente', 'Pagado', 'Enviado', 'Entregado')";

    if (!empty($params['fecha_inicio'])) {
        $sql .= " AND DATE(v.fecha_venta) >= :fecha_inicio2";
        $paramsSQL[':fecha_inicio2'] = $params['fecha_inicio'];
    }

    if (!empty($params['fecha_fin'])) {
        $sql .= " AND DATE(v.fecha_venta) <= :fecha_fin2";
        $paramsSQL[':fecha_fin2'] = $params['fecha_fin'];
    }

    $sql .= " GROUP BY dv.id_producto
        ) ventas ON p.id_producto = ventas.id_producto

        WHERE p.estado = 'activo'
        AND (compras.total_comprado > 0 OR ventas.total_vendido > 0 OR p.stock > 0)

        ORDER BY rotacion_inventario DESC, total_vendido DESC";

    return $this->paginable->executeQueryWithPagination(
        $sql,
        $paramsSQL,
        $registrosPorPagina,
        $paginaActual
    );
    }

    //obtener los clientes con más compras en un periodo de tiempo determinado
    public function getInformeClientesMasCompras($params = [])
    {
        $registrosPorPagina = $params['registros_por_pagina'] ?? 10;
        $paginaActual = $params['pagina'] ?? 1;
        $paramsSQL = [];

        $sql = "SELECT 
                c.idCliente,
               CONCAT(c.nombre, ' ', c.apellidoPaterno, ' ', c.apellidoMaterno) AS nombre_cliente,
                c.telefono,
                c.email,
                c.calle,
                COUNT(DISTINCT v.id_venta) AS frecuencia_compras,
                SUM(v.total) AS total_comprado,
                ROUND(AVG(v.total), 2) AS promedio_compra,
                MAX(v.fecha_venta) AS ultima_compra,
                (
                    SELECT GROUP_CONCAT(DISTINCT p.nombre_producto ORDER BY dv2.cantidad DESC SEPARATOR ', ')
                    FROM detalle_ventas dv2
                    JOIN productos p ON dv2.id_producto = p.id_producto
                    JOIN ventas v2 ON dv2.id_venta = v2.id_venta
                    WHERE v2.id_cliente = c.idCliente
                    LIMIT 5
                ) AS productos_comprados
            FROM clientes c
            INNER JOIN ventas v ON c.idCliente = v.id_cliente
            WHERE 1=1 AND c.idCliente != 1";

        if (!empty($params['fecha_inicio'])) {
            $sql .= " AND DATE(v.fecha_venta) >= :fecha_inicio";
            $paramsSQL[':fecha_inicio'] = $params['fecha_inicio'];
        }
        if (!empty($params['fecha_fin'])) {
            $sql .= " AND DATE(v.fecha_venta) <= :fecha_fin";
            $paramsSQL[':fecha_fin'] = $params['fecha_fin'];
        }

        //se pasa el 'limite' directamente en el SQL
        $sql .= " GROUP BY c.idCliente, c.nombre, c.apellidoPaterno, c.apellidoMaterno, c.telefono, c.email, c.calle
              ORDER BY total_comprado DESC";


        return $this->paginable->executeQueryWithPagination($sql, $paramsSQL, $registrosPorPagina, $paginaActual);
    }

    //Ventas por Proveedor con Paginación
     
    public function getInformeVentasPorProveedor($params = [])
    {
        $registrosPorPagina = $params['registros_por_pagina'] ?? 10;
        $paginaActual = $params['pagina'] ?? 1;
        $paramsSQL = [];
        $sql = "SELECT 
                    prov.id_proveedor,
                    prov.nombre_empresa AS nombre_empresa,
                    prov.telefono,
                    prov.email,
                    COUNT(DISTINCT v.id_venta) AS numero_ventas,
                    SUM(dv.cantidad) AS unidades_vendidas,
                    SUM(dv.cantidad * dv.precio_Unitario) AS total_vendido,
                    SUM(dv.cantidad * (dv.precio_Unitario - p.costo)) AS margen_ganancia,
                    ROUND(
                        (SUM(dv.cantidad * dv.precio_Unitario) / NULLIF((
                            SELECT SUM(dv2.cantidad * dv2.precio_Unitario)
                            FROM detalle_ventas dv2
                            JOIN ventas v2 ON dv2.id_venta = v2.id_venta
                            WHERE 1=1";

        if (!empty($params['fecha_inicio'])) {
            $sql .= " AND DATE(v2.fecha_venta) >= :fecha_inicio";
            $paramsSQL[':fecha_inicio'] = $params['fecha_inicio'];
        }
        if (!empty($params['fecha_fin'])) {
            $sql .= " AND DATE(v2.fecha_venta) <= :fecha_fin";
            $paramsSQL[':fecha_fin'] = $params['fecha_fin'];
        }

        $sql .= "       ), 0)) * 100, 2
                    ) AS porcentaje_participacion
                FROM proveedores prov
                INNER JOIN (
                    SELECT DISTINCT c.id_proveedor, dc.id_producto
                    FROM compras c
                    INNER JOIN detalles_compras dc ON c.id_compra = dc.id_compra
                ) productos_proveedor ON prov.id_proveedor = productos_proveedor.id_proveedor
                INNER JOIN productos p ON productos_proveedor.id_producto = p.id_producto
                INNER JOIN detalle_ventas dv ON p.id_producto = dv.id_producto
                INNER JOIN ventas v ON dv.id_venta = v.id_venta
                WHERE 1=1";

        if (!empty($params['fecha_inicio'])) {
            $sql .= " AND DATE(v.fecha_venta) >= :fecha_inicio2";
            $paramsSQL[':fecha_inicio2'] = $params['fecha_inicio'];
        }
        if (!empty($params['fecha_fin'])) {
            $sql .= " AND DATE(v.fecha_venta) <= :fecha_fin2";
            $paramsSQL[':fecha_fin2'] = $params['fecha_fin'];
        }

        $sql .= " GROUP BY prov.id_proveedor, prov.nombre, prov.telefono, prov.email
                  ORDER BY total_vendido DESC";

        return $this->paginable->executeQueryWithPagination($sql, $paramsSQL, $registrosPorPagina, $paginaActual);
    }


    //Obtener detalle completo de un cliente
     
    public function getDetalleCliente($params = [])
    {
        $sql = "SELECT 
                c.idCliente,
                 CONCAT(c.nombre, ' ', c.apellidoPaterno, ' ', c.apellidoMaterno) AS nombre_cliente,
                c.telefono,
                c.email,
                CONCAT(
                    c.calle, ' ',
                    c.numero, ', ',
                    c.colonia, ', ',
                    c.municipio, ', ',
                    c.estado, ', CP ',
                    c.cp
                   ) AS direccion,
                COUNT(DISTINCT v.id_venta) AS frecuencia_compras,
                COALESCE(SUM(v.total), 0) AS total_comprado,
                COALESCE(ROUND(AVG(v.total), 2), 0) AS promedio_compra,
                MAX(v.fecha_venta) AS ultima_compra
            FROM clientes c
            LEFT JOIN ventas v ON c.idCliente = v.id_cliente
            WHERE c.idCliente = :id_cliente
            GROUP BY c.idCliente, c.nombre, c.apellidoPaterno, c.apellidoMaterno, c.telefono, c.email, c.calle, c.numero, c.colonia, c.municipio, c.estado, c.cp";

        return $this->executeQuery($sql, $params, 'fetch');
    }

    //Obtener historial de compras de un cliente
     
    public function getHistorialComprasCliente($params = [])
    {
        $sql = "SELECT 
                v.id_venta,
                v.fecha_venta,
                v.total,
                COUNT(dv.id_detalle_venta) AS cantidad_items,
                GROUP_CONCAT(
                    CONCAT(p.nombre_producto, ' (', dv.cantidad, ')')
                    ORDER BY dv.cantidad DESC 
                    SEPARATOR ', '
                ) AS productos
            FROM ventas v
            INNER JOIN detalle_ventas dv ON v.id_venta = dv.id_venta
            INNER JOIN productos p ON dv.id_producto = p.id_producto
            WHERE v.id_cliente = :id_cliente
            GROUP BY v.id_venta, v.fecha_venta, v.total
            ORDER BY v.fecha_venta DESC
            LIMIT 20";

        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    //Obtener productos favoritos de un cliente
     
    public function getProductosFavoritosCliente($params = [])
    {
        $sql = "SELECT 
                p.id_producto,
                p.nombre_producto,
                SUM(dv.cantidad) AS cantidad_total,
                SUM(dv.cantidad * dv.precio_Unitario) AS total_gastado
            FROM ventas v
            INNER JOIN detalle_ventas dv ON v.id_venta = dv.id_venta
            INNER JOIN productos p ON dv.id_producto = p.id_producto
            WHERE v.id_cliente = :id_cliente
            GROUP BY p.id_producto, p.nombre_producto
            ORDER BY cantidad_total DESC
            LIMIT 10";

        return $this->executeQuery($sql, $params, 'fetchAll');
    }
}
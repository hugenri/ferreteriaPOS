<?php
namespace src\models;

use src\core\BaseModel;

class ProductoModel extends BaseModel
{
    // Propiedades privadas
    private $idProducto;
    private $idSubcategoria;
    private $codigoProducto;
    private $nombreProducto;
    private $imageName;
    private $descripcion;
    private $idPresentacion;
    private $costo;
    private $precioVenta;
    private $stock;
    private $estado;
    private $descuento;

    // Constructor vacío
    public function __construct()
    {

    }

    // ==================== GETTERS ====================

    public function getIdProducto()
    {
        return $this->idProducto;
    }

    public function getIdSubcategoria()
    {
        return $this->idSubcategoria;
    }

    public function getCodigoProducto()
    {
        return $this->codigoProducto;
    }

    public function getNombreProducto()
    {
        return $this->nombreProducto;
    }

    public function getImageName()
    {
        return $this->imageName;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getIdPresentacion()
    {
        return $this->idPresentacion;
    }

    public function getCosto()
    {
        return $this->costo;
    }

    public function getPrecioVenta()
    {
        return $this->precioVenta;
    }

    public function getStock()
    {
        return $this->stock;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getDescuento()
    {
        return $this->descuento;
    }

    // ==================== SETTERS ====================

    public function setIdProducto($idProducto)
    {
        $this->idProducto = $idProducto;
        return $this;
    }

    public function setIdSubcategoria($idSubcategoria)
    {
        $this->idSubcategoria = $idSubcategoria;
        return $this;
    }

    public function setCodigoProducto($codigoProducto)
    {
        $this->codigoProducto = $codigoProducto;
        return $this;
    }

    public function setNombreProducto($nombreProducto)
    {
        $this->nombreProducto = $nombreProducto;
        return $this;
    }

    public function setImageName($imageName)
    {
        $this->imageName = $imageName;
        return $this;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function setIdPresentacion($idPresentacion)
    {
        $this->idPresentacion = $idPresentacion;
        return $this;
    }

    public function setCosto($costo)
    {
        $this->costo = $costo;
        return $this;
    }

    public function setPrecioVenta($precioVenta)
    {
        $this->precioVenta = $precioVenta;
        return $this;
    }

    public function setStock($stock)
    {
        $this->stock = $stock;
        return $this;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
        return $this;
    }

    public function setDescuento($descuento)
    {
        $this->descuento = $descuento;
        return $this;
    }

   //funcion para crear un producto
    public function create()
    {
        $sql = 'INSERT INTO productos (id_subcategoria, codigo_producto, nombre_producto, imageName, descripcion, stock, idPresentacion)
                VALUES (:id_subcategoria, :codigo_producto, :nombre_producto, :imageName, :descripcion, :stock, :unidadMedida)';
        $params = [
            ':id_subcategoria' => $this->getIdSubcategoria(),
            ':codigo_producto' => $this->getCodigoProducto(),
            ':nombre_producto' => $this->getNombreProducto(),
            ':imageName' => $this->getImageName(),
            ':descripcion' => $this->getDescripcion(),
            ':unidadMedida' => $this->getIdPresentacion(),
            ':stock' => 0
        ];

        return $this->executeQuery($sql, $params);
    }

    //funcion para cargar productos
    public function loadProductos($sql, $params = [])
    {
        return $this->executeQuery($sql, $params, 'fetchAll');
    }

   //funcion para actualizar un producto
    public function update()
    {
        $image = $this->getImageName();

        // Campos que siempre se actualizan
        $sql = 'UPDATE productos 
            SET codigo_producto = :codigo_producto,
                nombre_producto   = :nombre_producto,
                descripcion       = :descripcion,
                idPresentacion    = :idPresentacion,
                id_subcategoria   = :id_subcategoria';

        $params = [
            ':id_producto' => $this->getIdProducto(),
            ':codigo_producto' => $this->getCodigoProducto(),
            ':nombre_producto' => $this->getNombreProducto(),
            ':descripcion' => $this->getDescripcion(),
            ':idPresentacion' => $this->getIdPresentacion(),
            ':id_subcategoria' => $this->getIdSubcategoria()
        ];

        // Si hay imagen nueva, la incluimos en la sentencia y en los parámetros
        if (!empty($image)) {
            $sql .= ', imageName = :imageName';
            $params[':imageName'] = $image;
        }

        // Condición WHERE (siempre va al final)
        $sql .= ' WHERE id_producto = :id_producto';

        return $this->executeQuery($sql, $params);
    }

    /**
     * Consultas genéricas (mantiene compatibilidad)
     */
    public function query($sql, $params = [], $fetch = 'fetch')
    {
        return $this->executeQuery($sql, $params, $fetch);
    }

   //funcion para eliminar un producto
    public function delete()
    {
        $sql = 'DELETE FROM productos WHERE id_producto = :id';
        $params = [':id' => $this->getIdProducto()];
        return $this->executeQuery($sql, $params);
    }

   //obtener productos
    public function getProducto($params = [])
    {
        $sql = "SELECT 
                    p.id_producto,
                    p.codigo_producto,
                    p.nombre_producto,
                    p.costo,
                    p.precio_venta,
                    p.imageName,
                    p.descripcion,
                    p.stock,
                    p.estado,
                    p.descuento,
                    pr.nombre_corto AS nombre_presentacion
                FROM productos p
                LEFT JOIN presentaciones pr ON p.idPresentacion = pr.id_presentacion
                WHERE p.id_producto = :id";

        return $this->executeQuery($sql, $params, 'fetch');
    }

    //cambiar estado de un producto (activo/inactivo)
    public function cambiar_estado()
    {
        $sql = "UPDATE productos 
                SET estado = :nuevo_estado 
                WHERE id_producto = :id_producto";

        $params = [
            ':id_producto' => $this->getIdProducto(),
            ':nuevo_estado' => $this->getEstado()
        ];

        $consulta = $this->executeQuery($sql, $params);

        if ($consulta) {
            return [
                'estatus' => true,
                'mensaje' => 'El estado del producto ha sido cambiado!'
            ];
        } else {
            return [
                'estatus' => false,
                'mensaje' => 'El estado del producto no se pudo cambiar!'
            ];
        }
    }

    //Actualizar descuento del producto
     
    public function update_discount()
    {
        $sql = "UPDATE productos 
                SET descuento = :descuento 
                WHERE id_producto = :id_producto";

        $params = [
            ':id_producto' => $this->getIdProducto(),
            ':descuento' => $this->getDescuento()
        ];

        $consulta = $this->executeQuery($sql, $params);

        if ($consulta) {
            return [
                'estatus' => true,
                'mensaje' => 'Descuento actualizado correctamente!'
            ];
        } else {
            return [
                'estatus' => false,
                'mensaje' => 'Error al actualizar el descuento!'
            ];
        }
    }


    // Obtener productos más vendidos del mes actual
    public function mostrar_productos_mas_vendidos()
    {

        // Consultar los productos más vendidos
        $query_mas = "SELECT p.nombre_producto, SUM(dv.cantidad) AS total_vendido
                      FROM detalle_ventas dv
                      JOIN productos p ON dv.id_producto = p.id_producto
                      JOIN ventas v ON dv.id_venta = v.id_venta
                      WHERE MONTH(v.fecha_venta) = MONTH(CURRENT_DATE) 
                      AND YEAR(v.fecha_venta) = YEAR(CURRENT_DATE)
                      GROUP BY p.id_producto
                      ORDER BY total_vendido DESC
                      LIMIT 10";

        $resultado_mas_vendidos = $this->executeQuery($query_mas, [], 'fetchAll');



        // Preparar los datos de los productos más vendidos
        $mas_vendidos = [];
        if ($resultado_mas_vendidos) {

            foreach ($resultado_mas_vendidos as $producto) {
                $mas_vendidos[] = [
                    'nombre_producto' => $producto['nombre_producto'],
                    'total_vendido' => $producto['total_vendido']
                ];
            }
        }

        return $mas_vendidos;

    }

    public function mostrar_productos_menos_vendidos()
    {

        // Consultar los productos menos vendidos (0, 1, o 2 ventas)
        $query_menos = "SELECT p.nombre_producto, 
                           COALESCE(SUM(dv.cantidad), 0) AS total_vendido
                    FROM productos p
                    LEFT JOIN detalle_ventas dv ON dv.id_producto = p.id_producto
                    LEFT JOIN ventas v ON dv.id_venta = v.id_venta AND MONTH(v.fecha_venta) = MONTH(CURRENT_DATE) 
                                          AND YEAR(v.fecha_venta) = YEAR(CURRENT_DATE)
                    GROUP BY p.id_producto
                    HAVING total_vendido <= 2
                    ORDER BY total_vendido ASC";

        $resultado_menos_vendidos = $this->executeQuery($query_menos, [], 'fetchAll');

        // Preparar los datos de los productos menos vendidos
        $menos_vendidos = [];
        if ($resultado_menos_vendidos) {
            foreach ($resultado_menos_vendidos as $producto) {
                $menos_vendidos[] = [
                    'nombre_producto' => $producto['nombre_producto'],
                    'total_vendido' => $producto['total_vendido']
                ];
            }
        }

        return $menos_vendidos;
    }


    public function get_productos_stock_critico($limite = 100)
    {
        try {
            $sql = "SELECT 
                    p.id_producto,
                    p.nombre_producto,
                    p.stock,
                    p.codigo_producto,
                    COALESCE(pr.nombre_corto, 'UND') as presentacion,
                    CASE 
                        WHEN p.stock = 0 THEN 'agotado'
                        WHEN p.stock <= 5 THEN 'critico'
                        WHEN p.stock <= 10 THEN 'bajo'
                        ELSE 'normal'
                    END as nivel_stock,
                    CASE 
                        WHEN p.stock = 0 THEN 0
                        WHEN p.stock <= 5 THEN 15
                        WHEN p.stock <= 10 THEN 25
                        ELSE 50
                    END as porcentaje_barra
                FROM productos p
                LEFT JOIN presentaciones pr ON p.idPresentacion = pr.id_presentacion
                WHERE p.estado = 'activo' 
                AND (p.stock <= 5 OR p.stock = 0)
                ORDER BY p.stock ASC, p.nombre_producto ASC
                LIMIT :limite";

            $params = [
                ':limite' => $limite
            ];

            $productos = $this->executeQuery($sql, $params, 'fetchAll');

            return $productos;
        } catch (\Exception $e) {
            error_log("Error en getStockCritico: " . $e->getMessage());
            return false;
        }
    }

    public function existeNombreProducto($nombre, $idProductoExcluir = null)
    {

        $sql = 'SELECT COUNT(*) AS total
            FROM productos 
            WHERE TRIM(UPPER(nombre_producto)) = :nombre_normalizado';

        $params = [':nombre_normalizado' => trim(mb_strtoupper($nombre, 'UTF-8'))];

        if ($idProductoExcluir !== null) {
            $sql .= ' AND id_producto != :id_excluir';
            $params[':id_excluir'] = $idProductoExcluir;
        }

        $resultado = $this->executeQuery($sql, $params, 'fetch');

        return $resultado['total'] > 0;
    }

    //Buscar producto por código
     
    public function findByCodigo($codigo)
    {
        $sql = 'SELECT * FROM productos WHERE codigo_producto = :codigo';
        $params = [':codigo' => $codigo];
        return $this->executeQuery($sql, $params, 'fetch');
    }

    //Verificar si existe producto por código
    
    public function existsByCodigo($codigo, $idProductoExcluir = null)
    {
        $sql = 'SELECT COUNT(*) as total 
            FROM productos 
            WHERE codigo_producto = :codigo';

        $params = [':codigo' => $codigo];

        // Si estamos editando, excluir el producto actual
        if ($idProductoExcluir !== null) {
            $sql .= ' AND id_producto != :id_excluir';
            $params[':id_excluir'] = $idProductoExcluir;
        }

        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] > 0;
    }


    //Obtener productos por subcategoría
     
    public function getBySubcategoria($idSubcategoria)
    {
        $sql = 'SELECT * FROM productos WHERE id_subcategoria = :id_subcategoria ORDER BY nombre_producto ASC';
        $params = [':id_subcategoria' => $idSubcategoria];
        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    //Obtener productos con stock bajo
     
    public function getProductosStockBajo($limite = 10)
    {
        $sql = 'SELECT * FROM productos WHERE stock <= :limite AND estado = "activo" ORDER BY stock ASC';
        $params = [':limite' => $limite];
        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    //Buscar productos por nombre
     
    public function searchByNombre($termino)
    {
        $sql = 'SELECT * FROM productos 
                WHERE nombre_producto LIKE :termino 
                   OR codigo_producto LIKE :termino
                ORDER BY nombre_producto ASC';
        $params = [':termino' => "%{$termino}%"];
        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    // Obtener productos por estado
    public function getByEstado($estado)
    {
        $sql = 'SELECT * FROM productos WHERE estado = :estado ORDER BY nombre_producto ASC';
        $params = [':estado' => $estado];
        return $this->executeQuery($sql, $params, 'fetchAll');
    }

    //Contar productos totales
    
    public function count()
    {
        $sql = 'SELECT COUNT(*) as total FROM productos';
        $result = $this->executeQuery($sql, [], 'fetch');
        return $result['total'] ?? 0;
    }

    //Contar productos por estado
     
    public function countByEstado($estado)
    {
        $sql = 'SELECT COUNT(*) as total FROM productos WHERE estado = :estado';
        $params = [':estado' => $estado];
        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] ?? 0;
    }

    //Calcular precio con descuento
     
    public function getPrecioConDescuento()
    {
        if ($this->descuento > 0) {
            return $this->precioVenta * (1 - $this->descuento / 100);
        }
        return $this->precioVenta;
    }


    public function getDetalleProducto()
    {
        $sql = "SELECT 
                p.*, 
                s.nombre AS subcategoria_nombre,
                c.nombre AS categoria_nombre,
                pr.nombre AS presentacion_nombre,
                p.precio_venta - (p.precio_venta * p.descuento / 100) AS precio_con_descuento,
                -- Proveedor y datos de la compra más reciente
                prov.nombre_empresa AS proveedor_empresa,
                CONCAT(prov.nombre, ' ', prov.apellidoPaterno, ' ', prov.apellidoMaterno) AS proveedor_nombre,
                ultima_compra.fecha_compra AS ultima_fecha_compra,
                ultima_compra.precio_compra AS ultimo_precio_compra
            FROM productos p
            LEFT JOIN subcategorias s ON p.id_subcategoria = s.id_subcategoria
            LEFT JOIN categorias c ON s.id_categoria = c.id_categoria
            LEFT JOIN presentaciones pr ON p.idPresentacion = pr.id_presentacion
            LEFT JOIN (
                SELECT 
                    dc.id_producto, 
                    co.id_proveedor,
                    co.fecha_compra,
                    dc.precio_compra
                FROM detalles_compras dc
                INNER JOIN compras co ON dc.id_compra = co.id_compra
                WHERE dc.id_producto = :id_producto_sub
                ORDER BY co.fecha_compra DESC
                LIMIT 1
            ) ultima_compra ON ultima_compra.id_producto = p.id_producto
            LEFT JOIN proveedores prov ON ultima_compra.id_proveedor = prov.id_proveedor
            WHERE p.id_producto = :id_producto;";

        $params = [
        ':id_producto'     => $this->getIdProducto(),
        ':id_producto_sub' => $this->getIdProducto()
        ];

        return $this->executeQuery($sql, $params, 'fetch');
    }

   public function tienecompras($id)
   {
       $sql = "SELECT 
                (SELECT COUNT(*) FROM detalle_ventas WHERE id_producto = :id_1) AS en_ventas,
                (SELECT COUNT(*) FROM detalles_compras WHERE id_producto = :id_2) AS en_compras";

        $result = $this->executeQuery($sql, [
        ':id_1' => $id,
        ':id_2' => $id
        ], 'fetch');

        //Validar null
         if (!$result) {
          return false; 
        }

       return ((int)$result['en_ventas'] > 0 || (int)$result['en_compras'] > 0);
   }


}
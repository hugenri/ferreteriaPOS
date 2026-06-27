<?php

namespace src\services;

class GestionCompras
{
    private const SESSION_KEY = 'compra';
    
    /**
     * Inicializar sesión de compra si no existe
     */
    private static function inicializarSesion()
    {
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [
                'productos' => [],
                'proveedor_id' => null,
                'proveedor_nombre' => null,
                'numero_factura' => null,
                'fecha' => date('d/m/Y')
            ];
        }
    }

    /**
     * Agregar o actualizar producto en la compra
     */
    public static function agregarProducto($productoData)
    {
        self::inicializarSesion();
        
        $idProducto = $productoData['id_producto'];
        $cantidad = floatval($productoData['cantidad']);
        $precioCompra = floatval($productoData['precio_compra']);
        $precioVenta = floatval($productoData['precio_venta']);
        
        // Validaciones
        if ($cantidad <= 0) {
            return ['estatus' => false, 'mensaje' => 'La cantidad debe ser mayor a cero.'];
        }
        
        if ($precioCompra <= 0) {
            return ['estatus' => false, 'mensaje' => 'El precio de compra debe ser mayor a cero.'];
        }
        
        if ($precioVenta <= 0) {
            return ['estatus' => false, 'mensaje' => 'El precio de venta debe ser mayor a cero.'];
        }
        
        // Verificar si el producto ya existe
        $productoExiste = false;
        foreach ($_SESSION[self::SESSION_KEY]['productos'] as $key => $producto) {
            if ($producto['id_producto'] == $idProducto) {
                // Actualizar cantidad
                $_SESSION[self::SESSION_KEY]['productos'][$key]['cantidad'] = $cantidad;
                $_SESSION[self::SESSION_KEY]['productos'][$key]['precio_compra'] = $precioCompra;
                $_SESSION[self::SESSION_KEY]['productos'][$key]['precio_venta'] = $precioVenta;
                $_SESSION[self::SESSION_KEY]['productos'][$key]['subtotal'] = $cantidad * $precioCompra;
                $productoExiste = true;
                break;
            }
        }
        
        // Si no existe, agregarlo
        if (!$productoExiste) {
            $_SESSION[self::SESSION_KEY]['productos'][] = [
                'id_producto' => $idProducto,
                'nombre_producto' => $productoData['nombre_producto'],
                'unidad_medida' => $productoData['unidad_medida'] ?? 'N/A',
                'cantidad' => $cantidad,
                'precio_compra' => $precioCompra,
                'precio_venta' => $precioVenta,
                'subtotal' => $cantidad * $precioCompra
            ];
        }
        
        return [
            'estatus' => true,
            'mensaje' => $productoExiste ? 'Producto actualizado.' : 'Producto agregado.',
            'data' => self::obtenerResumen()
        ];
    }

    /**
     * Actualizar cantidad de un producto
     */
    public static function actualizarCantidad($idProducto, $cantidad)
    {
        self::inicializarSesion();
        
        $cantidad = floatval($cantidad);
        
        if ($cantidad <= 0) {
            return ['estatus' => false, 'mensaje' => 'La cantidad debe ser mayor a cero.'];
        }
        
        foreach ($_SESSION[self::SESSION_KEY]['productos'] as $key => $producto) {
            if ($producto['id_producto'] == $idProducto) {
                $_SESSION[self::SESSION_KEY]['productos'][$key]['cantidad'] = $cantidad;
                $_SESSION[self::SESSION_KEY]['productos'][$key]['subtotal'] = 
                    $cantidad * $producto['precio_compra'];
                
                return [
                    'estatus' => true,
                    'mensaje' => 'Cantidad actualizada.',
                    'data' => self::obtenerResumen()
                ];
            }
        }
        
        return ['estatus' => false, 'mensaje' => 'Producto no encontrado en la compra.'];
    }

    /**
     * Actualizar precio de compra de un producto
     */
    public static function actualizarPrecioCompra($idProducto, $precioCompra)
    {
        self::inicializarSesion();
        
        $precioCompra = floatval($precioCompra);
        
        if ($precioCompra <= 0) {
            return ['estatus' => false, 'mensaje' => 'El precio debe ser mayor a cero.'];
        }
        
        foreach ($_SESSION[self::SESSION_KEY]['productos'] as $key => $producto) {
            if ($producto['id_producto'] == $idProducto) {
                $_SESSION[self::SESSION_KEY]['productos'][$key]['precio_compra'] = $precioCompra;
                $_SESSION[self::SESSION_KEY]['productos'][$key]['subtotal'] = 
                    $producto['cantidad'] * $precioCompra;
                
                return [
                    'estatus' => true,
                    'mensaje' => 'Precio actualizado.',
                    'data' => self::obtenerResumen()
                ];
            }
        }
        
        return ['estatus' => false, 'mensaje' => 'Producto no encontrado en la compra.'];
    }

    /**
     * Actualizar precio de venta de un producto
     */
    public static function actualizarPrecioVenta($idProducto, $precioVenta)
    {
        self::inicializarSesion();
        
        $precioVenta = floatval($precioVenta);
        
        if ($precioVenta <= 0) {
            return ['estatus' => false, 'mensaje' => 'El precio debe ser mayor a cero.'];
        }
        
        foreach ($_SESSION[self::SESSION_KEY]['productos'] as $key => $producto) {
            if ($producto['id_producto'] == $idProducto) {
                $_SESSION[self::SESSION_KEY]['productos'][$key]['precio_venta'] = $precioVenta;
                
                return [
                    'estatus' => true,
                    'mensaje' => 'Precio de venta actualizado.',
                    'data' => self::obtenerResumen()
                ];
            }
        }
        
        return ['estatus' => false, 'mensaje' => 'Producto no encontrado en la compra.'];
    }

    /**
     * Eliminar producto de la compra
     */
    public static function eliminarProducto($idProducto)
    {
        self::inicializarSesion();
        
        $encontrado = false;
        foreach ($_SESSION[self::SESSION_KEY]['productos'] as $key => $producto) {
            if ($producto['id_producto'] == $idProducto) {
                unset($_SESSION[self::SESSION_KEY]['productos'][$key]);
                $_SESSION[self::SESSION_KEY]['productos'] = array_values($_SESSION[self::SESSION_KEY]['productos']);
                $encontrado = true;
                break;
            }
        }
        
        if ($encontrado) {
            return [
                'estatus' => true,
                'mensaje' => 'Producto eliminado.',
                'data' => self::obtenerResumen()
            ];
        }
        
        return ['estatus' => false, 'mensaje' => 'Producto no encontrado.'];
    }

    /**
     * Establecer información del proveedor
     */
    public static function establecerProveedor($proveedorId, $proveedorNombre)
    {
        self::inicializarSesion();
        
        $_SESSION[self::SESSION_KEY]['proveedor_id'] = $proveedorId;
        $_SESSION[self::SESSION_KEY]['proveedor_nombre'] = $proveedorNombre;
        
        return [
            'estatus' => true,
            'mensaje' => 'Proveedor establecido.',
            'data' => self::obtenerResumen()
        ];
    }

    /**
     * Establecer número de factura
     */
    public static function establecerNumeroFactura($numeroFactura)
    {
        self::inicializarSesion();
        
        $_SESSION[self::SESSION_KEY]['numero_factura'] = $numeroFactura;
        
        return [
            'estatus' => true,
            'mensaje' => 'Número de factura establecido.',
            'data' => self::obtenerResumen()
        ];
    }

    /**
     * Establecer fecha de compra
     */
    public static function establecerFecha($fecha)
    {
        self::inicializarSesion();
        
        $_SESSION[self::SESSION_KEY]['fecha'] = $fecha;
        
        return [
            'estatus' => true,
            'mensaje' => 'Fecha establecida.',
            'data' => self::obtenerResumen()
        ];
    }

    /**
     * Calcular subtotal de todos los productos
     */
    public static function calcularSubtotal()
    {
        self::inicializarSesion();
        
        $subtotal = 0;
        foreach ($_SESSION[self::SESSION_KEY]['productos'] as $producto) {
            $subtotal += $producto['subtotal'];
        }
        
        return $subtotal;
    }

    /**
     * Calcular total (en este caso es igual al subtotal, pero puedes agregar impuestos, descuentos, etc.)
     */
    public static function calcularTotal()
    {
        return self::calcularSubtotal();
    }

    /**
     * Obtener resumen completo de la compra
     */
    public static function obtenerResumen()
    {
        self::inicializarSesion();
        
        $subtotal = self::calcularSubtotal();
        $total = self::calcularTotal();
        
        return [
            'productos' => $_SESSION[self::SESSION_KEY]['productos'],
            'proveedor_id' => $_SESSION[self::SESSION_KEY]['proveedor_id'],
            'proveedor_nombre' => $_SESSION[self::SESSION_KEY]['proveedor_nombre'],
            'numero_factura' => $_SESSION[self::SESSION_KEY]['numero_factura'],
            'fecha' => $_SESSION[self::SESSION_KEY]['fecha'],
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'total' => number_format($total, 2, '.', ''),
            'subtotal_formatted' => number_format($subtotal, 2, '.', ','),
            'total_formatted' => number_format($total, 2, '.', ','),
            'cantidad_productos' => count($_SESSION[self::SESSION_KEY]['productos'])
        ];
    }

    /**
     * Obtener lista de productos
     */
    public static function obtenerProductos()
    {
        self::inicializarSesion();
        return $_SESSION[self::SESSION_KEY]['productos'];
    }

    /**
     * Verificar si hay una compra activa
     */
    public static function verificarCompraActiva()
    {
        self::inicializarSesion();
        return count($_SESSION[self::SESSION_KEY]['productos']) > 0;
    }

    /**
     * Validar que la compra esté completa para registrar
     */
    public static function validarCompraCompleta()
    {
        self::inicializarSesion();
        
        $errores = [];
        
        if (!isset($_SESSION[self::SESSION_KEY]['proveedor_id']) || 
            empty($_SESSION[self::SESSION_KEY]['proveedor_id'])) {
            $errores[] = 'Debe seleccionar un proveedor.';
        }
        
        if (!isset($_SESSION[self::SESSION_KEY]['numero_factura']) || 
            empty($_SESSION[self::SESSION_KEY]['numero_factura'])) {
            $errores[] = 'Debe ingresar el número de factura.';
        }
        
        if (!isset($_SESSION[self::SESSION_KEY]['fecha']) || 
            empty($_SESSION[self::SESSION_KEY]['fecha'])) {
            $errores[] = 'Debe establecer la fecha de compra.';
        }
        
        if (empty($_SESSION[self::SESSION_KEY]['productos'])) {
            $errores[] = 'Debe agregar al menos un producto.';
        }
        
        // Validar cada producto
        foreach ($_SESSION[self::SESSION_KEY]['productos'] as $producto) {
            if ($producto['cantidad'] <= 0) {
                $errores[] = "El producto '{$producto['nombre_producto']}' tiene cantidad inválida.";
            }
            if ($producto['precio_compra'] <= 0) {
                $errores[] = "El producto '{$producto['nombre_producto']}' tiene precio de compra inválido.";
            }
            if ($producto['precio_venta'] <= 0) {
                $errores[] = "El producto '{$producto['nombre_producto']}' tiene precio de venta inválido.";
            }
        }
        
        if (!empty($errores)) {
            return [
                'estatus' => false,
                'mensaje' => 'La compra tiene errores.',
                'errores' => $errores
            ];
        }
        
        return [
            'estatus' => true,
            'mensaje' => 'La compra está completa.'
        ];
    }

    /**
     * Preparar datos para registrar/actualizar compra
     */
    public static function prepararDatosParaRegistro()
    {
        self::inicializarSesion();
        
        $validacion = self::validarCompraCompleta();
        if (!$validacion['estatus']) {
            return $validacion;
        }
        
        return [
            'estatus' => true,
            'data' => [
                'proveedorId' => $_SESSION[self::SESSION_KEY]['proveedor_id'],
                'numeroFactura' => $_SESSION[self::SESSION_KEY]['numero_factura'],
                'fecha' => $_SESSION[self::SESSION_KEY]['fecha'],
                'subtotal' => self::calcularSubtotal(),
                'total' => self::calcularTotal(),
                'productos' => array_map(function($producto) {
                    return [
                        'productId' => $producto['id_producto'],
                        'product' => $producto['nombre_producto'],
                        'cantidad' => $producto['cantidad'],
                        'buyPrice' => $producto['precio_compra'],
                        'sellPrice' => $producto['precio_venta'],
                        'subtotal' => $producto['subtotal']
                    ];
                }, $_SESSION[self::SESSION_KEY]['productos'])
            ]
        ];
    }

    /**
     * Limpiar toda la compra
     */
    public static function limpiarCompra()
    {
        unset($_SESSION[self::SESSION_KEY]);
        
        return [
            'estatus' => true,
            'mensaje' => 'Compra limpiada correctamente.'
        ];
    }

    /**
     * Cargar compra existente (para edición)
     */
    public static function cargarCompra($datosCompra)
    {
        $_SESSION[self::SESSION_KEY] = [
            'productos' => [],
            'proveedor_id' => $datosCompra['proveedor_id'] ?? null,
            'proveedor_nombre' => $datosCompra['proveedor_nombre'] ?? null,
            'numero_factura' => $datosCompra['numero_factura'] ?? null,
            'fecha' => $datosCompra['fecha'] ?? date('d/m/Y')
        ];
        
        // Cargar productos si existen
        if (isset($datosCompra['productos']) && is_array($datosCompra['productos'])) {
            foreach ($datosCompra['productos'] as $producto) {
                $_SESSION[self::SESSION_KEY]['productos'][] = [
                    'id_producto' => $producto['id_producto'],
                    'nombre_producto' => $producto['nombre_producto'],
                    'unidad_medida' => $producto['unidad_medida'] ?? 'N/A',
                    'cantidad' => floatval($producto['cantidad']),
                    'precio_compra' => floatval($producto['precio_compra']),
                    'precio_venta' => floatval($producto['precio_venta']),
                    'subtotal' => floatval($producto['cantidad']) * floatval($producto['precio_compra'])
                ];
            }
        }
        
        return [
            'estatus' => true,
            'mensaje' => 'Compra cargada para edición.',
            'data' => self::obtenerResumen()
        ];
    }
}
<?php
namespace src\services;

use src\utils\cantidadLetras\CantidadLetras;

class GestionVentas
{

    // Método para agregar un producto a la venta
    public static function agregarProducto($producto, $cantidad)
    {
        if (!isset($_SESSION['venta'])) {
            $_SESSION['venta'] = array();
        }
        // Verificar si el stock es suficiente antes de agregar
        if ($producto['stock'] <= 0) {
            return ['estatus' => false, 'mensaje' => 'Producto sin stock disponible.'];
        }
        // Verificar si el producto ya está en la venta

        // Verificar si el producto ya está en la venta
        foreach ($_SESSION['venta'] as $indice => $item) {
            if ($item['id'] == $producto['id_producto']) {
                $nuevaCantidad = $_SESSION['venta'][$indice]['cantidad'] + $cantidad;

                // Verificar si la nueva cantidad excede el stock
                if ($nuevaCantidad > $producto['stock']) {
                    return ['estatus' => false, 'mensaje' => 'Cantidad excede el stock disponible.'];
                }

                // Actualizar la cantidad y el subtotal si el stock es suficiente
                $_SESSION['venta'][$indice]['cantidad'] = $nuevaCantidad;
                $precio_producto_descuento = $_SESSION['venta'][$indice]['precio_descuento'] ?: $_SESSION['venta'][$indice]['precio'];
                $_SESSION['venta'][$indice]['subtotal'] = $precio_producto_descuento * $nuevaCantidad;
                return ['estatus' => true, 'mensaje' => "Producto actualizado en la compra."];
            }
        }

        // Si el producto no está en el carrito y el stock es suficiente
        if ($cantidad > $producto['stock']) {
            return ['estatus' => true, 'mensaje' => "Cantidad solicitada excede el stock disponible."];
        }
        $precio_producto_descuento = self::precio_producto_descuento($producto['precio_venta'], $producto['descuento']);
        $descuento = isset($producto['descuento']) ? $producto['descuento'] : 0;
        $subtotal = $precio_producto_descuento ? self::calcularSubtotalProducto($precio_producto_descuento, $cantidad) : self::calcularSubtotalProducto($producto['precio_venta'], $cantidad);
        // Si el producto no está en la venta, agregarlo
        $_SESSION['venta'][] = array(
            'id' => $producto['id_producto'],
            'nombre' => $producto['nombre_producto'],
            'precio' => $producto['precio_venta'],
            'cantidad' => $cantidad,
            'descuento' => $descuento,
            'precio_descuento' => $precio_producto_descuento,
            'nombreImagen' => $producto['imageName'],
            'subtotal' => $subtotal,
            'stock' => $producto['stock'],
            'nombre_presentacion' => $producto['nombre_presentacion']
        );

        return ['estatus' => true, 'mensaje' => "Producto agregado a la venta."];
    }

    public static function calcularSubtotalProducto($precio_producto, $cantidad)
    {
        return $precio_producto * $cantidad;
    }




    private static function precio_producto_descuento($precio_venta, $descuento)
    {
        $discount = (int) $descuento;
        if ($discount > 0) {
            // Si el descuento es mayor que 0, calcular el precio con descuento
            $precioConDescuento = $precio_venta - ($precio_venta * ($descuento / 100));
            return $precioConDescuento;
        } else {
            // Si el descuento es 0, devolver 0
            return 0;
        }
    }

    public static function eliminarProducto($id_producto)
    {
        $id_producto = (int) $id_producto; // Convertir a entero
        if (isset($_SESSION['venta'])) {
            foreach ($_SESSION['venta'] as $indice => $producto) {
                if ($producto['id'] == $id_producto) {
                    unset($_SESSION['venta'][$indice]);
                    // Reindexar el array para evitar huecos en los índices
                    $_SESSION['venta'] = array_values($_SESSION['venta']);
                    return true;
                }
            }
        }
        return false;
    }


    // Método para vaciar todos los productos de la venta
    public static function eliminarVenta()
    {
        if (self::verificarVentaActiva()) {
            $_SESSION['venta'] = array();
            return true;
        }

        return false;
    }

    // Método para obtener el subtotal de la venta
    public static function calcularSubtotal()
    {
        $subtotal = 0;
        if (isset($_SESSION['venta'])) {
            foreach ($_SESSION['venta'] as $producto) {
                // Aseguramos que los valores sean numéricos
                $precio = isset($producto['precio']) ? (float) $producto['precio'] : 0;
                $precio_descuento = isset($producto['precio_descuento']) ? (float) $producto['precio_descuento'] : 0;
                $cantidad = isset($producto['cantidad']) ? (int) $producto['cantidad'] : 0;
                $descuento = isset($producto['descuento']) ? (float) $producto['descuento'] : 0;

                // Verificamos el descuento y calculamos el subtotal
                if ($descuento > 0) {
                    $subtotal += $precio_descuento * $cantidad;
                } else {
                    $subtotal += $precio * $cantidad;
                }
            }
        }
        return $subtotal;
    }

   

    // Método para obtener el total del descuento aplicado en la venta

    public static function calcularTotalDescuento()
    {
        $totalDescuento = 0;
        if (isset($_SESSION['venta'])) {
            foreach ($_SESSION['venta'] as $producto) {
                // Si el descuento es 0, salta a la siguiente iteración del bucle
                if ($producto['descuento'] == 0) {
                    continue;
                }
                $descuentoPorProducto = $producto['precio'] * ($producto['descuento'] / 100) * $producto['cantidad'];
                $totalDescuento += $descuentoPorProducto;
            }
        }
        return $totalDescuento;
    }

    // Método para calcular el IVA
    public static function calcularIVA()
    {
        $subtotal = self::calcularSubtotal();
        $porcentajeIVA = $_ENV['IVA'];
        return $subtotal * ($porcentajeIVA / 100);
    }

    // Método para obtener el total de la venta
    public static function calcularTotal()
    {
        $subtotal = self::calcularSubtotal();
        // $descuento = self::calcularTotalDescuento();
        $iva = self::calcularIVA();
        // return $subtotal - $descuento + $iva;
        $total = $subtotal + $iva;

        return self::redondearMonto($total);
    }

    // Método para obtener un resumen de la venta
    public static function obtenerResumenVenta()
    {
        $subtotal = self::calcularSubtotal();
        $descuento = self::calcularTotalDescuento();
        $iva = self::calcularIVA();
        $total = self::calcularTotal();

        return array(
            'subtotal' => number_format($subtotal, 2, '.', ','),
            'descuento' => number_format($descuento, 2, '.', ','),
            'iva' => number_format($iva, 2, '.', ','),
            'total' => number_format($total, 2, '.', ','),
            'totalLetras' => CantidadLetras::convertirA_Letras($total)
        );
    }

    // Método para verificar si la venta tiene datos
    public static function verificarVentaActiva()
    {
        if (isset($_SESSION['venta']) && count($_SESSION['venta']) > 0) {
            return true;
        } else {

            return false;
        }
    }

    public static function actualizarCantidadProducto($id_producto, $cantidad)
    {
        if (isset($_SESSION['venta'])) {
            foreach ($_SESSION['venta'] as $indice => $producto) {
                if ($producto['id'] == $id_producto) {
                    // Actualizar la cantidad del producto
                    $_SESSION['venta'][$indice]['cantidad'] = $cantidad;
                    return;
                }
            }
        }
    }

    public static function obtenerProductosVenta()
    {
        if (isset($_SESSION['venta'])) {
            // Formatear los datos de la venta
            $datosProducto = array_map(function ($producto) {
                $producto['precio'] = number_format($producto['precio'], 2, '.', ',');
                $producto['precio_descuento'] = number_format($producto['precio_descuento'], 2, '.', ',');
                $producto['subtotal'] = number_format($producto['subtotal'], 2, '.', ',');
                return $producto;
            }, $_SESSION['venta']);

            return $datosProducto;
        }
        return array();
    }



    // Método para obtener la cantidad de productos distintos en la venta
    public static function obtenerCantidadProductos()
    {
        if (isset($_SESSION['venta'])) {
            return count($_SESSION['venta']);
        }
        return 0;
    }

    // Método para obtener el número total de productos en la venta
    public static function obtenerNumeroTotalProductos()
    {
        $total = 0;
        if (isset($_SESSION['venta'])) {
            foreach ($_SESSION['venta'] as $producto) {
                $total += $producto['cantidad'];
            }
        }
        return $total;
    }

    // Método para aumentar la cantidad de un producto en la venta
    public static function aumentarCantidadProducto($id_producto, $cantidad)
    {
        if (isset($_SESSION['venta'])) {
            foreach ($_SESSION['venta'] as $indice => $producto) {
                if ($producto['id'] == $id_producto) {
                    $nuevaCantidad = $cantidad;

                    // Verificar si la nueva cantidad excede el stock
                    if ($nuevaCantidad > $producto['stock']) {
                        return ['estatus' => false, 'mensaje' => "Cantidad excede el stock disponible...."];
                    }

                    // Actualizar la cantidad y el subtotal
                    $_SESSION['venta'][$indice]['cantidad'] = $nuevaCantidad;
                    $precio_producto_descuento = $_SESSION['venta'][$indice]['precio_descuento'] ?: $_SESSION['venta'][$indice]['precio'];
                    $_SESSION['venta'][$indice]['subtotal'] = $precio_producto_descuento * $nuevaCantidad;

                    return ['estatus' => true, 'mensaje' => "Cantidad actualizada."];
                }
            }
        }
        return ['estatus' => false, 'mensaje' => "Producto no encontrado."];
    }


    // Método para disminuir la cantidad de un producto en la venta
    public static function disminuirCantidadProducto($id_producto, $cantidad)
    {
        if (isset($_SESSION['venta'])) {
            foreach ($_SESSION['venta'] as $indice => $producto) {
                if ($producto['id'] == $id_producto) {
                    $nuevaCantidad = $_SESSION['venta'][$indice]['cantidad'] - $cantidad;

                    // Verificar que la cantidad no sea menor a 1
                    if ($nuevaCantidad < 1) {
                        return ['estatus' => false, 'mensaje' => "Cantidad mínima alcanzada."];
                    }

                    // Actualizar la cantidad y el subtotal
                    $_SESSION['venta'][$indice]['cantidad'] = $nuevaCantidad;
                    $precio_producto_descuento = $_SESSION['venta'][$indice]['precio_descuento'] ?: $_SESSION['venta'][$indice]['precio'];
                    $_SESSION['venta'][$indice]['subtotal'] = $precio_producto_descuento * $nuevaCantidad;

                    return ['estatus' => true, 'mensaje' => "Cantidad actualizada."];
                }
            }
        }
        return ['estatus' => false, 'mensaje' => "Producto no encontrado."];
    }

    // Método para generar un código de venta
    public static function generarCodigoVenta()
    {
        // Obtener la fecha actual en formato YYYYMMDD
        $fecha = date('dmY', strtotime('America/Mexico_City'));
        // Generar un número aleatorio de 5 dígitos
        $numeroAleatorio = rand(10000, 99999);

        // Concatenar la fecha con el número aleatorio
        $codigoVenta = $fecha . $numeroAleatorio;

        return $codigoVenta;
    }


    // Método para redondear el monto

    private static function redondearMonto($monto)
    {
        // Convertir a centavos (entero)
        $centavosTotales = (int) round($monto * 100);

        $total = intdiv($centavosTotales, 100);
        $centavos = $centavosTotales % 100;

        //total centavos >= 50 centavos sube
        if ($centavos >= 50) {
            return $total + 1;
        }

        return $total;
    }

}

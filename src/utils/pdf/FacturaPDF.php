<?php
namespace src\utils\pdf;
use TCPDF;  // Usamos la clase TCPDF del espacio global
require_once __DIR__ . '/../../vendor/autoload.php';  // Asegúrate de la ruta correcta

class FacturaPDF extends TCPDF
{
    // Cabecera del PDF
    public function Header()
    {
        // Aumentamos el margen superior para dar más espacio
        $this->SetMargins(15, 40, 15);

        // Logo - Ajustamos posición Y de 10 a 15
      //  $this->Image('logo.png', 15, 15, 30);

        // Título - Ajustamos posición Y moviéndolo más abajo
        $this->SetFont('helvetica', 'B', 20);
        $this->SetY(25); // Movemos el título más abajo
        $this->Cell(0, 15, 'Datos de Factura', 0, false, 'C', 0, '', 0, false, 'M', 'M');

        // Línea separadora
        $this->Line(9, 30, 199, 30);
    }

    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C');
    }

    public function ver_datos_factura($datos_venta)
    {
        // Crear nuevo documento PDF
        $pdf = new FacturaPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        // Configurar documento
        $pdf->SetCreator('datos');
        $pdf->SetAuthor('datos author');
        $pdf->SetTitle('Datos de Factura - ' . $datos_venta['codigo_venta']);

        // Agregar página
        $pdf->AddPage();
        $pdf->SetY(34); // Subir más las celdas si lo necesitas
        // Establecer fuente
        $pdf->SetFont('helvetica', '', 11);
        // Número de pedido y fecha en la misma línea
        $pdf->Cell(95, 7, 'Venta: ' . $datos_venta['codigo_venta'], 0, 0); // Ancho 95mm, sin salto de línea
        $pdf->Cell(95, 7, 'Fecha de venta: ' . $datos_venta['fecha_venta'], 0, 1, 'R'); // Ancho 95mm, alineado a la derecha
        // Línea debajo de las celdas
          $pdf->Line(9, $pdf->GetY(), 199, $pdf->GetY()); // Línea debajo de las celdas
        // $pdf->Cell(0, 7, 'Pedido: ' . $datos_venta['codigo_venta'], 0, 1);
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 10, 'Información del Cliente:', 0, 1);

        // Resto del código igual...
        $pdf->SetFont('helvetica', '', 11);
        $pdf->Cell(0, 7, 'Nombre: ' . $datos_venta['nombre_cliente'], 0, 1);
        $pdf->Cell(0, 7, 'RFC: ' . $datos_venta['rfc'], 0, 1);
        $pdf->Cell(0, 7, 'Email: ' . $datos_venta['email'], 0, 1);
        $pdf->Cell(0, 7, 'Teléfono: ' . $datos_venta['telefono'], 0, 1);

        // Dirección de entrega
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 10, 'Dirección:', 0, 1);
        $pdf->SetFont('helvetica', '', 11);
        $pdf->MultiCell(
            0,
            7,
            $datos_venta['calle'] . ' ' . $datos_venta['numero'] . ', ' .
                'Col. ' . $datos_venta['colonia'] . ', ' .
                $datos_venta['municipio'] . ', ' .
                $datos_venta['estado'] . ', CP: ' . $datos_venta['cp'],
            0,
            'L',
            0,
            1
        );

        // Fecha
        // $pdf->Cell(0, 7, 'Fecha de pedido: ' . $datos_venta['fecha_venta'], 0, 1);
        $pdf->Ln(5);

        // Tabla de productos
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetFillColor(240, 240, 240);

        // Encabezados de tabla
        $pdf->Cell(80, 8, 'Producto', 1, 0, 'C', true);
        $pdf->Cell(30, 8, 'Cantidad', 1, 0, 'C', true);
        $pdf->Cell(40, 8, 'Precio Unit.', 1, 0, 'C', true);
        $pdf->Cell(40, 8, 'Subtotal', 1, 1, 'C', true);

        $pdf->SetFont('helvetica', '', 11);

        // Productos
        foreach ($datos_venta['productos'] as $producto) {
            $pdf->Cell(80, 7, $producto['nombre_producto'], 1);
            $pdf->Cell(30, 7, $producto['cantidad'], 1, 0, 'C');
            $pdf->Cell(40, 7, '$' . $producto['precio_unitario'], 1, 0, 'R');
            $pdf->Cell(40, 7, '$' . $producto['subtotal_producto'], 1, 1, 'R');
        }

        // Total
        $pdf->SetFont('helvetica', 'B', 11);
        // Mostrar Total Descuento
        $pdf->Cell(150, 8, 'Descuento Total:', 1, 0, 'R', true);
        $pdf->Cell(40, 8, '$' . $datos_venta['total_descuento'], 1, 1, 'R', true);

        // Mostrar IVA
        $pdf->Cell(150, 8, 'IVA:', 1, 0, 'R', true);
        $pdf->Cell(40, 8, '$' . $datos_venta['IVA'], 1, 1, 'R', true);

        // Mostrar Subtotal
        $pdf->Cell(150, 8, 'Subtotal:', 1, 0, 'R', true);
        $pdf->Cell(40, 8, '$' . $datos_venta['subtotal'], 1, 1, 'R', true);

        $pdf->Cell(150, 8, 'Total:', 1, 0, 'R', true);
        // $pdf->Cell(40, 8, '$' . number_format($datos_venta['total_venta'], 2), 1, 1, 'R', true);
        $pdf->Cell(40, 8, '$' . $datos_venta['total_venta'], 1, 1, 'R', true);


        // Estado del pedido
        $pdf->Ln(5);
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, 'Estado de la venta: ' . $datos_venta['estado_venta'], 0, 1);

        

        return $pdf;
    }
}

<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class VentasPDF extends TCPDF {
    // Constructor de la clase
    public function __construct() {
        parent::__construct('L', PDF_UNIT, 'LETTER', true, 'UTF-8', false); // 'L' = Landscape (horizontal)

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Reporte de Ventas');
        $this->SetSubject('Historial de ventas realizadas');
        $this->SetKeywords('TCPDF, PDF, ventas, clientes, reporte');
        
        $this->SetMargins(10, 20, 10);
        $this->SetHeaderMargin(10);
        $this->SetFooterMargin(10);
        
        $this->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $this->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        
        $this->SetAutoPageBreak(TRUE, 15);
        $this->setImageScale(PDF_IMAGE_SCALE_RATIO);
    }

    // Encabezado de página
    public function Header() {
        if ($this->getPage() == 1) {
            $this->Ln(10);
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'Reporte de Ventas', 0, false, 'C', 0, '', 0, false, 'M', 'M');
            $this->Ln(10);
        }
    }

    // Pie de página
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

    // Método para generar el PDF
    public function generarPDFVentas($data) {
        $this->AddPage();
        $this->SetFont('helvetica', '', 10);
        
        $ventas = $data['resultado'];
        
        // Definir ancho de columnas (página horizontal = ~250mm útiles)
        $colWidth1 = 25; // Código
        $colWidth2 = 30; // Fecha/Hora
        $colWidth3 = 50; // Cliente
        $colWidth4 = 25; // Subtotal
        $colWidth5 = 20; // IVA
        $colWidth6 = 25; // Total
        $colWidth7 = 25; // Estado
        $colWidth8 = 30; // Comprobante
        
        $this->Ln(10);
        
        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 8);
        $this->Cell($colWidth1, 7, 'CÓDIGO', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'FECHA/HORA', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'CLIENTE', 1, 0, 'C', 0);
        $this->Cell($colWidth4, 7, 'SUBTOTAL', 1, 0, 'C', 0);
        $this->Cell($colWidth5, 7, 'IVA', 1, 0, 'C', 0);
        $this->Cell($colWidth6, 7, 'TOTAL', 1, 0, 'C', 0);
        $this->Cell($colWidth7, 7, 'ESTADO', 1, 0, 'C', 0);
        $this->Cell($colWidth8, 7, 'COMPROBANTE', 1, 1, 'C', 0);
        
        // Variables para totales
        $totalSubtotal = 0;
        $totalIVA = 0;
        $totalGeneral = 0;
        $ventasPorEstado = [];
        $ventasPorComprobante = [];
        
        // Datos de la tabla
        $this->SetFont('helvetica', '', 7);
        foreach($ventas as $venta) {
            // Construir nombre completo del cliente
            $nombreCliente = trim($venta['nombre_cliente'] . ' ' . 
                                 $venta['apellido_paterno'] . ' ' . 
                                 $venta['apellido_materno']);
            
            // Calcular altura dinámica
            $numLineasCliente = $this->getNumLines($nombreCliente, $colWidth3);
            $maxLineas = max($numLineasCliente, 1);
            $alturaFila = 5 * $maxLineas;
            
            // Verificar si necesitamos añadir una nueva página
            if($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();
                
                // Encabezados en la nueva página
                $this->SetFont('helvetica', 'B', 8);
                $this->Cell($colWidth1, 7, 'CÓDIGO', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'FECHA/HORA', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'CLIENTE', 1, 0, 'C', 0);
                $this->Cell($colWidth4, 7, 'SUBTOTAL', 1, 0, 'C', 0);
                $this->Cell($colWidth5, 7, 'IVA', 1, 0, 'C', 0);
                $this->Cell($colWidth6, 7, 'TOTAL', 1, 0, 'C', 0);
                $this->Cell($colWidth7, 7, 'ESTADO', 1, 0, 'C', 0);
                $this->Cell($colWidth8, 7, 'COMPROBANTE', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 7);
            }
            
            // Formatear datos
            $codigoVenta = $venta['codigo_venta'];
            $fechaHora = date('d/m/Y', strtotime($venta['fecha_venta']));
            if (!empty($venta['hora_venta'])) {
                $fechaHora .= "\n" . substr($venta['hora_venta'], 0, 5);
            }
            $subtotal = '$' . number_format($venta['subtotal'], 2);
            $iva = '$' . number_format($venta['iva'], 2);
            $total = '$' . number_format($venta['total'], 2);
            $estado = strtoupper($venta['estado']);
            $comprobante = strtoupper($venta['tipo_comprobante']);
            
            // Acumular totales
            $totalSubtotal += $venta['subtotal'];
            $totalIVA += $venta['iva'];
            $totalGeneral += $venta['total'];
            
            // Acumular por estado
            if (!isset($ventasPorEstado[$venta['estado']])) {
                $ventasPorEstado[$venta['estado']] = [
                    'cantidad' => 0,
                    'total' => 0
                ];
            }
            $ventasPorEstado[$venta['estado']]['cantidad']++;
            $ventasPorEstado[$venta['estado']]['total'] += $venta['total'];
            
            // Acumular por tipo de comprobante
            if (!isset($ventasPorComprobante[$venta['tipo_comprobante']])) {
                $ventasPorComprobante[$venta['tipo_comprobante']] = 0;
            }
            $ventasPorComprobante[$venta['tipo_comprobante']]++;
            
            // Guardar posición inicial
            $x = $this->GetX();
            $y = $this->GetY();
            
            // Aplicar color según estado
            $fill = false;
            $fillColor = [255, 255, 255]; // Blanco por defecto
            
            if ($venta['estado'] == 'Entregado') {
                $fillColor = [200, 255, 200]; // Verde claro
                $fill = true;
            } elseif ($venta['estado'] == 'Pendiente') {
                $fillColor = [255, 255, 200]; // Amarillo claro
                $fill = true;
            } elseif ($venta['estado'] == 'Pagado') {
                $fillColor = [200, 230, 255]; // Azul claro
                $fill = true;
            }
            
            // Celdas con MultiCell
            $this->MultiCell($colWidth1, $alturaFila, $codigoVenta, 1, 'C', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth2, $alturaFila, $fechaHora, 1, 'C', 0, 0, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth3, $alturaFila, $nombreCliente, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth4, $alturaFila, $subtotal, 1, 'R', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth5, $alturaFila, $iva, 1, 'R', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth6, $alturaFila, $total, 1, 'R', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5, $y, true, 0, false, true, $alturaFila, 'M');
            
            // Aplicar color de fondo al estado
            $this->SetFillColor($fillColor[0], $fillColor[1], $fillColor[2]);
            $this->MultiCell($colWidth7, $alturaFila, $estado, 1, 'C', $fill, 0, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5 + $colWidth6, $y, true, 0, false, true, $alturaFila, 'M');
            
            // Restaurar color
            $this->SetFillColor(255, 255, 255);
            $this->MultiCell($colWidth8, $alturaFila, $comprobante, 1, 'C', 0, 1, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5 + $colWidth6 + $colWidth7, $y, true, 0, false, true, $alturaFila, 'M');
        }
        
        // Línea de totales
        $this->SetFont('helvetica', 'B', 8);
        $this->Cell($colWidth1 + $colWidth2 + $colWidth3, 7, 'TOTALES:', 1, 0, 'R', 0);
        $this->Cell($colWidth4, 7, '$' . number_format($totalSubtotal, 2), 1, 0, 'R', 0);
        $this->Cell($colWidth5, 7, '$' . number_format($totalIVA, 2), 1, 0, 'R', 0);
        $this->Cell($colWidth6, 7, '$' . number_format($totalGeneral, 2), 1, 0, 'R', 0);
        $this->Cell($colWidth7 + $colWidth8, 7, '', 1, 1, 'C', 0);
        
        // Resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Ventas', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de ventas: ' . count($ventas), 0, 1, 'L');
        $this->Cell(0, 8, 'Monto total: $' . number_format($totalGeneral, 2), 0, 1, 'L');
        $this->Cell(0, 8, 'Promedio por venta: $' . number_format($totalGeneral / count($ventas), 2), 0, 1, 'L');
        
        // Ventas por estado
        $this->Ln(3);
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell(0, 8, 'Ventas por Estado:', 0, 1, 'L');
        $this->SetFont('helvetica', '', 10);
        
        foreach($ventasPorEstado as $estado => $datos) {
            $linea = '  • ' . ucfirst($estado) . ': ' . 
                     $datos['cantidad'] . ' venta(s) - $' . number_format($datos['total'], 2);
            $this->Cell(0, 6, $linea, 0, 1, 'L');
        }
        
        // Ventas por tipo de comprobante
        $this->Ln(3);
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell(0, 8, 'Ventas por Tipo de Comprobante:', 0, 1, 'L');
        $this->SetFont('helvetica', '', 10);
        
        foreach($ventasPorComprobante as $tipo => $cantidad) {
            $this->Cell(0, 6, '  • ' . ucfirst($tipo) . ': ' . $cantidad . ' venta(s)', 0, 1, 'L');
        }
        
        // Fecha de generación
        $this->Ln(3);
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');
        
        $this->Output('reporte_ventas.pdf', 'I');
    }
}
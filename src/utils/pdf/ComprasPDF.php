<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class ComprasPDF extends TCPDF
{
    // Constructor de la clase
    public function __construct()
    {
        parent::__construct('L', PDF_UNIT, 'LETTER', true, 'UTF-8', false); // 'L' = Landscape (horizontal)

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Reporte de Compras');
        $this->SetSubject('Historial de compras a proveedores');
        $this->SetKeywords('TCPDF, PDF, compras, proveedores, reporte');

        $this->SetMargins(10, 20, 10);
        $this->SetHeaderMargin(10);
        $this->SetFooterMargin(10);

        $this->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $this->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        $this->SetAutoPageBreak(TRUE, 15);
        $this->setImageScale(PDF_IMAGE_SCALE_RATIO);
    }

    // Encabezado de página
    public function Header()
    {
        if ($this->getPage() == 1) {
            $this->Ln(10);
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'Reporte de Compras', 0, false, 'C', 0, '', 0, false, 'M', 'M');
            $this->Ln(10);
        }
    }

    // Pie de página
    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

    // Método para generar el PDF
    public function generarPDFCatalogo($data)
    {
        $this->AddPage();
        $this->SetFont('helvetica', '', 10);

        $compras = $data['resultado'];

        // Definir ancho de columnas (página horizontal = ~250mm útiles)
        $colWidth1 = 30; // Fecha
        $colWidth2 = 35; // No. Factura
        $colWidth3 = 70; // Proveedor
        $colWidth4 = 50; // Empresa
        $colWidth5 = 25; // Teléfono
        $colWidth6 = 30; // Total

        $this->Ln(10);

        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 9);
        $this->Cell($colWidth1, 7, 'FECHA', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'NO. FACTURA', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'PROVEEDOR', 1, 0, 'C', 0);
        $this->Cell($colWidth4, 7, 'EMPRESA', 1, 0, 'C', 0);
        $this->Cell($colWidth5, 7, 'TELÉFONO', 1, 0, 'C', 0);
        $this->Cell($colWidth6, 7, 'TOTAL', 1, 1, 'C', 0);

        // Variables para totales
        $totalGeneral = 0;
        $comprasPorProveedor = [];

        // Datos de la tabla
        $this->SetFont('helvetica', '', 7);
        foreach ($compras as $compra) {
            // Construir nombre completo del proveedor
            $nombreProveedor = trim($compra['nombre_proveedor'] . ' ' .
                $compra['apellido_paterno'] . ' ' .
                $compra['apellido_materno']);

            // Calcular altura dinámica
            $numLineasProveedor = $this->getNumLines($nombreProveedor, $colWidth4);
            $numLineasEmpresa = $this->getNumLines($compra['nombre_empresa'] ?: '-', $colWidth5);
            $maxLineas = max($numLineasProveedor, $numLineasEmpresa, 1);
            $alturaFila = 5 * $maxLineas;

            // Verificar si necesitamos añadir una nueva página
            if ($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();

                // Encabezados en la nueva página
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($colWidth1, 7, 'FECHA', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'NO. FACTURA', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'PROVEEDOR', 1, 0, 'C', 0);
                $this->Cell($colWidth4, 7, 'EMPRESA', 1, 0, 'C', 0);
                $this->Cell($colWidth5, 7, 'TELÉFONO', 1, 0, 'C', 0);
                $this->Cell($colWidth6, 7, 'TOTAL', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 7);
            }

            // Formatear datos
            $fechaCompra = date('d/m/Y', strtotime($compra['fecha_compra']));
            $numeroFactura = $compra['numero_factura'];
            $empresa = $compra['nombre_empresa'] ?: '-';
            $telefono = $compra['telefono_proveedor'] ?: '-';
            $total = '$' . number_format($compra['total'], 2);

            // Acumular totales
            $totalGeneral += $compra['total'];

            // Acumular por proveedor
            if (!isset($comprasPorProveedor[$nombreProveedor])) {
                $comprasPorProveedor[$nombreProveedor] = [
                    'cantidad' => 0,
                    'total' => 0
                ];
            }
            $comprasPorProveedor[$nombreProveedor]['cantidad']++;
            $comprasPorProveedor[$nombreProveedor]['total'] += $compra['total'];

            // Guardar posición inicial
            $x = $this->GetX();
            $y = $this->GetY();

            // Celdas con MultiCell
            $this->MultiCell($colWidth1, $alturaFila, $fechaCompra, 1, 'C', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth2, $alturaFila, $numeroFactura, 1, 'C', 0, 0, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth3, $alturaFila, $nombreProveedor, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth4, $alturaFila, $empresa, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth5, $alturaFila, $telefono, 1, 'C', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth6, $alturaFila, $total, 1, 'R', 0, 1, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5, $y, true, 0, false, true, $alturaFila, 'M');
        }

        // Línea de total general
        $this->SetFont('helvetica', 'B', 9);
        $this->Cell($colWidth1 + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5, 7, 'TOTAL GENERAL:', 1, 0, 'R', 0);
        $this->Cell($colWidth6, 7, '$' . number_format($totalGeneral, 2), 1, 1, 'R', 0);

        // Resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Compras', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de compras: ' . count($compras), 0, 1, 'L');
        $this->Cell(0, 8, 'Monto total: $' . number_format($totalGeneral, 2), 0, 1, 'L');
        $this->Cell(0, 8, 'Promedio por compra: $' . number_format($totalGeneral / count($compras), 2), 0, 1, 'L');
        $this->Cell(0, 8, 'Proveedores distintos: ' . count($comprasPorProveedor), 0, 1, 'L');

        // Top 5 proveedores por monto
        arsort($comprasPorProveedor);
        $top5 = array_slice($comprasPorProveedor, 0, 5, true);

        $this->Ln(3);
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell(0, 8, 'Top 5 Proveedores por Monto:', 0, 1, 'L');
        $this->SetFont('helvetica', '', 10);

        $posicion = 1;
        foreach ($top5 as $proveedor => $datos) {
            $linea = '  ' . $posicion . '. ' . $proveedor . ' - ' .
                $datos['cantidad'] . ' compra(s) - $' . number_format($datos['total'], 2);
            $this->Cell(0, 6, $linea, 0, 1, 'L');
            $posicion++;
        }

        // Fecha de generación
        $this->Ln(3);
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');

        $this->Output('reporte_compras.pdf', 'I');
    }
}
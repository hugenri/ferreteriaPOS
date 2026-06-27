<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class ReporteCajaMovimientosPDF extends TCPDF
{
    // Constructor de la clase
    public function __construct()
    {
        parent::__construct('L', PDF_UNIT, 'LETTER', true, 'UTF-8', false); // 'L' = Landscape (horizontal)

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Reporte de Movimientos de Caja');
        $this->SetSubject('Detalle de ingresos y egresos de caja');
        $this->SetKeywords('TCPDF, PDF, caja, movimientos, reporte');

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
            $this->Cell(0, 15, 'Reporte de Movimientos de Caja', 0, false, 'C', 0, '', 0, false, 'M', 'M');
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

        $movimientos = $data['resultado'];

        // Definir ancho de columnas (página horizontal = ~250mm útiles)
        $colWidth1 = 25; // Caja
        $colWidth2 = 35; // Fecha/Hora
        $colWidth3 = 25; // Tipo
        $colWidth4 = 28; // Monto
        $colWidth5 = 50; // Concepto
        $colWidth6 = 40; // Usuario
        $colWidth7 = 25; // ID Venta
        $colWidth8 = 32; // Referencia

        $this->Ln(10);

        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 8);
        $this->Cell($colWidth1, 7, 'CAJA', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'FECHA/HORA', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'TIPO', 1, 0, 'C', 0);
        $this->Cell($colWidth4, 7, 'MONTO', 1, 0, 'C', 0);
        $this->Cell($colWidth5, 7, 'CONCEPTO', 1, 0, 'C', 0);
        $this->Cell($colWidth6, 7, 'ENCARGADO', 1, 0, 'C', 0);
        $this->Cell($colWidth7, 7, 'ID VENTA', 1, 0, 'C', 0);
        $this->Cell($colWidth8, 7, 'REFERENCIA', 1, 1, 'C', 0);

        // Variables para totales
        $totalIngresos = 0;
        $totalEgresos = 0;
        $cantidadIngresos = 0;
        $cantidadEgresos = 0;
        $movimientosPorCaja = [];

        // Datos de la tabla
        $this->SetFont('helvetica', '', 7);
        foreach ($movimientos as $movimiento) {
            // Construir nombre completo del usuario
            $nombreUsuario = trim($movimiento['nombre_encargado']);

            // Calcular altura dinámica
            $numLineasConcepto = $this->getNumLines($movimiento['concepto'], $colWidth5);
            $numLineasUsuario = $this->getNumLines($nombreUsuario, $colWidth6);
            $maxLineas = max($numLineasConcepto, $numLineasUsuario, 1);
            $alturaFila = 5 * $maxLineas;

            // Verificar si  añadir se nesecita una nueva página
            if ($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();

                // Encabezados en la nueva página
                $this->SetFont('helvetica', 'B', 8);
                $this->Cell($colWidth1, 7, 'CAJA', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'FECHA/HORA', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'TIPO', 1, 0, 'C', 0);
                $this->Cell($colWidth4, 7, 'MONTO', 1, 0, 'C', 0);
                $this->Cell($colWidth5, 7, 'CONCEPTO', 1, 0, 'C', 0);
                $this->Cell($colWidth6, 7, 'USUARIO', 1, 0, 'C', 0);
                $this->Cell($colWidth7, 7, 'ID VENTA', 1, 0, 'C', 0);
                $this->Cell($colWidth8, 7, 'REFERENCIA', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 7);
            }

            // Formatear datos
            $fechaMovimiento = date('d/m/Y H:i', strtotime($movimiento['fecha_movimiento']));
            $tipo = strtoupper($movimiento['tipo_movimiento']);
            $monto = '$' . number_format($movimiento['monto'], 2);
            $concepto = $movimiento['concepto'];
            $idVenta = !empty($movimiento['id_venta']) ? $movimiento['id_venta'] : '-';
            $referencia = !empty($movimiento['referencia']) ? $movimiento['referencia'] : '-';

            // Acumular totales
            if ($movimiento['tipo_movimiento'] == 'ingreso') {
                $totalIngresos += $movimiento['monto'];
                $cantidadIngresos++;
            } else {
                $totalEgresos += $movimiento['monto'];
                $cantidadEgresos++;
            }

            // Acumular por caja
            $nombreCaja = $movimiento['nombre_caja'];
            if (!isset($movimientosPorCaja[$nombreCaja])) {
                $movimientosPorCaja[$nombreCaja] = [
                    'ingresos' => 0,
                    'egresos' => 0
                ];
            }

            if ($movimiento['tipo_movimiento'] == 'ingreso') {
                $movimientosPorCaja[$nombreCaja]['ingresos'] += $movimiento['monto'];
            } else {
                $movimientosPorCaja[$nombreCaja]['egresos'] += $movimiento['monto'];
            }

            // Guardar posición inicial
            $x = $this->GetX();
            $y = $this->GetY();

            // Aplicar color según tipo de movimiento
            $fill = false;
            $fillColor = [255, 255, 255]; // Blanco por defecto

            if ($movimiento['tipo_movimiento'] == 'ingreso') {
                $fillColor = [200, 255, 200]; // Verde claro para ingresos
                $fill = true;
            } else {
                $fillColor = [255, 200, 200]; // Rojo claro para egresos
                $fill = true;
            }

            // Celdas con MultiCell
            $this->MultiCell($colWidth1, $alturaFila, $movimiento['nombre_caja'], 1, 'C', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth2, $alturaFila, $fechaMovimiento, 1, 'C', 0, 0, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');

            // Aplicar color al tipo
            $this->SetFillColor($fillColor[0], $fillColor[1], $fillColor[2]);
            $this->MultiCell($colWidth3, $alturaFila, $tipo, 1, 'C', $fill, 0, $x + $colWidth1 + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');

            // Restaurar color
            $this->SetFillColor(255, 255, 255);
            $this->MultiCell($colWidth4, $alturaFila, $monto, 1, 'R', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth5, $alturaFila, $concepto, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth6, $alturaFila, $nombreUsuario, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth7, $alturaFila, $idVenta, 1, 'C', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5 + $colWidth6, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth8, $alturaFila, $referencia, 1, 'C', 0, 1, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5 + $colWidth6 + $colWidth7, $y, true, 0, false, true, $alturaFila, 'M');
        }

        // Línea de totales
        $this->Ln(5);
        $this->SetFont('helvetica', 'B', 9);
        $saldoNeto = $totalIngresos - $totalEgresos;

        $this->SetFillColor(200, 255, 200);
        $this->Cell(70, 7, 'TOTAL INGRESOS:', 1, 0, 'R', 1);
        $this->Cell(40, 7, '$' . number_format($totalIngresos, 2), 1, 1, 'R', 1);

        $this->SetFillColor(255, 200, 200);
        $this->Cell(70, 7, 'TOTAL EGRESOS:', 1, 0, 'R', 1);
        $this->Cell(40, 7, '$' . number_format($totalEgresos, 2), 1, 1, 'R', 1);

        $colorSaldo = $saldoNeto >= 0 ? [200, 230, 255] : [255, 230, 200];
        $this->SetFillColor($colorSaldo[0], $colorSaldo[1], $colorSaldo[2]);
        $this->Cell(70, 7, 'SALDO NETO:', 1, 0, 'R', 1);
        $this->Cell(40, 7, '$' . number_format($saldoNeto, 2), 1, 1, 'R', 1);

        // Resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Movimientos', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de movimientos: ' . count($movimientos), 0, 1, 'L');
        $this->Cell(0, 8, 'Ingresos: ' . $cantidadIngresos . ' movimiento(s)', 0, 1, 'L');
        $this->Cell(0, 8, 'Egresos: ' . $cantidadEgresos . ' movimiento(s)', 0, 1, 'L');

        // Movimientos por caja
        $this->Ln(3);
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell(0, 8, 'Resumen por Caja:', 0, 1, 'L');
        $this->SetFont('helvetica', '', 10);

        foreach ($movimientosPorCaja as $caja => $datos) {
            $saldo = $datos['ingresos'] - $datos['egresos'];
            $linea = '  • ' . $caja . ' - Ingresos: $' . number_format($datos['ingresos'], 2) .
                ' | Egresos: $' . number_format($datos['egresos'], 2) .
                ' | Saldo: $' . number_format($saldo, 2);
            $this->Cell(0, 6, $linea, 0, 1, 'L');
        }

        // Fecha de generación
        $this->Ln(3);
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');

        $this->Output('reporte_movimientos_caja.pdf', 'I');
    }
}
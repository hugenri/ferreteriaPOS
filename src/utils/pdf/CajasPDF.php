<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class CajasPDF extends TCPDF
{
    // Constructor de la clase
    public function __construct()
    {
        parent::__construct('P', PDF_UNIT, 'LETTER', true, 'UTF-8', false);

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Catálogo de Cajas');
        $this->SetSubject('Lista de cajas registradas en el sistema');
        $this->SetKeywords('TCPDF, PDF, cajas, catálogo');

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
            $this->Cell(0, 15, 'Catálogo de Cajas', 0, false, 'C', 0, '', 0, false, 'M', 'M');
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

        $cajas = $data['resultado'];

        // Definir ancho de columnas
        $colWidth1 = 45; // Nombre
        $colWidth2 = 45; // Ubicación
        $colWidth3 = 60; // Descripción
        $colWidth4 = 25; // Estado

        $this->Ln(10);

        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell($colWidth1, 7, 'NOMBRE', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'UBICACIÓN', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'DESCRIPCIÓN', 1, 0, 'C', 0);
        $this->Cell($colWidth4, 7, 'ESTADO', 1, 1, 'C', 0);

        // Datos de la tabla
        $this->SetFont('helvetica', '', 9);
        foreach ($cajas as $caja) {
            // Obtener valores o asignar por defecto
            $ubicacion = !empty($caja['ubicacion']) ? $caja['ubicacion'] : 'No especificada';
            $descripcion = !empty($caja['descripcion']) ? $caja['descripcion'] : 'Sin descripción';

            // Calcular altura dinámica
            $numLineasNombre = $this->getNumLines($caja['nombre'], $colWidth2);
            $numLineasUbicacion = $this->getNumLines($ubicacion, $colWidth3);
            $numLineasDescripcion = $this->getNumLines($descripcion, $colWidth4);
            $maxLineas = max($numLineasNombre, $numLineasUbicacion, $numLineasDescripcion, 1);
            $alturaFila = 6 * $maxLineas;

            // Verificar si necesitamos añadir una nueva página
            if ($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();

                // Encabezados de tabla en la nueva página
                $this->SetFont('helvetica', 'B', 11);
                $this->Cell($colWidth1, 7, 'NOMBRE', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'UBICACIÓN', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'DESCRIPCIÓN', 1, 0, 'C', 0);
                $this->Cell($colWidth4, 7, 'ESTADO', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 9);
            }

            // Formatear estado
            $estado = strtoupper($caja['estado']);

            // Aplicar color según estado
            $fill = false;
            $fillColor = [255, 255, 255]; // Blanco por defecto

            if ($caja['estado'] == 'activa') {
                $fillColor = [200, 255, 200]; // Verde claro
                $fill = true;
            } elseif ($caja['estado'] == 'inactiva') {
                $fillColor = [255, 200, 200]; // Rojo claro
                $fill = true;
            } elseif ($caja['estado'] == 'mantenimiento') {
                $fillColor = [255, 255, 200]; // Amarillo claro
                $fill = true;
            }

            // Guardar la posición X e Y inicial
            $x = $this->GetX();
            $y = $this->GetY();

            // Celdas con MultiCell
            $this->MultiCell($colWidth1, $alturaFila, $caja['nombre'], 1, 'L', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth2, $alturaFila, $ubicacion, 1, 'L', 0, 0, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth3, $alturaFila, $descripcion, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');

            // Aplicar color de fondo al estado
            $this->SetFillColor($fillColor[0], $fillColor[1], $fillColor[2]);
            $this->MultiCell($colWidth4, $alturaFila, $estado, 1, 'C', $fill, 1, $x + $colWidth1 + $colWidth2 + $colWidth3, $y, true, 0, false, true, $alturaFila, 'M');

            // Restaurar color de fondo
            $this->SetFillColor(255, 255, 255);
        }

        // Añadir información de resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Cajas', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de cajas: ' . count($cajas), 0, 1, 'L');

        // Contar por estado
        $activas = count(array_filter($cajas, function ($c) {
            return $c['estado'] == 'activa'; }));
        $inactivas = count(array_filter($cajas, function ($c) {
            return $c['estado'] == 'inactiva'; }));
        $mantenimiento = count(array_filter($cajas, function ($c) {
            return $c['estado'] == 'mantenimiento'; }));

        $this->Cell(0, 8, 'Activas: ' . $activas . ' | Inactivas: ' . $inactivas . ' | En mantenimiento: ' . $mantenimiento, 0, 1, 'L');

        // Contar con y sin ubicación
        $conUbicacion = count(array_filter($cajas, function ($c) {
            return !empty($c['ubicacion']); }));
        $sinUbicacion = count($cajas) - $conUbicacion;
        $this->Cell(0, 8, 'Con ubicación: ' . $conUbicacion . ' | Sin ubicación: ' . $sinUbicacion, 0, 1, 'L');

        // Fecha de generación
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');

        // Cerrar y generar el PDF
        $this->Output('catalogo_cajas.pdf', 'I');
    }
}
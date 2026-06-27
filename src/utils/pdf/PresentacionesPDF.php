<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class PresentacionesPDF extends TCPDF
{
    // Constructor de la clase
    public function __construct()
    {
        parent::__construct('P', PDF_UNIT, 'LETTER', true, 'UTF-8', false);

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Catálogo de Presentaciones');
        $this->SetSubject('Lista de presentaciones y unidades de medida');
        $this->SetKeywords('TCPDF, PDF, presentaciones, unidades de medida, catálogo');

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
            $this->Cell(0, 15, 'Catálogo de Presentaciones', 0, false, 'C', 0, '', 0, false, 'M', 'M');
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
    public function generarPDFPresentaciones($data)
    {
        $this->AddPage();
        $this->SetFont('helvetica', '', 10);

        $presentaciones = $data['resultado'];

        // Definir ancho de columnas
        $colWidth1 = 30; // Nombre
        $colWidth2 = 40; // Nombre Corto
        $colWidth3 = 100; // Descripción

        $this->Ln(10);

        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell($colWidth1, 7, 'NOMBRE', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'NOMBRE CORTO', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'DESCRIPCIÓN', 1, 1, 'C', 0);

        // Datos de la tabla
        $this->SetFont('helvetica', '', 9);
        foreach ($presentaciones as $presentacion) {
            // Obtener descripción o asignar por defecto
            $descripcion = !empty($presentacion['descripcion'])
                ? $presentacion['descripcion']
                : 'Sin descripción';

            // Calcular altura dinámica
            $numLineasNombre = $this->getNumLines($presentacion['nombre'], $colWidth1);
            $numLineasDescripcion = $this->getNumLines($descripcion, $colWidth3);
            $maxLineas = max($numLineasNombre, $numLineasDescripcion, 1);
            $alturaFila = 6 * $maxLineas;

            // Verificar si necesitamos añadir una nueva página
            if ($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();

                // Encabezados de tabla en la nueva página
                $this->SetFont('helvetica', 'B', 11);
                $this->Cell($colWidth1, 7, 'NOMBRE', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'NOMBRE CORTO', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'DESCRIPCIÓN', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 9);
            }

            // Guardar la posición X e Y inicial
            $x = $this->GetX();
            $y = $this->GetY();

            // Celdas con MultiCell
            $this->MultiCell($colWidth1, $alturaFila, $presentacion['nombre'], 1, 'L', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth2, $alturaFila, $presentacion['nombre_corto'], 1, 'C', 0, 0, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth3, $alturaFila, $descripcion, 1, 'L', 0, 1, $x + $colWidth1 + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');
        }

        // Añadir información de resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Presentaciones', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de presentaciones: ' . count($presentaciones), 0, 1, 'L');

        // Contar presentaciones con y sin descripción
        $conDescripcion = count(array_filter($presentaciones, function ($p) {
            return !empty($p['descripcion']);
        }));
        $sinDescripcion = count($presentaciones) - $conDescripcion;
        $this->Cell(0, 8, 'Con descripción: ' . $conDescripcion . ' | Sin descripción: ' . $sinDescripcion, 0, 1, 'L');

        // Mostrar algunos ejemplos de presentaciones comunes
        $this->Ln(3);
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell(0, 8, 'Ejemplos de Presentaciones Registradas:', 0, 1, 'L');
        $this->SetFont('helvetica', '', 10);

        // Mostrar las primeras 10 presentaciones como ejemplo
        $limite = min(10, count($presentaciones));
        for ($i = 0; $i < $limite; $i++) {
            $ejemplo = $presentaciones[$i]['nombre'] . ' (' . $presentaciones[$i]['nombre_corto'] . ')';
            $this->Cell(0, 6, '  • ' . $ejemplo, 0, 1, 'L');
        }

        if (count($presentaciones) > 10) {
            $this->Cell(0, 6, '  ... y ' . (count($presentaciones) - 10) . ' más', 0, 1, 'L');
        }

        // Fecha de generación
        $this->Ln(3);
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');

        // Cerrar y generar el PDF
        $this->Output('catalogo_presentaciones.pdf', 'I');
    }
}
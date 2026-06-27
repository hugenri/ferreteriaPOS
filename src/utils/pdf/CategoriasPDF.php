<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class CategoriasPDF extends TCPDF
{
    // Constructor de la clase
    public function __construct()
    {
        parent::__construct('P', PDF_UNIT, 'LETTER', true, 'UTF-8', false);

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Catálogo de Categorías');
        $this->SetSubject('Lista de categorías de productos');
        $this->SetKeywords('TCPDF, PDF, categorías, catálogo');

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
            $this->Cell(0, 15, 'Catálogo de Categorías', 0, false, 'C', 0, '', 0, false, 'M', 'M');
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

        $categorias = $data['resultado'];

        // Definir ancho de columnas
        $colWidth1 = 60; // Nombre
        $colWidth2 = 110; // Descripción

        $this->Ln(10);

        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell($colWidth1, 7, 'NOMBRE', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'DESCRIPCIÓN', 1, 1, 'C', 0);

        // Datos de la tabla
        $this->SetFont('helvetica', '', 9);
        foreach ($categorias as $categoria) {
            // Obtener descripción o mensaje por defecto
            $descripcion = !empty($categoria['descripcion']) ? $categoria['descripcion'] : 'Sin descripción';

            // Calcular altura dinámica basada en la descripción
            $numLineasDesc = $this->getNumLines($descripcion, $colWidth2);
            $numLineasNombre = $this->getNumLines($categoria['nombre'], $colWidth1);
            $maxLineas = max($numLineasDesc, $numLineasNombre, 1);
            $alturaFila = 6 * $maxLineas;

            // Verificar si necesitamos añadir una nueva página
            if ($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();

                // Encabezados de tabla en la nueva página
                $this->SetFont('helvetica', 'B', 11);
                $this->Cell($colWidth1, 7, 'NOMBRE', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'DESCRIPCIÓN', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 9);
            }

            // Guardar la posición X e Y inicial
            $x = $this->GetX();
            $y = $this->GetY();

            // Primera celda - centrada verticalmente

            $this->MultiCell($colWidth1, $alturaFila, $categoria['nombre'], 1, 'L', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');

            // Tercera celda (Descripción) - salto de línea al final
            $this->MultiCell($colWidth2, $alturaFila, $descripcion, 1, 'L', 0, 1, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
        }

        // Añadir información de resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Categorías', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de categorías: ' . count($categorias), 0, 1, 'L');

        // Contar categorías con y sin descripción
        $conDescripcion = count(array_filter($categorias, function ($c) {
            return !empty($c['descripcion']);
        }));
        $sinDescripcion = count($categorias) - $conDescripcion;
        $this->Cell(0, 8, 'Con descripción: ' . $conDescripcion . ' | Sin descripción: ' . $sinDescripcion, 0, 1, 'L');

        // Fecha de generación
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');

        // Cerrar y generar el PDF
        $this->Output('catalogo_categorias.pdf', 'I');
    }
}
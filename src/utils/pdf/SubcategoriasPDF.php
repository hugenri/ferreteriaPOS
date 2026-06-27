<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class SubcategoriasPDF extends TCPDF
{
    // Constructor de la clase
    public function __construct()
    {
        parent::__construct('P', PDF_UNIT, 'LETTER', true, 'UTF-8', false);

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Catálogo de Subcategorías');
        $this->SetSubject('Lista de subcategorías de productos');
        $this->SetKeywords('TCPDF, PDF, subcategorías, catálogo');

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
            $this->Cell(0, 15, 'Catálogo de Subcategorías', 0, false, 'C', 0, '', 0, false, 'M', 'M');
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
    public function generarPDFSubcategorias($data)
    {
        $this->AddPage();
        $this->SetFont('helvetica', '', 10);

        $subcategorias = $data['resultado'];

        // Definir ancho de columnas
        $colWidth1 = 80; // Nombre Subcategoría
        $colWidth2 = 90; // Categoría Padre

        $this->Ln(10);

        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell($colWidth1, 7, 'SUBCATEGORÍA', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'CATEGORÍA PADRE', 1, 1, 'C', 0);

        // Agrupar por categoría para estadísticas
        $categorias = [];

        // Datos de la tabla
        $this->SetFont('helvetica', '', 9);
        foreach ($subcategorias as $subcategoria) {
            // Obtener nombre de categoría o asignar por defecto
            $nombreCategoria = !empty($subcategoria['nombre_categoria'])
                ? $subcategoria['nombre_categoria']
                : 'Sin categoría asignada';

            // Contar subcategorías por categoría
            if (!isset($categorias[$nombreCategoria])) {
                $categorias[$nombreCategoria] = 0;
            }
            $categorias[$nombreCategoria]++;

            // Calcular altura dinámica
            $numLineasSubcategoria = $this->getNumLines($subcategoria['nombre'], $colWidth1);
            $numLineasCategoria = $this->getNumLines($nombreCategoria, $colWidth2);
            $maxLineas = max($numLineasSubcategoria, $numLineasCategoria, 1);
            $alturaFila = 6 * $maxLineas;

            // Verificar si se debe añadir una nueva página
            if ($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();

                // Encabezados de tabla en la nueva página
                $this->SetFont('helvetica', 'B', 11);
                $this->Cell($colWidth1, 7, 'SUBCATEGORÍA', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'CATEGORÍA PADRE', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 9);
            }

            // Guardar la posición X e Y inicial
            $x = $this->GetX();
            $y = $this->GetY();

            // Celdas con MultiCell
            $this->MultiCell($colWidth1, $alturaFila, $subcategoria['nombre'], 1, 'L', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth2, $alturaFila, $nombreCategoria, 1, 'L', 0, 1, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
        }

        // Añadir información de resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Subcategorías', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de subcategorías: ' . count($subcategorias), 0, 1, 'L');
        $this->Cell(0, 8, 'Total de categorías padre: ' . count($categorias), 0, 1, 'L');

        // Contar subcategorías sin categoría asignada
        $sinCategoria = count(array_filter($subcategorias, function ($s) {
            return empty($s['nombre_categoria']);
        }));
        if ($sinCategoria > 0) {
            $this->Cell(0, 8, 'Subcategorías sin categoría: ' . $sinCategoria, 0, 1, 'L');
        }

        // Mostrar distribución por categoría
        $this->Ln(3);
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell(0, 8, 'Distribución por Categoría:', 0, 1, 'L');
        $this->SetFont('helvetica', '', 10);

        // Ordenar categorías por cantidad de subcategorías (descendente)
        arsort($categorias);

        foreach ($categorias as $categoria => $cantidad) {
            $this->Cell(0, 6, '  • ' . $categoria . ': ' . $cantidad . ' subcategoría(s)', 0, 1, 'L');
        }

        // Fecha de generación
        $this->Ln(3);
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');

        // Cerrar y generar el PDF
        $this->Output('subcategorias.pdf', 'I');
    }
}
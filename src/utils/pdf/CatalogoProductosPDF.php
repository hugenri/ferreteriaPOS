<?php
namespace src\utils\pdf;
// Incluir la librería TCPDF
use TCPDF;
require_once 'vendor/autoload.php';


class CatalogoProductosPDF extends TCPDF {
    // Constructor de la clase
    public function __construct() {
        // Llamar al constructor de TCPDF y establecer valores predeterminados
        parent::__construct('P', PDF_UNIT, 'LETTER', true, 'UTF-8', false);

        // Establecer valores predeterminados para el documento
        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Catálogo de Productos');
        $this->SetSubject('Lista de productos disponibles');
        $this->SetKeywords('TCPDF, PDF, productos, catálogo');
        
        // Establecer márgenes
        $this->SetMargins(10, 20, 10); // Márgenes izquierdo, superior y derecho
        $this->SetHeaderMargin(10);
        $this->SetFooterMargin(10);
        
        // Establecer encabezado y pie de página
        $this->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $this->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        
        // Establecer saltos de página automáticos
        $this->SetAutoPageBreak(TRUE, 15); // Margen inferior de 15 mm
        
        // Establecer factor de escala de imagen
        $this->setImageScale(PDF_IMAGE_SCALE_RATIO);
    }

    // Encabezado de página
    public function Header() {
        if ($this->getPage() == 1) { // Solo en la primera página
            $this->Ln(10); // Espacio antes del título
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'Catálogo de Productos', 0, false, 'C', 0, '', 0, false, 'M', 'M');
            $this->Ln(10); // Espacio después del título
        }
    }

    // Pie de página
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

    // Método para generar el PDF
    public function generarPDFCatalogo($data) {
        // Agregar una página
        $this->AddPage();
        
        // Establecer fuente
        $this->SetFont('helvetica', '', 10);
        
        $productos = $data['resultado'];
        
        // Definir ancho de columnas
        $colWidth1 = 25; // Código
        $colWidth2 = 60; // Nombre
        $colWidth3 = 30; // Precio
        $colWidth4 = 30; // Costo
        $colWidth5 = 25; // Stock
        
        $this->Ln(10);
        
        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell($colWidth1, 7, 'CÓDIGO', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'PRODUCTO', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'PRECIO', 1, 0, 'C', 0);
        $this->Cell($colWidth4, 7, 'COSTO', 1, 0, 'C', 0);
        $this->Cell($colWidth5, 7, 'STOCK', 1, 1, 'C', 0);
        
        // Datos de la tabla
        $this->SetFont('helvetica', '', 9);
        foreach($productos as $producto) {
            // Calcular la altura dinámica basada en el nombre del producto
            $numLineas = $this->getNumLines($producto['nombre_producto'], $colWidth2);
            $alturaFila = 6 * $numLineas; // Altura dinámica según las líneas
            
            // Verificar si necesitamos añadir una nueva página
            if($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();
                
                // Encabezados de tabla en la nueva página
                $this->SetFont('helvetica', 'B', 11);
                $this->Cell($colWidth1, 7, 'CÓDIGO', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'PRODUCTO', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'PRECIO', 1, 0, 'C', 0);
                $this->Cell($colWidth4, 7, 'COSTO', 1, 0, 'C', 0);
                $this->Cell($colWidth5, 7, 'STOCK', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 9);
            }
            
            // Formatear los precios
            $precio = '$' . number_format($producto['precio_venta'], 2);
            $costo = '$' . number_format($producto['costo'], 2);
            $stock = $producto['stock'] ?: '0';
            
            // Guardar la posición X e Y inicial
            $x = $this->GetX();
            $y = $this->GetY();
            
            // Primera celda (Código) - centrada verticalmente
            $this->MultiCell($colWidth1, $alturaFila, $producto['codigo_producto'], 1, 'L', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            
            // Segunda celda (Nombre del producto) - con MultiCell para texto largo
            $this->MultiCell($colWidth2, $alturaFila, $producto['nombre_producto'], 1, 'L', 0, 0, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
            
            // Tercera celda (Precio)
            $this->MultiCell($colWidth3, $alturaFila, $precio, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');
            
            // Cuarta celda (Costo)
            $this->MultiCell($colWidth4, $alturaFila, $costo, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3, $y, true, 0, false, true, $alturaFila, 'M');
            
            // Quinta celda (Stock) - salto de línea al final
            $this->MultiCell($colWidth5, $alturaFila, $stock, 1, 'C', 0, 1, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4, $y, true, 0, false, true, $alturaFila, 'M');
        }
        
        // Añadir información de resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Productos', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de productos: ' . count($productos), 0, 1, 'L');
        
        // Fecha de generación
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');
        
        // Cerrar y generar el PDF
        $this->Output('catalogo_productos.pdf', 'I');
    }

}
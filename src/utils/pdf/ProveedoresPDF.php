<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class ProveedoresPDF extends TCPDF {
    // Constructor de la clase
    public function __construct() {
        parent::__construct('P', PDF_UNIT, 'LETTER', true, 'UTF-8', false);

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Catálogo de Proveedores');
        $this->SetSubject('Lista de proveedores registrados');
        $this->SetKeywords('TCPDF, PDF, proveedores, catálogo');
        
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
            $this->Cell(0, 15, 'Catálogo de Proveedores', 0, false, 'C', 0, '', 0, false, 'M', 'M');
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
    public function generarPDFCatalogo($data) {
        $this->AddPage();
        $this->SetFont('helvetica', '', 10);
        
        $proveedores = $data['resultado'];
        
        // Definir ancho de columnas
        $colWidth1 = 50; // Nombre Completo
        $colWidth2 = 45; // Empresa
        $colWidth3 = 25; // Teléfono
        $colWidth4 = 40; // Email
        $colWidth5 = 20; // Estado
        
        $this->Ln(10);
        
        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell($colWidth1, 7, 'NOMBRE COMPLETO', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'EMPRESA', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'TELÉFONO', 1, 0, 'C', 0);
        $this->Cell($colWidth4, 7, 'EMAIL', 1, 0, 'C', 0);
        $this->Cell($colWidth5, 7, 'ESTADO', 1, 1, 'C', 0);
        
        // Datos de la tabla
        $this->SetFont('helvetica', '', 8);
        foreach($proveedores as $proveedor) {
            // Construir nombre completo
            $nombreCompleto = trim($proveedor['nombre'] . ' ' . 
                                   $proveedor['apellidoPaterno'] . ' ' . 
                                   $proveedor['apellidoMaterno']);
            
            // Calcular altura dinámica
            $numLineasNombre = $this->getNumLines($nombreCompleto, $colWidth1);
            $numLineasEmpresa = $this->getNumLines($proveedor['nombre_empresa'] ?: '-', $colWidth2);
            $numLineasEmail = $this->getNumLines($proveedor['email'] ?: '-', $colWidth4);
            $maxLineas = max($numLineasNombre, $numLineasEmpresa, $numLineasEmail);
            $alturaFila = 5 * $maxLineas;
            
            // Verificar si necesitamos añadir una nueva página
            if($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();
                
                // Encabezados en la nueva página
                $this->SetFont('helvetica', 'B', 10);
                $this->Cell($colWidth1, 7, 'NOMBRE COMPLETO', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'EMPRESA', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'TELÉFONO', 1, 0, 'C', 0);
                $this->Cell($colWidth4, 7, 'EMAIL', 1, 0, 'C', 0);
                $this->Cell($colWidth5, 7, 'ESTADO', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 8);
            }
            
            // Formatear datos
            $telefono = $proveedor['telefono'] ?: '-';
            $email = $proveedor['email'] ?: '-';
            $empresa = $proveedor['nombre_empresa'] ?: '-';
            $estado = strtoupper($proveedor['estado']);
            
            // Guardar posición inicial
            $x = $this->GetX();
            $y = $this->GetY();
            
            // Celdas con MultiCell para alineación vertical
            $this->MultiCell($colWidth1, $alturaFila, $nombreCompleto, 1, 'L', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth2, $alturaFila, $empresa, 1, 'L', 0, 0, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth3, $alturaFila, $telefono, 1, 'C', 0, 0, $x + $colWidth1 + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth4, $alturaFila, $email, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth5, $alturaFila, $estado, 1, 'C', 0, 1, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4, $y, true, 0, false, true, $alturaFila, 'M');
        }
        
        // Resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Proveedores', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de proveedores: ' . count($proveedores), 0, 1, 'L');
        
        // Contar activos e inactivos
        $activos = count(array_filter($proveedores, function($p) { return $p['estado'] == 'activo'; }));
        $inactivos = count($proveedores) - $activos;
        $this->Cell(0, 8, 'Activos: ' . $activos . ' | Inactivos: ' . $inactivos, 0, 1, 'L');
        
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');
        
        $this->Output('catalogo_proveedores.pdf', 'I');
    }
}
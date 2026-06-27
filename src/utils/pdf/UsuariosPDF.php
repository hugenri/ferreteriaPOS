<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class UsuariosPDF extends TCPDF {
    // Constructor de la clase
    public function __construct() {
        parent::__construct('L', PDF_UNIT, 'LETTER', true, 'UTF-8', false); // 'L' = Landscape (horizontal)

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Catálogo de Usuarios');
        $this->SetSubject('Lista de usuarios del sistema');
        $this->SetKeywords('TCPDF, PDF, usuarios, catálogo');
        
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
            $this->Cell(0, 15, 'Catálogo de Usuarios del Sistema', 0, false, 'C', 0, '', 0, false, 'M', 'M');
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
        
        $usuarios = $data['resultado'];
        
        // Definir ancho de columnas (página horizontal = ~250mm útiles)
        $colWidth2 = 60; // Nombre Completo
        $colWidth3 = 55; // Email
        $colWidth4 = 35; // Perfil
        $colWidth5 = 40; // Último Login
        $colWidth6 = 20; // Estado
        
        $this->Ln(10);
        
        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell($colWidth2, 7, 'NOMBRE COMPLETO', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'EMAIL', 1, 0, 'C', 0);
        $this->Cell($colWidth4, 7, 'PERFIL', 1, 0, 'C', 0);
        $this->Cell($colWidth5, 7, 'ÚLTIMO LOGIN', 1, 0, 'C', 0);
        $this->Cell($colWidth6, 7, 'ESTADO', 1, 1, 'C', 0);
        
        // Datos de la tabla
        $this->SetFont('helvetica', '', 8);
        foreach($usuarios as $usuario) {
            // Construir nombre completo
            $nombreCompleto = trim($usuario['nombre'] . ' ' . 
                                   $usuario['apellidoPaterno'] . ' ' . 
                                   $usuario['apellidoMaterno']);
            
            // Calcular altura dinámica
            $numLineasNombre = $this->getNumLines($nombreCompleto, $colWidth2);
            $numLineasEmail = $this->getNumLines($usuario['email'], $colWidth3);
            $numLineasPerfil = $this->getNumLines($usuario['perfil'], $colWidth4);
            $maxLineas = max($numLineasNombre, $numLineasEmail, $numLineasPerfil, 1);
            $alturaFila = 5 * $maxLineas;
            
            // Verificar si necesitamos añadir una nueva página
            if($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();
                
                // Encabezados en la nueva página
                $this->SetFont('helvetica', 'B', 10);
                $this->Cell($colWidth2, 7, 'NOMBRE COMPLETO', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'EMAIL', 1, 0, 'C', 0);
                $this->Cell($colWidth4, 7, 'PERFIL', 1, 0, 'C', 0);
                $this->Cell($colWidth5, 7, 'ÚLTIMO LOGIN', 1, 0, 'C', 0);
                $this->Cell($colWidth6, 7, 'ESTADO', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 8);
            }
            
            // Formatear datos
            $ultimoLogin = !empty($usuario['ultimoLogin']) && $usuario['ultimoLogin'] != '0000-00-00 00:00:00' 
                          ? date('d/m/Y H:i', strtotime($usuario['ultimoLogin'])) 
                          : 'Nunca';
            $estatus = strtoupper($usuario['estatus']);
            
            // Guardar posición inicial
            $x = $this->GetX();
            $y = $this->GetY();
            
            // Celdas con MultiCell para alineación vertical
            $this->MultiCell($colWidth2, $alturaFila, $nombreCompleto, 1, 'L', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth3, $alturaFila, $usuario['email'], 1, 'L', 0, 0, $x + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth4, $alturaFila, $usuario['perfil'], 1, 'C', 0, 0, $x + $colWidth2 + $colWidth3, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth5, $alturaFila, $ultimoLogin, 1, 'C', 0, 0, $x + $colWidth2 + $colWidth3 + $colWidth4, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth6, $alturaFila, $estatus, 1, 'C', 0, 1, $x + $colWidth2 + $colWidth3 + $colWidth4 + $colWidth5, $y, true, 0, false, true, $alturaFila, 'M');
        }
        
        // Resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Usuarios', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de usuarios: ' . count($usuarios), 0, 1, 'L');
        
        // Contar por estado
        $activos = count(array_filter($usuarios, function($u) { 
            return strtolower($u['estatus']) == 'activo'; 
        }));
        $inactivos = count($usuarios) - $activos;
        $this->Cell(0, 8, 'Activos: ' . $activos . ' | Inactivos: ' . $inactivos, 0, 1, 'L');
        
        // Contar por perfil
        $perfiles = [];
        foreach($usuarios as $usuario) {
            $perfil = $usuario['perfil'];
            if (!isset($perfiles[$perfil])) {
                $perfiles[$perfil] = 0;
            }
            $perfiles[$perfil]++;
        }
        
        $this->Ln(3);
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell(0, 8, 'Usuarios por Perfil:', 0, 1, 'L');
        $this->SetFont('helvetica', '', 10);
        foreach($perfiles as $perfil => $cantidad) {
            $this->Cell(0, 6, '  • ' . ucfirst($perfil) . ': ' . $cantidad, 0, 1, 'L');
        }
        
        $this->Ln(3);
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');
        
        $this->Output('catalogo_usuarios.pdf', 'I');
    }
}
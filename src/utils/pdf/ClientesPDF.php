<?php
namespace src\utils\pdf;
use TCPDF;
require_once 'vendor/autoload.php';

class ClientesPDF extends TCPDF
{
    // Constructor de la clase
    public function __construct()
    {
        parent::__construct('L', PDF_UNIT, 'LETTER', true, 'UTF-8', false); // 'L' = Landscape (horizontal)

        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Mi Empresa');
        $this->SetTitle('Catálogo de Clientes');
        $this->SetSubject('Lista de clientes registrados');
        $this->SetKeywords('TCPDF, PDF, clientes, catálogo');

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
            $this->Cell(0, 15, 'Catálogo de Clientes', 0, false, 'C', 0, '', 0, false, 'M', 'M');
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

        $clientes = $data['resultado'];

        // Definir ancho de columnas (página horizontal = ~250mm útiles)
        $colWidth1 = 50; // Nombre Completo
        $colWidth2 = 25; // RFC
        $colWidth3 = 70; // Dirección
        $colWidth4 = 23; // Teléfono
        $colWidth5 = 62; // Email (aumentado con el espacio liberado de ACTIVO)

        $this->Ln(10);

        // Encabezados de tabla
        $this->SetFont('helvetica', 'B', 9);
        $this->Cell($colWidth1, 7, 'NOMBRE COMPLETO', 1, 0, 'C', 0);
        $this->Cell($colWidth2, 7, 'RFC', 1, 0, 'C', 0);
        $this->Cell($colWidth3, 7, 'DIRECCIÓN', 1, 0, 'C', 0);
        $this->Cell($colWidth4, 7, 'TELÉFONO', 1, 0, 'C', 0);
        $this->Cell($colWidth5, 7, 'EMAIL', 1, 1, 'C', 0);

        // Datos de la tabla
        $this->SetFont('helvetica', '', 7);
        foreach ($clientes as $cliente) {
            // Construir nombre completo
            $nombreCompleto = trim($cliente['nombre'] . ' ' .
                $cliente['apellidoPaterno'] . ' ' .
                $cliente['apellidoMaterno']);

            // Construir dirección completa
            $direccion = trim($cliente['calle'] . ' ' . $cliente['numero'] . ', ' .
                $cliente['colonia'] . ', ' . $cliente['municipio'] . ', ' .
                $cliente['estado'] . ' CP:' . $cliente['cp']);

            // Calcular altura dinámica
            $numLineasNombre = $this->getNumLines($nombreCompleto, $colWidth1);
            $numLineasDireccion = $this->getNumLines($direccion, $colWidth3);
            $numLineasEmail = $this->getNumLines($cliente['email'], $colWidth5);
            $maxLineas = max($numLineasNombre, $numLineasDireccion, $numLineasEmail, 1);
            $alturaFila = 5 * $maxLineas;

            // Verificar si necesitamos añadir una nueva página
            if ($this->getY() + $alturaFila > $this->getPageHeight() - 30) {
                $this->AddPage();

                // Encabezados en la nueva página
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($colWidth1, 7, 'NOMBRE COMPLETO', 1, 0, 'C', 0);
                $this->Cell($colWidth2, 7, 'RFC', 1, 0, 'C', 0);
                $this->Cell($colWidth3, 7, 'DIRECCIÓN', 1, 0, 'C', 0);
                $this->Cell($colWidth4, 7, 'TELÉFONO', 1, 0, 'C', 0);
                $this->Cell($colWidth5, 7, 'EMAIL', 1, 1, 'C', 0);
                $this->SetFont('helvetica', '', 7);
            }

            // Formatear datos
            $rfc = $cliente['rfc'] ?: 'N/A';
            $telefono = $cliente['telefono'];
            $email = $cliente['email'];

            // Guardar posición inicial
            $x = $this->GetX();
            $y = $this->GetY();

            // Celdas con MultiCell para alineación vertical
            $this->MultiCell($colWidth1, $alturaFila, $nombreCompleto, 1, 'L', 0, 0, $x, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth2, $alturaFila, $rfc, 1, 'C', 0, 0, $x + $colWidth1, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth3, $alturaFila, $direccion, 1, 'L', 0, 0, $x + $colWidth1 + $colWidth2, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth4, $alturaFila, $telefono, 1, 'C', 0, 0, $x + $colWidth1 + $colWidth2 + $colWidth3, $y, true, 0, false, true, $alturaFila, 'M');
            $this->MultiCell($colWidth5, $alturaFila, $email, 1, 'L', 0, 1, $x + $colWidth1 + $colWidth2 + $colWidth3 + $colWidth4, $y, true, 0, false, true, $alturaFila, 'M');
        }

        // Resumen al final
        $this->Ln(10);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Resumen de Clientes', 0, 1, 'L');
        $this->SetFont('helvetica', '', 11);
        $this->Cell(0, 8, 'Total de clientes: ' . count($clientes), 0, 1, 'L');

        $this->Cell(0, 8, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'L');

        $this->Output('catalogo_clientes.pdf', 'I');
    }
}
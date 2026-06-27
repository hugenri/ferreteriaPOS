<?php
namespace src\utils\excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
require_once 'vendor/autoload.php';


class ExcelExporter
{
    public function exportToExcel($data, $tableName = "Datos")
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Normalizar los datos: si tiene clave 'resultado', usarla; si no, usar el array directamente
        $records = isset($data['resultado']) ? $data['resultado'] : $data;

        // Comprobar si hay datos
        if (empty($records)) {
            throw new \Exception('No hay datos para exportar');
        }

        // Obtener las claves de los registros (encabezados)
        $headers = array_keys($records[0]);

        // Insertar los encabezados en la primera fila
        $col = 1;
        foreach ($headers as $header) {
            $sheet->setCellValue([$col, 1], ucfirst(str_replace('_', ' ', $header)));
            $col++;
        }

        // Insertar los datos en las filas siguientes
        $row = 2;
        foreach ($records as $registro) {
            $col = 1;
            foreach ($registro as $campo) {
                $sheet->setCellValue([$col, $row], $campo);
                $col++;
            }
            $row++;
        }

        // Crear el escritor para generar el archivo Excel
        $writer = new Xlsx($spreadsheet);

        // Crear un nombre de archivo con fecha actual
        $date = date('Y-m-d');
        $fileName = $tableName . '_' . $date . '.xlsx';

        // Forzar la descarga del archivo Excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        // Guardar el archivo Excel en la salida (forzar descarga)
        $writer->save('php://output');
        exit;
    }
}

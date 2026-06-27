<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\validation\ValidarDatos;
use src\models\CajaMovimientosModel;
use src\utils\paginacion\Paginator;
use src\utils\pdf\ReporteCajaMovimientosPDF;
use src\utils\excel\ExcelExporter;

class CajaMovimientoController extends Controller
{
    private $cajaMovimientosModel;

    public function __construct()
    {
        parent::__construct();
        $this->cajaMovimientosModel = new CajaMovimientosModel();
    }


    public function showMovements()
    {

        $id_usuario = $_SESSION['id'];
        $rol = ucfirst($_SESSION['rol']);
        $id_caja = $this->request->getPost('id_caja');

        $columns = [
            'cm.id_movimiento',
            'cm.tipo_movimiento',
            'cm.monto',
            'cm.concepto',
            'cm.fecha_movimiento',
            'u.nombre',
            'v.codigo_venta',
            'cm.referencia'
        ];

        $extraColumns = [
            'DATE_FORMAT(cm.fecha_movimiento, \'%H:%i\') AS hora_movimiento',
            'CONCAT(u.nombre, \' \', u.apellidoPaterno) AS usuario',
            'u.idUsuario'
        ];

        $table = "caja_movimientos cm";
        $joins = "JOIN usuarios u ON cm.id_usuario = u.idUsuario
              LEFT JOIN ventas v ON cm.id_venta = v.id_venta
              JOIN caja_control cc ON cm.id_control = cc.id_control";
        $id_producto = "cm.id_movimiento";

        $whereExtra = [];

        // Validar que id_caja exista y no esté vacío
        if (!empty($id_caja)) {
            $whereExtra[] = "cc.id_caja = " . $id_caja;
        }

        // Agregar condición de usuario si no es administrador
        if ($rol !== 'Administrador') {
            $whereExtra[] = "cm.id_usuario = " . intval($id_usuario);
        }

        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($columns, $table, $id_producto, $joins, $whereExtra, $extraColumns);
        echo json_encode($output, JSON_UNESCAPED_UNICODE);


    }

    public function getMovimientosDeHoy()
    {

        $id_caja = $this->request->getPost('id_caja');

        $resultado = $this->cajaMovimientosModel->getMovimientosHoy($id_caja);

        if ($resultado) {
            $this->returnResponse([
                'estatus' => true,
                'datos' => $resultado
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No hay movimientos en la caja.'
            ]);
        }

    }

    public function registrarMovimientoEnCaja()
    {
        $this->validarCsrf(); //validar csrf


        $id_caja = $this->request->getPost('idCaja');
        $id_usuario = $_SESSION['id'];
        $tipo_movimiento = $this->request->getPost('tipo_movimiento');
        $monto = $this->request->getPost('monto_movimiento');
        $concepto = $this->request->getPost('concepto_movimiento');
        $referencia = $this->request->getPost('referencia_movimiento');

        // Validar datos
        $data = [$id_caja, $id_usuario, $tipo_movimiento, $monto, $concepto, $referencia];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            //mostrar error si falta algun dato
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        $resultado_consulta = $this->cajaMovimientosModel
            ->setIdControl($id_caja)
            ->setIdUsuario($id_usuario)
            ->setTipoMovimiento($tipo_movimiento)
            ->setMonto($monto)
            ->setConcepto($concepto)
            ->setReferencia($referencia)
            ->registrarMovimiento();

        if ($resultado_consulta) {
            //mostrar mensaje de exito
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => '¡El movimiento se registró con éxito!'
            ]);
        } else {
            //mostrar mensaje de error
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se pudo completar el registro del movimiento.'
            ]);
        }
    }


    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'cm.tipo_movimiento',
            'cm.monto',
            'cm.concepto',
            'cm.fecha_movimiento',
            'cm.id_venta',
            'cm.referencia',
            'c.nombre AS nombre_caja',
            "CONCAT(u.nombre, ' ', u.apellidoPaterno, ' ', u.apellidoMaterno) AS nombre_encargado",
            'cc.fecha_apertura',
            'cc.fecha_cierre',
            'cc.estado AS estado_control'
        ];

        $table = "caja_movimientos cm";
        $joins = "INNER JOIN caja_control cc ON cm.id_control = cc.id_control
              INNER JOIN cajas c ON cc.id_caja = c.id_caja
              INNER JOIN usuarios u ON cm.id_usuario = u.idUsuario";
        $id_movimiento = "cm.id_movimiento";

        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_movimiento, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new ReporteCajaMovimientosPDF();
            $pdf->generarPDFCatalogo($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "ReporteMovimientosCaja");
        } else {
            exit();
        }
    }



    public function getHistorialCierreCaja()
    {
        //si no viene fecha, usar la fecha actual
        $fecha = $this->request->getPost('fecha') ?? date('Y-m-d');
        $resultado_consulta = $this->cajaMovimientosModel
            ->getHistorialCierreCaja($fecha);

        if ($resultado_consulta) {
            //mostrar mensaje de exito
            $this->returnResponse([
                'estatus' => true,
                'datos' => $resultado_consulta
            ]);
        } else {
            //mostrar mensaje de error
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se pudo obtener el historial de arqueos.'
            ]);
        }


    }

}

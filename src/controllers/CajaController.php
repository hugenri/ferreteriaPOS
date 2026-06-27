<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\validation\ValidarDatos;
use src\models\CajaModel;
use src\models\CajaControlModel;
use src\models\CajaMovimientosModel;
use src\utils\paginacion\Paginator;
use src\utils\pdf\CajasPDF;
use src\utils\excel\ExcelExporter;

class CajaController extends Controller
{
    private $cajaModel;
    private $cajaControlModel;
    private $cajaMovimientosModel;

    public function __construct()
    {
        parent::__construct();
        $this->cajaModel = new CajaModel();
        $this->cajaControlModel = new CajaControlModel();
        $this->cajaMovimientosModel = new CajaMovimientosModel();
    }

    public function index()
    {
        $this->view->loadView("cajas/index");
    }

    public function create()
    {
        $this->validarCsrf(); //validar csrf

        $nombre = ucfirst(strtolower($this->request->getPost('nombreCaja')));
        $ubicacion = ucfirst(strtolower($this->request->getPost('ubicacion')));
        $descripcion = $this->request->getPost('descripcion');
        $estado = $this->request->getPost('estado') ?: 'activa';

        // Validar datos
        $data = [$nombre, $ubicacion, $descripcion];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        $validarDatos = [
            'longitudNombre' => [
                'data' => $nombre,
                'type' => 'length',
                'variable' => 'nombre',
                'message' => 'La longitud debe ser entre 5 y 30 caracteres en',
                'options' => ['min' => 5, 'max' => 30]
            ],
            'longitudUbicacion' => [
                'data' => $ubicacion,
                'type' => 'length',
                'variable' => 'ubicacion',
                'message' => 'La longitud debe ser entre 7 y 35 caracteres en',
                'options' => ['min' => 7, 'max' => 35]
            ],
            'LetrasUbicacion' => [
                'data' => $ubicacion,
                'type' => 'letters',
                'variable' => 'ubicacion',
                'message' => 'La ubicacion debe contener solo letras',
            ],
            'longitudDescripcion' => [
                'data' => $descripcion,
                'type' => 'length',
                'variable' => 'descripcion',
                'message' => 'La longitud debe ser entre 10 y 100 caracteres en',
                'options' => ['min' => 10, 'max' => 100]
            ],
        ];

        ValidarDatos::validar($validarDatos);
        // Verificar si el nombre ya existe
        $existe = $this->cajaModel
            ->setNombre($nombre)
            ->existeCajaPorNombre();

        if ($existe) {
            return $this->returnResponse(['estatus' => false, 'mensaje' => 'Ya existe una caja con ese nombre.']);
        }

        $resultado = $this->cajaModel
            ->setIdCaja($this->request->getPost('id_caja'))
            ->setNombre($nombre)
            ->setUbicacion($ubicacion)
            ->setDescripcion($descripcion)
            ->setEstado($estado)
            ->create();

        if ($resultado > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Caja registrada con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'La caja no se pudo registrar!'
            ]);
        }
    }

    public function show()
    {
        $columns = ['id_caja', 'nombre', 'ubicacion', 'descripcion', 'estado', 'fecha_registro'];
        $table = "cajas";
        $id_caja = 'id_caja';

        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($columns, $table, $id_caja);

        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function update()
    {
        $this->validarCsrf(); //validar csrf

        $id_caja = $this->request->getPost('id');
        $nombre = ucfirst(strtolower($this->request->getPost('nombreCaja')));
        $ubicacion = ucfirst(strtolower($this->request->getPost('ubicacion')));
        $descripcion = $this->request->getPost('descripcion');

        // Validar datos
        $data = [$nombre, $ubicacion, $descripcion, $id_caja];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        $validarDatos = [
            'longitudNombre' => [
                'data' => $nombre,
                'type' => 'length',
                'variable' => 'nombre',
                'message' => 'La longitud debe ser entre 5 y 30 caracteres en',
                'options' => ['min' => 5, 'max' => 30]
            ],
            'longitudUbicacion' => [
                'data' => $ubicacion,
                'type' => 'length',
                'variable' => 'ubicacion',
                'message' => 'La longitud debe ser entre 7 y 35 caracteres en',
                'options' => ['min' => 7, 'max' => 35]
            ],
            'LetrasUbicacion' => [
                'data' => $ubicacion,
                'type' => 'letters',
                'variable' => 'ubicacion',
                'message' => 'La ubicacion debe contener solo letras',
            ],
            'longitudDescripcion' => [
                'data' => $descripcion,
                'type' => 'length',
                'variable' => 'descripcion',
                'message' => 'La longitud debe ser entre 10 y 100 caracteres en',
                'options' => ['min' => 10, 'max' => 100]
            ],
        ];

        ValidarDatos::validar($validarDatos);
        // Verificar duplicado por nombre (excluyendo el ID actual)
        $existe = $this->cajaModel
            ->setIdCaja($id_caja)
            ->setNombre($nombre)
            ->existeCajaPorNombre();

        if ($existe) {
            return $this->returnResponse(['estatus' => false, 'mensaje' => 'Ya existe otra caja con ese nombre.']);
        }
        // Actualizar caja

        $resultado = $this->cajaModel
            ->setIdCaja($id_caja)
            ->setNombre($nombre)
            ->setUbicacion($ubicacion)
            ->setDescripcion($descripcion)
            ->update();

        if ($resultado > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Los datos de la Caja actualizados con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Los datos de la Caja no se pudieron actualizar!'
            ]);
        }
    }

    public function delete()
    {
        $this->validarCsrf(); //validar csrf


        $id_caja = $this->request->getPost('id');

        // Validar datos
        $data = [$id_caja];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Eliminar caja
        $resultado_consulta = $this->cajaModel
            ->setIdCaja($id_caja)
            ->delete();

        $this->returnResponse($resultado_consulta);
    }

    public function abrir_caja()
    {
        $this->validarCsrf(); //validar csrf


        $id_caja = $this->request->getPost('id_caja');
        $empleado = ucfirst(strtolower($this->request->getPost('idEmpleado')));
        $monto_apertura = $this->request->getPost('monto');
        $descripcion = $this->request->getPost('observaciones');

        $fecha_apertura = (new \DateTime('now', new \DateTimeZone('America/Mexico_City')))
            ->format('Y-m-d H:i:s');



        if (empty($descripcion)) {
            $descripcion = "Caja abierta por " . $_SESSION['rol'];
        }

        // Validar datos
        $data = [$empleado, $monto_apertura, $descripcion, $id_caja, $fecha_apertura];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            // enviar respuesta como JSON  si los datos no son validos
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }


        $validarDatos = [
            'IdCaja' => [
                'data' => $id_caja,
                'type' => 'number',
                'variable' => 'caja',
                'message' => 'El Id de la caja debe ser un numero',
            ],
            'IdEmpleado' => [
                'data' => $empleado,
                'type' => 'number',
                'variable' => 'empleado',
                'message' => 'El Id del empleado debe ser un numero',
            ],
            'longitudDescripcion' => [
                'data' => $descripcion,
                'type' => 'length',
                'variable' => 'descripcion',
                'message' => 'La longitud debe ser entre 10 y 70 caracteres en',
                'options' => ['min' => 10, 'max' => 70]
            ],
            'MontoApertura' => [
                'data' => $monto_apertura,
                'type' => 'float',
                'variable' => 'monto',
                'message' => 'El monto debe ser un numero',
            ]
        ];

        ValidarDatos::validar($validarDatos);
        // Verificar si la caja ya está abierta usando método del modelo
        $estadoCaja = $this->cajaControlModel
            ->setIdCaja($id_caja)
            ->verificarEstadoCaja();

        if ($estadoCaja && $estadoCaja['estado'] === 'abierta') {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'La caja ya está abierta y no se puede abrir nuevamente.'
            ]);
        }

        // Abrir caja usando método específico
        $resultado = $this->cajaControlModel
            ->setIdCaja($id_caja)
            ->setIdUsuario($empleado)
            ->setFechaApertura($fecha_apertura)
            ->setMontoApertura($monto_apertura)
            ->setObservaciones($descripcion)
            ->abrirCaja();

        if ($resultado > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => '¡La caja se abrió con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se pudo completar la apertura de la caja.'
            ]);
        }
    }

    public function get_caja()
    {
        $id_caja = $this->request->getPost('id_caja');
        $rol_usuario = ucfirst(strtolower($_SESSION['rol']));

        if (!ValidarDatos::validarDatosNoVacios([$id_caja])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos para realizar la consulta'
            ]);
        }

        // Si el usuario no es Administrador, se verifica si tiene una caja abierta
        if ($rol_usuario != 'Administrador') {
            $verificarCajaAbiertaUsuario = $this->cajaModel->setIdCaja($id_caja)->tieneCajaAbiertaUsuario();

            // Si el resultado está vacío, significa que NO tiene caja abierta
            // Por lo tanto, NO tiene permiso
            if (empty($verificarCajaAbiertaUsuario)) {
                $this->returnResponse([
                    'estatus' => false,
                    'mensaje' => 'No tiene permiso para ver la caja',
                    'administrador' => false
                ]);
            }
        }

        $resultado = $this->cajaModel
            ->setIdCaja($id_caja)
            ->get_caja();

        if (!empty($resultado)) {
            $this->returnResponse([
                'estatus' => true,
                'datos' => $resultado,
                'estado_caja' => $resultado['estado_caja']
            ]);
        } else {
            $this->returnResponse(['estatus' => false, 'estado_caja' => 'cerrada']);
        }
    }

    public function changeStatus()
    {
        $this->validarCsrf();

        $id = $this->request->getPost('id');
        $currentStatus = $this->request->getPost('currentStatus');

        if (!ValidarDatos::validarDatosNoVacios([$id, $currentStatus])) {
            return $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos para realizar la consulta'
            ]);
        }

        //normalizar
        $currentStatus = strtolower(trim($currentStatus));

        //calcular nuevo estado
        $newStatus = ($currentStatus === 'activa') ? 'inactiva' : 'activa';

        //guardar el NUEVO estado
        $result = $this->cajaModel
            ->setIdCaja($id)
            ->setEstado($newStatus)
            ->changeStatus();

        if ($result > 0) {
            return $this->returnResponse([
                'estatus' => true,
                'newStatus' => $newStatus,
                'mensaje' => 'El estatus de la caja ha cambiado a: ' . $newStatus
            ]);
        } else {
            return $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El estatus no se actualizó'
            ]);
        }
    }

    public function cerrar_caja()
    {
        $this->validarCsrf(); //validar csrf


        $id_caja = $this->request->getPost('idCaja');
        $fecha_cierre = date("Y-m-d H:i:s");
        $monto_cierre = str_replace(',', '', $this->request->getPost('monto_caja_cierre'));
        $monto_cierre = (float) $monto_cierre;
        $descripcion = $this->request->getPost('observaciones_cierre');

        if (empty($descripcion)) {
            $descripcion = "Caja cerrada por " . $_SESSION['rol'];
        }

        // Obtener datos de la caja
        $caja = $this->cajaModel
            ->setIdCaja($id_caja)
            ->get_caja();

        $monto_apertura = $caja['monto_apertura'];
        $total_ingresos = $caja['total_ingresos'];
        $total_egresos = $caja['total_egresos'];
        $monto_total_sistema = $monto_apertura + $total_ingresos - $total_egresos;
        $diferencia = $monto_cierre - $monto_total_sistema;

        // Validar datos
        $data = [$monto_cierre, $descripcion, $id_caja, $fecha_cierre, $monto_total_sistema];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        $validarDatos = [
            'idCaja' => [
                'data' => $id_caja,
                'type' => 'number',
                'variable' => 'id_caja',
                'message' => 'El id de la caja debe ser un numero',
            ],
            'MontoCierre' => [
                'data' => $monto_cierre,
                'type' => 'float',
                'variable' => 'monto_cierre',
                'message' => 'El monto de cierre debe ser un numero',
            ],
            'longitudDescripcion' => [
                'data' => $descripcion,
                'type' => 'length',
                'variable' => 'descripcion',
                'message' => 'La longitud debe ser entre 10 y 100 caracteres en',
                'options' => ['min' => 10, 'max' => 100]
            ],
            'MontoTotalSistema' => [
                'data' => $monto_total_sistema,
                'type' => 'float',
                'variable' => 'monto_total_sistema',
                'message' => 'El monto total del sistema debe ser un numero',
            ],
        ];

        ValidarDatos::validar($validarDatos);

        // Verificar si la caja ya está cerrada
        $estadoCaja = $this->cajaControlModel
            ->setIdCaja($id_caja)
            ->verificarEstadoCaja();

        if ($estadoCaja && $estadoCaja['estado'] === 'cerrada') {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'La caja ya está cerrada.'
            ]);
        }

        // Cerrar caja usando método específico
        $resultado = $this->cajaControlModel
            ->setIdCaja($id_caja)
            ->setFechaCierre($fecha_cierre)
            ->setMontoCierre($monto_cierre)
            ->setMontoSistema($monto_total_sistema)
            ->setDiferencia($diferencia)
            ->setObservaciones($descripcion)
            ->cerrarCaja();

        if ($resultado > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => '¡La caja se cerró con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se pudo completar el cierre de la caja.'
            ]);
        }
    }






    public function get_cajas()
    {
        $id_usuario = $_SESSION['id'];

        $resultado = $this->cajaControlModel
            ->setIdUsuario($id_usuario)
            ->getCajasAbiertasPorUsuario();

        if (!empty($resultado)) {
            $this->returnResponse([
                'estatus' => true,
                'datos' => $resultado
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se encontraron cajas abiertas.'
            ]);
        }
    }


    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'c.nombre',
            'c.ubicacion',
            'c.descripcion',
            'c.estado',
            'DATE_FORMAT(c.fecha_registro, "%d/%m/%Y %H:%i") AS fecha_registro',
            'DATE_FORMAT(c.ultima_modificacion, "%d/%m/%Y %H:%i") AS ultima_modificacion'
        ];

        $table = "cajas c";
        $joins = ""; // No hay joins necesarios para cajas
        $id_caja = "c.id_caja";

        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_caja, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new CajasPDF();
            $pdf->generarPDFCatalogo($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "CatalogoCajas");
        } else {
            exit();
        }
    }

}
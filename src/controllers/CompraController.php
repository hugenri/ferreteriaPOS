<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\paginacion\Paginator;
use src\models\CompraModel;
use src\utils\validation\ValidarDatos;
use src\utils\validation\Validar_datos_compra;
use src\utils\pdf\ComprasPDF;
use src\utils\excel\ExcelExporter;

use Exception;


class CompraController extends Controller
{
    protected $compraModel;

    public function __construct()
    {
        parent::__construct();
        $this->compraModel = new CompraModel(); // Instanciar directamente el modelo
    }

    public function index()
    {
        $this->view->loadView("compras/index");
    }

    public function create()
    {

        try {
            $token_csrf = json_decode(file_get_contents("php://input"), true);

            // Verificar token CSRF
            if (!isset($token_csrf['csrfToken']) || !hash_equals($_SESSION['csrf_token'], $token_csrf['csrfToken'])) {
                $response = ['estatus' => false, 'mensaje' => 'Error de seguridad: Token CSRF no válido'];
                $this->returnResponse($response);
            }



            $input = Validar_datos_compra::validateInput();
            if (!$input['estatus']) {
                $this->returnResponse($input);
            }


            $respuesta = $this->compraModel->create($input['data']);

            $this->returnResponse($respuesta);
        } catch (Exception $e) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Error al procesar la solicitud: ' . $e->getMessage()
            ]);
        }
    }


    public function show()
    {
        //se definen las columnas de la tabla compras
        $columns = [
            'compras.id_compra',
            'compras.fecha_compra',
            'compras.numero_factura',
            'proveedores.nombre_empresa',
            'compras.total'
        ];

        $extraColumns = ["FORMAT(compras.total, 2, 'en_US') as total_compra"];
        $table = "compras";
        $joins = "JOIN proveedores ON compras.id_proveedor = proveedores.id_proveedor";

        $id_compra = "compras.id_compra";


        // Instancia de paginación
        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($columns, $table, $id_compra, $joins, [], $extraColumns);

        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function showCompra()
    {

        $id = $this->request->getPost('id');
        $data = [$id];

        $datos = ValidarDatos::validarDatosNoVacios($data);

        if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
            $respuesta = ['estatus' => false, 'mensaje' => 'Faltan el ID para mostrar la compra'];
            $this->returnResponse($respuesta);
        }
        $validations = [

            'numerosEnteros' => [
                'data' => $id,
                'type' => 'number',
                'variable' => 'id_compra',
                'message' => 'Solo se admite un numero entero en:'
            ]
        ];

        ValidarDatos::validar($validations);

        $params = [':id' => $id];
        $datos_consulta = $this->compraModel->get_compra($params);

        if (!empty($datos_consulta)) {
            $respuesta = ['estatus' => true, 'datos' => $datos_consulta];
            $this->returnResponse($respuesta); //se retorna respuesta como JSON

        } else {
            // Si no se registro correctamente
            $respuesta = ['estatus' => false, 'mensaje' => 'No hay datos!'];
            $this->returnResponse($respuesta); //se retorna respuesta como JSON
        }


    }

    function update()
    {
        try {
            $token_csrf = json_decode(file_get_contents("php://input"), true);

            // Verificar token CSRF
            if (!isset($token_csrf['csrfToken']) || !hash_equals($_SESSION['csrf_token'], $token_csrf['csrfToken'])) {
                $response = ['estatus' => false, 'mensaje' => 'Error de seguridad: Token CSRF no válido'];
                $this->returnResponse($response);
            }


            $input = Validar_datos_compra::validateInput();
            if (!$input['estatus']) {
                $this->returnResponse($input);
            }

            $respuesta = $this->compraModel->update($input['data']);

            $this->returnResponse($respuesta);
        } catch (Exception $e) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Error al procesar la solicitud: ' . $e->getMessage()
            ]);
        }

    }

    public function delete()
    {
        $this->validarCsrf(); //validar csrf
        $respuesta = array();
        $id_compra = $this->request->getPost('id_compra');
        $data = [$id_compra];

        $datos = ValidarDatos::validarDatosNoVacios($data);

        if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
            $respuesta = ['estatus' => false, 'mensaje' => 'Faltan datos en el formulario'];
            $this->returnResponse($respuesta); //se retorna respuesta como JSON
        } else {
            // Obtener las validaciones
            $validation = [
                'numeroEntero' => [
                    'data' => $id_compra,
                    'type' => 'number',
                    'variable' => 'id_compra',
                    'message' => 'Ingrese un número entero en'
                ]
            ];


            ValidarDatos::validar($validation);



            $params = [':id_compra' => $id_compra];
            $resultado_consulta = $this->compraModel->delete($params); //se realiza la consulta SQL 
            $this->returnResponse($resultado_consulta); //se retorna respuesta como JSON

        }
    }

    public function getDatosCompras()
    {

        $datos_compras_mes = $this->compraModel->getComprasDelMes();

        $total_mes_actual = $datos_compras_mes['total_mes_actual'];
        $total_mes_pasado = $datos_compras_mes['total_mes_pasado'];
        $porcentaje_crecimiento = $datos_compras_mes['porcentaje_crecimiento'];

        $direccion = $porcentaje_crecimiento >= 0 ? 'up' : 'down';

        $datos_compras = [
            'total_mes_actual' => $total_mes_actual,
            'total_mes_pasado' => $total_mes_pasado,
            'porcentaje' => round($porcentaje_crecimiento, 0),
            'direccion' => $direccion
        ];


        // Consulta para obtener el número total de productos con stock crítico
        $datos_stock_critico = $this->compraModel->getstockCritico();

        // Obtener el número de productos con stock crítico
        $total_critico = intval($datos_stock_critico['total_critico']);


        $response = [
            'estatus' => true,
            'datos_compras' => $datos_compras,
            'datos_stock_critico' => $total_critico
        ];

        $this->returnResponse($response); //se retorna respuesta como JSON

    }

    public function getUltimasCompras()
    {
        // Últimas compras en los últimos dias 
        $datos_ultimas_compras = $this->compraModel->getUltimasCompras();

        if ($datos_ultimas_compras === false) {
            $respuesta = ['estatus' => false, 'mensaje' => 'No hay datos'];
            $this->returnResponse($respuesta);
        }
        $respuesta = ['estatus' => true, 'datos' => $datos_ultimas_compras];
        $this->returnResponse($respuesta);
    }

    public function registrar_compra()
    {

        $this->view->loadView("compras/registro_compra");
    }


    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'c.fecha_compra',
            'c.numero_factura',
            'c.total',
            'p.nombre AS nombre_proveedor',
            'p.apellidoPaterno AS apellido_paterno',
            'p.apellidoMaterno AS apellido_materno',
            'p.nombre_empresa',
            'p.telefono AS telefono_proveedor',
            'p.email AS email_proveedor'
        ];

        $table = "compras c";
        $joins = "INNER JOIN proveedores p ON c.id_proveedor = p.id_proveedor";
        $id_compra = "c.id_compra";

        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_compra, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new ComprasPDF();
            $pdf->generarPDFCatalogo($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "ReporteCompras");
        } else {
            exit();
        }
    }


}

<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\paginacion\Paginator;
use src\utils\validation\ValidarDatos;
use src\models\VentaModel;
use src\services\GestionVentas;
use src\utils\pdf\FacturaPDF;
use src\models\ProductoModel;
use src\utils\pdf\VentasPDF;
use src\utils\excel\ExcelExporter;
use src\utils\validation\Validar_datos_venta;

class VentaController extends Controller
{

    private $ventaModel;
    private $productoModel;

    public function __construct()
    {
        parent::__construct();
        $this->ventaModel = new VentaModel();
        $this->productoModel = new ProductoModel();
    }

    public function index()
    {
        $this->view->loadView("ventas/index");
    }

    public function registro()
    {
        $this->view->loadView("ventas/registro");
    }

    public function create()
    {

        $this->validarCsrf(); //validar csrf


        $data = array();
        $id_caja = $this->request->getPost('idCaja');
        $id = $this->request->getPost('idCliente');
        $dineroRecibido = $this->request->getPost('dineroRecibido');
        $cambio = $this->request->getPost('cambio');
        $total = $this->request->getPost('totalVenta');
        $tipoComprobante = $this->request->getPost('tipoComprobante');



        if ($id == 0) {
            $id = 1; // Default: Público en General
            if ($tipoComprobante == "factura") {
                $this->returnResponse(['estatus' => false, 'mensaje' => 'No se puede otorgar una factura a  público en general']);
            }
        }
        $data = [$id, $dineroRecibido, $total, $id_caja, $tipoComprobante];
        $datos = ValidarDatos::validarDatosNoVacios($data);

        if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
            $this->returnResponse(['estatus' => false, 'mensaje' => 'Faltan datos para crear la venta']);
        }

        $validations = Validar_datos_venta::getValidations(
            $id_caja,          
            $id,               
            $dineroRecibido,   
            $cambio,           
            $total,            
            $tipoComprobante   
        );
        ValidarDatos::validar($validations); //validar datos

        if (GestionVentas::verificarVentaActiva() == false) {
            // no existe una venta activa, enviar respuesta como JSON al cliente 
            $this->returnResponse(['estatus' => false, 'mensaje' => 'No existe una venta activa']);
        }
        $productos = GestionVentas::obtenerProductosVenta();
        $datos_pago = GestionVentas::obtenerResumenVenta();


        $codigo_venta = GestionVentas::generarCodigoVenta();
        // Parámetros para crear la venta
        $params = [
            'id_caja' => $id_caja,
            'codigo_venta' => $codigo_venta,
            'id_cliente' => $id, // Asumiendo que tienes la ID del cliente en la sesión
            'subtotal' => str_replace(',', '', $datos_pago['subtotal']),
            'iva' => str_replace(',', '', $datos_pago['iva']),
            'total' => str_replace(',', '', $datos_pago['total']),
            'productos' => $productos,
            'tipo_comprobante' => $tipoComprobante
        ];

        $resultado_consulta = $this->ventaModel->crear($params);

        if ($resultado_consulta['estatus']) {
            $param_id_venta = [':id_venta' => $resultado_consulta['id_venta']];

            $datosVenta = $this->ventaModel->getVenta($param_id_venta);
            $resultado_consulta['datosVenta'] = $datosVenta['datos_venta'];
            GestionVentas::eliminarVenta(); // Limpiar los datos de venta
            $this->returnResponse($resultado_consulta);
        } else {
            // enviar respuesta como JSON al cliente 
            $this->returnResponse($resultado_consulta);
        }


    }


    public function loadVentas()
    {

        $columns = [
            'v.id_venta',
            'v.fecha_venta', 
            'v.subtotal', 
            'v.iva', 
            'v.total', 
            'c.nombre',
            'c.apellidoPaterno',
            'c.apellidoMaterno',
            'v.estado'
        ];



        $extraColumns = ["CONCAT(c.nombre, ' ' , c.apellidoPaterno, ' ' , c.apellidoMaterno) as nombre_cliente"];
        $table = "ventas v";
        $tablaJoinCliente = "clientes c";
        $joins = "JOIN $tablaJoinCliente ON v.id_cliente = c.idCliente";

        $id_venta = "v.id_venta";


        // Instancia de paginación
        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($columns, $table, $id_venta, $joins, [], $extraColumns);
        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function delete()
    {
        $response = array();
        $id = $this->request->getPost('id');
        $data = [$id];

        $datos = ValidarDatos::validarDatosNoVacios($data);

        if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
            $response = array('estatus' => false, 'mensaje' => 'Faltan datos');
            $this->returnResponse($response); //se retorna respuesta como JSON
        } else {
            $validations = [

                'numerosEnteros' => [
                    'data' => $id,
                    'type' => 'number',
                    'variable' => 'id_proveedor',
                    'message' => 'Ingrese un numero entero en'
                ]
            ];

            ValidarDatos::validar($validations);

            $params = [':id' => $id];
            $resultado_consulta = $this->ventaModel->delete($params); //se realiza la consulta SQL

            if ($resultado_consulta > 0) { //si elimino
                $response = array('estatus' => true, 'mensaje' => 'El registro de la venta fue eliminado!');
                $this->returnResponse($response); //se retorna respuesta como JSON
            } else {
                $response = array('estatus' => false, 'mensaje' => 'El registro de la venta no fue eliminado');
                $this->returnResponse($response); //se retorna respuesta como JSON
            }
        }
    }

    public function get_venta()
    {

        $id = $this->request->getPost('id');
        $data = [$id];
        $datos = ValidarDatos::validarDatosNoVacios($data);
        if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
            $response = array('estatus' => false, 'mensaje' => 'Faltan datos para obtener la venta');
            $this->returnResponse($response); //se retorna respuesta como JSON
        } else {
            $validations = [

                'numerosEnteros' => [
                    'data' => $id,
                    'type' => 'number',
                    'variable' => 'id_entrega',
                    'message' => 'Solo se admite un numero entero en:'
                ]
            ];

            ValidarDatos::validar($validations);



            $params = [
                ':id_venta' => $id
            ];
            // Ejecutar la consulta
            $resultado_consulta = $this->ventaModel->getVenta($params);


            $this->returnResponse($resultado_consulta);
        }
    }

    public function ver_datos_factura()
    {
        $id = $this->request->getGet('id');
        $data = [$id];
        $datos = ValidarDatos::validarDatosNoVacios($data);

        if ($datos === false) { 
            $response = array('estatus' => false, 'mensaje' => 'Faltan datos para ver los datos de la factura');
            $this->returnResponse($response); 
        } else {
            $validations = [
                'numerosEnteros' => [
                    'data' => $id,
                    'type' => 'number',
                    'variable' => 'id_entrega',
                    'message' => 'Solo se admite un número entero en:'
                ]
            ];

            ValidarDatos::validar($validations);


            $params = [':id_venta' => $id];
            // Ejecutar la consulta
            $resultado_consulta = $this->ventaModel->getVenta($params);

            if (!$resultado_consulta['datos_venta'] || empty($resultado_consulta['datos_venta'])) {
                $response = array('estatus' => false, 'mensaje' => 'No se encontró la venta');
                $this->returnResponse($response);
                return;
            }


            // Crear instancia y generar PDF
            $pdf = new FacturaPDF();
            $pdf_document = $pdf->ver_datos_factura($resultado_consulta['datos_venta']);
            $pdf_document->Output('nota_compra.pdf', 'I');
        }
    }

    

    public function gestionar_venta()
    {

        $accion = $this->request->getPost('accion');
        $idProducto = $this->request->getPost('idProducto');
        $cantidad = $this->request->getPost('cantidad');
        $cantidad = max(1, (int) $cantidad); // Si la cantidad es 0 o menor, se establece en 1.
        // Validar datos según la acción
        if (in_array($accion, ['agregar', 'incrementar', 'decrementar'])) {
            $validations = [
                'numerosEnteros' => [
                    'data' => ['idProducto' => $idProducto, 'cantidad' => $cantidad],
                    'type' => 'numbers_data',
                    'message' => 'Ingrese un numero entero en'
                ]
            ];
            ValidarDatos::validar($validations);
        } elseif (in_array($accion, ['eliminar'])) {
            $validations = [
                'numeroEntero' => [
                    'data' => $idProducto,
                    'type' => 'number',
                    'variable' => 'idProducto',
                    'message' => 'Ingrese un numero entero en'
                ]
            ];
            ValidarDatos::validar($validations);
        }

        $respuestaJson = [];
        switch ($accion) {
            case 'agregar':
                $params = [':id' => $idProducto];
                $datos_producto = $this->productoModel->getProducto($params);

                if (!empty($datos_producto)) {
                    $respuestaJson = GestionVentas::agregarProducto($datos_producto, $cantidad);
                    $respuestaJson['accion'] = 'agregar';
                } else {
                    $respuestaJson = ['estatus' => false, 'mensaje' => 'No hay registro del producto!'];
                }
                break;

            case 'eliminar':
                $eliminado = GestionVentas::eliminarProducto($idProducto);
                $respuestaJson['estatus'] = $eliminado;
                $respuestaJson['mensaje'] = $eliminado ? '' : 'No se eliminó el producto de la venta!';
                break;

            case 'vaciar':
                if (GestionVentas::verificarVentaActiva() == false) {
                    $response = array('estatus' => false, 'mensaje' => 'No existe una venta activa');
                    $this->returnResponse($response); //se retorna respuesta como JSON
                } else {
                    $vaciado = GestionVentas::eliminarVenta();
                    $respuestaJson['estatus'] = $vaciado;
                    $respuestaJson['mensaje'] = $vaciado ? '' : 'No se eliminaron los productos!';
                }
                break;

            case 'incrementar':
                $respuestaJson = GestionVentas::aumentarCantidadProducto($idProducto, $cantidad);

                break;

            case 'decrementar':
                $respuestaJson = GestionVentas::disminuirCantidadProducto($idProducto, $cantidad);

                break;

            default:
                $respuestaJson = ['estatus' => false, 'mensaje' => 'Acción no válida'];
                break;
        }

        // Obtener datos de la venta
        // if ($respuestaJson['estatus']) {
        $respuestaJson['datos_producto'] = GestionVentas::obtenerProductosVenta();
        $respuestaJson['resumenVenta'] = GestionVentas::obtenerResumenVenta();
        //  }

        $this->returnResponse($respuestaJson);
    }

    public function getDatosVentas()
    {



        $datos_total_ventas = $this->ventaModel->getDatosVentas();


        $totalHoy = floatval($datos_total_ventas['total_hoy']);
        $totalAyer = floatval($datos_total_ventas['total_ayer']);


        if ($totalAyer > 0) {
            $porcentaje = (($totalHoy - $totalAyer) / $totalAyer) * 100;
        } else {
            // Si no hubo ventas ayer
            if ($totalHoy > 0) {
                $porcentaje = 100; // Asumimos un 100% de incremento si hoy hay ventas.
            } else {
                $porcentaje = 0; // Si no hay ventas hoy, se mantiene 0%.
            }
        }


        $direccion = $porcentaje >= 0 ? "up" : "down";


        $datos_ventas = [
            "total_hoy" => $totalHoy, 
            "porcentaje" => round($porcentaje, 2),
            "direccion" => $direccion
        ];

        /*consulta de transacciones*/

        $datos_total_transacciones = $this->ventaModel->getDatosTransacciones();

        $totalHoy = floatval($datos_total_transacciones['total_hoy']);
        $totalAyer = floatval($datos_total_transacciones['total_ayer']);
        // Diferencia
        $diferencia = $totalHoy - $totalAyer;
        $direccion = $diferencia >= 0 ? 'up' : 'down';

        $datos_transacciones = [
            'total_hoy' => $totalHoy,
            'diferencia' => abs($diferencia),
            'direccion' => $direccion
        ];
        /*consulta total productos vendidos*/

        $datos_total_productos_vendidos = $this->ventaModel->getDatosProductosVendidos();

        $totalHoy = $datos_total_productos_vendidos['productos_hoy'];
        $totalAyer = $datos_total_productos_vendidos['productos_ayer'];
        // Diferencia
        $diferencia = $totalHoy - $totalAyer;
        $direccion = $diferencia >= 0 ? 'up' : 'down';

        $datos_productos_vendidos = [
            'total_hoy' => $totalHoy,
            'diferencia' => abs($diferencia),
            'direccion' => $direccion
        ];
        /* consulta ticket promedio*/

        $datos_ticketPromedio = $this->ventaModel->getTicketPromedio();
        $totalHoyTicket = floatval($datos_ticketPromedio['ticket_promedio_hoy']);
        $totalAyerTicket = floatval($datos_ticketPromedio['ticket_promedio_ayer']);

        // Cálculo del porcentaje de cambio en ticket promedio
        if ($totalAyerTicket > 0) {
            $porcentajeTicket = (($totalHoyTicket - $totalAyerTicket) / $totalAyerTicket) * 100;
        } else {
            if ($totalHoyTicket > 0) {
                $porcentajeTicket = 100; // Si hoy hay ticket promedio 
            } else {
                $porcentajeTicket = 0; // Ningún ticket promedio
            }
        }

        $direccionTicket = $porcentajeTicket >= 0 ? 'up' : 'down';

        $datos_ticket_promedio = [
            "ticket_promedio_hoy" => $totalHoyTicket,
            "porcentaje" => round($porcentajeTicket, 2),
            "direccion" => $direccionTicket
        ];

        $response = array(
            'estatus' => true,
            'datos_ventas' => $datos_ventas,
            'datos_transacciones' => $datos_transacciones,
            'datos_productos_vendidos' => $datos_productos_vendidos,
            'datos_ticket_promedio' => $datos_ticket_promedio,
        );

        $this->returnResponse($response);
    }



     public function getUltimasVentasHoraActual()
    {
        /* ultimas ventas hora actual*/
        $datos_ultimas_ventas = $this->ventaModel->getUltimasVentasHoraActual();

        if ($datos_ultimas_ventas === false) {
            $response = array('estatus' => false, 'mensaje' => 'No hay datos');
            $this->returnResponse($response);
        }
        $response = array('estatus' => true, 'datos' => $datos_ultimas_ventas);
        $this->returnResponse($response);

    }

    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'v.codigo_venta',
            'v.fecha_venta',
            'v.hora_venta',
            'v.subtotal',
            'v.iva',
            'v.total',
            'v.estado',
            'v.tipo_comprobante',
            'v.id_cliente',
            'c.nombre AS nombre_cliente',
            'c.apellidoPaterno AS apellido_paterno',
            'c.apellidoMaterno AS apellido_materno',
            'c.email AS email_cliente',
            'c.telefono AS telefono_cliente'
        ];

        $table = "ventas v";
        $joins = "INNER JOIN clientes c ON v.id_cliente = c.idCliente";
        $id_venta = "v.id_venta";

        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_venta, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new VentasPDF();
            $pdf->generarPDFVentas($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "ReporteVentas");
        } else {
            exit();
        }
    }

    public function mostrar_ventas_mensuales()
    {



        // Consultar ventas mensuales
        $query = "SELECT DATE_FORMAT(fecha_venta, '%Y-%m') AS mes, 
                         SUM(total) AS ventas_totales, 
                         COUNT(*) AS numero_ventas 
                  FROM ventas 
                  WHERE estado = 'Pagado' 
                    AND YEAR(fecha_venta) = YEAR(CURDATE())  -- Filtra solo el año actual
                  GROUP BY mes 
                  ORDER BY mes";

        $params = [];
        $resultado_consulta = $this->ventaModel->mostrar($query, $params);

        // Preparar los datos para Chart.js
        $labels = [];
        $ventas_totales = [];
        $numero_ventas = [];
        if ($resultado_consulta) {


            foreach ($resultado_consulta as $row) {
                $labels[] = $row['mes'];
                $ventas_totales[] = $row['ventas_totales'];
                $numero_ventas[] = $row['numero_ventas'];
            }
        }




        // Preparar la respuesta JSON
        $respuestaJson = [
            'labels' => $labels,
            'ventas_totales' => $ventas_totales,
            'numero_ventas' => $numero_ventas
        ];
        // Retornar la respuesta
        $this->returnResponse($respuestaJson);
    }


    public function mostrarVentasPorCategoria()
    {

        $resultado_consulta = $this->ventaModel->mostrarVentasPorCategoria();

        if ($resultado_consulta) {
            $this->returnResponse([
                'estatus' => true,
                'datos' => $resultado_consulta
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No hay datos!'
            ]);
        }






    }

}
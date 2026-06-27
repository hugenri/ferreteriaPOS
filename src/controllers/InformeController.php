<?php

namespace src\controllers;

use src\core\Controller;
use src\models\InformeModel;
use src\utils\excel\ExcelExporter;
use src\core\Seguridad;


class InformeController extends Controller
{
    protected $informeModel;

    public function __construct()
    {
        parent::__construct();
        $this->informeModel = new InformeModel();
    }

    public function index()
    {
        $this->view->loadView("informes/index");
    }

    public function margen_ganancia()
    {
        //verificar entradas antes de cualquier procesamiento
        $seguridad = Seguridad::verificarEntradas();
        if (!$seguridad['safe']) {

            $this->returnResponse([
                'success' => false,
                'mensaje' => "se detecto una posible riesgo a la seguridad",
                'data' => [],
                'pagination' => []
            ]);
        }

        $params = [
            'fecha_inicio' => $this->request->getPost('fecha_inicio') ?? '',
            'fecha_fin' => $this->request->getPost('fecha_fin') ?? '',
            'registros_por_pagina' => $this->request->getPost('registros_por_pagina') ?? 10,
            'pagina' => $this->request->getPost('pagina') ?? 1
        ];
        $resultado = $this->informeModel->getInformeMargenGanancia($params);

        $this->returnResponse([
            'success' => true,
            'data' => $resultado['data'],
            'pagination' => $resultado['pagination']
        ]);
    }

    public function rotacion()
    {
        //verificar entradas antes de cualquier procesamiento
        $seguridad = Seguridad::verificarEntradas();
        if (!$seguridad['safe']) {

            $this->returnResponse([
                'success' => false,
                'mensaje' => "se detecto una posible riesgo a la seguridad",
                'data' => [],
                'pagination' => []
            ]);
        }

        $params = [
            'fecha_inicio' => $this->request->getPost('fecha_inicio'),
            'fecha_fin' => $this->request->getPost('fecha_fin'),
            'registros_por_pagina' => $this->request->getPost('registros_por_pagina') ?? 10,
            'pagina' => $this->request->getPost('pagina') ?? 1
        ];

        $resultado = $this->informeModel->getInformeRotacion($params);

        $this->returnResponse([
            'success' => true,
            'data' => $resultado['data'],
            'pagination' => $resultado['pagination']
        ]);
    }

    public function top_clientes()
    {
        //verificar entradas antes de cualquier procesamiento
        $seguridad = Seguridad::verificarEntradas();
        if (!$seguridad['safe']) {

            $this->returnResponse([
                'success' => false,
                'mensaje' => "se detecto una posible riesgo a la seguridad",
                'data' => [],
                'pagination' => []
            ]);
        }

        $params = [
            'fecha_inicio' => $this->request->getPost('fecha_inicio'),
            'fecha_fin' => $this->request->getPost('fecha_fin'),
            'registros_por_pagina' => $this->request->getPost('registros_por_pagina') ?? 10,
            'pagina' => $this->request->getPost('pagina') ?? 1
        ];

        $resultado = $this->informeModel->getInformeClientesMasCompras($params);

        $this->returnResponse([
            'success' => true,
            'data' => $resultado['data'],
            'pagination' => $resultado['pagination']
        ]);
    }

    public function ventas_proveedor()
    {
        //verificar entradas antes de cualquier procesamiento
        $seguridad = Seguridad::verificarEntradas();
        if (!$seguridad['safe']) {

            $this->returnResponse([
                'success' => false,
                'mensaje' => "se detecto una posible riesgo a la seguridad",
                'data' => [],
                'pagination' => []
            ]);
        }

        $params = [
            'fecha_inicio' => $this->request->getPost('fecha_inicio'),
            'fecha_fin' => $this->request->getPost('fecha_fin'),
            'registros_por_pagina' => $this->request->getPost('registros_por_pagina') ?? 10,
            'pagina' => $this->request->getPost('pagina') ?? 1
        ];

        $resultado = $this->informeModel->getInformeVentasPorProveedor($params);

        $this->returnResponse([
            'success' => true,
            'data' => $resultado['data'],
            'pagination' => $resultado['pagination']
        ]);
    }

    public function exportar()
    {
        //verificar entradas antes de cualquier procesamiento
        $seguridad = Seguridad::verificarEntradas();
        if (!$seguridad['safe']) {

            throw new \Exception('Acceso denegado');
        }

        $action = $this->request->getPost('action');

        $params = [
            'fecha_inicio' => $this->request->getPost('fecha_inicio'),
            'fecha_fin' => $this->request->getPost('fecha_fin'),
            'registros_por_pagina' => $this->request->getPost('registros_por_pagina') ?? 10,
            'pagina' => $this->request->getPost('pagina') ?? 1,
            'campo' => $this->request->getPost('campo') ?? ''
        ];

        $datos_consulta = null;
        $nombreArchivo = '';

        switch ($action) {
            case 'proveedores':
                $datos_consulta = $this->informeModel->getInformeVentasPorProveedor($params);
                $nombreArchivo = "Proveedores";
                break;

            case 'clientes':
                $datos_consulta = $this->informeModel->getInformeClientesMasCompras($params);
                $nombreArchivo = "Clientes";
                break;

            case 'rotacion':
                $datos_consulta = $this->informeModel->getInformeRotacion($params);
                $nombreArchivo = "Rotacion_Inventario";
                break;

            case 'margenGanancia':
                $datos_consulta = $this->informeModel->getInformeMargenGanancia($params);
                $nombreArchivo = "Margen_Ganancia";
                break;

            default:
                throw new \Exception('Acción no válida');
        }

        if ($datos_consulta && isset($datos_consulta['data'])) {
            $datos = $datos_consulta['data'];
            $excel = new ExcelExporter();
            $excel->exportToExcel($datos, $nombreArchivo);
        } else {
            throw new \Exception('No se pudieron obtener los datos');
        }
    }

    /**
     * Obtener detalle completo de un cliente
     */
   
    public function detalle_ventas_cliente()
    {
        //verificar entradas antes de cualquier procesamiento
        $seguridad = Seguridad::verificarEntradas();
        if (!$seguridad['safe']) {

            $this->returnResponse([
                'success' => false,
                'mensaje' => "se detecto una posible riesgo a la seguridad",
                'data' => [
                    'cliente' => [],
                    'historial_compras' => [],
                    'productos_favoritos' => []
                ],
            ]);
        }

        $idCliente = $this->request->getPost('id_cliente');
        if (empty($idCliente)) {
            return $this->returnResponse([
                'success' => false,
                'message' => 'ID de cliente requerido'
            ]);
        }

        $detalle = $this->informeModel->getDetalleCliente(['id_cliente' => $idCliente]);
        $historial = $this->informeModel->getHistorialComprasCliente(['id_cliente' => $idCliente]);
        $favoritos = $this->informeModel->getProductosFavoritosCliente(['id_cliente' => $idCliente]);

        return $this->returnResponse([
            'success' => true,
            'data' => [
                'cliente' => $detalle,
                'historial_compras' => $historial,
                'productos_favoritos' => $favoritos
            ]
        ]);
    }

}
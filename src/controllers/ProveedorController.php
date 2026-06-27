<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\validation\ValidarDatos;
use src\models\ProveedorModel;
use src\utils\paginacion\Paginator;
use src\utils\validation\Validacion_datos_entrada_proveedor;
use src\utils\pdf\ProveedoresPDF;
use src\utils\excel\ExcelExporter;

class ProveedorController extends Controller
{
    protected $proveedorModel;

    public function __construct()
    {
        parent::__construct();
        $this->proveedorModel = new ProveedorModel();
    }

    public function index()
    {
        $this->view->loadView("proveedores/index");
    }

    public function create()
    {
        $this->validarCsrf(); //validar csrf

        // Obtener datos del formulario
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $apellidoP = ucfirst(strtolower($this->request->getPost('apellidoPaterno')));
        $apellidoM = ucfirst(strtolower($this->request->getPost('apellidoMaterno')));
        $email = $this->request->getPost('email');
        $telefono = $this->request->getPost('telefono');
        $nombreEmpresa = ucfirst(strtolower($this->request->getPost('nombre_empresa')));

        // Validar datos no vacíos
        $data = [$nombre, $apellidoP, $apellidoM, $email, $telefono, $nombreEmpresa];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Validaciones específicas
        $validations = Validacion_datos_entrada_proveedor::getValidaciones(
            $nombre,
            $apellidoP,
            $apellidoM,
            $nombreEmpresa,
            $email,
            $telefono
        );
        ValidarDatos::validar($validations);

        // Verificar si el email ya existe
        $verificar_email = $this->proveedorModel->existsByEmail($email);
        if ($verificar_email) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El email ya está registrado. Intente con otro email.'
            ]);
        }

        // Configurar el modelo con los datos
        $this->proveedorModel
            ->setNombre($nombre)
            ->setApellidoPaterno($apellidoP)
            ->setApellidoMaterno($apellidoM)
            ->setEmail($email)
            ->setTelefono($telefono)
            ->setNombreEmpresa($nombreEmpresa);

        // Crear proveedor
        $resultado_consulta = $this->proveedorModel->create();

        if ($resultado_consulta > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Proveedor registrado con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El proveedor no se pudo registrar!'
            ]);
        }
    }

    public function edit()
    {
        $this->validarCsrf(); //validar csrf


        // Obtener datos del formulario
        $id = $this->request->getPost('id');
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $apellidoP = ucfirst(strtolower($this->request->getPost('apellidoPaterno')));
        $apellidoM = ucfirst(strtolower($this->request->getPost('apellidoMaterno')));
        $email = $this->request->getPost('email');
        $telefono = $this->request->getPost('telefono');
        $nombreEmpresa = ucfirst(strtolower($this->request->getPost('nombre_empresa')));

        // Validar datos no vacíos
        $data = [$id, $nombre, $apellidoP, $apellidoM, $email, $telefono, $nombreEmpresa];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Validaciones específicas
        $validations = Validacion_datos_entrada_proveedor::getValidaciones(
            $nombre,
            $apellidoP,
            $apellidoM,
            $nombreEmpresa,
            $email,
            $telefono,
            $id
        );
        ValidarDatos::validar($validations);

        // Verificar si el email ya existe en otro proveedor
        $verificar_email = $this->proveedorModel->existsByEmail($email, $id);

        if ($verificar_email) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El email ya está registrado en otro proveedor'
            ]);
        }

        // Configurar el modelo con los datos
        $this->proveedorModel
            ->setIdProveedor($id)
            ->setNombre($nombre)
            ->setApellidoPaterno($apellidoP)
            ->setApellidoMaterno($apellidoM)
            ->setEmail($email)
            ->setTelefono($telefono)
            ->setNombreEmpresa($nombreEmpresa);

        // Actualizar proveedor
        $result = $this->proveedorModel->update();

        if ($result > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Datos del proveedor actualizados con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se actualizaron los datos!'
            ]);
        }
    }

    public function loadProveedores()
    {
        $columns = [
            'id_proveedor',
            'nombre',
            'apellidoPaterno',
            'apellidoMaterno',
            'email',
            'telefono',
            'nombre_empresa'
        ];
        $table = "proveedores";
        $idProveedor = 'id_proveedor';
        $joins = "";
        $extraColumns = ["estado"];

        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($columns, $table, $idProveedor, $joins, [], $extraColumns);

        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function delete()
    {
        $this->validarCsrf(); //validar csrf
        $id = $this->request->getPost('id');

        if (!ValidarDatos::validarDatosNoVacios([$id])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos para eliminar el proveedor'
            ]);
        }

        // Validación del ID
        $validations = [
            'numerosEnteros' => [
                'data' => $id,
                'type' => 'number',
                'variable' => 'id_proveedor',
                'message' => 'Ingrese un número entero en'
            ]
        ];
        ValidarDatos::validar($validations);

        // Eliminar proveedor
        $resultado_consulta = $this->proveedorModel->setIdProveedor($id)->delete();


        $this->returnResponse($resultado_consulta);

    }

    public function cambiar_estado_proveedor()
    {
        $this->validarCsrf(); //validar csrf

        $id = $this->request->getPost('id_proveedor');
        $nuevoEstado = $this->request->getPost('nuevo_estado');

        if (!ValidarDatos::validarDatosNoVacios([$id, $nuevoEstado])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos para cambiar el estado del proveedor'
            ]);
        }

        // Validaciones
        $validations = [
            'numerosEnteros' => [
                'data' => $id,
                'type' => 'number',
                'variable' => 'id_proveedor',
                'message' => 'Ingrese un número entero en'
            ],
            'estado' => [
                'data' => $nuevoEstado,
                'type' => 'letters',
                'variable' => 'nuevo_estado',
                'message' => 'Ingrese un estado válido'
            ]
        ];
        ValidarDatos::validar($validations);

        // Cambiar estado usando el modelo
        $result = $this->proveedorModel->setIdProveedor($id)->setEstado($nuevoEstado)->updateStatus();

        if ($result > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Estado del proveedor actualizado con éxito!',
                'estado' => $nuevoEstado
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El estado del proveedor no se pudo actualizar'
            ]);
        }
    }

    public function getProveedores()
    {
        $data = $this->proveedorModel->getAll();

        if (!empty($data)) {
            $this->returnResponse([
                'estatus' => true,
                'datos' => $data
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No hay datos!'
            ]);
        }
    }

    public function getproveedoresActivos()
    {

        // Ejecutar la consulta
        $datos_proveedores = $this->proveedorModel->getproveedoresActivos();

        $response = [
            'estatus' => true,
            'total_proveedores' => $datos_proveedores['total_proveedores'],
            'nuevos_este_mes' => $datos_proveedores['nuevos_este_mes']
        ];

        $this->returnResponse($response); //se retorna respuesta como JSON

    }


    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'p.nombre',
            'p.apellidoPaterno',
            'p.apellidoMaterno',
            'p.email',
            'p.telefono',
            'p.nombre_empresa',
            'p.estado',
            'p.fecha_registro'
        ];

        $table = "proveedores p";
        $joins = ""; // No hay joins necesarios para proveedores
        $id_proveedor = "p.id_proveedor";

        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_proveedor, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new ProveedoresPDF();
            $pdf->generarPDFCatalogo($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "CatalogoProveedores");
        } else {
            exit();
        }
    }

}
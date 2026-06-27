<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\validation\ValidarDatos;
use src\core\Session;
use src\core\ReCaptcha;
use src\models\ClienteModel;
use src\utils\paginacion\Paginator;
use src\utils\validation\Validacion_datos_entrada_cliente;
use src\utils\pdf\ClientesPDF;
use src\utils\excel\ExcelExporter;

class ClienteController extends Controller
{
    protected $clienteModel;

    public function __construct()
    {
        parent::__construct();
        $this->clienteModel = new ClienteModel();
    }

    public function index()
    {
        $this->view->loadView("clientes/index");
    }

    public function create()
    {

        $this->validarCsrf(); //validar csrf

        // Obtener los datos del formulario
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $apellidoP = ucfirst(strtolower($this->request->getPost('apellidoPaterno')));
        $apellidoM = ucfirst(strtolower($this->request->getPost('apellidoMaterno')));
        $rfc = $this->request->getPost('rfc');
        $calle = ucfirst(strtolower($this->request->getPost('calle')));
        $numero = $this->request->getPost('numero');
        $colonia = ucfirst(strtolower($this->request->getPost('colonia')));
        $municipio = ucfirst(strtolower($this->request->getPost('municipio')));
        $estado = ucfirst(strtolower($this->request->getPost('estado')));
        $cp = $this->request->getPost('cp');
        $telefono = $this->request->getPost('telefono');
        $email = $this->request->getPost('email');

        // Validar datos no vacíos
        $data = [
            $nombre,
            $apellidoP,
            $apellidoM,
            $calle,
            $numero,
            $colonia,
            $municipio,
            $estado,
            $cp,
            $telefono,
            $email,
            $rfc
        ];

        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Obtener las validaciones
        $validations = Validacion_datos_entrada_cliente::getValidaciones(
            $nombre,
            $apellidoP,
            $apellidoM,
            $calle,
            $colonia,
            $numero,
            $cp,
            $municipio,
            $estado,
            $telefono,
            $email,
            $rfc
        );
        ValidarDatos::validar($validations);

        // Verificar si el email ya existe 
        $cliente_existe = $this->clienteModel->verificarCliente($email);
        if (!empty($cliente_existe)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Un cliente ya se tiene registrado con el email que proporcionaste!'
            ]);
        }

        // Configurar el modelo con los datos
        $this->clienteModel
            ->setNombre($nombre)
            ->setApellidoPaterno($apellidoP)
            ->setApellidoMaterno($apellidoM)
            ->setCalle($calle)
            ->setNumero($numero)
            ->setColonia($colonia)
            ->setMunicipio($municipio)
            ->setEstado($estado)
            ->setCp($cp)
            ->setTelefono($telefono)
            ->setEmail($email);

        // Agregar RFC solo si tiene valor
        if (!empty($rfc)) {
            $this->clienteModel->setRfc($rfc);
        }
        $id_consulta = $this->clienteModel->create();

        if ($id_consulta > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'El cliente fue registrado con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se pudo registrar el cliente!'
            ]);
        }
    }

    public function loadClientes()
    {
        $columns = [
            'idCliente',
            'nombre',
            'apellidoPaterno',
            'apellidoMaterno',
            'rfc',
            'calle',
            'numero',
            'colonia',
            'municipio',
            'estado',
            'cp',
            'telefono',
            'email'
        ];
        $table = "clientes";
        $idCliente = 'idCliente';

        $paginator = new Paginator($this->request);
        $extraWhere = ["idCliente != 1"];
        $output = $paginator->paginate($columns, $table, $idCliente, "", $extraWhere);

        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function update()
    {


        $this->validarCsrf(); //validar csrf

        // Actualización completa (desde administración)
        $id = $this->request->getPost('id');
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $apellidoP = ucfirst(strtolower($this->request->getPost('apellidoPaterno')));
        $apellidoM = ucfirst(strtolower($this->request->getPost('apellidoMaterno')));
        $rfc = $this->request->getPost('rfc');
        $telefono = $this->request->getPost('telefono');
        $email = $this->request->getPost('email');
        $calle = ucfirst(strtolower($this->request->getPost('calle')));
        $numero = $this->request->getPost('numero');
        $colonia = ucfirst(strtolower($this->request->getPost('colonia')));
        $municipio = ucfirst(strtolower($this->request->getPost('municipio')));
        $estado = ucfirst(strtolower($this->request->getPost('estado')));
        $cp = $this->request->getPost('cp');

        // Validaciones
        $data = [
            $id,
            $nombre,
            $apellidoP,
            $apellidoM,
            $rfc,
            $telefono,
            $email,
            $calle,
            $numero,
            $colonia,
            $municipio,
            $estado,
            $cp,
            $rfc
        ];

        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario para actualizar el cliente'
            ]);
        }

        $validations = Validacion_datos_entrada_cliente::getValidaciones(
            $nombre,
            $apellidoP,
            $apellidoM,
            $calle,
            $colonia,
            $numero,
            $cp,
            $municipio,
            $estado,
            $telefono,
            $email,
            $rfc,
            $id
        );
        ValidarDatos::validar($validations);

        // Verificar que el email no esté en uso por otro cliente
        $email_registrado = $this->clienteModel->emailExisteEnOtroCliente($email, $id);

        if ($email_registrado) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El correo electrónico ya está registrado en otro cliente.'
            ]);
        }

        $resultado_consulta = $this->clienteModel
            ->setIdCliente($id)->
            setNombre($nombre)->
            setApellidoPaterno($apellidoP)->
            setApellidoMaterno($apellidoM)->
            setRfc($rfc)->
            setTelefono($telefono)->
            setCalle($calle)->
            setNumero($numero)->
            setColonia($colonia)->
            setMunicipio($municipio)->
            setEstado($estado)->
            setCp($cp)->
            setEmail($email)->
            update();



        if ($resultado_consulta) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Los datos del cliente fueron actualizados con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Los datos no fueron actualizados!'
            ]);
        }
    }

    public function delete()
    {

        $this->validarCsrf(); //validar csrf

        $id = $this->request->getPost('id');

        if (!ValidarDatos::validarDatosNoVacios([$id])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos'
            ]);
        }

        $validations = [
            'numerosEnteros' => [
                'data' => $id,
                'type' => 'number',
                'variable' => 'id_cliente',
                'message' => 'Ingrese un número entero en'
            ]
        ];
        ValidarDatos::validar($validations);

        $resultado_consulta = $this->clienteModel->setIdCliente($id)->delete();


        $this->returnResponse($resultado_consulta);

    }

     public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'c.nombre',
            'c.apellidoPaterno',
            'c.apellidoMaterno',
            'c.rfc',
            'c.calle',
            'c.numero',
            'c.colonia',
            'c.municipio',
            'c.cp',
            'c.telefono',
            'c.email',
            'c.estado',
            'DATE_FORMAT(c.created_at, "%d/%m/%Y") AS fecha_registro'
        ];

        $table = "clientes c";
        $joins = ""; // No hay joins necesarios para clientes
        $id_cliente = "c.idCliente";
        $whereExtra = ["c.idCliente != 1"];


        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_cliente, $joins, $whereExtra, []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new ClientesPDF();
            $pdf->generarPDFCatalogo($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "CatalogoClientes");
        } else {
            exit();
        }
    }

}
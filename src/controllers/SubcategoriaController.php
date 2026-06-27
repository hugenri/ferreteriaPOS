<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\paginacion\Paginator;
use src\utils\validation\ValidarDatos;
use src\models\SubcategoriaModel;
use src\utils\pdf\SubcategoriasPDF;
use src\utils\excel\ExcelExporter;

class SubcategoriaController extends Controller
{

    private $subcategoriaModels;

    public function __construct()
    {
        parent::__construct();
        $this->subcategoriaModels = new SubcategoriaModel();
    }

    public function index()
    {
        $this->view->loadView("subcategorias/index");
    }

    public function create()
    {

        $this->validarCsrf(); //validar csrf

        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $id_categoria = $this->request->getPost('categoria');

        $data = [$nombre, $id_categoria];

        $datos = ValidarDatos::validarDatosNoVacios($data);



        if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
            $respuestaJson = ['estatus' => false, 'mensaje' => 'Faltan datos en el formulario'];
            $this->returnResponse($respuestaJson);
        } else {
            $validations = [
                'letras' => [
                    'data' => $nombre,
                    'type' => 'letters',
                    'variable' => 'nombre',
                    'message' => 'Solo se permiten letras en'
                ],

                'longitud' => [
                    'data' => $nombre,
                    'type' => 'length',
                    'variable' => 'nombre',
                    'message' => 'La longitud debe ser entre 7 y 40 caracteres en',
                    'options' => ['min' => 7, 'max' => 40]
                ],
                'numerosEnteros' => [
                    'data' => $id_categoria,
                    'type' => 'number',
                    'variable' => 'id_categoria',
                    'message' => 'Ingrese un numero entero en'
                ]
            ];

            ValidarDatos::validar($validations);


            // Verificar si la subcategoría ya existe
            $verificarSubcategoria = $this->subcategoriaModels->existeSubcategoriaPorNombre($nombre);

            if ($verificarSubcategoria === true) {
                $respuestaJson = ['estatus' => false, 'mensaje' => 'Ya existe una subcategoría con ese nombre registada'];
                $this->returnResponse($respuestaJson);

            }


            // Llamar a la función de creación en el modelo
            $resultado_consulta = $this->subcategoriaModels
                ->setNombre($nombre)
                ->setIdCategoria($id_categoria)
                ->create();

            if ($resultado_consulta > 0) {
                // Si se registro correctamente
                $respuestaJson = ['estatus' => true, 'mensaje' => 'Subcategoría registrada con exito!'];
                $this->returnResponse($respuestaJson);
            } else {
                // Si se registro correctamente
                $respuestaJson = ['estatus' => false, 'mensaje' => 'La Subcategoría no se pudo registrar!'];
                $this->returnResponse($respuestaJson);
            }
        }
    }


    public function loadSubcategorias()
    {

        $columns = [
            's.id_subcategoria',
            's.id_categoria',
            's.nombre AS nombre_subcategoria',
            'c.nombre AS nombre_categoria'
        ];
        $table = "subcategorias s";
        $tablaJoinCategoria = "categorias c";
        $joins = "JOIN $tablaJoinCategoria ON s.id_categoria = c.id_categoria";

        $id_subcategoria = "s.id_subcategoria";


        // Instancia de paginación
        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($columns, $table, $id_subcategoria, $joins);

        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function getSubcategorias()
    {
        $response = array();
        $id = $this->request->getPost('id');

        $data = [$id];

        $datos = ValidarDatos::validarDatosNoVacios($data);

        if ($datos === false) { // Verificar que los datos enviados por POST tengan un valor.
            $respuestaJson = ['estatus' => false, 'mensaje' => 'Faltan datos en el formulario'];
            $this->returnResponse($respuestaJson);
        } else {

            $validations = [
                'numerosEnteros' => [
                    'data' => $id,
                    'type' => 'number',
                    'variable' => 'id_categoria',
                    'message' => 'Ingrese un numero entero en'
                ]
            ];

            ValidarDatos::validar($validations);

            $datos = $this->subcategoriaModels
                ->setIdCategoria($id)
                ->getSubcategorias(); // Se hace la consulta a la BD

            if (!empty($datos)) {
                $response = ['estatus' => true, 'datos' => $datos];
                $this->returnResponse($response); // Se retorna respuesta como JSON
            } else {
                // Si no hay datos
                $response = ['estatus' => false, 'mensaje' => 'No existen subcategorias registradas para la categoria seleccionada.'];
                $this->returnResponse($response); // Se retorna respuesta como JSON
            }
        }
    }

    public function update()
    {
        $this->validarCsrf(); //validar csrf

        $response = array();

        $id = $this->request->getPost('id');
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $id_categoria = $this->request->getPost('categoria');

        $data = [$id, $nombre, $id_categoria];

        $datos = ValidarDatos::validarDatosNoVacios($data);

        if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
            $response = ['estatus' => false, 'mensaje' => 'Faltan datos en el formulario'];
            $this->returnResponse($response);
        } else {

            $validations = [
                'letras' => [
                    'data' => $nombre,
                    'type' => 'letters',
                    'variable' => 'nombre',
                    'message' => 'Solo se permiten letras en'
                ],
                'longitud' => [
                    'data' => $nombre,
                    'type' => 'length',
                    'variable' => 'nombre',
                    'message' => 'La longitud debe ser entre 7 y 40 caracteres en',
                    'options' => ['min' => 7, 'max' => 40]
                ],
                'numerosEnteros' => [
                    'data' => ['id' => $id, 'id_categoria' => $id_categoria],
                    'type' => 'numbers_data',
                    'message' => 'Ingrese un numero entero en'
                ]
            ];

            ValidarDatos::validar($validations);

            // Verificar si la subcategoría ya existe

            $verificarSubcategoria = $this->subcategoriaModels->existeSubcategoriaPorNombre($nombre, $id);

            if ($verificarSubcategoria === true) {
                $respuestaJson = ['estatus' => false, 'mensaje' => 'Ya existe una subcategoría con ese nombre registada'];
                $this->returnResponse($respuestaJson);

            }


            $resultado_consulta = $this->subcategoriaModels
                ->setIdSubcategoria($id)
                ->setNombre($nombre)
                ->setIdCategoria($id_categoria)
                ->update();//se hace la consulta a la BD

            if ($resultado_consulta > 0) {
                // Si se registro correctamente 
                $response = ['estatus' => true, 'mensaje' => 'Datos de la subcategoría actualizados con éxito!'];
                $this->returnResponse($response);
            } else {
                // Si no se registro correctamente
                $response = ['estatus' => false, 'mensaje' => 'No se actualizaron los datos de la subcategoría!'];
                $this->returnResponse($response);//se retorna respuesta como JSON
            }


        }

    }

    public function delete()
    {
        $this->validarCsrf(); //validar csrf

        $id = $this->request->getPost('id');

        $data = [$id];

        $datos = ValidarDatos::validarDatosNoVacios($data);

        if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
            $respuestaJson = ['success' => false, 'message' => 'Faltan datos en el formulario'];
            $this->returnResponse($respuestaJson);//se retorna respuesta como JSON
        } else {

            $validations = [
                'numerosEnteros' => [
                    'data' => $id,
                    'type' => 'number',
                    'variable' => 'id',
                    'message' => 'Ingrese un numero entero en'
                ]
            ];

            ValidarDatos::validar($validations);


            $resultado_consulta = $this->subcategoriaModels
                ->setIdSubcategoria($id)
                ->delete(); //se realiza la consulta SQL a MYSQL


            $this->returnResponse($resultado_consulta);//se retorna respuesta como JSON

        }
    }

    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            's.nombre',
            's.id_categoria',
            'c.nombre AS nombre_categoria'
        ];

        $table = "subcategorias s";
        $joins = "LEFT JOIN categorias c ON s.id_categoria = c.id_categoria";
        $id_subcategoria = "s.id_subcategoria";

        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_subcategoria, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new SubcategoriasPDF();
            $pdf->generarPDFSubcategorias($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "Datos Subcategorias");
        } else {
            exit();
        }
    }
}
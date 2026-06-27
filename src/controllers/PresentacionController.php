<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\paginacion\Paginator;
use src\utils\validation\ValidarDatos;
use src\models\PresentacionModel;
use src\utils\pdf\PresentacionesPDF;
use src\utils\excel\ExcelExporter;

class PresentacionController extends Controller
{

  private $presentacionModels;

  public function __construct()
  {
    parent::__construct();
    $this->presentacionModels = new PresentacionModel();
  }


  public function index()
  {
    $this->view->loadView("presentaciones/index");
  }

  public function create()
  {
    $this->validarCsrf(); //validar csrf

    $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
    $nombre_corto = ucfirst(strtolower($this->request->getPost('nombre_corto')));
    $descripcion = ucfirst(strtolower($this->request->getPost('descripcion')));

    $data = [$nombre, $nombre_corto, $descripcion];

    $datos = ValidarDatos::validarDatosNoVacios($data);


    if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
      $respuestaJson = ['estatus' => false, 'mensaje' => 'Faltan datos en el formulario'];
      $this->returnResponse($respuestaJson);
    } else {

      $validations = [
        'nombre' => [
          'data' => $nombre,
          'type' => 'letters',
          'variable' => 'nombre',
          'message' => 'Solo se permiten letras en'
        ],

        'longitudnombre' => [
          'data' => $nombre,
          'type' => 'length',
          'variable' => 'nombre',
          'message' => 'La longitud debe ser entre 4 y 15 caracteres en',
          'options' => ['min' => 4, 'max' => 15]
        ],
        'nombreCorto' => [
          'data' => $nombre_corto,
          'type' => 'letters',
          'variable' => 'nombre_corto',
          'message' => 'Solo se permiten letras en'
        ],
        'longitudNombreCorto' => [
          'data' => $nombre_corto,
          'type' => 'length',
          'variable' => 'nombre_corto',
          'message' => 'La longitud debe ser entre 2 y 4 caracteres en',
          'options' => ['min' => 2, 'max' => 4]
        ],

        'longitudDescripcion' => [
          'data' => $descripcion,
          'type' => 'length',
          'variable' => 'descripcion',
          'message' => 'La longitud debe ser entre 10 y 155 caracteres en',
          'options' => ['min' => 10, 'max' => 155]
        ]
      ];

      ValidarDatos::validar($validations);

      $existePresentacion = $this->presentacionModels->existePresentacionPorNombre($nombre);

      if ($existePresentacion) {
        $respuestaJson = ['estatus' => false, 'mensaje' => 'El nombre de la presentación ya se encuentra registrada!'];
        $this->returnResponse($respuestaJson);
      }

      $resultado_consulta = $this->presentacionModels
        ->setNombre($nombre)
        ->setNombreCorto($nombre_corto)
        ->setDescripcion($descripcion)
        ->create();

      if ($resultado_consulta > 0) {
        // Si se registro correctamente
        $respuestaJson = ['estatus' => true, 'mensaje' => 'Presentación registrada con exito!'];
        $this->returnResponse($respuestaJson);
      } else {
        // Si no se registro correctamente
        $respuestaJson = ['estatus' => false, 'mensaje' => 'La Presentación no se pudo registrar!'];
        $this->returnResponse($respuestaJson);
      }
    }
  }


  public function show()
  {
    /*arreglo de las columnas a mostrar en la tabla */
    $columns = ['id_presentacion', 'nombre', 'nombre_corto', 'descripcion'];
    /* Nombre de la tabla */
    $table = "presentaciones";
    $id_presentacion = 'id_presentacion';


    // Instancia de paginación
    $paginator = new Paginator($this->request);
    $output = $paginator->paginate($columns, $table, $id_presentacion);

    echo json_encode($output, JSON_UNESCAPED_UNICODE);
  }



  public function update()
  {

    $this->validarCsrf(); //validar csrf  
    $id_presentacion = $this->request->getPost('id');
    $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
    $nombre_corto = ucfirst(strtolower($this->request->getPost('nombre_corto')));
    $descripcion = ucfirst(strtolower($this->request->getPost('descripcion')));

    $data = [$nombre, $nombre_corto, $descripcion, $id_presentacion];

    $datos = ValidarDatos::validarDatosNoVacios($data);

    if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
      $respuestaJson = ['estatus' => false, 'mensaje' => 'Faltan datos en el formulario'];
      $this->returnResponse($respuestaJson);
    } else {


      $validations = [
        'nombre' => [
          'data' => $nombre,
          'type' => 'letters',
          'variable' => 'nombre',
          'message' => 'Solo se permiten letras en'
        ],

        'longitudNombre' => [
          'data' => $nombre,
          'type' => 'length',
          'variable' => 'nombre',
          'message' => 'La longitud debe ser entre 4 y 15 caracteres en',
          'options' => ['min' => 4, 'max' => 15]
        ],
        'idPresentacion' => [
          'data' => $id_presentacion,
          'type' => 'number',
          'variable' => 'id_presentacion',
          'message' => 'Ingrese un numero entero en'
        ],
        'NombreCorto' => [
          'data' => $nombre_corto,
          'type' => 'letters',
          'variable' => 'nombre_corto',
          'message' => 'Solo se permiten letras en'
        ],
        'longitudNombreCorto' => [
          'data' => $nombre_corto,
          'type' => 'length',
          'variable' => 'nombre_corto',
          'message' => 'La longitud debe ser entre 2 y 4 caracteres en',
          'options' => ['min' => 2, 'max' => 4]
        ],

        'longitudDescripcion' => [
          'data' => $descripcion,
          'type' => 'length',
          'variable' => 'descripcion',
          'message' => 'La longitud debe ser entre 10 y 155 caracteres en',
          'options' => ['min' => 10, 'max' => 155]
        ]
      ];

      ValidarDatos::validar($validations);

      $existePresentacion = $this->presentacionModels->existePresentacionPorNombre($nombre, $id_presentacion);

      if ($existePresentacion) {
        $respuestaJson = ['estatus' => false, 'mensaje' => 'El nombre de la presentación ya se encuentra registrada!'];
        $this->returnResponse($respuestaJson);
      }

      $resultado_consulta = $this->presentacionModels
        ->setNombre($nombre)
        ->setNombreCorto($nombre_corto)
        ->setDescripcion($descripcion)
        ->setIdPresentacion($id_presentacion)
        ->update();

      if ($resultado_consulta > 0) {
        // Si se actualizó correctamente
        $respuestaJson = ['estatus' => true, 'mensaje' => 'La Presentación se actualizó con exito!'];
        $this->returnResponse($respuestaJson);
      } else {
        // Si no se actualizó correctamente
        $respuestaJson = ['estatus' => false, 'mensaje' => 'La Presentación no se pudo actualizar!'];
        $this->returnResponse($respuestaJson);
      }
    }
  }

  public function delete()
  {

    $this->validarCsrf(); //validar csrf
    $id_presentacion = $this->request->getPost('id');


    $data = [$id_presentacion];

    $datos = ValidarDatos::validarDatosNoVacios($data);

    if ($datos === false) { //para verificar que los datos enviados por POST tenga un valor.
      $respuestaJson = ['estatus' => false, 'mensaje' => 'Faltan datos para procesar la solicitud'];
      $this->returnResponse($respuestaJson);
    } else {


      $validations = [
        'IdPresentacion' => [
          'data' => $id_presentacion,
          'type' => 'number',
          'variable' => 'id_presentacion',
          'message' => 'Ingrese un numero entero en'
        ]
      ];

      ValidarDatos::validar($validations);

      $resultado_consulta = $this->presentacionModels
        ->setIdPresentacion($id_presentacion)
        ->delete();

      $this->returnResponse($resultado_consulta);
    }
  }

  public function getUnidadesMedida()
  {

    $resultado_consulta = $this->presentacionModels->getUnidadesMedida();
    if (!empty($resultado_consulta)) {
      $response = ['estatus' => true, 'datos' => $resultado_consulta];
      $this->returnResponse($response); //se retorna respuesta como JSON

    } else {
      // Si no hay datos
      $response = ['estatus' => false, 'mensaje' => 'No hay datos!'];
      $this->returnResponse($response); //se retorna respuesta como JSON
    }
  }

  public function exportar()
  {
    $action = $this->request->getPost('action');

    $columns = [
      'p.nombre',
      'p.nombre_corto',
      'p.descripcion'
    ];

    $table = "presentaciones p";
    $joins = ""; // No hay joins necesarios para presentaciones
    $id_presentacion = "p.id_presentacion";

    $paginator = new Paginator($this->request);
    $data = $paginator->paginate($columns, $table, $id_presentacion, $joins, [], []);

    if ($action == "pdf" && !empty($data)) {
      $pdf = new PresentacionesPDF();
      $pdf->generarPDFPresentaciones($data);
    } elseif ($action == "excel" && !empty($data)) {
      $exel = new ExcelExporter();
      $exel->exportToExcel($data, "Presentaciones");
    } else {
      exit();
    }
  }

}

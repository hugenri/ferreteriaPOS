<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\validation\ValidarDatos;
use src\utils\files\UploadImage;
use src\utils\files\DeleteFile;
use src\models\CategoriaModel;
use src\utils\paginacion\Paginator;
use src\utils\pdf\CategoriasPDF;
use src\utils\excel\ExcelExporter;

class CategoriaController extends Controller
{
    protected $categoriaModel;

    public function __construct()
    {
        parent::__construct();
        $this->categoriaModel = new CategoriaModel();
    }

    public function index()
    {
        $this->view->loadView("categorias/index");
    }

    public function create()
    {
        $this->validarCsrf(); //validar csrf

        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $descripcion = $this->request->getPost('descripcion');

        // Validar datos
        $data = [$nombre, $descripcion];
        if (!ValidarDatos::validarDatosNoVacios($data) && !isset($_FILES['imagen'])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Validaciones específicas
        $validations = [
            'letrasNombre' => [
                'data' => $nombre,
                'type' => 'letters',
                'variable' => 'nombre',
                'message' => 'Solo se permiten letras en'
            ],
            'longitudNombre' => [
                'data' => $nombre,
                'type' => 'length',
                'variable' => 'nombre',
                'message' => 'La longitud debe ser entre 7 y 40 caracteres en',
                'options' => ['min' => 7, 'max' => 40]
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

        // Verificar si la categoría ya existe
        $existe_categoria = $this->categoriaModel->existsByNombre($nombre);
        if ($existe_categoria) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Ya existe una categoría con este nombre'
            ]);
        }

        // Subir imagen
        $filePath = "public/images/categorias";
        $uploadImage = new UploadImage();
        $image = $uploadImage->guardarImagen(
            $filePath,
            $_FILES['imagen']['name'],
            $_FILES['imagen']['tmp_name']
        );

        if ($image === false) {
            $this->returnResponse([
                "estatus" => false,
                'mensaje' => 'La imagen de la categoría no se pudo guardar en directorio'
            ]);
        }


        $resultado_consulta = $this->categoriaModel
            ->setNombre($nombre)
            ->setDescripcion($descripcion)
            ->setImagen($image)
            ->create();

        if ($resultado_consulta > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Categoría registrada con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'La categoría no se pudo registrar!'
            ]);
        }
    }

    public function loadCategorias()
    {
        $columns = ['id_categoria', 'nombre'];
        $extraColumns = ['imagen', 'descripcion'];
        $table = "categorias";
        $id_categoria = 'id_categoria';

        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($columns, $table, $id_categoria, "", [], $extraColumns);

        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function update()
    {
        $this->validarCsrf(); //validar csrf

        $id = $this->request->getPost('id');
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $descripcion = $this->request->getPost('descripcion');

        // Validar datos
        $data = [$id, $nombre, $descripcion];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Validaciones específicas
        $validations = [
            'letrasNombre' => [
                'data' => $nombre,
                'type' => 'letters',
                'variable' => 'nombre',
                'message' => 'Solo se permiten letras en'
            ],
            'longitudNombre' => [
                'data' => $nombre,
                'type' => 'length',
                'variable' => 'nombre',
                'message' => 'La longitud debe ser entre 5  y 40 caracteres en',
                'options' => ['min' => 5, 'max' => 40]
            ],
            'longitudDescripcion' => [
                'data' => $descripcion,
                'type' => 'length',
                'variable' => 'descripcion',
                'message' => 'La longitud debe ser entre 10 y 155 caracteres en',
                'options' => ['min' => 10, 'max' => 155]
            ],
            'numerosEnteros' => [
                'data' => $id,
                'type' => 'number',
                'variable' => 'id_categoria',
                'message' => 'Ingrese un número entero en'
            ]
        ];
        ValidarDatos::validar($validations);

        // Verificar si el nombre ya existe en otra categoría
        $existe_categoria = $this->categoriaModel
            ->existsByNombreExcludingId($nombre, $id);

        if ($existe_categoria) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Ya existe otra categoría con este nombre'
            ]);
        }

        // Verificar si se subió una nueva imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $filePath = "public/images/categorias/";
            $currentImageName = $this->request->getPost('hiddenNameImage');

            // Subir nueva imagen
            $uploadImage = new UploadImage();
            $imageName = $uploadImage->guardarImagen(
                $filePath,
                $_FILES['imagen']['name'],
                $_FILES['imagen']['tmp_name']
            );

            if ($imageName !== false) {
                // Eliminar imagen antigua
                if ($currentImageName) {
                    $deleteFile = new DeleteFile();
                    $file_path_image = $filePath . $currentImageName;
                    $resultado_eliminacion = $deleteFile->delete_File($file_path_image);

                    if ($resultado_eliminacion == false) {
                        $this->returnResponse([
                            'estatus' => false,
                            'mensaje' => "Hubo un error al eliminar el archivo anterior de la imagen de la categoría."
                        ]);
                    }
                }


                $resultado_consulta = $this->categoriaModel
                    ->setIdCategoria($id)
                    ->setNombre($nombre)
                    ->setDescripcion($descripcion)
                    ->setImagen($imageName)
                    ->update();
            } else {
                $this->returnResponse([
                    "estatus" => false,
                    'mensaje' => 'La imagen no se pudo guardar en el directorio'
                ]);
            }
        } else {

            $resultado_consulta = $this->categoriaModel
                ->setIdCategoria($id)
                ->setNombre($nombre)
                ->setDescripcion($descripcion)
                ->update();
        }

        if ($resultado_consulta > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Categoría actualizada con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'La Categoría no se pudo actualizar!'
            ]);
        }
    }

    public function delete()
    {
        $this->validarCsrf(); //validar csrf

        $id = $this->request->getPost('id');
        $imagen = $this->request->getPost('imagen');

        // Validar datos
        $data = [$id, $imagen];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Validaciones
        $validations = [
            'numerosEnteros' => [
                'data' => $id,
                'type' => 'number',
                'variable' => 'id_categoria',
                'message' => 'Ingrese un número entero en'
            ]
        ];
        ValidarDatos::validar($validations);

        // Eliminar categoría
        $resultado_consulta = $this->categoriaModel
            ->setIdCategoria($id)
            ->delete();

        // Eliminar imagen
        $file_path_image = "public/images/categorias/" . $imagen;
        $deleteFile = new DeleteFile();
        $delete = $deleteFile->delete_File($file_path_image);

        if ($delete == false) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => "El archivo de la imagen no se pudo eliminar."
            ]);
        }

        $this->returnResponse($resultado_consulta);
    }

    public function getCategorias()
    {
        $data = $this->categoriaModel->getCategorias();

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

    public function getCategoriaAndSubcategoria()
    {
        $data = $this->categoriaModel->getCategoriaAndSubcategoria();

        if (!empty($data)) {
            $this->returnResponse([
                'estatus' => true,
                'categorias' => $data
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No hay datos!'
            ]);
        }
    }

    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'cat.nombre',
            'cat.descripcion'
        ];

        $table = "categorias cat";
        $joins = ""; // No hay joins necesarios para categorías
        $id_categoria = "cat.id_categoria";

        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_categoria, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new CategoriasPDF();
            $pdf->generarPDFCatalogo($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "CatalogoCategorias");
        } else {
            exit();
        }
    }

}
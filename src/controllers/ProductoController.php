<?php

namespace src\controllers;

use src\core\Controller;
use src\utils\validation\ValidarDatos;
use src\utils\files\UploadImage;
use src\utils\files\DeleteFile;
use src\models\ProductoModel;
use src\utils\paginacion\Paginator;
use src\utils\paginacion\Paginator_catalogo_productos;
use src\utils\validation\Validacion_datos_entrada_producto;
use src\utils\pdf\CatalogoProductosPDF;
use src\utils\excel\ExcelExporter;

class ProductoController extends Controller
{
    protected $productoModel;

    public function __construct()
    {
        parent::__construct();
        $this->productoModel = new ProductoModel();
    }

    public function index()
    {
        $this->view->loadView("productos/index");
    }

    public function create()
    {
        $this->validarCsrf(); //validar csrf

        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $codigo = $this->request->getPost('codigo');
        $idSubcategoria = $this->request->getPost('subcategoria');
        $descripcion = $this->request->getPost('descripcion');
        $unidadMedida = $this->request->getPost('unidadMedida');

        // Validar datos
        $data = [$nombre, $codigo, $idSubcategoria, $descripcion, $unidadMedida];
        if (!ValidarDatos::validarDatosNoVacios($data) && !isset($_FILES['image'])) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Validaciones específicas
        $validations = Validacion_datos_entrada_producto::getValidaciones(
            $nombre,
            $descripcion,
            $codigo,
            $idSubcategoria,
            $unidadMedida
        );
        ValidarDatos::validar($validations);

        // Verificar si el nombre del producto ya existe registrado
        $producto_exite_nombre = $this->productoModel->existeNombreProducto($nombre);

        if ($producto_exite_nombre) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El nombre del producto esta registrado en otro producto'
            ]);
        }

        // Verificar si el código ya existe
        $codigo_registrado = $this->productoModel->existsByCodigo($codigo);

        if ($codigo_registrado) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El código del producto esta registrado en otro producto'
            ]);
        }

        // Subir imagen
        $filePath = "public/images/productos";
        $uploadImage = new UploadImage();
        $imageName = $uploadImage->guardarImagen(
            $filePath,
            $_FILES['image']['name'],
            $_FILES['image']['tmp_name']
        );

        if ($imageName === false) {
            $this->returnResponse([
                "estatus" => false,
                'mensaje' => 'La imagen del producto no se pudo guardar en directorio'
            ]);
        }

        // Registrar producto en la base de datos

        $resultado = $this->productoModel
            ->setIdSubcategoria($idSubcategoria)
            ->setCodigoProducto($codigo)
            ->setNombreProducto($nombre)
            ->setImageName($imageName)
            ->setDescripcion($descripcion)
            ->setIdPresentacion($unidadMedida)
            ->create();

        if ($resultado > 0) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'Producto registrado con éxito!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El producto no se pudo registrar!'
            ]);
        }
    }

    public function loadProductos()
    {
        $columns = [
            'p.id_producto',
            'p.codigo_producto',
            'p.nombre_producto',
            'p.costo',
            'p.precio_venta',
            's.nombre AS nombre_subcategoria'
        ];

        $extraColumns = [
            'p.imageName',
            'p.descripcion',
            's.id_subcategoria',
            'c.id_categoria',
            'c.nombre AS nombre_categoria',
            'COALESCE(p.stock, 0) AS stock',
            'p.estado',
            'p.descuento',
            'prt.id_presentacion',
            'prt.nombre AS unidad_medida'
        ];

        $table = "productos p";
        $joins = "JOIN subcategorias s ON p.id_subcategoria = s.id_subcategoria
                  JOIN categorias c ON s.id_categoria = c.id_categoria
                  LEFT JOIN presentaciones prt ON p.idPresentacion = prt.id_presentacion";
        $id_producto = "p.id_producto";

        $paginator = new Paginator($this->request);
        $output = $paginator->paginate($columns, $table, $id_producto, $joins, [], $extraColumns);

        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function edit()
    {
        $this->validarCsrf(); //validar csrf

        $id = $this->request->getPost('id');
        $nombre = ucfirst(strtolower($this->request->getPost('nombre')));
        $codigo = $this->request->getPost('codigo');
        $descripcion = $this->request->getPost('descripcion');
        $idSubcategoria = $this->request->getPost('subcategoria');
        $idPresentacion = $this->request->getPost('unidadMedida');

        // Validar datos
        $data = [$id, $nombre, $codigo, $descripcion, $idPresentacion, $idSubcategoria];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'Faltan datos en el formulario'
            ]);
        }

        // Validaciones específicas
        $validations = Validacion_datos_entrada_producto::getValidaciones(
            $nombre,
            $descripcion,
            $codigo,
            $idSubcategoria,
            $idPresentacion,
            $id
        );
        ValidarDatos::validar($validations);
        // Verificar si el nombre del producto ya esta registrado
        $producto_exite_nombre = $this->productoModel->existeNombreProducto($nombre, $id);

        if ($producto_exite_nombre) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El nombre del producto esta registrado en otro producto'
            ]);
        }

        // Verificar si el código ya existe
        $codigo_registrado = $this->productoModel->existsByCodigo($codigo, $id);

        if ($codigo_registrado) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El código del producto esta registrado en otro producto'
            ]);
        }

        // Verificar si hay nueva imagen
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $filePath = "public/images/productos/";
            $file_path_image = $filePath . $_POST['hiddenNameImage'];

            $uploadImage = new UploadImage();
            $imageName = $uploadImage->guardarImagen(
                $filePath,
                $_FILES['image']['name'],
                $_FILES['image']['tmp_name']
            );

            if ($imageName !== false) {
                // Usar método auxiliar
                $resultado = $this->productoModel
                    ->setIdProducto($id)
                    ->setCodigoProducto($codigo)
                    ->setNombreProducto($nombre)
                    ->setImageName($imageName)
                    ->setDescripcion($descripcion)
                    ->setIdPresentacion($idPresentacion)
                    ->setIdSubcategoria($idSubcategoria)
                    ->update();

                if ($resultado > 0) {
                    // Eliminar imagen antigua
                    $deleteFile = new DeleteFile();
                    $delete_result = $deleteFile->delete_File($file_path_image);

                    if ($delete_result == false) {
                        $this->returnResponse([
                            'estatus' => false,
                            'mensaje' => "El archivo no fue eliminado."
                        ]);
                    }

                    $this->returnResponse([
                        'estatus' => true,
                        'mensaje' => 'Producto actualizado con éxito!'
                    ]);
                } else {
                    $this->returnResponse([
                        'estatus' => false,
                        'mensaje' => 'El producto no se pudo actualizar!'
                    ]);
                }
            } else {
                $this->returnResponse([
                    "estatus" => false,
                    'mensaje' => 'La imagen del producto no se pudo guardar en directorio'
                ]);
            }
        } else {
            // Actualizar sin imagen 
            $resultado = $this->productoModel
                ->setIdProducto($id)
                ->setIdSubcategoria($idSubcategoria)
                ->setCodigoProducto($codigo)
                ->setNombreProducto($nombre)
                ->setDescripcion($descripcion)
                ->setIdPresentacion($idPresentacion)
                ->update();

            if ($resultado > 0) {
                $this->returnResponse([
                    'estatus' => true,
                    'mensaje' => 'Producto actualizado con éxito!'
                ]);
            } else {
                $this->returnResponse([
                    'estatus' => false,
                    'mensaje' => 'El producto no se pudo actualizar!'
                ]);
            }
        }


    }

    public function delete()
    {
        $this->validarCsrf(); //validar csrf
        $id = $this->request->getPost('id');
        $image = $_POST['image'];

        // Validar datos
        $data = [$id, $image];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'success' => false,
                'message' => 'Faltan datos en el formulario'
            ]);
        }

        // Validar si tiene relaciones
        if ($this->productoModel->tienecompras($id)) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'No se puede eliminar el producto porque está relacionado a ventas o compras'
            ]);
        }
        // Eliminar producto
        $params = [':id' => $id];
        $resultado = $this->productoModel
            ->setIdProducto($id)
            ->delete();

        // Eliminar imagen
        $file_path_image = "public/images/productos/" . $image;
        $deleteFile = new DeleteFile();
        $delete = $deleteFile->delete_File($file_path_image);

        if ($delete == false) {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => "El archivo de la imagen no se pudo eliminar."
            ]);
        }

        if ($resultado == true) {
            $this->returnResponse([
                'estatus' => true,
                'mensaje' => 'El producto fue eliminado!'
            ]);
        } else {
            $this->returnResponse([
                'estatus' => false,
                'mensaje' => 'El producto no se pudo eliminar'
            ]);
        }
    }

    public function cambiar_estado_producto()
    {
        $this->validarCsrf(); //validar csrf

        $idProducto = $this->request->getPost('id_producto');
        $nuevo_estado = $this->request->getPost('nuevo_estado');

        // Validar datos
        $data = [$idProducto, $nuevo_estado];
        if (!ValidarDatos::validarDatosNoVacios($data)) {
            $this->returnResponse([
                'success' => false,
                'message' => 'Faltan datos en el formulario'
            ]);
        }

        $resultado = $this->productoModel
            ->setIdProducto($idProducto)
            ->setEstado($nuevo_estado)
            ->cambiar_estado();

        $this->returnResponse($resultado);
    }

    public function update_discount()
    {
        $this->validarCsrf(); //validar csrf

        $idProducto = $this->request->getPost('id_producto');
        $descuento = $this->request->getPost('descuento');

        // Validar descuento
        if ($descuento < 0 || $descuento > 100) {
            $datos = ValidarDatos::validarDatosNoVacios([$idProducto, $descuento]);
        } else {
            $datos = ValidarDatos::validarDatosNoVacios([$idProducto]);
        }

        if ($datos === false) {
            $this->returnResponse([
                'success' => false,
                'message' => 'Faltan datos en el formulario'
            ]);
        }


        $resultado = $this->productoModel
            ->setIdProducto($idProducto)
            ->setDescuento($descuento)
            ->update_discount();

        $this->returnResponse($resultado);
    }

    public function exportar()
    {
        $action = $this->request->getPost('action');

        $columns = [
            'p.codigo_producto',
            'p.nombre_producto',
            'p.costo',
            'p.precio_venta',
            's.nombre AS nombre_subcategoria',
            'p.descripcion',
            'c.nombre AS nombre_categoria',
            'COALESCE(p.stock, 0) AS stock',
            'p.estado',
            'p.descuento',
            'prt.nombre AS unidad_medida'
        ];

        $table = "productos p";
        $joins = "JOIN subcategorias s ON p.id_subcategoria = s.id_subcategoria
                  JOIN categorias c ON s.id_categoria = c.id_categoria
                  LEFT JOIN presentaciones prt ON p.idPresentacion = prt.id_presentacion";
        $id_producto = "p.id_producto";

        $paginator = new Paginator($this->request);
        $data = $paginator->paginate($columns, $table, $id_producto, $joins, [], []);

        if ($action == "pdf" && !empty($data)) {
            $pdf = new CatalogoProductosPDF();
            $pdf->generarPDFCatalogo($data);
        } elseif ($action == "excel" && !empty($data)) {
            $exel = new ExcelExporter();
            $exel->exportToExcel($data, "CatalogoProductos");
        } else {
            exit();
        }
    }

    public function inventario()
    {
        $this->view->loadView("productos/inventario");
    }

    public function showCatalogoProductos()
    {
        $columns = [
            'p.id_producto',
            'p.codigo_producto',
            'p.nombre_producto',
            'p.costo',
            's.nombre AS nombre_subcategoria'
        ];

        $extraColumns = [
            'p.imageName',
            'p.descripcion',
            's.id_subcategoria',
            'c.id_categoria',
            'c.nombre AS nombre_categoria',
            'COALESCE(p.stock, 0) AS stock',
            'p.estado',
            'p.descuento',
            'FORMAT(p.precio_venta, 2) AS precio_venta',
            'prt.id_presentacion',
            'prt.nombre AS unidad_medida',
            'FORMAT(p.precio_venta * (1 - p.descuento / 100), 2) AS precio_con_descuento'
        ];

        $table = "productos p";
        $joins = "JOIN subcategorias s ON p.id_subcategoria = s.id_subcategoria
                  JOIN categorias c ON s.id_categoria = c.id_categoria
                  LEFT JOIN presentaciones prt ON p.idPresentacion = prt.id_presentacion";
        $id_producto = "p.id_producto";

        $whereExtra = [];
        $whereExtra[] = "EXISTS (SELECT 1 FROM detalles_compras dc WHERE dc.id_producto = p.id_producto)";
        $params = [];
        $id_subcategoria = $this->request->getPost('id_subcategoria');

        if ($id_subcategoria) {
            $whereExtra[] = "p.id_subcategoria = :id_subcategoria";
            $params[':id_subcategoria'] = $id_subcategoria;
        }

        $ordenar_producto = $this->request->getPost('ordenar_por');  // Valor por defecto

        if (empty($ordenar_producto)) {
            $ordenar_producto = "id_producto ASC";
        }
        $order_by = "ORDER BY p." . $ordenar_producto;

        $paginator_catalogo = new Paginator_catalogo_productos($this->request);
        $output = $paginator_catalogo->paginate(
            $columns,
            $table,
            $id_producto,
            $joins,
            $whereExtra,
            $extraColumns,
            $order_by,
            $params
        );

        echo json_encode($output, JSON_UNESCAPED_UNICODE);
    }

    public function getProductosStockCritico()
    {
        $datos_stock_critico = $this->productoModel->get_productos_stock_critico();

        if ($datos_stock_critico === false) {
            $response = [
                'estatus' => false,
                'mensaje' => 'Error al obtener stock crítico'
            ];
            $this->returnResponse($response);
        }

        $response = [
            'estatus' => true,
            'datos' => $datos_stock_critico,
            'total' => count($datos_stock_critico)
        ];
        $this->returnResponse($response);
    }

    public function mostarProductosMasVendidos()
    {

        // Obtener productos más vendidos
        $resultado_mas_vendidos = $this->productoModel->mostrar_productos_mas_vendidos();

        // Obtener productos menos vendidos
        $resultado_menos_vendidos = $this->productoModel->mostrar_productos_menos_vendidos();

        // Preparar la respuesta JSON
        $respuestaJson = [
            'mas_vendidos' => $resultado_mas_vendidos,
            'menos_vendidos' => $resultado_menos_vendidos
        ];
        // Retornar la respuesta
        $this->returnResponse($respuestaJson);
    }

    public function getDetalleProducto()
    {
        $idProducto = $this->request->getPost('id_producto');
        $DatosDetalleProducto = $this->productoModel
            ->setIdProducto($idProducto)
            ->getDetalleProducto();
        // Retornar la respuesta
        $this->returnResponse($DatosDetalleProducto);
    }

}


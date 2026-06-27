<?php
namespace src\utils\middleware;

class PermissionChecker
{

    // Definición de permisos por rol, controladores y métodos permitidos
    private $permissions = [
        'administrador' => [
            'AdminController' => ['index'],
            'LogoutController' => ['index'],
            'UsuarioController' => ['index', 'create', 'update', 'show', 'updateStatus', 'getUsers', 'exportar'],
            'ErrorController' => ['index'],
            'ProveedorController' => ['index', 'create', 'edit', 'delete', 'loadProveedores', 'getProveedores', 'cambiar_estado_proveedor', 'exportar'],
            'ProductoController' => [
                'index',
                'create',
                'edit',
                'delete',
                'loadProductos',
                'cambiar_estado_producto',
                'update_discount',
                'exportar',
                'inventario',
                'showCatalogoProductos',
                'mostarProductosMasVendidos',
                'getDetalleProducto'
            ],
            'ClienteController' => ['index', 'create', 'loadClientes', 'delete', 'update', 'exportar'],
            'CategoriaController' => ['index', 'loadCategorias', 'create', 'delete', 'update', 'getCategorias', 'getCategoriaAndSubcategoria', 'exportar'],
            'SubcategoriaController' => ['index', 'create', 'update', 'getSubcategorias', 'loadSubcategorias', 'delete', 'exportar'],
            'VentaController' => [
                'index',
                'loadVentas',
                'delete',
                'get_venta',
                'ver_datos_factura',
                'exportar',
                'mostrar_ventas_mensuales',
                'mostrarVentasPorCategoria',
                'ver_datos_factura',
                'gestionar_venta',
                'create',
                'registro',
            ],
            'CompraController' => ['index', 'create', 'show', 'showCompra', 'update', 'delete', 'getUltimasCompras', 'exportar', 'registrar_compra'],
            'CajaController' => ['index', 'create', 'delete', 'update', 'show', 'get_caja', 'get_caja_by_id', 'abrir_caja', 'changeStatus', 'cerrar_caja', 'exportar'],
            'PresentacionController' => ['index', 'create', 'delete', 'update', 'show', 'getUnidadesMedida', 'exportar'],
            'CajaMovimientoController' => ['exportar', 'showMovements', 'getMovimientosDeHoy', 'getHistorialCierreCaja'],
            'InformeController' => ['index', 'margen_ganancia', 'rotacion', 'top_clientes', 'ventas_proveedor', 'exportar', 'detalle_ventas_cliente'],
            'Compras2Controller' => ['index', 'create', 'show', 'update', 'registrar_compra']

        ],
        'ventas' => [
            'HomeController' => ['index'],
            'LogoutController' => ['index'],
            'ErrorController' => ['index'],
            'CategoriaController' => ['index', 'loadCategorias', 'getCategorias', 'getCategoriaAndSubcategoria'],
            'ClienteController' => ['index', 'create', 'loadClientes', 'delete', 'update'],
            'ProductoController' => ['index', 'loadProductos', 'vercatalogo', 'showCatalogoProductos'],
            'VentaController' => [
                'index',
                'loadVentas',
                'delete',
                'get_venta',
                'ver_datos_factura',
                'gestionar_venta',
                'create',
                'registro',
                'getDatosVentas',
                'getUltimasVentasHoraActual'
            ],
            'CajaController' => [
                'index',
                'show',
                'get_caja',
                'get_caja_by_id',
                'cerrar_caja',
                'getMovements',
                'get_cajas'
            ],
            'CajaMovimientoController' => ['showMovements', 'getMovimientosDeHoy', 'registrarMovimientoEnCaja']
        ],
        'compras' => [
            'HomeController' => ['index'],
            'LogoutController' => ['index'],
            'ErrorController' => ['index'],
            'ProveedorController' => ['index', 'create', 'edit', 'delete', 'loadProveedores', 'getProveedores', 'cambiar_estado_proveedor', 'getproveedoresActivos'],
            'ProductoController' => [
                'index',
                'create',
                'edit',
                'delete',
                'loadProductos',
                'cambiar_estado_producto',
                'update_discount',
                'exportar',
                'showCatalogoProductos',
                'inventario',
                'getProductosStockCritico',
                'getDetalleProducto'
            ],
            'CategoriaController' => ['index', 'loadCategorias', 'create', 'update', 'getCategorias', 'getCategoriaAndSubcategoria'],
            'SubcategoriaController' => ['index', 'create', 'update', 'getSubcategorias', 'loadSubcategorias'],
            'CompraController' => ['index', 'create', 'show', 'showCompra', 'update', 'getDatosCompras', 'getUltimasCompras', 'registrar_compra'],
            'PresentacionController' => ['index', 'create', 'update', 'show', 'getUnidadesMedida'],

        ],
        'public' => [
            'LoginController' => ['index', 'login'],
            'ErrorController' => ['index'],
            'UsuarioController' => ['solicitarRestablecerPassword', 'restablecer_password'],
        ]

    ];

    // Controladores predeterminados por rol
    private $defaultControllers = [
        'administrador' => 'AdminController',
        'ventas' => 'HomeController',
        'compras' => 'HomeController',
        'public' => 'LoginController'
    ];

    public function getController($segment)
    {
        $controller = [
            'proveedores' => 'ProveedorController',
            'clientes' => 'ClienteController',
            'usuarios' => 'UsuarioController',
            'productos' => 'ProductoController',
            'categorias' => 'CategoriaController',
            'subcategorias' => 'SubcategoriaController',
            'presentaciones' => 'PresentacionController',
            'ventas' => 'VentaController',
            'compras' => 'CompraController',
            'cajas' => 'CajaController',
            'informes' => 'InformeController',
            'admin' => 'AdminController',
            'error' => 'ErrorController',
            'login' => 'LoginController',
            'logout' => 'LogoutController',
            'home' => 'HomeController',
            'cajamovimientos' => 'CajaMovimientoController',
            'compras2' => 'Compras2Controller',
        ];

        $segment = strtolower($segment);

        return $controller[$segment] ?? null;
    }
    /**
     * Comprueba si un usuario tiene permiso para acceder a un controlador y método.
     *
     * @param string $userRole    El rol del usuario.
     * @param string $controller  El nombre del controlador al que se quiere acceder.
     * @param string $method      El nombre del método al que se quiere acceder.
     *
     * @return bool               Devuelve true si el usuario tiene permiso, false en caso contrario.
     */
    public function hasPermission($userRole, $controller, $method)
    {
        // Verifica si el rol del usuario está en el array de permisos
        if (isset($this->permissions[$userRole][$controller])) {
            // Verifica si el método está en la lista de métodos permitidos para ese controlador
            if (in_array($method, $this->permissions[$userRole][$controller])) {
                return true; // El usuario tiene permiso para acceder al método del controlador
            }
        }
        return false; // El usuario no tiene permiso para acceder al método del controlador
    }

    /**
     * Obtiene el controlador predeterminado para un rol de usuario.
     *
     * @param string $userRole    El rol del usuario.
     *
     * @return string|null        Devuelve el nombre del controlador predeterminado o null si no se encuentra.
     */
    public function getDefaultController($userRole)
    {
        // Verifica si el rol del usuario está en el array de controladores predeterminados
        if (isset($this->defaultControllers[$userRole])) {
            return $this->defaultControllers[$userRole];
        }
        return null; // No se encontró un controlador predeterminado para el rol del usuario
    }
}
?>
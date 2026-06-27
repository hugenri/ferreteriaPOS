<?php $titulo = 'Inventario de Productos'; ?>

<?php require_once __DIR__ . '/../layout/header_admin.php'; ?>

<style>
    /* Estilos para el modal de detalle de producto */
    .modal {
        z-index: 4000 !important;
    }

    .modal-backdrop {
        z-index: 3950 !important;
    }


    /* Mejoras visuales para el modal */
    #modalDetalleProducto .modal-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    }

    #modalDetalleProducto .badge {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        margin-right: 0.5rem;
    }

    #modalDetalleProducto .bg-light {
        border-left: 4px solid #0d6efd;
    }

    #modalDetalleProducto ul li i {
        margin-right: 0.5rem;
        width: 20px;
    }
</style>

</head>

<body class="d-flex flex-column min-vh-100">
    <?php require_once __DIR__ . '/../layout/menu_admin.php'; ?>

    <div class="contenido-inventario">


        <!--############################-->
        <div id="inventario" class="container">



            <div id="header-custom-inventario" class="mt-3">
                <div class="left">
                    <div class="store-info">
                        <button class="sidebar-toggle" onclick="abrirSidebar()">☰ Categorías</button>
                    </div>
                </div>
                <?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

                <div class="search-bar">
                    <input id="searchInput" class="validar-contenido" type="text" name="search"
                        placeholder="¿Qué estás buscando?" maxlength="50">
                    <button type="button" onclick="busquedaProducto()">🔍</button>
                </div>

            </div>

            <nav class="breadcrumb-container mt-2">
                <ol class="breadcrumb-custom">
                    <li>
                        <a href="<?= $_ENV['URL'] . $_SESSION['route'] . '/index'; ?>">
                            <i class="bi bi-house-door"></i> Inicio
                        </a>
                    </li>
                    <li>Inventario</li>
                    <li id="breadcrumb-categoria"></li>
                    <li id="breadcrumb-subcategoria" class="active"></li>
                </ol>
            </nav>


            <!-- Primera fila -->
            <div class="row g-4 mt-3">
                <div class="col-lg-8 col-md-6 col-sm-6 d-flex align-items-center">
                    <label for="numero-registros" class="me-2">Mostrar:</label>
                    <select name="numero-registros" id="numero-registros" class="form-select select-ancho">
                        <option value="5" selected>5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <div class="ms-2">Productos</div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6">
                    <select name="order-by" id="order-by" class="form-select">
                        <option value="" disabled selected>Ordenar por:</option>
                        <option value="precio_venta ASC">De menor a mayor precio</option>
                        <option value="precio_venta DESC">De mayor a menor precio</option>
                        <option value="stock ASC">De menor a mayor stock</option>
                        <option value="stock DESC">De mayor a menor stock</option>
                        <option value="descuento ASC">De menor a mayor descuento</option>
                        <option value="descuento DESC">De mayor a menor descuento</option>
                    </select>
                </div>

            </div>

            <div class="row mt-5">
                <!-- <h3 class=" mb-4">Productos</h3> -->
                <div id="productos-container" class="row">
                    <!-- Aquí se mostrarán los productos -->
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-lg-6 col-md-12 mb-2">
                    <p id="label-total"></p>
                </div>
                <div class="col-lg-6 col-md-12" id="nav-paginacion"></div>
                <input type="hidden" id="numero-pagina" value="1">
            </div>
        </div>





    </div>

    </div><!--fin contenedor principal-->



    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>


    <!-- ... (carga de los scripts ) ... -->
    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/popup.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/paginacion.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/inventario.js"></script>


    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>
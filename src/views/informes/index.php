<?php $titulo = 'Cajas'; ?>

<?php require_once __DIR__ . '/../layout/header_admin.php'; ?>
<style>
    .informe-card {
        transition: transform 0.3s, box-shadow 0.3s;
        cursor: pointer;
        height: 100%;
    }

    .informe-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .informe-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    /* Fondo oscuro */
    #modalInforme {
        display: none;
        position: fixed;
        z-index: 9999;
        padding-top: 60px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow-y: auto;
        background-color: rgba(0, 0, 0, 0.5);
    }

    /* Caja del modal */
    #modalInformeContenido {
        background: #fff;
        margin: auto;
        padding: 20px;
        border-radius: 6px;
        width: 90%;
        max-width: 1100px;
        box-shadow: 0 0 12px rgba(0, 0, 0, 0.2);
    }

    /* Botón cerrar */
    #modalCerrar {
        float: right;
        font-size: 24px;
        cursor: pointer;
    }
</style>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php
    require_once __DIR__ . '/../layout/menu_admin.php';
    ?>

    <div class="contenido-main">

        <div class="container-fluid mt-4">
            <div class="row mb-4" style="margin-top: 85px;">
                <div class="col-12">
                    <h2><i class="bi bi-file-earmark-bar-graph"></i> Informes</h2>
                    <p class="text-muted">Análisis detallados para la toma de decisiones estratégicas</p>
                </div>
            </div>

            <!-- Tarjetas de Informes -->
            <div class="row g-4">
                <!-- Informe 1: Margen de Ganancia -->
                <div class="col-md-6 col-lg-3">
                    <div class="card informe-card border-primary" onclick="cargarInforme('margen')">
                        <div class="card-body text-center">
                            <i class="bi bi-graph-up-arrow informe-icon text-primary"></i>
                            <h5 class="card-title">Margen de Ganancia</h5>
                            <p class="card-text">Analiza la rentabilidad por producto</p>
                        </div>
                    </div>
                </div>

                <!-- Informe 2: Rotación de Inventario -->
                <div class="col-md-6 col-lg-3">
                    <div class="card informe-card border-info" onclick="cargarInforme('rotacion')">
                        <div class="card-body text-center">
                            <i class="bi bi-arrow-repeat informe-icon text-info"></i>
                            <h5 class="card-title">Rotación de Inventario</h5>
                            <p class="card-text">Gestión de compras vs ventas</p>
                        </div>
                    </div>
                </div>

                <!-- Informe 3: Top Clientes -->
                <div class="col-md-6 col-lg-3">
                    <div class="card informe-card border-success" onclick="cargarInforme('clientes')">
                        <div class="card-body text-center">
                            <i class="bi bi-people-fill informe-icon text-success"></i>
                            <h5 class="card-title">Clientes</h5>
                            <p class="card-text">Clientes con más compras</p>
                        </div>
                    </div>
                </div>

                <!-- Informe 4: Ventas por Proveedor -->
                <div class="col-md-6 col-lg-3">
                    <div class="card informe-card border-warning" onclick="cargarInforme('proveedores')">
                        <div class="card-body text-center">
                            <i class="bi bi-truck informe-icon text-warning"></i>
                            <h5 class="card-title">Ventas por Proveedor</h5>
                            <p class="card-text">Rendimiento de proveedores</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenedor dinámico para cargar informes -->
            <div id="modalInforme">
                <div id="modalInformeContenido">
                    <div class="row">
                        <div class="col-12">
                            <button id="modalCerrar" class="btn-close-modal btn btn-danger" style="font-size: 15px;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                    <div id="contenidoModalInforme" class="mt-2"></div>
                </div>
                <?php include 'src/views/informes/filtro_informe.php'; ?>

            </div>


            <div id="contenedor-informe-proveedores" style="display:none;">
                <?php include 'src/views/informes/informe_proveedores.php'; ?>
            </div>

            <div id="contenedor-informe-rotacion" style="display:none;">
                <?php include 'src/views/informes/informe_rotacion.php'; ?>
            </div>

            <div id="contenedor-informe-clientes" style="display:none;">
                <?php include 'src/views/informes/informe_clientes.php'; ?>
            </div>

            <div id="contenedor-informe-margen" style="display:none;">
                <?php include 'src/views/informes/informe_margen_ganancia.php'; ?>
            </div>



        </div>
        <div id="alert-popup" class="divPopup">

        </div>
    </div><!--fin contenedor principal-->


    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";

    </script>


    <!-- ... (carga de los scripts ) ... -->
    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/inform.js"></script>
    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>
<?php $titulo = 'Administración'; ?>
<?php require_once __DIR__ . '/../layout/header_admin1.php'; ?>
<style>
  /* Estilos específicos para las pestañas del dashboard */
  .dashboard-tabs .nav-link {
    color: #495057;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid #9bc9f8ff;
    border-radius: 6px 6px 0 0;
  }

  .dashboard-tabs .nav-link.active {
    color: #0d6efd;
    font-weight: 600;
    background-color: #fff;
    border-bottom-color: #fff;
  }

  .dashboard-tabs .nav-link:hover {
    border-color: #e9ecef #e9ecef #dee2e6;
    color: #0d6efd;
  }

  /* Opcional: personalizar el borde inferior de la pestaña activa */
  .dashboard-tabs .nav-link.active {
    border-bottom-color: #ffffffff;
  }
</style>
</head>

<body class="d-flex flex-column min-vh-100">
  <?php
  require_once __DIR__ . '/../layout/menu_admin.php';
  ?>
  <div class="contenido-main"><!-- contenido main-->
    
    <div class="container border-bottom border-primary" style="margin-top: 75px;">
      <div class="row">
        <div class="col-md-12 text-end mb-4">
          <a href="<?= $_ENV['URL']; ?>productos/inventario" class="btn-inventario">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path
                d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
              </path>
              <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
              <line x1="12" y1="22.08" x2="12" y2="12"></line>
            </svg>
            Ver Inventario
          </a>
        </div>
      </div>
    </div>

    <div class="container mt-4">
      <!-- Pestañas de navegación -->
      <ul class="nav nav-tabs dashboard-tabs" id="dashboardTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="ventas-tab" data-bs-toggle="tab" data-bs-target="#ventas" type="button"
            role="tab" aria-controls="ventas" aria-selected="true">
            📊 Ventas Mensuales
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="productos-tab" data-bs-toggle="tab" data-bs-target="#productos" type="button"
            role="tab" aria-controls="productos" aria-selected="false">
            📦 Estadísticas de Productos
          </button>
        </li>
      </ul>

      <!-- Contenido de las pestañas -->
      <div class="tab-content" id="dashboardTabsContent">

        <!-- Pestaña 1: Ventas Mensuales -->
        <div class="tab-pane fade show active" id="ventas" role="tabpanel" aria-labelledby="ventas-tab">
          <div class="mt-4">
            <h3 class="text-center mb-4">Ventas Mensuales</h3>
            <div class="row">
              <!-- Columna 1: Ventas Totales -->
              <div class="col-lg-6 col-md-12 mb-4">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title text-center">Ventas Totales</h5>
                    <canvas id="ventasTotalesChart" width="300" height="150"></canvas>
                  </div>
                </div>
              </div>
              <!-- Columna 2: Número de Ventas -->
              <div class="col-lg-6 col-md-12 mb-4">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title text-center">Número de Ventas</h5>
                    <canvas id="numeroVentasChart" width="300" height="150"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pestaña 2: Estadísticas de Productos -->
        <div class="tab-pane fade" id="productos" role="tabpanel" aria-labelledby="productos-tab">
          <div class="mt-4">
            <h3 class="text-center mb-4">Estadísticas de Productos</h3>
            <div class="row">
              <!-- Productos Más Vendidos -->
              <div class="col-lg-6 col-md-12 mb-4">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title text-center">Productos más vendidos mes actual</h5>
                    <canvas id="chartMasVendidos" width="300" height="150"></canvas>
                  </div>
                </div>
              </div>

              <!-- Ventas por Categoría -->
              <div class="col-lg-6 col-md-12 mb-4">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title text-center">Ventas por Categoría</h5>
                    <canvas id="ventasPorCategoriaChart" width="300" height="150"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <script>
      const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>
  </div><!-- fin contenido main-->

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
  <script src="<?= $_ENV['URL']; ?>public/js/graficas_estadisticas.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>

</html>
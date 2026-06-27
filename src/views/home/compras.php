<div class="row mb-2">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center">

            <p class="text-muted mb-0">Bienvenido <?php echo $_SESSION['user']; ?> - Encargado de Compras - <span
                    id="current-date"></span></p>

        </div>
    </div>
    <div class="col-lg-4 text-end mb-4">
        <div class="d-flex gap-2">

            <a href="<?= $_ENV['URL']; ?>compras/registrar_compra" class="btn-venta">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                Nueva Compra
            </a>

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

<!-- Resumen de Compras -->
<div class="row mb-4">
    <div class="col-lg-4 col-md-3 mb-3">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-primary-gradient me-3">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <h6 class="card-title text-muted mb-1">Compras del Mes</h6>
                        <h3 id="compras-mes" class="mb-0"></h3>
                        <small id="comparacion-compras" class="text-success">
                            <i class="fas fa-arrow-up"></i>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--
    <div class="col-md-3 mb-3">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-warning-gradient me-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h6 class="card-title text-muted mb-1">Órdenes Pendientes</h6>
                        <h3 class="mb-0"></h3>
                        <small class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    -->

    <div class="col-lg-4 col-md-3 mb-3">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-danger-gradient me-3">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div>
                        <h6 class="card-title text-muted mb-1">Stock Crítico</h6>
                        <h3 id="stock_critico" class="mb-0"></h3>
                        <small id="estado_stock" class="text-danger">
                            <i class="fas fa-arrow-down"></i>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-3 mb-3">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-success-gradient me-3">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div>
                        <h6 class="card-title text-muted mb-1">Proveedores Activos</h6>
                        <h3 id="total_proveedores" class="mb-0"></h3>
                        <small id="proveedores_nuevos" class="text-success">
                            <i class="fas fa-check"></i>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sección de Alertas y Compras Recientes -->
<div class="row">
    <!-- Productos con Stock Crítico -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i> Stock Crítico
                </h5>
                <span class="badge bg-danger"></span>
            </div>
            <div class="card-body p-0">
                <div class="recent-purchases">
                    <div class="list-group list-group-flush">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Órdenes Pendientes -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i> Últimas Compras Realizadas
                </h5>
                <span class="badge bg-success">Completadas</span>
            </div>
            <div class="card-body p-0">
                <div class="recent-purchases">
                    <div id="compras-recientes" class="list-group list-group-flush">
                        <!-- Aquí se cargarán las compras -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
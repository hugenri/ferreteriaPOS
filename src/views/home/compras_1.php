<div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Bienvenido <?php echo $_SESSION['user']; ?> - Encargado de Compras - <span id="current-date"></span></p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm" onclick="showNewPurchaseModal()">
                            <i class="fas fa-plus me-1"></i> Nueva Compra
                        </button>
                        <button class="btn btn-primary refresh-btn" onclick="refreshData()">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen de Compras -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-primary-gradient me-3">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div>
                                <h6 class="card-title text-muted mb-1">Compras del Mes</h6>
                                <h3 id="compras-mes" class="mb-0">$45,230.00</h3>
                                <small id="comparacion-compras" class="text-success">
                                    <i class="fas fa-arrow-up"></i> +18% vs mes anterior
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-warning-gradient me-3">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h6 class="card-title text-muted mb-1">Órdenes Pendientes</h6>
                                <h3 class="mb-0">12</h3>
                                <small class="text-warning">
                                    <i class="fas fa-exclamation-triangle"></i> 3 urgentes
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-danger-gradient me-3">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div>
                                <h6 class="card-title text-muted mb-1">Stock Crítico</h6>
                                <h3 id="stock_critico" class="mb-0">8</h3>
                                <small id="estado_stock" class="text-danger">
                                    <i class="fas fa-arrow-down"></i> Requiere reposición
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-success-gradient me-3">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div>
                                <h6 class="card-title text-muted mb-1">Proveedores Activos</h6>
                                <h3 id="total_proveedores" class="mb-0">24</h3>
                                <small id="proveedores_nuevos" class="text-success">
                                    <i class="fas fa-check"></i> 2 nuevos este mes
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
                        <span class="badge bg-danger">8 productos</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="recent-purchases">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item low-stock-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-hammer text-danger fs-4"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="product-name">Martillo Stanley 16oz</div>
                                                <div class="stock-level mt-1">
                                                    <div class="stock-bar stock-critical" style="width: 15%"></div>
                                                </div>
                                                <small class="text-muted">Stock: 3 unidades</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-sm btn-outline-primary" onclick="quickOrder('martillo')">
                                                <i class="fas fa-plus"></i> Ordenar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item low-stock-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-paint-brush text-danger fs-4"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="product-name">Pintura Blanca 4L</div>
                                                <div class="stock-level mt-1">
                                                    <div class="stock-bar stock-critical" style="width: 10%"></div>
                                                </div>
                                                <small class="text-muted">Stock: 2 unidades</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-sm btn-outline-primary" onclick="quickOrder('pintura')">
                                                <i class="fas fa-plus"></i> Ordenar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item low-stock-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-bolt text-warning fs-4"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="product-name">Tornillos 3" x50</div>
                                                <div class="stock-level mt-1">
                                                    <div class="stock-bar stock-low" style="width: 25%"></div>
                                                </div>
                                                <small class="text-muted">Stock: 5 cajas</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-sm btn-outline-primary" onclick="quickOrder('tornillos')">
                                                <i class="fas fa-plus"></i> Ordenar
                                            </button>
                                        </div>
                                    </div>
                                </div>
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
                            <i class="fas fa-clock text-warning me-2"></i> Órdenes Pendientes
                        </h5>
                        <span class="badge bg-warning">12 órdenes</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="recent-purchases">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item pending-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-wrench text-warning fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Llaves Inglesas Set x12</div>
                                                <div class="d-flex gap-2 mt-1">
                                                    <span class="provider-badge">Proveedor: Herramientas SA</span>
                                                    <span class="status-badge bg-warning text-dark">Pendiente</span>
                                                </div>
                                                <small class="text-muted">Ord. #OC-2024-0145</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$1,250.00</div>
                                            <span class="time-badge">Hace 2 días</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item pending-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-screwdriver text-warning fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Destornilladores Phillips x20</div>
                                                <div class="d-flex gap-2 mt-1">
                                                    <span class="provider-badge">Proveedor: Toolmax</span>
                                                    <span class="status-badge bg-danger text-white">Urgente</span>
                                                </div>
                                                <small class="text-muted">Ord. #OC-2024-0146</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="urgent-price">$890.00</div>
                                            <span class="time-badge">Hace 5 días</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item pending-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-tape text-info fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Cintas Métricas 5m x10</div>
                                                <div class="d-flex gap-2 mt-1">
                                                    <span class="provider-badge">Proveedor: Medición Pro</span>
                                                    <span class="status-badge bg-info text-white">En tránsito</span>
                                                </div>
                                                <small class="text-muted">Ord. #OC-2024-0147</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$650.00</div>
                                            <span class="time-badge">Hace 1 día</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Últimas Compras Realizadas -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i> Últimas Compras Realizadas
                        </h5>
                        <span class="badge bg-success">Completadas</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="recent-purchases">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item purchase-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-drill text-success fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Taladros Inalámbricos x5</div>
                                                <div class="d-flex gap-2 mt-1">
                                                    <span class="provider-badge">Proveedor: PowerTools Ltd</span>
                                                    <span class="status-badge bg-success text-white">Entregado</span>
                                                </div>
                                                <small class="text-muted">Ord. #OC-2024-0144</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$3,450.00</div>
                                            <span class="time-badge">Hoy 09:15</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item purchase-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-toolbox text-success fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Cajas de Herramientas x15</div>
                                                <div class="d-flex gap-2 mt-1">
                                                    <span class="provider-badge">Proveedor: Almacén Central</span>
                                                    <span class="status-badge bg-success text-white">Entregado</span>
                                                </div>
                                                <small class="text-muted">Ord. #OC-2024-0143</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$2,180.00</div>
                                            <span class="time-badge">Ayer 16:30</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item purchase-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-hard-hat text-success fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Cascos de Seguridad x25</div>
                                                <div class="d-flex gap-2 mt-1">
                                                    <span class="provider-badge">Proveedor: Seguridad Total</span>
                                                    <span class="status-badge bg-success text-white">Entregado</span>
                                                </div>
                                                <small class="text-muted">Ord. #OC-2024-0142</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$1,125.00</div>
                                            <span class="time-badge">Ayer 11:45</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
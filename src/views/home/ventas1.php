<div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Bienvenido <?php echo $_SESSION['user']; ?> - Encargado de Ventas - <span id="current-date"></span></p>
                    </div>
                    <!--
                    <button class="btn btn-primary refresh-btn" onclick="refreshData()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    -->
                </div>
            </div>
        </div>

        <!-- Resumen de Ventas del Día -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-primary-gradient me-3">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div>
                                <h6 class="card-title text-muted mb-1">Ventas del Día</h6>
                                <h3 class="mb-0">$15,450.00</h3>
                                <small class="text-success">
                                    <i class="fas fa-arrow-up"></i> +12.5% vs ayer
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
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div>
                                <h6 class="card-title text-muted mb-1">Transacciones</h6>
                                <h3 class="mb-0">47</h3>
                                <small class="text-success">
                                    <i class="fas fa-arrow-up"></i> +8 vs ayer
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
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div>
                                <h6 class="card-title text-muted mb-1">Ticket Promedio</h6>
                                <h3 class="mb-0">$328.72</h3>
                                <small class="text-success">
                                    <i class="fas fa-arrow-up"></i> +3.2% vs ayer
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
                            <div class="stats-icon bg-info-gradient me-3">
                                <i class="fas fa-star"></i>
                            </div>
                            <div>
                                <h6 class="card-title text-muted mb-1">Productos Vendidos</h6>
                                <h3 class="mb-0">123</h3>
                                <small class="text-success">
                                    <i class="fas fa-arrow-up"></i> +15 vs ayer
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Últimas Ventas -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i> Últimas Ventas
                        </h5>
                        <span class="badge bg-primary">Tiempo Real</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="recent-sales">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item sale-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-hammer text-primary fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Martillo Stanley 16oz</div>
                                                <small class="text-muted">Cliente: Juan Pérez</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$245.00</div>
                                            <span class="time-badge">14:23</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item sale-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-screwdriver text-warning fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Destornillador Phillips x3</div>
                                                <small class="text-muted">Cliente: María González</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$85.50</div>
                                            <span class="time-badge">14:18</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item sale-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-paint-brush text-success fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Pintura Blanca 4L + Brocha</div>
                                                <small class="text-muted">Cliente: Carlos Ruiz</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$420.00</div>
                                            <span class="time-badge">14:15</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item sale-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-bolt text-danger fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Tornillos 3" x50 unidades</div>
                                                <small class="text-muted">Cliente: Ana López</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$65.00</div>
                                            <span class="time-badge">14:12</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item sale-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-wrench text-info fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Llave Inglesa 12"</div>
                                                <small class="text-muted">Cliente: Pedro Martínez</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$180.00</div>
                                            <span class="time-badge">14:08</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="list-group-item sale-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-tape text-secondary fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="product-name">Cinta Métrica 5m</div>
                                                <small class="text-muted">Cliente: Luis Herrera</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="price">$95.00</div>
                                            <span class="time-badge">14:05</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
    </div>
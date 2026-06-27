<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <p class="text-muted mb-0">Bienvenido <?php echo $_SESSION['user']; ?> - Encargado de Ventas - <span id="current-date"></span></p>
            </div>
            <div>
                <a href="<?= $_ENV['URL']; ?>ventas/registro" class="btn-venta">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    Nueva Venta
                </a>
            </div>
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
                                <h3 class="mb-0" id="ventas-dia">$0.00</h3>
                                <small class="text-success" id="comparacion-dia">
                                    <i class="fas fa-arrow-up"></i> 0% frente a ayer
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
                                <h6  class="card-title text-muted mb-1">Transacciones</h6>
                                <h3  id="transacciones-dia"class="mb-0">0</h3>
                                <small class="text-success" id="comparacion-transacciones">
                                    <i class="fas fa-arrow-up"></i> 0  frente a ayer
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
                                <h3 id="ticket-promedio-dia" class="mb-0">$0.00</h3>
                                <small id="comparacion-ticket" class="text-success">
                                    <i class="fas fa-arrow-up"></i> 0% frente a ayer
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
                                <h3 id="productos-vendidos-dia" class="mb-0">0</h3>
                                <small class="text-success" id="comparacion-productos-vendidos">
                                    <i class="fas fa-arrow-up"></i> 0 frente a ayer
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
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
    </div>
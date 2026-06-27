<!-- Modal Genérico de Filtros de Fechas - Colocar DESPUÉS de todo el contenido, antes de cerrar el body -->
<div class="modal fade" id="modalFiltrosFechas" tabindex="-1" aria-labelledby="modalFiltrosFechasLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white" id="modal-header-filtros">
                <h5 class="modal-title" id="modalFiltrosFechasLabel">
                    <i class="bi bi-calendar-range"></i> Filtrar por Rango de Fechas
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-filtros-fechas">
                    <div class="mb-3">
                        <label for="fecha_inicio_filtro" class="form-label fw-semibold">
                            <i class="bi bi-calendar-event"></i> Fecha Inicio
                        </label>
                        <input type="date" class="form-control" id="fecha_inicio_filtro" required>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_fin_filtro" class="form-label fw-semibold">
                            <i class="bi bi-calendar-check"></i> Fecha Fin
                        </label>
                        <input type="date" class="form-control" id="fecha_fin_filtro" required>
                    </div>
                    <div class="alert alert-light border" role="alert">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> Seleccione un rango de fechas para filtrar el informe.
                        </small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i> Cancelar
                </button>
                <button type="button" class="btn btn-primary" id="btn-aplicar-filtros-modal">
                    <i class="bi bi-check-lg"></i> Aplicar Filtros
                </button>
            </div>
        </div>
    </div>
</div>
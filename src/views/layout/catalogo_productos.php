<div id="header-custom-productos" class="header-custom">
    <div class="left">
        <div class="store-info">
            <button class="sidebar-toggle" onclick="abrirSidebar()">☰ Categorías</button>
            <!--  El Portal Ferretero #1 en México -->
        </div>
    </div>

    <div class="search-bar">
        <input id="searchInput-productos" type="text" name="search" placeholder="¿Qué estás buscando?"
            oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s]/g, '')">
        <button type="button" onclick="busquedaProducto()">🔍</button>
    </div>

</div>

<?php require_once __DIR__ . '/sidebar.php'; ?>

<!-- Primera fila -->
<div class="row g-4 marginTop">
    <div class="col-lg-8 col-md-6 col-sm-6 d-flex align-items-center">
        <label for="numero-registros-productos" class="me-2">Mostrar:</label>
        <select name="numero-registros-productos" id="numero-registros-productos" class="form-select select-ancho">
            <option value="5" selected>5</option>
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
        <div class="ms-2">Productos</div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6">
        <select name="order-by-productos" id="order-by-productos" class="form-select">
            <option value="" disabled selected>Ordenar por:</option>
            <option value="nombre_asc">Nombre</option>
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
        <p id="label-total-inventario"></p>
    </div>
    <div class="col-lg-6 col-md-12" id="nav-paginacion-inventario"></div>
    <input type="hidden" id="numero-pagina-inventario" value="1">
</div>
</div>
async function getDatosCompras() {
    try {
        const response = await fetch(baseUrl + "compras/getDatosCompras", {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const respuesta = await response.json();

        if (respuesta.estatus === true) {
            renderizarTotalComprasMes(respuesta.datos_compras);
            renderizarStockCritico(respuesta.datos_stock_critico);
            renderizarProveedores(respuesta.total_proveedores, respuesta.nuevos_este_mes);
        } else {
            showErrorMessage(respuesta.mensaje, 2000);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

async function getDatosProveedores() {
    try {
        const response = await fetch(baseUrl + "proveedores/getproveedoresActivos", {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const respuesta = await response.json();

        if (respuesta.estatus === true) {
            renderizarProveedores(respuesta.total_proveedores, respuesta.nuevos_este_mes);
        } else {
            showErrorMessage(respuesta.mensaje, 2000);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function renderizarTotalComprasMes(datos) {

    const monto = `$${parseFloat(datos.total_mes_actual).toLocaleString('es-MX', { minimumFractionDigits: 2 })}`;
    const comparacion = `${datos.porcentaje > 0 ? '+' : ''}${datos.porcentaje}% frente al mes anterior`;
    const icon = datos.direccion === 'up' ? 'fa-arrow-up' : 'fa-arrow-down';
    const colorClass = datos.direccion === 'up' ? 'text-success' : 'text-danger';

    // Asignar el monto
    document.getElementById('compras-mes').textContent = monto;

    // Obtener el elemento <small>
    const comparacionElemento = document.getElementById('comparacion-compras');

    // Actualizar clase de color dinámicamente
    comparacionElemento.className = colorClass;

    // Actualizar contenido del <small>
    comparacionElemento.innerHTML = `<i class="fas ${icon} ${colorClass}"></i> ${comparacion}`;
}

// Función para renderizar el stock crítico
function renderizarStockCritico(stockCritico) {
    // Asignar el número de productos con stock crítico
    document.getElementById('stock_critico').textContent = stockCritico;

    // Obtener el elemento <small> de estado de stock
    const estadoStockElemento = document.getElementById('estado_stock');

    // Actualizar clase de color dependiendo del número de productos con stock crítico
    if (stockCritico > 0) {
        estadoStockElemento.className = 'text-danger';  // Si hay stock crítico, mostrar en rojo
        estadoStockElemento.innerHTML = `<i class="fas fa-arrow-down"></i> Requiere reposición`;
    } else {
        estadoStockElemento.className = 'text-success';  // Si no hay stock crítico, mostrar en verde
        estadoStockElemento.innerHTML = `<i class="fas fa-check"></i> Stock suficiente`;
    }
}


// Función para renderizar la información de proveedores
function renderizarProveedores(totalProveedores, nuevosEsteMes) {
    // Asignar el número total de proveedores
    document.getElementById('total_proveedores').textContent = totalProveedores;

    console.log(totalProveedores);

    // Obtener el elemento <small> de proveedores nuevos
    const proveedoresNuevosElemento = document.getElementById('proveedores_nuevos');

    // Actualizar clase de color dependiendo del número de proveedores nuevos
    if (nuevosEsteMes > 0) {
        proveedoresNuevosElemento.className = 'text-success';  // Si hay proveedores nuevos, mostrar en verde
        proveedoresNuevosElemento.innerHTML = `<i class="fas fa-check"></i> ${nuevosEsteMes} nuevos este mes`;
    } else {
        proveedoresNuevosElemento.className = 'text-muted';  // Si no hay nuevos, mostrar en gris
        proveedoresNuevosElemento.innerHTML = `<i class="fas fa-times"></i> Ninguno nuevo este mes`;
    }
}

async function cargarUltimasCompras() {
    const contenedor = document.getElementById('compras-recientes');
    contenedor.innerHTML = ''; // Limpiar contenido previo

    try {
        const res = await fetch(baseUrl + 'compras/getUltimasCompras', { //la URL de las compras
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const data = await res.json();
        if (data.datos === null) {
            return;
        }
        if (data.estatus === false) {
            showErrorMessage(data.mensaje, 2000);
            return;
        } else {
            data.datos.forEach(compra => {
                const compraHTML = `
                    <div class="list-group-item purchase-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div>
                                    <div class="product-name">${compra.nombre_producto}</div>
                                    <small class="text-muted">Proveedor: ${compra.nombre_empresa}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="price">$${parseFloat(compra.total).toFixed(2)}</div>
                                <span class="time-badge">${compra.fecha_compra}</span>
                            </div>
                        </div>
                    </div>
                `;
                contenedor.insertAdjacentHTML('beforeend', compraHTML);
            });
        }
    } catch (error) {
        console.error('Error cargando compras:', error);
    }
}


async function cargarStockCritico() {
    const contenedor = document.querySelector('.recent-purchases .list-group');
    const badge = document.querySelector('.card-header .badge');

    if (!contenedor) return;

    contenedor.innerHTML = '<div class="text-center p-3"><i class="fas fa-spinner fa-spin"></i> Cargando...</div>';

    try {
        const res = await fetch(baseUrl + 'productos/getProductosStockCritico', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await res.json();

        if (!data.estatus || !data.datos || data.datos.length === 0) {
            contenedor.innerHTML = `
                <div class="list-group-item text-center text-muted">
                    <i class="fas fa-check-circle fs-4 mb-2"></i>
                    <p class="mb-0">No hay productos con stock crítico</p>
                </div>
            `;
            if (badge) badge.textContent = '0 productos';
            return;
        }

        // Actualizar badge con total
        if (badge) {
            badge.textContent = `${data.total} producto${data.total !== 1 ? 's' : ''}`;
        }

        // Limpiar contenedor
        contenedor.innerHTML = '';

        // Agregar cada producto
        data.datos.forEach(producto => {
            const iconoProducto = getIconoProducto(producto.nombre_producto);
            const claseStock = producto.nivel_stock === 'agotado' ? 'stock-critical' :
                producto.nivel_stock === 'critico' ? 'stock-critical' : 'stock-low';
            const colorIcono = producto.stock === 0 ? 'text-dark' :
                producto.stock <= 3 ? 'text-danger' : 'text-warning';

            const productoHTML = `
                <div class="list-group-item low-stock-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas ${iconoProducto} ${colorIcono} fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="product-name">${producto.nombre_producto}</div>
                                <div class="stock-level mt-1">
                                    <div class="stock-bar ${claseStock}" style="width: ${producto.porcentaje_barra}%"></div>
                                </div>
                                <small class="text-muted">
                                    Stock: ${producto.stock} ${producto.presentacion.toLowerCase()}${producto.stock !== 1 ? 's' : ''}
                                    ${producto.stock === 0 ? '<span class="badge bg-dark ms-2">AGOTADO</span>' : ''}
                                </small>
                            </div>
                        </div>
                        <!--
                        <div class="text-end">
                        
                            <button class="btn btn-sm btn-outline-primary" 
                                    onclick="quickOrder(${producto.id_producto}, '${producto.nombre_producto}')"
                                    ${producto.stock === 0 ? 'title="Producto agotado"' : ''}>
                                <i class="fas fa-plus"></i> Ordenar
                            </button>
                            
                        </div>
                        -->
                    </div>
                </div>
            `;

            contenedor.insertAdjacentHTML('beforeend', productoHTML);
        });

    } catch (error) {
        console.error('Error cargando stock crítico:', error);
        contenedor.innerHTML = `
            <div class="list-group-item text-center text-danger">
                <i class="fas fa-exclamation-triangle fs-4 mb-2"></i>
                <p class="mb-0">Error al cargar los productos</p>
            </div>
        `;
    }
}

// Función auxiliar para obtener iconos según el nombre del producto
function getIconoProducto(nombreProducto) {
    const nombre = nombreProducto.toLowerCase();

    if (nombre.includes('martillo')) return 'fa-hammer';
    if (nombre.includes('pintura') || nombre.includes('barniz')) return 'fa-paint-brush';
    if (nombre.includes('tornillo') || nombre.includes('clavo')) return 'fa-bolt';
    if (nombre.includes('llave') || nombre.includes('herramienta')) return 'fa-wrench';
    if (nombre.includes('cable') || nombre.includes('electr')) return 'fa-plug';
    if (nombre.includes('tubo') || nombre.includes('tubería')) return 'fa-grip-lines';
    if (nombre.includes('cemento') || nombre.includes('arena')) return 'fa-cubes';
    if (nombre.includes('madera') || nombre.includes('tabla')) return 'fa-tree';

    return 'fa-box'; // Icono por defecto
}

// Función para manejar orden rápida
function quickOrder(idProducto, nombreProducto) {
    // Aquí implementas tu lógica para ordenar producto
    console.log('Ordenar producto:', idProducto, nombreProducto);
    // Ejemplo: redirigir a compras o abrir modal
    // window.location.href = baseUrl + 'compra/nueva?producto=' + idProducto;
}

// Cargar al inicio
document.addEventListener('DOMContentLoaded', function () {
    cargarStockCritico();
    cargarUltimasCompras();
    getDatosCompras();
    getDatosProveedores();

    // Opcional: Recargar cada 5 minutos
    // setInterval(cargarStockCritico, 300000);
});


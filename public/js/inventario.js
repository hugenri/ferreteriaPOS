document.addEventListener("DOMContentLoaded", function () {
  //limpiar filtros
  localStorage.removeItem("id_subcategoria");
  localStorage.removeItem("categoria");

  //limpiar busqueda
  localStorage.removeItem("searchInput");
  // Llamada a la función getProductos para cargar los productos disponibles en la tienda
  getInventario();

});

//funcion para busqueda de producto
function busquedaProducto() {
  // Obtener el valor del campo de búsqueda y quitar espacios en blanco al principio y al final
  const searchInput = document.getElementById("searchInput").value.trim();

  // Verificar si el campo de búsqueda no está vacío
  if (searchInput === "") {
    showErrorMessage("Por favor ingresa un término de búsqueda", 2000);

    return; // Detener la ejecución si no hay texto en el campo de búsqueda
  } else {

    // Obtener el valor actual de 'id_subcategoria'
    const valor_actual_subcategoria = localStorage.getItem("id_subcategoria");
    const valorActual_categoria = localStorage.getItem("categoria");
    localStorage.setItem("searchInput", searchInput);
    // Verificar si el valor actual existe
    if (valor_actual_subcategoria !== null) {
      // Establecer el nuevo valor en localStorage
      localStorage.setItem("id_subcategoria", "");
    }
    // Verificar si el valor actual existe
    if (valorActual_categoria !== null) {
      // Establecer el nuevo valor en localStorage
      localStorage.setItem("categoria", "");
    }

    getInventario();
  }
}

document.getElementById("numero-registros").addEventListener(
  "change",
  function () {
    // Resetear a la primera página
    document.getElementById("numero-pagina").value = 1;
    getInventario();
  },
  false
);

document.getElementById("order-by").addEventListener(
  "change",
  function () {
    getInventario();

  },
  false
);

async function getInventario() {
  let serverUrl = baseUrl + "productos/showCatalogoProductos";  // Cambiar URL según sea necesario

  let formData = new FormData();

  formData.append("campo", document.getElementById("searchInput").value);
  formData.append("registros", document.getElementById("numero-registros").value);
  formData.append("pagina", parseInt(document.getElementById("numero-pagina").value) || 1);
  formData.append("ordenar_por", document.getElementById("order-by").value);

  // Recupera el ID de la subcategoría desde localStorage
  const idSubcategoria = localStorage.getItem("id_subcategoria");

  // Verifica si el ID de la subcategoría existe y, si es así, agrégalo al FormData
  if (idSubcategoria) {
    formData.append("id_subcategoria", idSubcategoria);
  }


  await paginatedDatacatalogo({
    paginationFunction: 'nextPageCatalogoProductos',
    serverUrl,
    formData,
    container: document.getElementById("productos-container"),  // Aquí cambiamos el contenedor
    paginationContainer: "nav-paginacion",
    totalLabel: document.getElementById("label-total"),
    renderRow: (row) => createProductCard(row)  // Usamos tu función para crear las tarjetas
  });
}

async function paginatedDatacatalogo({
  paginationFunction = 'nextPage',
  serverUrl,
  formData,
  container,  // Contenedor de las tarjetas de producto
  paginationContainer,
  totalLabel,
  renderRow
}) {
  try {
    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData,
    });

    const data = await response.json();

    // Limpiar el contenedor antes de agregar nuevos productos
    container.innerHTML = '';

    if (data.totalFiltro > 0) {
      data.resultado.forEach((row) => {
        const cardElement = renderRow(row);  // Crear la tarjeta de producto
        container.appendChild(cardElement);  // Agregar el elemento al contenedor
      });

      totalLabel.textContent = `Mostrando ${data.inicioRegistro} a ${data.finRegistro} de ${data.totalFiltro} productos`;
    } else {
      totalLabel.textContent = '';
      // Si no hay productos, mostrar el mensaje adecuado
      const noResultsMessage = document.createElement('div');
      noResultsMessage.classList.add('col-12');
      noResultsMessage.textContent = "Sin resultados";
      container.appendChild(noResultsMessage);
    }

    document.getElementById(paginationContainer).innerHTML =
      data.totalFiltro > 0 ? generarPaginacion(data.pagina, data.totalPaginas, paginationContainer, paginationFunction) : "";
  } catch (error) {
    console.error("Error al obtener los datos paginados:", error);
  }
}



function nextPageCatalogoProductos(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("numero-pagina").value = pageNumber;
  getInventario();
}

// Función para crear una tarjeta de producto
function createProductCard(product) {
  const card = document.createElement("div");
  card.className = "col-md-4 mb-4";
  // Comprobar si el producto está agotado
  const isOutOfStock = product.stock > 0;


  // Calcular el contenido del precio - solo mostrar descuento si el producto tiene stock
  const priceHTML = isOutOfStock && product.descuento > 0
    ? `<span class="text-decoration-line-through text-muted">$${product.precio_venta}</span>
       <span class="text-danger  ms-2">$${product.precio_con_descuento}</span>`
    : isOutOfStock ? `<span>$${product.precio_venta}</span>` : `<span>$${product.precio_venta}</span>`;

  const mensajehHTML = isOutOfStock

    ? `<p class="text-success fw-bold" style="cursor: pointer;" data-product-id="${product.id_producto}">
       En stock
     </p>`
    : `<p class="text-danger">Producto agotado</p>`;

  card.innerHTML = `
                  <div class="card  custom-inventario mb-2">
              <a href="javascript:void(0);" class="text-decoration-none product-link" data-product-id="${product.id_producto}">

                <div class="d-flex justify-content-center">
                    <img src="${baseUrl}public/images/productos/${product.imageName}" class="card-img-top align-self-center" alt="${product.imageName}" style="margin: 10px; width: 100px; height: 100px; object-fit: cover;">                
                   </div>
                    <div class="card-body">
                        <h5 class="card-title">${product.nombre_producto}</h5>
                  <p class="card-text mb-1">
                     Precio: ${priceHTML}
                  </p>
                  <p class="card-text mb-4">
                     Stock: ${product.stock}
                  </p>
                  
                  </a>
                 ${mensajehHTML}
            </div>
            </div>
        
            `;
  // Agregar evento click para abrir el modal
  card.querySelector(".product-link").addEventListener("click", (e) => {
    e.preventDefault();
    mostrarDetalleProducto(product.id_producto);
  });

  card.querySelector(".product-link").addEventListener("mouseenter", () => {
    const cardElement = card.querySelector(".card");
    cardElement.classList.add("border-blue", "shadow-lg");
  });

  card.querySelector(".product-link").addEventListener("mouseleave", () => {
    const cardElement = card.querySelector(".card");
    cardElement.classList.remove("border-blue", "shadow-lg");
  });
  return card;
}



function abrirSidebar() {
  fetchCategorias();
  // Mostramos el sidebar agregando la clase 'show'
  document.getElementById("sidebar-custom").classList.add("show");
  document.body.classList.toggle("no-scroll"); // Para deshabilitar el scroll de la ventana principal
}

function cerrarSidebar() {
  // Cuando se hace clic , removemos la clase 'show' del modal
  document.getElementById("sidebar-custom").classList.remove("show");
  document.body.classList.remove("no-scroll"); //el scroll se activa
}

async function fetchCategorias() {
  const formData = new FormData();
  const url = baseUrl + "categorias/getCategoriaAndSubcategoria";
  try {
    const response = await fetch(url, {
      method: "POST",
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    const data = await response.json();
    const categoriesList = document.getElementById("categoria");
    categoriesList.innerHTML = "";

    // Crear un objeto para agrupar subcategorías por categoría
    const categoriasMapeadas = data.categorias.reduce((acc, item) => {
      if (!acc[item.categoria_nombre]) {
        acc[item.categoria_nombre] = [];
      }
      acc[item.categoria_nombre].push({
        id: item.id_subcategoria,
        nombre: item.subcategoria_nombre,
      });
      return acc;
    }, {});

    // Iterar sobre las categorías agrupadas
    Object.entries(categoriasMapeadas).forEach(
      ([categoria, subcategorias], index) => {
        const categoryItem = document.createElement("li");
        categoryItem.classList.add("category-item");

        const categoryLink = document.createElement("a");
        categoryLink.href = "javascript:void(0);";
        categoryLink.textContent = categoria;
        categoryLink.addEventListener("click", (event) => {
          event.preventDefault();
          toggleSubcategories(event, "subcategories" + index);
        });

        categoryItem.appendChild(categoryLink);

        // Añadir subcategorías
        const subcategoriesList = document.createElement("ul");
        subcategoriesList.classList.add("subcategories");
        subcategoriesList.id = "subcategories" + index;

        subcategorias.forEach((subcategoria) => {
          const subcategoryItem = document.createElement("li");
          const subcategoryLink = document.createElement("a");
          subcategoryLink.href = "javascript:void(0);";
          subcategoryLink.textContent = subcategoria.nombre;
          subcategoryLink.addEventListener("click", (event) => {
            event.preventDefault();
            // Guardar breadcrumb completo
            document.getElementById("breadcrumb-categoria").textContent = categoria;
            document.getElementById("breadcrumb-subcategoria").textContent = subcategoria.nombre;
            //*** 
            mostrarProductosSubcategoria(subcategoria.id);
          });
          subcategoryItem.appendChild(subcategoryLink);
          subcategoriesList.appendChild(subcategoryItem);
        });

        categoryItem.appendChild(subcategoriesList);
        categoriesList.appendChild(categoryItem);
      }
    );
  } catch (error) {
    console.error("Error fetching categories:", error);
  }
}

function toggleSubcategories(event, id) {
  const allSubcategories = document.querySelectorAll('.subcategories');

  allSubcategories.forEach((list) => {
    if (list.id !== id) {
      list.classList.remove('active'); // Cierra todas menos la seleccionada
    }
  });

  const currentList = document.getElementById(id);
  currentList.classList.toggle('active'); // Toggle solo el seleccionado
}

//function para cargar y mostrar los productos de la subcategoría
function mostrarProductosSubcategoria(id_subcategoria) {
  localStorage.setItem("id_subcategoria", id_subcategoria);
  getInventario();
  cerrarSidebar();

}

//##############################



// Función para obtener y mostrar detalles del producto
async function mostrarDetalleProducto(idProducto) {
  try {
    const formData = new FormData();
    formData.append("id_producto", idProducto);

    const response = await fetch(baseUrl + "productos/getDetalleProducto", {
      method: "POST",
      body: formData
    });

    const producto = await response.json();

    if (producto) {
      mostrarModal(producto);

    }
  } catch (error) {
    console.error("Error al obtener detalles del producto:", error);
  }
}

// Función para mostrar el modal con la información
function mostrarModal(producto) {
  const descuentoHTML = producto.descuento > 0
    ? `<span class="badge bg-danger">-${producto.descuento}% OFF</span>`
    : '';

  const precioHTML = producto.descuento > 0
    ? `
      <p class="mb-2">
        <span class="text-decoration-line-through text-muted">Precio regular: $${producto.precio_venta}</span>
      </p>
      <p class="mb-0">
        <strong class="text-danger fs-4">Precio con descuento: $${producto.precio_con_descuento}</strong>
      </p>
    `
    : `<p class="mb-0"><strong class="fs-4">Precio: $${producto.precio_venta}</strong></p>`;

  const stockStatus = producto.stock > 0
    ? `<span class="badge bg-success">Disponible (${producto.stock} unidades)</span>`
    : `<span class="badge bg-danger">Agotado</span>`;

  const seccionProveedor = producto.ultima_fecha_compra ? `<hr>
                 <div class="mb-3">
                 <h6 class="fw-bold">Última compra:</h6>
                 <ul class="list-unstyled">
                   <li><strong>Proveedor:</strong> ${producto.proveedor_empresa || producto.proveedor_nombre || '—'}</li>
                   <li><strong>Contacto:</strong> ${producto.proveedor_nombre || '—'}</li>
                      <li><strong>Precio de compra:</strong> $${parseFloat(producto.ultimo_precio_compra).toFixed(2)}</li>
                      <li><strong>Fecha de última compra:</strong> ${new Date(producto.ultima_fecha_compra + 'T00:00:00').toLocaleDateString('es-MX', {
    day: '2-digit', month: 'long', year: 'numeric'
  })}</li>
                     </ul>
                     </div>
                      ` : `
                         <hr>
                      <div class="alert alert-warning py-2 mb-0" role="alert">
                      <small><i class="bi bi-exclamation-circle me-1"></i>Este producto no tiene compras registradas.</small>
                      </div>
                       `;

  const modalHTML = `
    <div class="modal fade" id="modalDetalleProducto" tabindex="-1" aria-labelledby="modalDetalleProductoLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalDetalleProductoLabel">${producto.nombre_producto}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-5">
                <img src="${baseUrl}public/images/productos/${producto.imageName}" 
                     class="img-fluid rounded" 
                     alt="${producto.nombre_producto}">
              </div>
              <div class="col-md-7">
                <div class="mb-3">
                  ${descuentoHTML}
                  ${stockStatus}
                </div>
                
                <h6 class="text-muted">Código: ${producto.codigo_producto}</h6>
                
                <div class="my-3">
                  ${precioHTML}
                </div>
                
                <hr>
                
                <div class="mb-3">
                  <h6 class="fw-bold">Descripción:</h6>
                  <p>${producto.descripcion || 'Sin descripción disponible'}</p>
                </div>
                
               ${seccionProveedor}
                
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
            <!-- 
            ${producto.stock > 0 ? `<button type="button" class="btn btn-primary" onclick="agregarAlCarrito(${producto.id_producto})">Agregar al carrito</button>` : ''}
            -->
            </div>
        </div>
      </div>
    </div>
  `;

  // Eliminar modal anterior si existe
  const modalAnterior = document.getElementById("modalDetalleProducto");
  if (modalAnterior) {
    modalAnterior.remove();
  }

  // Agregar el nuevo modal al body
  document.body.insertAdjacentHTML('beforeend', modalHTML);

  // Mostrar el modal
  const modal = new bootstrap.Modal(document.getElementById("modalDetalleProducto"));
  modal.show();

  // Limpiar el modal del DOM cuando se cierre
  document.getElementById("modalDetalleProducto").addEventListener('hidden.bs.modal', function () {
    this.remove();
  });
}
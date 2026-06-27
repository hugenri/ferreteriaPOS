document.addEventListener("DOMContentLoaded", function () {
   //Limpiar filtros de inventario
  localStorage.removeItem("id_subcategoria");
  localStorage.removeItem("categoria");

  //limpiar busqueda
  localStorage.removeItem("searchInput-productos");
  // Llamada a la función getProductos para cargar los productos disponibles en la tienda
  getcatalogoProductos();

});

//funcion para busqueda de producto
function busquedaProducto() {
  // Obtener el valor del campo de búsqueda y quitar espacios en blanco al principio y al final
  const searchInput = document.getElementById("searchInput-productos").value.trim();

  // Verificar si el campo de búsqueda no está vacío
  if (searchInput === "") {
    showErrorMessage("Por favor ingresa un término de búsqueda", 2000);

    return; // Detener la ejecución si no hay texto en el campo de búsqueda
  } else {

    // Obtener el valor actual de 'id_subcategoria'
    const valor_actual_subcategoria = localStorage.getItem("id_subcategoria");
    const valorActual_categoria = localStorage.getItem("categoria");
    localStorage.setItem("searchInput-productos", searchInput);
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

    getcatalogoProductos();
  }
}

document.getElementById("numero-registros-productos").addEventListener(
  "change",
  function () {
    document.getElementById("numero-pagina-inventario").value = 1;
    getcatalogoProductos();
  },
  false
);

document.getElementById("order-by-productos").addEventListener(
  "change",
  function () {
    getcatalogoProductos();
  },
  false
);

async function getcatalogoProductos() {
  let serverUrl = baseUrl + "productos/showCatalogoProductos";  // Cambiar URL según sea necesario

  let formData = new FormData();

  formData.append("campo", document.getElementById("searchInput-productos").value);
  formData.append("registros", document.getElementById("numero-registros-productos").value);
  formData.append("pagina", parseInt(document.getElementById("numero-pagina-inventario").value) || 1);
  formData.append("ordenar_por", document.getElementById("order-by-productos").value);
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
    paginationContainer: "nav-paginacion-inventario",
    totalLabel: document.getElementById("label-total-inventario"),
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
  document.getElementById("numero-pagina-inventario").value = page;
  getcatalogoProductos();
}


// Función para crear una tarjeta de producto
function createProductCard(product) {
  const card = document.createElement("div");
  card.className = "col-md-4 mb-4";
  // Comprobar si el producto está agotado
  const isOutOfStock = product.stock > 0;
  // Ajustar el contenido del botón según el estado del stock
  const buttonHTML = isOutOfStock
    ? `<button type="button" class="btn btn-primary rounded-pill d-block w-100" data-product-id="${product.id_producto}" onclick="agregarProducto(${product.id_producto})">
         Agregar
       </button>`
    : `<button class="btn btn-secondary rounded-pill d-block w-100" disabled>
         Producto agotado
       </button>`;

  // Calcular el contenido del precio - solo mostrar descuento si el producto tiene stock
  const priceHTML = isOutOfStock && product.descuento > 0
    ? `<span class="text-decoration-line-through text-muted">$${product.precio_venta}</span>
       <span class="text-danger  ms-2">$${product.precio_con_descuento}</span>`
    : isOutOfStock ? `<span>$${product.precio_venta}</span>` : `<span>$${product.precio_venta}</span>`;

  card.innerHTML = `
                  <div class="card  custom-inventario mb-2">
              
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
                  
                  
                 ${buttonHTML}           
            </div>
            </div>
        
            `;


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
  getcatalogoProductos();
  cerrarSidebar();

}
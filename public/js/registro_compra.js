document.addEventListener('DOMContentLoaded', function () {
  
  //Limpiar filtros de inventario
  localStorage.removeItem("id_subcategoria");
  localStorage.removeItem("categoria");

  //limpiar busqueda
  localStorage.removeItem("searchInput-productos");
  // Verificar si el campo de fecha está disponible
  var campoFecha = document.getElementById('fecha');
  if (campoFecha) {
    // Crear un objeto Date con la fecha actual
    var fecha = new Date();

    // Obtener el día, mes y año
    var dia = String(fecha.getDate()).padStart(2, '0'); // Asegura que el día tenga dos dígitos
    var mes = String(fecha.getMonth() + 1).padStart(2, '0'); // El mes comienza desde 0, por lo sumamos 1
    var año = fecha.getFullYear();

    // Formato dd/mm/aaaa
    var fechaFormateada = dia + '/' + mes + '/' + año;

    // Colocar la fecha en el campo de texto
    campoFecha.value = fechaFormateada;
  }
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
                  
                  
                 <button type="button" class="btn btn-primary rounded-pill d-block w-100" data-product-id="${product.id_producto}" onclick="agregar_producto(${product.id_producto}, '${product.nombre_producto}', '${product.unidad_medida || "N/A"}')">
         Agregar
       </button>          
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

// Función para mostrar lista de productos
function get_productos() {
  getcatalogoProductos();
  open_modal_popup("productos-modalPopup");
}

function close_modal(modalId) {
  document.getElementById(modalId).style.display = 'none';
}

/* ################*/


async function buscarProducto() {


  const inputBuscarProducto = document.getElementById('buscarProducto');
  // const regex = /^[a-zA-Z0-9\sÁÉÍÓÚáéíóúÑñ]+$/;
  // Opción más completa para nombres de productos
  const regex = /^[a-zA-Z0-9\s\-\/\.ÁÉÍÓÚáéíóúÑñ]+$/;


  if (!inputBuscarProducto.value.trim()) {
    inputBuscarProducto.classList.remove('is-valid', 'is-invalid');
    return;
  }

  if (regex.test(inputBuscarProducto.value)) {
    inputBuscarProducto.classList.add('is-valid');
    inputBuscarProducto.classList.remove('is-invalid');
  } else {
    inputBuscarProducto.classList.add('is-invalid');
    inputBuscarProducto.classList.remove('is-valid');
    return;
  }


  const input = inputBuscarProducto.value.trim();
  const resultadosContainer = document.getElementById("resultadosProductos");
  const dropdown = document.getElementById("resultadoBusqueda");

  if (input.length === 0) {
    resultadosContainer.innerHTML = ""; // Limpia los resultados si el input está vacío
    dropdown.style.display = "none"; // Oculta el dropdown
    return;
  }

  try {
    const formData = new FormData();
    formData.append("campo", input);
    const serverUrl = baseUrl + "productos/loadProductos";
    const response = await fetch(serverUrl, { method: "POST", body: formData });
    const data = await response.json();

    if (data.resultado && data.resultado.length > 0) {
      // Construye las filas de la tabla
      const filas = data.resultado
        .map(
          (producto) =>
            `<tr onclick="agregar_producto(${producto.id_producto}, '${producto.nombre_producto.replace(/'/g, "\\'")}', '${producto.unidad_medida}')" style="cursor: pointer;">
              <td><strong>${producto.codigo_producto}</strong></td>
              <td>${producto.nombre_producto}</td>
              <td><strong>${producto.stock}</strong></td>
               <td class="text-nowrap">
          <img src="../public/images/productos/${producto.imageName}" alt="Imagen del producto" style="width: 50px; height: 50px;">
        </td>
            </tr>`
        )
        .join(""); // Une las filas en una sola cadena
      resultadosContainer.innerHTML = filas;

      dropdown.style.display = "block"; // Muestra el dropdown
      // Agregar listener para clics fuera del dropdown
      document.addEventListener("click", cerrarDropdown);
    } else {
      resultadosContainer.innerHTML = `<tr><td colspan="4">Sin resultados</td></tr>`;
      dropdown.style.display = "block"; // Muestra el dropdown aunque no haya resultados
    }
  } catch (error) {
    console.error("Error al buscar productos:", error);
  }
}


function cerrarDropdown(event) {
  const dropdown = document.getElementById("resultadoBusqueda");
  const input = document.getElementById("buscarProducto");

  if (!dropdown.contains(event.target) && event.target !== input) {
    dropdown.style.display = "none";
    document.removeEventListener("click", cerrarDropdown); // Remueve el listener
  }
}



function limpiar_datos_compra() {
  // Limpiar los datos generales
  document.getElementById("proveedor-id").value = ""; // Limpiar proveedor
  document.getElementById("proveedor").value = ""; // Limpiar proveedor

  document.getElementById("numero-factura").value = ""; // Limpiar número de factura
  document.querySelector(".invoice-sub-total").textContent = ""; // Limpiar subtotal
  document.querySelector(".invoice-total").textContent = ""; // Limpiar total

  // Limpiar las filas de la tabla (eliminar todas las filas dentro de <tbody>)
  let tableBody = document.querySelector("#invoice_table tbody");
  tableBody.innerHTML = ""; // Eliminar todo el contenido de <tbody> (todas las filas)
  document.getElementById('emptyState').style.display = "block";
  document.getElementById('productsTable').style.display = "none";
  limpiarValidacionesCompra();
}

function cerrar() {
  close_modal_popup("compra-modalPopup");
  close_modal_popup("productos-modalPopup");
  limpiar_datos_compra();
}
function open_modal_compra(identificador) {
  open_modal_popup(identificador);
  // Asignar la fecha al campo de entrada
  document.getElementById("fecha").value = getFormattedDate();
}

function cancelar_compra() {
  // Verificar si hay datos ingresados
  const hayProveedor = document.getElementById("proveedor").value.trim() !== "";
  const hayFactura = document.getElementById("numero-factura").value.trim() !== "";
  const hayProductos = document.getElementById("invoice_body").querySelectorAll("tr").length > 0;

  // Si hay algún dato ingresado, mostrar confirmación
  if (hayProveedor || hayFactura || hayProductos) {
    showConfirmationDialog(
      "Cancelar Compra",
      "¿Estás seguro de que deseas cancelar? Se perderán todos los datos ingresados."
    ).then((isConfirmed) => {
      if (isConfirmed) {
        limpiarFormularioCompra();
      }
    }).catch((error) => {
      console.error("Error en la confirmación:", error);
    });
  } else {
    // Si no hay datos, solo limpiar sin confirmación
    limpiarFormularioCompra();
  }
}

function limpiarValidacionesCompra() {
  const inputs = document.querySelectorAll(
    '#proveedor, #numero-factura, #buscarProducto'
  );

  inputs.forEach(input => {
    input.classList.remove('is-invalid', 'is-valid');
  });
}


// Función auxiliar para limpiar el formulario
function limpiarFormularioCompra() {
  // Limpiar campos generales
  document.getElementById("proveedor-id").value = "";
  document.getElementById("proveedor").value = "";
  document.getElementById("numero-factura").value = "";

  // Restablecer la fecha actual
  document.getElementById("fecha").value = getFormattedDate();

  // Limpiar totales
  document.querySelector(".invoice-sub-total").textContent = "0.00";
  document.querySelector(".invoice-total").textContent = "0.00";

  // Limpiar tabla de productos
  let tableBody = document.getElementById("invoice_body");
  tableBody.innerHTML = "";

  // Mostrar estado vacío y ocultar tabla
  document.getElementById('emptyState').style.display = "block";
  document.getElementById('productsTable').style.display = "none";

  // Limpiar campo de búsqueda
  document.getElementById("buscarProducto").value = "";

  // Ocultar dropdown de búsqueda si está visible
  const dropdown = document.getElementById("resultadoBusqueda");
  if (dropdown) {
    dropdown.style.display = "none";
  }

  // Mensaje de confirmación solo si había datos
  if (document.getElementById("proveedor").value === "" &&
    document.getElementById("numero-factura").value === "" &&
    document.getElementById("invoice_body").querySelectorAll("tr").length === 0) {
    //showSuccessMessage("Compra cancelada correctamente", 2000);
  }
  limpiarValidacionesCompra();
}

function open_modal_popup(identificador) {
  let popup = document.getElementById(identificador);
  popup.style.display = "block";
}

function close_modal_popup(identificador) {
  let popup = document.getElementById(identificador);
  popup.style.display = "none";
}

//proveedor
document.getElementById("campo-busqueda").addEventListener(
  "keyup",
  function () {
    get_proveedores_Data();
  },
  false
);

document.getElementById("proveedor-num-registros").addEventListener(
  "change",
  function () {
    //resetear la paginacion
    document.getElementById("pagina-proveedores").value = 1;
    get_proveedores_Data();
  },
  false
);

async function get_proveedores_Data() {
  let serverUrl = baseUrl + "proveedores/loadProveedores";

  let formData = new FormData();
  formData.append("campo", document.getElementById("campo-busqueda").value);
  formData.append("registros", document.getElementById("proveedor-num-registros").value);
  formData.append("pagina", parseInt(document.getElementById("pagina-proveedores").value) || 1);
  formData.append("orderCol", document.getElementById("orderCol-proveedores").value);
  formData.append("orderType", document.getElementById("orderType-proveedores").value);

  await fetchPaginatedData({
    paginationFunction: 'nextPageProveedores',
    serverUrl,
    formData,
    tableBody: document.getElementById("tabla-tbody-proveedores"),
    paginationContainer: "nav-paginacion-proveedores",
    totalLabel: document.getElementById("lbl-total-proveedores"),
    renderRow: (row) => `<tr data-id="${row["id_proveedor"]}">
                    <td class="text-nowrap">${row["nombre"] + " " + row["apellidoPaterno"] + " " + row["apellidoMaterno"]}</td>
                    <td class="text-nowrap">${row["nombre_empresa"]}</td>
                    <td><button type="button" class="btn btn-primary agregar-proveedor-btn" data-id="${row["id_proveedor"]}" data-nombre="${row["nombre_empresa"]}">Agregar</button></td>
                  </tr>`,
  });
}

function nextPageProveedores(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina-proveedores").value = page;
  get_proveedores_Data();
}



function ordenar(e) {
  let elemento = e.target;
  let arrow = elemento.querySelector(".sortArrow");

  document.getElementById("orderCol").value = elemento.cellIndex;

  if (elemento.classList.contains("asc")) {
    document.getElementById("orderType").value = "asc";
    elemento.classList.remove("asc");
    elemento.classList.add("desc");
    arrow.textContent = "▼";
  } else {
    document.getElementById("orderType").value = "desc";
    elemento.classList.remove("desc");
    elemento.classList.add("asc");
    arrow.textContent = "▲";
  }

  get_proveedores_Data();
}

document.getElementById("proveedor").addEventListener("focus", function () {
  // Muestra el modal cuando el input recibe el foco
  document.getElementById("proveedor-modalPopup").style.display = "block";
  get_proveedores_Data();
});

document
  .getElementById("tabla-tbody-proveedores")
  .addEventListener("click", function (event) {
    if (
      event.target &&
      event.target.classList.contains("agregar-proveedor-btn")
    ) {
      // Obtener los datos del proveedor
      const proveedorId = event.target.getAttribute("data-id");
      const proveedorNombre = event.target.getAttribute("data-nombre");

      const proveedor = document.getElementById("proveedor");

      // Asignar el nombre del proveedor al campo de texto
      proveedor.value = proveedorNombre;

      // Si quieres almacenar el id también en un campo oculto (opcional)
      document.getElementById("proveedor-id").value = proveedorId;

      const regexProveedor = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{7,30}$/;


      let validoProveedor = regexProveedor.test(proveedorNombre.trim());
      if (validoProveedor) {
        proveedor.classList.remove('is-invalid');
        proveedor.classList.add('is-valid');
      } else {
        proveedor.classList.remove('is-valid');
        proveedor.classList.add('is-invalid');
      }

      close_modal_popup("proveedor-modalPopup");
    }
  });


// Función para agregar un nuevo producto a la tabla
function agregar_producto(productId, productName, unidad) {
  let invoiceBody = document.getElementById("invoice_body");
  document.getElementById('emptyState').style.display = "none";
  document.getElementById('productsTable').style.display = "block";

  // Verificar si el producto ya está en la tabla
  const existingProduct = Array.from(invoiceBody.getElementsByClassName("product-id"))
    .some(input => input.value == productId);

  if (existingProduct) {
    // Actualizar subtotales de productos
    updateProductSubtotals();

    // Actualizar totales
    calculateInvoiceTotals();
    close_modal_popup("productos-modalPopup");
    //cerrarDropdown(event);

    const dropdown = document.getElementById("resultadoBusqueda");

    dropdown.style.display = "none";
    document.removeEventListener("click", cerrarDropdown); // Remueve el listener
    return; // No agregar el producto si ya está en la tabla
  }

  let newRow = document.createElement("tr");
  newRow.innerHTML = `
  
<td>${productName.replace(/\n/g, '')}</td>
<td><input type="number" class="form-control product-qty" value="1" data-price="1"></td>
<td>${unidad}</td>
<td><input type="number" class="form-control product-buy-price  no-arrow" placeholder="0"></td>
<td><input type="number" class="form-control product-sell-price no-arrow" placeholder="0"></td>
<td><input type="text" class="form-control product-subtotal no-arrow" readonly></td>
<td><i class="bi bi-trash-fill icono-eliminar delete-row"></i></td>
<input type="hidden" class="product-id" value="${productId}" /> <!-- Agregar el ID del producto -->
`;
  invoiceBody.appendChild(newRow);

  // Escuchar el evento para eliminar la fila
  newRow.querySelector(".delete-row").addEventListener("click", () => {
    newRow.remove();
    calculateInvoiceTotals();
  });

  // Actualizar subtotales de productos
  updateProductSubtotals();

  // Actualizar totales
  calculateInvoiceTotals();
  close_modal_popup("productos-modalPopup");
  //cerrarDropdown(event);

  const dropdown = document.getElementById("resultadoBusqueda");

  dropdown.style.display = "none";
  document.removeEventListener("click", cerrarDropdown); // Remueve el listener

}

let invoiceBody = document.getElementById("invoice_body");

// Función para actualizar los subtotales de cada producto
invoiceBody.addEventListener("input", function (e) {
  if (
    e.target.classList.contains("product-qty") ||
    e.target.classList.contains("product-buy-price") ||
    e.target.classList.contains("product-sell-price")
  ) {
    updateProductSubtotals();
    calculateInvoiceTotals();
  }
});

// Eliminar producto
invoiceBody.addEventListener("click", function (e) {
  if (e.target.classList.contains("delete-row")) {
    e.target.closest("tr").remove();
    calculateInvoiceTotals();
  }
});

// Actualizar subtotales de productos
function updateProductSubtotals() {
  let rows = invoiceBody.querySelectorAll("tr");
  rows.forEach(function (row, index) {
    let qty = parseFloat(row.querySelector(".product-qty").value) || 0;

    // Obtener el precio de compra
    let rawBuyPrice = row.querySelector(".product-buy-price").value || ""; // Obtener el valor original

    // Limpiar el valor: eliminar comas como separadores de miles
    let cleanBuyPrice = rawBuyPrice
      .replace(/,/g, '')  // Eliminar las comas (separadores de miles)
      .replace(/[^\d.-]/g, "")  // Eliminar cualquier carácter no numérico, pero conservar el punto y el guion
      .trim();  // Eliminar espacios al principio y al final

    // Convertir a número
    let buyPrice = parseFloat(cleanBuyPrice) || 0;

    // Calcular el subtotal
    let subtotal = qty * buyPrice;

    // Mostrar el subtotal formateado
    row.querySelector(".product-subtotal").value = formatCurrency(subtotal);
  });
}
// Calcular totales
function calculateInvoiceTotals() {
  let grandTotal = 0;
  let rows = invoiceBody.querySelectorAll("tr");
  rows.forEach(function (row) {
    // Eliminar las comas antes de convertir a número
    let subtotal = parseFloat(row.querySelector(".product-subtotal").value.replace(/,/g, "")) || 0;
    // let subtotal = parseFloat(row.querySelector(".product-subtotal").value) || 0;
    grandTotal += subtotal;
  });

  document.querySelector(".invoice-sub-total").textContent = formatCurrency(grandTotal);
  document.querySelector(".invoice-total").textContent = formatCurrency(grandTotal);
}
//Función para formatear números en formato moneda
function formatCurrency(value) {
  return new Intl.NumberFormat("en-US", {
    style: "decimal",
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value);
}

// Función para obtener la fecha en formato dd/mm/yyyy
function getFormattedDate() {
  const today = new Date();
  const day = String(today.getDate()).padStart(2, "0");
  const month = String(today.getMonth() + 1).padStart(2, "0"); // Los meses son indexados desde 0
  const year = today.getFullYear();
  return `${day}/${month}/${year}`;
}

// Crear compra (enviar al servidor)
async function enviarDatosCompra(urlServer, mensaje, id_compra) {
  let products = [];
  let rows = invoiceBody.querySelectorAll("tr");

  // Validación de productos
  for (let row of rows) {
    let product = row.querySelector("td").textContent.trim();
    let qty = row.querySelector(".product-qty").value;
    let buyPrice = parseFloat(row.querySelector(".product-buy-price").value);
    let sellPrice = parseFloat(row.querySelector(".product-sell-price").value);
    let subtotal = parseFloat(row.querySelector(".product-subtotal").value);
    let productId = row.querySelector(".product-id").value;

    // Validación de campos del producto
    if (
      !product ||
      isNaN(qty) ||
      qty <= 0 ||
      isNaN(buyPrice) ||
      buyPrice <= 0 ||
      isNaN(sellPrice) ||
      sellPrice <= 0 ||
      isNaN(subtotal) ||
      subtotal <= 0 ||
      !productId
    ) {
      showErrorMessage(
        "Todos los campos del producto deben estar completos y ser válidos.",
        2000
      );
      return; // Detener ejecución si algún producto tiene datos inválidos
    }

    products.push({
      productId: productId,
      product: product,
      cantidad: qty,
      buyPrice: buyPrice,
      sellPrice: sellPrice,
      subtotal: subtotal,
    });
  }

  // Validación de datos generales
  const proveedorId = document.getElementById("proveedor-id").value;
  const numeroFactura = document.getElementById("numero-factura").value;
  const fecha = document.getElementById("fecha").value;
  const subtotal = parseFloat(
    document.querySelector(".invoice-sub-total").textContent.trim().replace(",", "").replace(" ", "")
  );

  const total = parseFloat(
    document.querySelector(".invoice-total").textContent.trim().replace(",", "").replace(" ", "")
  );

  // Validación de datos generales
  if (
    !proveedorId ||
    isNaN(proveedorId) ||
    !numeroFactura ||
    isNaN(numeroFactura) ||
    !fecha ||
    isNaN(subtotal) ||
    subtotal <= 0 ||
    isNaN(total) ||
    total <= 0 ||
    !fecha
  ) {
    showErrorMessage(
      "Por favor, complete todos los campos de la compra correctamente.",
      2000
    );
    return; // Detener ejecución si los campos generales no son válidos
  }


  // Confirmación del usuario antes de enviar
  try {
    const isConfirmed = await showConfirmationDialog("Confirmación", mensaje
    );

    if (isConfirmed) {
      // Enviar al servidor usando Fetch API

      const response = await fetch(urlServer, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
          products: products,
          proveedorId,
          numeroFactura,
          fecha,
          subtotal,
          total, id_compra,
          csrfToken
        }),
      });
      const datos = await response.json();

      if (datos.estatus) {
        showSuccessMessage(datos.mensaje, 2000);
        setTimeout(() => {
          if (id_compra) {
            getData();
            cerrar();
          }
          limpiar_datos_compra();
        }, 2200);
      } else {
        showErrorMessage(datos.mensaje, 2000);
      }
    }
  } catch (error) {
    console.error("Error al enviar datos:", error);
    showErrorMessage("Hubo un error al intentar registrar la compra.", 2000);
  }
}


/*
function registrar_compra_productos() {
  let mensaje;
  let urlServer;

  mensaje = "¿Deseas registrar la compra?";
  urlServer = baseUrl + "compras/create"; // URL para crear
  //envia los datos al servidor
  enviarDatosCompra(urlServer, mensaje, '');
}
  */

function registrar_compra_productos() {
  const inputProveedor = document.getElementById('proveedor');
  const inputFactura = document.getElementById('numero-factura');

  const regexProveedor = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{7,30}$/;
  const regexFactura = /^[A-Za-z0-9-]{5,20}$/;

  let validoProveedor = regexProveedor.test(inputProveedor.value.trim());
  let validoFactura = regexFactura.test(inputFactura.value.trim());

  // Actualizar clases visuales
  inputProveedor.classList.toggle('is-valid', validoProveedor);
  inputProveedor.classList.toggle('is-invalid', !validoProveedor);

  inputFactura.classList.toggle('is-valid', validoFactura);
  inputFactura.classList.toggle('is-invalid', !validoFactura);

  if (!validoProveedor || !validoFactura) {
    showErrorMessage(
      "Por favor, complete todos los campos de la compra correctamente.",
      2000
    );
    return;
  }

  // Si ambos válidos, puedes enviar
  const mensaje = "¿Deseas registrar la compra?";
  const urlServer = baseUrl + "compras/create";
  enviarDatosCompra(urlServer, mensaje, '');
}


function actualizar_compra_productos() {
  // Verificar si el input con id="id-compra" existe en el DOM
  const idCompraElement = document.getElementById("id-compra");

  // Si no existe el elemento o está vacío, no hay nada que actualizar
  if (!idCompraElement || !idCompraElement.value) return;

  const mensaje = "¿Deseas actualizar la compra?";
  const urlServer = baseUrl + "compras/update"; // URL para actualizar
  const idCompra = idCompraElement.value;

  // enviar la solicitud a la URL correspondiente
  enviarDatosCompra(urlServer, mensaje, idCompra);

}



const inputFactura = document.getElementById('numero-factura');

// regex igual al pattern
const facturaRegex = /^[A-Za-z0-9-]{5,20}$/;

inputFactura.addEventListener('blur', function () {
  const valor = this.value.trim();

  // Si está vacío, limpiar clases
  if (!valor) {
    this.classList.remove('is-valid', 'is-invalid');
    return;
  }

  if (facturaRegex.test(valor)) {
    this.classList.remove('is-invalid');
    this.classList.add('is-valid');
  } else {
    this.classList.remove('is-valid');
    this.classList.add('is-invalid');
  }
});




//bloquear caracteres especiales y palabras prohibidas en el campo
document.addEventListener('input', function (e) {
  if (e.target.classList.contains('validar-contenido')) {
    let value = e.target.value;
    if (/[<>&'"=;*]/.test(value)) {
      value = value.replace(/[<>&'"=;*]/g, '');
    }

    if (/\b(select|from|where|insert|update|delete|drop|union|script)\b/i.test(value)) {
      value = value.replace(/\b(select|from|where|insert|update|delete|drop|union|script)\b/gi, '');
    }

    e.target.value = value;
  }
});

function close_formCashRegister() {
  restablecer_pestanas();
}
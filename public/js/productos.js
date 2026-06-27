document.addEventListener("DOMContentLoaded", function () {
  /* Llamando a la función getData() */
  getData();
});
/* Escuchar un evento keyup en el campo de entrada y luego llamar a la función getData. */
document.getElementById("campo").addEventListener(
  "keyup",
  function () {
    getData();
  },
  false
);
document.getElementById("num_registros").addEventListener(
  "change",
  function () {
    // Resetear a la primera página
    document.getElementById("pagina").value = 1;
    getData();
  },
  false
);

async function getData() {
  let serverUrl = baseUrl + "productos/loadProductos";

  let formData = new FormData();
  formData.append("campo", document.getElementById("campo").value);
  formData.append("registros", document.getElementById("num_registros").value);
  formData.append("pagina", parseInt(document.getElementById("pagina").value) || 1);
  formData.append("orderCol", document.getElementById("orderCol").value);
  formData.append("orderType", document.getElementById("orderType").value);

  await fetchPaginatedData({
    paginationFunction: 'nextPage',
    serverUrl,
    formData,
    tableBody: document.getElementById("tabla-tbody"),
    paginationContainer: "nav-paginacion",
    totalLabel: document.getElementById("lbl-total"),
    renderRow: (row) => {
      // Guardar todos los datos en data attributes
      return `
      <tr data-id="${row["id_producto"]}" 
          data-id-proveedor="${row["id_proveedor"]}"
          data-codigo="${row["codigo_producto"]}"
          data-nombre="${row["nombre_producto"]}"
          data-presentacion="${row["unidad_medida"]}"
          data-id-presentacion="${row["id_presentacion"]}"
          data-descripcion="${row["descripcion"] || ''}"
          data-costo="${row["costo"]}"
          data-precio-venta="${row["precio_venta"]}"
          data-subcategoria="${row["nombre_subcategoria"]}"
          data-id-subcategoria="${row["id_subcategoria"]}"
          data-categoria="${row["nombre_categoria"]}"
          data-id-categoria="${row["id_categoria"]}"
          data-stock="${row["stock"]}"
          data-estado="${row["estado"]}"
          data-descuento="${row["descuento"]}"
          data-imagen="${row["imageName"]}">
        
        <td>${row["codigo_producto"]}</td>
        <td class="text-nowrap">${row["nombre_producto"]}</td>
        <td>$${row["precio_venta"]}</td>
        <td>${row["stock"]}</td>
        <td>
          <button class="btn btn-sm ${row["estado"] === 'activo' ? 'btn-success' : 'btn-secondary'}"
            onclick="toggleEstado(${row["id_producto"]}, '${row["estado"]}')">
            ${row["estado"] === 'activo' ? 'Activo' : 'Inactivo'}
          </button>
        </td>
        <td onclick="abrirModalDescuento(${row["id_producto"]}, ${row["descuento"]})" style="cursor: pointer;">
          ${row["descuento"] > 0 ? `<span class="badge bg-danger">${row["descuento"]}% OFF</span>` : `<span class="badge bg-secondary">0%</span>`}
        </td>
        <td class="text-center">
          <img src="../public/images/productos/${row["imageName"]}" 
               alt="Imagen del producto" 
               style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
        </td>
       <td class="accion-columna">
    <div class="custom-dropdown">
        <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
            <i class="bi bi-three-dots-vertical"></i>
        </button>

        <div class="custom-dropdown-menu">
            <a href="javascript:void(0);" 
               class="dropdown-item-custom"
               onclick="verDetalleProducto(this)">
                <i class="bi bi-eye me-2"></i>
                Ver detalles
            </a>

            <a href="javascript:void(0);" 
               class="dropdown-item-custom"
               onclick="openEditPopup(event)">
                <i class="bi bi-pencil-square me-2"></i>
                Editar
            </a>

            <a href="javascript:void(0);" 
               class="dropdown-item-custom text-danger"
               onclick="deleteProduct(${row["id_producto"]}, '${row["imageName"]}')">
                <i class="bi bi-trash me-2"></i>
                Eliminar
            </a>
        </div>
    </div>
</td>

      </tr>
      `;
    },
  });
}


async function toggleEstado(idProducto, estadoActual) {

  const nuevoEstado = estadoActual === 'activo' ? 'inactivo' : 'activo';
  const urlServer = baseUrl + "productos/cambiar_estado_producto";
  try {
    const formData = new FormData();
    formData.append("csrfToken", document.getElementById("csrfToken").value);
    formData.append('id_producto', idProducto);
    formData.append('nuevo_estado', nuevoEstado);

    const isConfirmed = await showConfirmationDialog('Confirmación', '¿Desea cambiar el estado del producto?');
    if (isConfirmed) {
      const response = await fetch(urlServer, {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (result.estatus) {
        showSuccessMessage(result.mensaje, 2000);
        getData();
      } else {
        showErrorMessage(result.mensaje, 2000);
      }
    }
  } catch (error) {
    console.error('Error:', error);
  }
}



let columns = document.getElementsByClassName("sort");
let tamanio = columns.length;
for (let i = 0; i < tamanio; i++) {
  columns[i].addEventListener("click", ordenar);
}

function ordenar(e) {
  let elemento = e.target;
  let arrow = elemento.querySelector(".sort-arrow");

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

  getData();
}

//funcion para ver detalles del producto

function verDetalleProducto(element) {
  const row = element.closest("tr");

  // Obtener todos los datos del producto desde los data attributes
  const producto = {
    id_producto: row.dataset.id,
    codigo_producto: row.dataset.codigo,
    nombre_producto: row.dataset.nombre,
    presentacion_nombre: row.dataset.presentacion,
    descripcion: row.dataset.descripcion,
    costo: parseFloat(row.dataset.costo),
    precio_venta: parseFloat(row.dataset.precioVenta),
    subcategoria_nombre: row.dataset.subcategoria,
    categoria_nombre: row.dataset.categoria,
    stock: parseInt(row.dataset.stock),
    estado: row.dataset.estado,
    descuento: parseFloat(row.dataset.descuento),
    imageName: row.dataset.imagen
  };

  // Calcular precio con descuento si aplica
  const precio_con_descuento = producto.descuento > 0
    ? (producto.precio_venta * (1 - producto.descuento / 100)).toFixed(2)
    : producto.precio_venta;

  // HTML del modal
  const descuentoHTML = producto.descuento > 0
    ? `<span class="badge bg-danger fs-6">-${producto.descuento}% OFF</span>`
    : '';

  const precioHTML = producto.descuento > 0
    ? `
      <div class="mb-2">
        <span class="text-decoration-line-through text-muted">Precio regular: $${producto.precio_venta}</span>
      </div>
      <div class="mb-0">
        <strong class="text-danger fs-3">$${precio_con_descuento}</strong>
      </div>
    `
    : `<div class="mb-0"><strong class="fs-3">$${producto.precio_venta}</strong></div>`;

  const stockStatus = producto.stock > 0
    ? `<span class="badge bg-success fs-6">Disponible (${producto.stock} unidades)</span>`
    : `<span class="badge bg-danger fs-6">Agotado</span>`;

  const modalContentHTML = `
    <div class="modal-content-custom border-0 shadow-lg">
      <div class="modal-header bg-primary text-white border-0">
        <h5 class="modal-title d-flex align-items-center">
          <i class="bi bi-box-seam me-2 fs-4"></i>
          <span>${producto.nombre_producto}</span>
        </h5>
        <button type="button" class="btn-close btn-close-white" onclick="cerrarModalDetallesProducto()"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row">
          <!-- Imagen del producto -->
          <div class="col-md-5 mb-3 mb-md-0">
            <div class="card border-0 bg-light">
              <img src="../public/images/productos/${producto.imageName}" 
                   class="card-img-top rounded" 
                   alt="${producto.nombre_producto}"
                   style="height: 300px; object-fit: contain; padding: 20px;">
            </div>
          </div>
          
          <!-- Detalles del producto -->
          <div class="col-md-7">
            <!-- Badges de estado -->
            <div class="mb-3 d-flex gap-2 flex-wrap">
              ${descuentoHTML}
              ${stockStatus}
              <span class="badge bg-${producto.estado === 'activo' ? 'success' : 'secondary'} fs-6">
                ${producto.estado === 'activo' ? 'Activo' : 'Inactivo'}
              </span>
            </div>
            
            <!-- Código del producto -->
            <div class="mb-3">
              <small class="text-muted">Código del producto</small>
              <h6 class="fw-bold">${producto.codigo_producto}</h6>
            </div>
            
            <!-- Precio -->
            <div class="mb-4 p-3 bg-light rounded">
              ${precioHTML}
            </div>
            
            <hr>
            
            <!-- Información adicional en tarjetas -->
            <h6 class="fw-bold mb-3 d-flex align-items-center">
              <i class="bi bi-info-circle me-2 text-primary"></i>
              Información adicional
            </h6>
            
            <div class="row g-2">
              <div class="col-6">
                <div class="card border-0 bg-light h-100">
                  <div class="card-body p-2">
                    <small class="text-muted d-block mb-1">
                      <i class="bi bi-tag me-1"></i>Categoría
                    </small>
                    <strong class="small">${producto.categoria_nombre || 'N/A'}</strong>
                  </div>
                </div>
              </div>
              
              <div class="col-6">
                <div class="card border-0 bg-light h-100">
                  <div class="card-body p-2">
                    <small class="text-muted d-block mb-1">
                      <i class="bi bi-tags me-1"></i>Subcategoría
                    </small>
                    <strong class="small">${producto.subcategoria_nombre || 'N/A'}</strong>
                  </div>
                </div>
              </div>
              
              <div class="col-6">
                <div class="card border-0 bg-light h-100">
                  <div class="card-body p-2">
                    <small class="text-muted d-block mb-1">
                      <i class="bi bi-box me-1"></i>Presentación
                    </small>
                    <strong class="small">${producto.presentacion_nombre || 'N/A'}</strong>
                  </div>
                </div>
              </div>
              
              <div class="col-6">
                <div class="card border-0 bg-light h-100">
                  <div class="card-body p-2">
                    <small class="text-muted d-block mb-1">
                      <i class="bi bi-currency-dollar me-1"></i>Precio Compra
                    </small>
                    <strong class="small">$${producto.costo}</strong>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <hr>

           <!-- Descripción -->
            <div class="mb-3">
              <h6 class="fw-bold d-flex align-items-center">
                <i class="bi bi-card-text me-2 text-primary"></i>
                Descripción
              </h6>
              <p class="text-muted">${producto.descripcion || 'Sin descripción disponible'}</p>
            </div>
            
        </div>
      </div>
      <div class="modal-footer border-0 bg-light">
        <button type="button" class="btn btn-outline-danger" onclick="cerrarModalDetallesProducto()">
          <i class="bi bi-x-circle me-1"></i> Cerrar
        </button>
      </div>
    </div>
  `;

  // Obtener el contenedor del modal
  const modalContainer = document.getElementById('divModal-detalles-producto');

  // Insertar el contenido en el modal
  modalContainer.innerHTML = modalContentHTML;

  // Mostrar el modal
  modalContainer.style.display = 'block';

  // Prevenir scroll del body
  document.body.style.overflow = 'hidden';
}

//funcion para cerrar el modal

function cerrarModalDetallesProducto() {
  const modalContainer = document.getElementById('divModal-detalles-producto');
  modalContainer.style.display = 'none';
  modalContainer.innerHTML = '';

  // Restaurar scroll del body
  document.body.style.overflow = '';
}

// Cerrar modal al hacer clic fuera del contenido
document.addEventListener('DOMContentLoaded', function () {
  const modalContainer = document.getElementById('divModal-detalles-producto');

  if (modalContainer) {
    modalContainer.addEventListener('click', function (e) {
      if (e.target === modalContainer) {
        cerrarModalDetallesProducto();
      }
    });
  }
});

// Cerrar modal con tecla ESC
document.addEventListener('keydown', function (e) {
  const modalContainer = document.getElementById('divModal-detalles-producto');
  if (e.key === 'Escape' && modalContainer && modalContainer.style.display === 'block') {
    cerrarModalDetallesProducto();
  }
});


// Función para manejar el evento de click en el botón "Eliminar"
async function deleteProduct(id, imageName) {

  const formData = new FormData();
  formData.append("csrfToken", document.getElementById("csrfToken").value);
  formData.append("id", id);
  formData.append("image", imageName);

  try {
    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas eliminar el registro?"
    );

    if (isConfirmed) {
      const serveUrl = baseUrl + "productos/delete";

      const response = await fetch(serveUrl, {
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });
     
      const datos = await response.json();

      if (datos.estatus) {
        showSuccessMessage(datos.mensaje, 2000);
        // Eliminar la fila correspondiente de la tabla
        const fila = document.querySelector(
          '#tabla-tbody tr[data-id="' + id + '"]'
        );
        if (fila) {
          fila.remove();
        }
      } else {
        showErrorMessage(datos.mensaje, 2000);
      }
    }
  } catch (error) {
    console.error(error);
  }
}

//funcion para editar producto

function openEditPopup(event) {
  event.preventDefault();

  const row = event.target.closest("tr");
  if (!row) return;

  // Obtener datos del row
  const imageName = row.dataset.imagen;
  const idProducto = row.dataset.id;
  const codigo = row.dataset.codigo;
  const nombre = row.dataset.nombre;
  const descripcion = row.dataset.descripcion;
  const idPresentacion = row.dataset.idPresentacion;
  const nombrePresentacion = row.dataset.presentacion;
  const idSubcategoria = row.dataset.idSubcategoria;
  const nombreSubcategoria = row.dataset.subcategoria;
  const idCategoria = row.dataset.idCategoria;
  const nombreCategoria = row.dataset.categoria;

  // Remover required de la imagen
  const imageInput = document.getElementById("image");
  imageInput.removeAttribute("required");

  // Limpiar el campo oculto del nombre de la imagen si ya existe
  const hiddenImageField = document.getElementById("hiddenNameImage");
  if (hiddenImageField) {
    hiddenImageField.remove();
  }

  // Crear un nuevo campo oculto para la imagen
  const hiddenInput = document.createElement("input");
  hiddenInput.type = "hidden";
  hiddenInput.name = "hiddenNameImage";
  hiddenInput.id = "hiddenNameImage";
  hiddenInput.value = imageName;

  // Agregar el nuevo campo oculto al formulario
  document.getElementById("form").appendChild(hiddenInput);

  // Llenar los campos del formulario
  document.getElementById("id").value = idProducto;
  document.getElementById("codigo").value = codigo;
  document.getElementById("nombre").value = nombre;
  document.getElementById("descripcion").value = descripcion;

  // Llenar selects con las funciones existentes
  let categoria_url = baseUrl + "categorias/getCategorias";
  fillSupplierSelect(
    "categoria",
    categoria_url,
    nombreCategoria,
    "id_categoria",
    "nombre",
    idCategoria
  );

  let subcategoria_url = baseUrl + "subcategorias/getSubcategorias";
  fillSupplierSelectSub(
    "subcategoria",
    subcategoria_url,
    nombreSubcategoria,
    "id_subcategoria",
    "nombre",
    idSubcategoria,
    idCategoria
  );

  let unidadMedida_url = baseUrl + 'presentaciones/getUnidadesMedida';
  fillSupplierSelect(
    'unidadMedida',
    unidadMedida_url,
    nombrePresentacion,
    "id_presentacion",
    'nombre',
    idPresentacion
  );

  open_popup();
}

// Función para obtener y llenar subcategorías basado en la categoría seleccionada
async function getSubcategorias(categoriaId, baseUrl) {
  const formData = new FormData();
  formData.append("id", categoriaId);

  try {
    const serveUrl = baseUrl + "subcategorias/getSubcategorias";
    const response = await fetch(serveUrl, {
      method: "POST",
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    const datos = await response.json();

    if (datos.estatus) {
      // Obtener el select de subcategorías
      const subcategoriaSelect = document.getElementById("subcategoria");
      // Limpiar las opciones existentes
      subcategoriaSelect.innerHTML =
        '<option value="">Selecciona una subcategoría</option>';
      // Llenar el select con las subcategorías recibidas
      datos.datos.forEach((subcategoria) => {
        const option = document.createElement("option");
        option.value = subcategoria.id_subcategoria;
        option.textContent = subcategoria.nombre;
        subcategoriaSelect.appendChild(option);
      });
    } else {
      showErrorMessage(datos.mensaje, 2000);
    }
  } catch (error) {
    console.error("Error al obtener las subcategorías:", error);
  }
}

function fillSupplierSelectSub(
  selectId,
  server_Url,
  selecttextContent = "",
  idField = "",
  nombre = "",
  selectValue = "",
  idCategoria
) {
  const select = document.getElementById(selectId);
  const formData = new FormData();
  formData.append("id", idCategoria);
  // Limpiar las opciones existentes en el <select>
  select.innerHTML = "";
  // Agregar la opción predeterminada antes de la solicitud fetch
  const defaultOption = document.createElement("option");
  defaultOption.selected = true;
  if (selecttextContent.trim() !== "" && selectValue.trim() !== "") {
    defaultOption.value = selectValue;
    defaultOption.textContent = selecttextContent;
  } else {
    defaultOption.disabled = true;
    defaultOption.value = "";
    defaultOption.textContent = selecttextContent;
  }

  select.appendChild(defaultOption);

  fetch(server_Url, {
    method: "POST",
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest'
    }
  })
    .then((response) => response.json())
    .then((data) => {
      // Limpiar las opciones existentes en el <select>
      // select.innerHTML = '';
      // Verifica que data.datos sea un array antes de iterar sobre él
      if (data.estatus) {
        // Itera sobre los datos y agrega opciones al select
        data.datos.forEach((datos) => {
          const option = document.createElement("option");
          option.value = datos[idField];
          option.textContent = datos[nombre]; // Assuming 'nombre' is the property for the supplier's name
          select.appendChild(option);
        });
      } else {
        console.error(data.mensaje);
      }
    })
    .catch((error) => {
      console.error("Error fetching data from the server:", error);
    });
}



function exportar(action) {
  let serverUrl = baseUrl + "productos/exportar";

  let formData = new FormData();
  formData.append("campo", document.getElementById("campo").value);
  formData.append("registros", document.getElementById("num_registros").value);
  formData.append("pagina", parseInt(document.getElementById("pagina").value) || 1);
  formData.append("orderCol", document.getElementById("orderCol").value);
  formData.append("orderType", document.getElementById("orderType").value);


  formData.append("action", action);

  // Crear un formulario de forma dinámica
  let form = document.createElement("form");
  form.setAttribute("method", "POST");
  form.setAttribute("action", serverUrl);

  // Agregar los datos del formulario al nuevo formulario dinámicamente
  formData.forEach((value, key) => {
    let input = document.createElement("input");
    input.type = "hidden";
    input.name = key;
    input.value = value;
    form.appendChild(input);
  });

  // Agregar el formulario al cuerpo del documento y enviarlo
  document.body.appendChild(form);
  form.submit(); // Enviar el formulario

  //eliminar el formulario después de enviarlo para no dejarlo en el DOM
  form.remove();
}



let serverUrl = ""; // Inicializar 

document.getElementById('btn-submit').addEventListener('click', function (event) {
  event.preventDefault();

  const id = document.getElementById('id').value;

  if (id) {
    // Editando imagen no obligatoria
    document.getElementById('image').removeAttribute('required');
  }

  let endpoint = id ? "productos/edit" : "productos/create";
  let message = id ? '¿Deseas actualizar los datos del producto?' : '¿Deseas registrar los datos del producto?';

  // Construir la URL completa
  serverUrl = baseUrl + endpoint;

  submitFormData('form', serverUrl, message);
});

function resetSelect(selectId, texto) {
  const select = document.getElementById(selectId);
  select.innerHTML = `<option value="">${texto}</option>`;
}

document.getElementById('btn-crear').addEventListener('click', function (event) {
  event.preventDefault();

  const imageInput = document.getElementById("image");
  imageInput.setAttribute("required", "required");

   //limpiar los selects
  resetSelect('categoria', 'Seleccionar  categoría');
  resetSelect('subcategoria', 'Seleccionar  subcategoría');
  resetSelect('unidadMedida', 'Seleccionar  presentación');

  open_popup();
  let categoria_url = baseUrl + 'categorias/getCategorias';
  fillSupplierSelect('categoria', categoria_url, 'Seleccionar categoría', "id_categoria", 'nombre');
  let unidadMedida_url = baseUrl + 'presentaciones/getUnidadesMedida';
  fillSupplierSelect('unidadMedida', unidadMedida_url, 'Seleccionar  presentación', "id_presentacion", 'nombre');

});

//  el evento 'change' del select de categorías
document.getElementById('categoria').addEventListener('change', function (event) {
  const categoriaId = this.value;
  const subcategoriaSelect = document.getElementById('subcategoria');

  // Limpiar opciones (mantiene la primera)
  subcategoriaSelect.length = 1;

  // Resetear valor
  subcategoriaSelect.value = "";

  // Limpiar validación
  subcategoriaSelect.classList.remove('is-invalid', 'is-valid');
  
  if (categoriaId) {
    // Llamar a la función para obtener las subcategorías
    getSubcategorias(categoriaId, baseUrl);
  } else {
    // Si no hay una categoría seleccionada, limpiar el select de subcategorías
    document.getElementById('subcategoria').innerHTML = '<option value="">Selecciona una subcategoría</option>';
  }
});

//  el evento 'click' del botón "Cancelar"
document.getElementById("btn-cancelar").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById('id').value = "";
  close_popup(); //se cierra la ventana emergente
});

// Script para actualizar el texto cuando se selecciona un archivo
document.getElementById('image').addEventListener('change', function (e) {
  const fileName = e.target.files[0]?.name || 'Ningún archivo seleccionado';
  const wrapper = this.closest('.file-upload-wrapper');
  wrapper.querySelector('.file-upload-text').textContent = fileName;
  wrapper.classList.toggle('has-file', e.target.files.length > 0);
});


function abrirModalDescuento(idProducto, descuentoActual) {
  document.getElementById("idProductoDescuento").value = idProducto;
  document.getElementById("nuevoDescuento").value = descuentoActual;
  document.getElementById("modalEditarDescuento").style.display = "block";
}

function cerrarPopupDescuento() {
  document.getElementById("modalEditarDescuento").style.display = "none";
}

// Cierra al hacer clic en el fondo oscuro
document.getElementById("modalEditarDescuento").addEventListener("click", function (e) {
  if (e.target === this) cerrarPopupDescuento();
});

async function guardarDescuento() {
  const idProducto = document.getElementById("idProductoDescuento").value;
  const nuevoDescuento = document.getElementById("nuevoDescuento").value;

  const formData = new FormData();
  formData.append("csrfToken", document.getElementById("csrfToken").value);
  formData.append("id_producto", idProducto);
  formData.append("descuento", nuevoDescuento);
  const server_url = baseUrl + "productos/update_discount";
  try {
    const response = await fetch(server_url, {
      method: "POST",
      body: formData,
    });

    const resultado = await response.json();

    if (resultado.estatus) {
      showSuccessMessage(resultado.mensaje, 2000);
      // Obtener la instancia del modal actual y cerrarlo
      document.getElementById("modalEditarDescuento").style.display = "none";
      getData();
    } else {
      showErrorMessage(resultado.mensaje, 2000);
    }
  } catch (error) {
    console.error("Error:", error);
  }
}




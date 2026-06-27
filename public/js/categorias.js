document.addEventListener('DOMContentLoaded', function () {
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

  let serverUrl = baseUrl + "categorias/loadCategorias";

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
    renderRow: (row) => `
      <tr data-id="${row["id_categoria"]}">
                            <td class="text-nowrap">${row["nombre"]}</td>
                            <td data-descripcion="${row["descripcion"]}" onclick="showDescription(this)"><button class="btn btn-info">Ver</button></td>
                          <td class="text-nowrap accion-columna"><img src="${[baseUrl]}public/images/categorias/${row["imagen"]}" alt="Imagen del producto.." style="width: 50px; height: 50px;"></td>
                          <td class="accion-columna">
                            <div class="custom-dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>

                                <div class="custom-dropdown-menu">
                                    <a href="javascript:void(0);" 
                                    class="dropdown-item-custom"
                                    data-id="${row["id_categoria"]}" 
                                    onclick="openEditPopup(event, '${row["imagen"]}')">
                                        <i class="bi bi-pencil-square me-2"></i>
                                        Editar
                                    </a>

                                    <a href="javascript:void(0);" 
                                    class="dropdown-item-custom text-danger"
                                    onclick="deleteCategoria(${row["id_categoria"]}, '${row["imagen"]}')">
                                        <i class="bi bi-trash me-2"></i>
                                        Eliminar
                                    </a>
                                </div>
                            </div>
                        </td>
                        </tr>`,
  });
}

function nextPage(page) {
  // Asegurarse de que page es un número válido
  if (!page || page < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Intentar obtener el elemento de la página para evitar errores
  const paginationElement = document.querySelector(`[data-page="${page}"]`);
  if (!paginationElement) {
    console.error("Elemento de paginación no encontrado para la página:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina").value = page;
  getData();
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

// Función para manejar el evento de click en el botón "Eliminar"
async function deleteCategoria(id, imagen) {

  const formData = new FormData();
  formData.append("csrfToken", document.getElementById("csrfToken").value);
  formData.append("id", id);
  formData.append("imagen", imagen);

  try {
    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas eliminar el registro?"
    );

    if (isConfirmed) {
      const serveUrl = baseUrl + "categorias/delete";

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

function openEditPopup(event, imagen) {
  event.preventDefault();
  const imagenInput = document.getElementById("imagen");
  imagenInput.removeAttribute("required");
  // Limpiar el campo oculto del nombre de la imagen si ya existe
  const hiddenImageField = document.getElementById("hiddenNameImage");
  if (hiddenImageField) {
    hiddenImageField.remove();
  }

  // Crear un nuevo campo oculto
  const hiddenInput = document.createElement("input");
  hiddenInput.type = "hidden";
  hiddenInput.name = "hiddenNameImage";
  hiddenInput.id = "hiddenNameImage";
  hiddenInput.value = imagen;

  // Agregar el nuevo campo oculto al formulario
  document.getElementById("form").appendChild(hiddenInput);
  const fieldMappings = {
    id: "data-id",
    nombre: 1,
    descripcion: 2,
  };

  const row = event.target.closest("tr");
  if (!row) return;
  for (const [field, position] of Object.entries(fieldMappings)) {
    const value =
      field === "id"
        ? event.target.getAttribute(position)
        : row.querySelector(`td:nth-child(${position})`).textContent;
    document.getElementById(field).value = value;
    if (field === "descripcion") {
      const descripcion = row
        .querySelector("td[data-descripcion]")
        .getAttribute("data-descripcion");
      document.getElementById("descripcion").value = descripcion;
    }
  }

  open_popup();
}


function showDescription(element) {
  const description = element.getAttribute("data-descripcion");
  const modal = document.getElementById("description-modal");
  const category_description = document.getElementById("category-description");

  category_description.textContent = description;
  modal.style.display = "block";
}

function close_modal() {

  const modal = document.getElementById("description-modal");
  modal.style.display = "none";
}

function exportar(action) {

  let serverUrl = baseUrl + "categorias/exportar";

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



document.getElementById('btn-submit').addEventListener('click', function (event) {
  event.preventDefault();
  const formulario = document.getElementById('form');
  const id = formulario.elements.id.value;
  let endpoint = id ? "categorias/update" : "categorias/create";
  let message = id ? '¿Deseas actualizar los datos de la categoría?' : '¿Deseas registrar la categoría?';

  // Construir la URL completa
  serverUrl = baseUrl + endpoint;

  submitFormData('form', serverUrl, message);
});

document.getElementById('btn-crear').addEventListener('click', function (e) {
  e.preventDefault();
  const imagenInput = document.getElementById("imagen");
  imagenInput.setAttribute("required", "required");
  open_popup();
});
//  el evento 'click' del botón "Cancelar"
document.getElementById("btn-cancelar").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById('id').value = "";
  close_popup(); //se cierra la ventana emergente
});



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
  let serverUrl = baseUrl + "presentaciones/show";

  let formData = new FormData();
  formData.append("campo", document.getElementById("campo").value);
  formData.append("registros", document.getElementById("num_registros").value);
  formData.append(
    "pagina",
    parseInt(document.getElementById("pagina").value) || 1
  );
  formData.append("orderCol", document.getElementById("orderCol").value);
  formData.append("orderType", document.getElementById("orderType").value);

  await fetchPaginatedData({
    paginationFunction: "nextPage",
    serverUrl,
    formData,
    tableBody: document.getElementById("tabla-tbody"),
    paginationContainer: "nav-paginacion",
    totalLabel: document.getElementById("lbl-total"),
    renderRow: (row) => `<tr data-id="${row["id_presentacion"]}">
                              
                                <td>${row["nombre"]}</td>
                                <td>${row["nombre_corto"]}</td>
                                <td>${row["descripcion"]}</td>
                                <td class="accion-columna">
                                    <div class="custom-dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                        <div class="custom-dropdown-menu">
                                            <a href="javascript:void(0);" 
                                            class="dropdown-item-custom"
                                            data-id="${row["id_presentacion"]}" 
                                            onclick="openEditPopup(event)">
                                                <i class="bi bi-pencil-square me-2"></i>
                                                Editar
                                            </a>

                                            <a href="javascript:void(0);" 
                                            class="dropdown-item-custom text-danger"
                                            onclick="deletePresentacion(${row["id_presentacion"]})">
                                                <i class="bi bi-trash me-2"></i>
                                                Eliminar
                                            </a>
                                        </div>
                                    </div>
                                </td>

                            </tr>`,
  });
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
async function deletePresentacion(id) {
  const formData = new FormData();
  formData.append("id", id);
  formData.append("csrfToken", document.getElementById("csrfToken").value);

  try {
    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas eliminar el registro?"
    );

    if (isConfirmed) {
      const serveUrl = baseUrl + "presentaciones/delete";

      const response = await fetch(serveUrl, {
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });
     
      const datos = await response.json();
      //manejar el 403 aquí
    if (!response.ok) {
       showErrorMessage(datos.mensaje || "Error en la solicitud", 2000);
        return;
       }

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

  const fieldMappings = {
    id: "data-id",
    nombre: 1,
    nombre_corto: 2,
    descripcion: 3,
  };

  const row = event.target.closest("tr");
  if (!row) return;
  for (const [field, position] of Object.entries(fieldMappings)) {
    const value =
      field === "id"
        ? event.target.getAttribute(position)
        : row.querySelector(`td:nth-child(${position})`).textContent;
    document.getElementById(field).value = value;
  }

  open_popup();
}

function exportar(action) {
  let serverUrl = baseUrl + "presentaciones/exportar";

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


let serverUrl = '';
//  let form = document.getElementById('form'); // Declarar e inicializar la variable form    form.addEventListener('submit', function(event) {
document.getElementById('btn-submit').addEventListener('click', function (event) {
  event.preventDefault();

  const id = document.getElementById('id').value;

  let message = '';
  if (id) {
    serverUrl = baseUrl + "presentaciones/update";
    message = '¿Deseas actualizar los datos de la presentación del producto?';
  } else {
    serverUrl = baseUrl + "presentaciones/create";
    message = '¿Deseas registrar los datos de la presentación del producto?';
  }

  submitFormData('form', serverUrl, message);
});

//  el evento 'click' del botón "Cancelar"
document.getElementById("btn-cancelar").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById('id').value = "";
  close_popup(); //se cierra la ventana emergente
});
document.getElementById('btn-crear').addEventListener('click', function (event) {
  event.preventDefault();
  open_popup();
});


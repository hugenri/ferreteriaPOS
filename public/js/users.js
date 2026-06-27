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

/* Funcion para obtener los datos y mostrarlos en la tabla */
async function getData() {
  let serverUrl = baseUrl + "usuarios/show";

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
      <tr data-id="${row["idUsuario"]}" >
                    <td>${row["nombre"]}</td>
                    <td>${row["apellidoPaterno"]}</td>
                    <td>${row["apellidoMaterno"]}</td>
                    <td>${row["email"]}</td>
                    <td>${row["perfil"]}</td>
                     <td class="cursor-pointer" data-estado="${row["estatus"]}">
                    <label class="switch">
                      <input type="checkbox" 
                        data-id="${row['idUsuario']}" 
                        data-estado="${row['estatus']}"
                        ${row["estatus"] === "activo" ? "checked" : ""}
                     onclick="changeStatus(event, this)">
                      <span class="slider"></span>
                    </label>
                  </td>
                    <td>${row["ultimoLogin"] !== null ? row["ultimoLogin"] : "nunca"
      }</td>
                    <td class="accion-columna">
                        <div class="custom-dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>

                            <div class="custom-dropdown-menu">
                              <a href="javascript:void(0);" 
                                 class="dropdown-item-custom"
                                 data-id="${row["idUsuario"]}" 
                                 onclick="openEditPopup(event)">
                                <i class="bi bi-pencil-square me-2"></i>
                                Editar
                              </a>

                              <a href="javascript:void(0);" 
                                 class="dropdown-item-custom text-danger"
                                 onclick="deleteUser(${row["idUsuario"]})">
                                <i class="bi bi-trash me-2"></i>
                                Eliminar
                              </a>
                            </div>
                        </div>
                    </td>
                  </tr>
            `,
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



// Función para cambiar el estatus y actualizar la base de datos
async function changeStatus(event, checkbox) {
  event.preventDefault(); // evita que el toggle cambie visualmente

  const idUsuario = checkbox.dataset.id;
  const estadoActual = checkbox.dataset.estado; // "activo" o "inactivo"
  const nuevoEstado = estadoActual === "activo" ? "inactivo" : "activo";
  const csrfToken = document.getElementById("csrfToken").value;

  try {
    const formData = new FormData();
    formData.append("id", idUsuario);
    formData.append("newStatus", nuevoEstado);
    formData.append("csrfToken", csrfToken);

    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas cambiar el estatus del usuario?"
    );

    if (isConfirmed) {
      const serveUrl = baseUrl + "usuarios/updateStatus";

      const response = await fetch(serveUrl, {
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const datos = await response.json();

      if (datos.estatus) {
        // Aplicamos el nuevo estado
        checkbox.checked = datos.newStatus === "activo";
        checkbox.dataset.estado = datos.newStatus; // actualizamos el atributo también
      } else {
        showErrorMessage(datos.mensaje, 900);
      }
    }
  } catch (error) {
    console.error("Error:", error);
    // revertimos visualmente
    checkbox.checked = estadoActual === "activo";
  }
}

// Función para manejar el evento de click en el botón "Eliminar"
async function deleteUser(id) {

  const csrfToken = document.getElementById("csrfToken").value;

  try {

    const formData = new FormData();
    formData.append("id", id);
    formData.append("csrfToken", csrfToken);

    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas eliminar el registro?"
    );

    if (isConfirmed) {
      const serveUrl = baseUrl + "usuarios/delete";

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

function openEditPopup(event) {
  event.preventDefault();

  const passwordInput = document.getElementById("password");
  passwordInput.removeAttribute("required");

  const fieldMappings = {
    id: "data-id", // idCliente se mapea a data-id
    nombre: 1, // segunda columna en la tabla
    apellidoPaterno: 2, // tercera columna en la tabla
    apellidoMaterno: 3, // cuarta columna en la tabla
    email: 4, // quinta columna en la tabla
    perfil: 5, // sexta columna en la tabla
  };

  const row = event.target.closest("tr");
  if (!row) return;
  for (const [field, position] of Object.entries(fieldMappings)) {
    const value =
      field === "id"
        ? event.target.getAttribute(position)
        : row.querySelector(`td:nth-child(${position})`).textContent;
    document.getElementById(field).value = value;

    // Si el campo es 'perfil', establece el valor del select y maneja las opciones

    if (field === "perfil") {
      const perfilSelect = document.getElementById("perfil");
      // Ocultar la opción seleccionada y mostrar las demás
      for (let option of perfilSelect.options) {
        if (option.value.toLowerCase() === value.toLowerCase()) {
          option.selected = true;
          option.style.display = "none"; //mostrar la opción seleccionada en la fila
        }
      }
    }
  }
  open_popup();
}


function exportar(action) {
  let serverUrl = baseUrl + "usuarios/exportar";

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


const form = document.getElementById('form'); // Declarar e inicializar la variable form    
document.getElementById('btn-submit').addEventListener('click', function (event) {
  event.preventDefault();

  const id = form.elements.id.value;
  let message = '';
  let serverUrl = "";

  if (id) {
    serverUrl = baseUrl + "usuarios/update";
    message = '¿Deseas actualizar los datos del usuario?';
  } else {
    serverUrl = baseUrl + "usuarios/create";
    message = '¿Deseas registrar los datos del usuario?';
  }

  submitFormData('form', serverUrl, message);
  document.querySelectorAll('#perfil option').forEach(option => option.style.display = ""); // Restablece a su estado original

});

//  el evento 'click' del botón "Cancelar"
document.getElementById("btn-cancelar").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById('id').value = "";
  close_popup(); //se cierra la ventana emergente

  document.querySelectorAll('#perfil option').forEach(option => option.style.display = ""); // Restablece a su estado original

});

function abrirformulario() {

  const passwordInput = document.getElementById("password");
  passwordInput.setAttribute("required", "required");

  open_popup();
}
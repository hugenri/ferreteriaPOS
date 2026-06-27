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
// Evento para cambiar el número de registros por página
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
  let serverUrl = baseUrl + "proveedores/loadProveedores";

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
      <tr data-id="${row["id_proveedor"]}" >
                    <td>${row["nombre"]}</td>
                    <td>${row["apellidoPaterno"]}</td>
                    <td>${row["apellidoMaterno"]}</td>
                    <td>${row["email"]}</td>
                    <td>${row["telefono"]}</td>
                    <td>${row["nombre_empresa"]}</td>
                     <td class="cursor-pointer" data-estado="${row["estado"]}">
      <label class="switch">
        <input type="checkbox" 
               data-id="${row['id_proveedor']}" 
               data-estado="${row['estado']}"
               ${row["estado"] === "activo" ? "checked" : ""} 
              onclick="return toggleEstadoProveedor(event, this)">
        <span class="slider"></span>
      </label>
    </td>
                  <td class="accion-columna">
    <div class="custom-dropdown">
        <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
            <i class="bi bi-three-dots-vertical"></i>
        </button>

        <div class="custom-dropdown-menu">
            <a href="javascript:void(0);" 
               class="dropdown-item-custom"
               data-id="${row["id_proveedor"]}" 
               onclick="openEditPopup(event)">
                <i class="bi bi-pencil-square me-2"></i>
                Editar
            </a>

            <a href="javascript:void(0);" 
               class="dropdown-item-custom text-danger"
               onclick="deleteData(${row["id_proveedor"]})">
                <i class="bi bi-trash me-2"></i>
                Eliminar
            </a>
        </div>
    </div>
</td>

                  </tr>`,
  });
}




//ordenar los datos por columna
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
async function deleteData(id) {
  try {
    const formData = new FormData();
    formData.append("csrfToken", document.getElementById("csrfToken").value);
    formData.append("id", id);

    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas eliminar el registro?"
    );

    if (isConfirmed) {
      let serveUrl = baseUrl + "proveedores/delete";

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

  const fieldMappings = {
    id: "data-id",
    nombre: 1,
    apellidoPaterno: 2,
    apellidoMaterno: 3,
    email: 4,
    telefono: 5,
    nombre_empresa: 6,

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


async function toggleEstadoProveedor(event, checkbox) {
  event.preventDefault(); // evita que el toggle cambie visualmente

  const idProveedor = checkbox.dataset.id;
  const estadoActual = checkbox.dataset.estado; // "activo" o "inactivo"
  const nuevoEstado = estadoActual === "activo" ? "inactivo" : "activo";

  const urlServer = baseUrl + "proveedores/cambiar_estado_proveedor";

  try {
    const isConfirmed = await showConfirmationDialog('Confirmación', '¿Desea cambiar el estado del proveedor?');

    if (isConfirmed) {
      const formData = new FormData();
      formData.append("csrfToken", document.getElementById("csrfToken").value);
      formData.append('id_proveedor', idProveedor);
      formData.append('nuevo_estado', nuevoEstado);

      const response = await fetch(urlServer, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const result = await response.json();

      if (result.estatus) {
        showSuccessMessage(result.mensaje, 2000);

        // Aplicamos el nuevo estado
        checkbox.checked = result.estado === "activo";
        checkbox.dataset.estado = result.estado; // actualizamos el atributo también
      } else {
        showErrorMessage(result.mensaje, 2000);
      }
    }
    // Si cancela, no cambiamos nada
  } catch (error) {
    console.error('Error:', error);
    // revertimos visualmente
    checkbox.checked = estadoActual === "activo";
  }

  return false;
}


function exportar(action) {

  let serverUrl = baseUrl + "proveedores/exportar";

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



//  let form = document.getElementById('form'); // Declarar e inicializar la variable form    form.addEventListener('submit', function(event) {
document.getElementById('btn-submit').addEventListener('click', function (event) {
  event.preventDefault();

  const id = document.getElementById('id').value;
  let message = '';
  let serverUrl = "";

  if (id) {
    serverUrl = baseUrl + "proveedores/edit";
    message = '¿Deseas actualizar los datos del proveedor?';
  } else {
    serverUrl = baseUrl + "proveedores/create";
    message = '¿Deseas registrar los datos del proveedor?';
  }

  submitFormData('form', serverUrl, message);
  document.getElementById('id').value = '';

});

//  el evento 'click' del botón "Cancelar"
document.getElementById("btn-cancelar").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById('id').value = "";
  close_popup(); //se cierra la ventana emergente
});
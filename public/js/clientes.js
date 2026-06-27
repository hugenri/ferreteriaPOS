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
  let serverUrl = baseUrl + "clientes/loadClientes";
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
      // Escapar datos para HTML para evitar XSS
      const escape = (str) => (str || '').toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

      return `
      <tr data-id="${escape(row["idCliente"])}"
          data-nombre="${escape(row["nombre"])}"
          data-apellido-paterno="${escape(row["apellidoPaterno"])}"
          data-apellido-materno="${escape(row["apellidoMaterno"])}"
          data-rfc="${escape(row["rfc"])}"
          data-calle="${escape(row["calle"])}"
          data-numero="${escape(row["numero"])}"
          data-colonia="${escape(row["colonia"])}"
          data-municipio="${escape(row["municipio"])}"
          data-estado="${escape(row["estado"])}"
          data-cp="${escape(row["cp"])}"
          data-telefono="${escape(row["telefono"])}"
          data-email="${escape(row["email"])}">
        <td>${escape(row["nombre"])}</td>
        <td>${escape(row["apellidoPaterno"])}</td>
        <td>${escape(row["apellidoMaterno"])}</td>
        <td>${escape(row["rfc"])}</td>
        <td class="text-center">
          <button class="btn btn-sm btn-outline-primary" onclick="verDireccion(this)" title="Ver dirección">
            <i class="bi bi-geo-alt"></i> Ver
          </button>
        </td>
        <td>${escape(row["telefono"])}</td>
        <td>${escape(row["email"])}</td>
       <td class="accion-columna">
    <div class="custom-dropdown">
        <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
            <i class="bi bi-three-dots-vertical"></i>
        </button>

        <div class="custom-dropdown-menu">
            <a href="javascript:void(0);" 
               class="dropdown-item-custom"
               onclick="openEditPopup(event)">
                <i class="bi bi-pencil-square me-2"></i>
                Editar
            </a>

            <a href="javascript:void(0);" 
               class="dropdown-item-custom text-danger"
               onclick="deleteCliente(${row["idCliente"]})">
                <i class="bi bi-trash me-2"></i>
                Eliminar
            </a>
        </div>
    </div>
</td>

      </tr>`;
    },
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

function verDireccion(button) {
  const row = button.closest("tr");

  document.getElementById('modal-nombre-cliente').textContent =
    `${row.dataset.nombre} ${row.dataset.apellidoPaterno} ${row.dataset.apellidoMaterno}`.trim();

  document.getElementById('modal-calle').textContent = row.dataset.calle || '';
  document.getElementById('modal-numero').textContent = row.dataset.numero || '';
  document.getElementById('modal-colonia').textContent = row.dataset.colonia || '';
  document.getElementById('modal-municipio').textContent = row.dataset.municipio || '';
  document.getElementById('modal-estado').textContent = row.dataset.estado || '';
  document.getElementById('modal-cp').textContent = row.dataset.cp || '';

  document.getElementById('dirModal').style.display = 'flex';
  document.body.style.overflow = 'hidden';
}

function cerrarDireccion() {
  document.getElementById('dirModal').style.display = 'none';
  document.body.style.overflow = '';
}




// Función para manejar el evento de click en el botón "Eliminar"
async function deleteCliente(id) {
  try {
    const formData = new FormData();
    formData.append("csrfToken", document.getElementById("csrfToken").value);
    formData.append("id", id);

    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas eliminar el registro?"
    );

    if (isConfirmed) {
      let serveUrl = baseUrl + "clientes/delete";

      const response = await fetch(serveUrl, {
        method: "POST",
        body: formData,
        headers: {
          "X-Requested-With": "XMLHttpRequest",
          "X-CSRF-TOKEN": document.getElementById("csrfToken").value
        }
      });

      const datos = await response.json();

      if (datos.estatus) {
        console.log(datos.mensaje);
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
    id: "data-id", // idCliente se mapea a data-id
    nombre: 1, // segunda columna en la tabla
    apellidoPaterno: 2, // tercera columna en la tabla
    apellidoMaterno: 3, // cuarta columna en la tabla
    rfc: 4, // quinta columna en la tabla
    calle: 5, // sexta columna en la tabla
    numero: 6, // séptima columna en la tabla
    colonia: 7, // octava columna en la tabla
    municipio: 8, // novena columna en la tabla
    estado: 9, // décima columna en la tabla
    cp: 10, // undécima columna en la tabla
    telefono: 11, // duodécima columna en la tabla
    email: 12, // decimotercera columna en la tabla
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

function openEditPopup(event) {
  event.preventDefault();

  const row = event.target.closest("tr");
  if (!row) return;

  // Usar data attributes para obtener los valores
  const fieldMappings = {
    id: "id",
    nombre: "nombre",
    apellidoPaterno: "apellidoPaterno",
    apellidoMaterno: "apellidoMaterno",
    rfc: "rfc",
    calle: "calle",
    numero: "numero",
    colonia: "colonia",
    municipio: "municipio",
    estado: "estado",
    cp: "cp",
    telefono: "telefono",
    email: "email"
  };

  // Llenar el formulario con los datos del row
  for (const [field, dataAttr] of Object.entries(fieldMappings)) {
    const inputElement = document.getElementById(field);
    if (inputElement) {
      const value = row.dataset[dataAttr] || '';
      inputElement.value = value;
    }
  }

  // Abrir el popup
  open_popup();
}
//función para exportar los datos
function exportar(action) {

  let serverUrl = baseUrl + "clientes/exportar";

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
  let serverUrl = '';
  const id = document.getElementById('id').value;

  let message = '';
  if (id) {
    serverUrl = baseUrl + "clientes/update";
    message = '¿Deseas actualizar los datos del cliente?';
  } else {
    serverUrl = baseUrl + "clientes/create";
    message = '¿Deseas registrar los datos del cliente?';
  }

  submitFormData('form', serverUrl, message);
});

//  el evento 'click' del botón "Cancelar"
document.getElementById("btn-cancelar").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById('id').value = "";
  close_popup(); //se cierra la ventana emergente
});
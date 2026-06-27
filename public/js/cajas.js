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
document.getElementById("num_registros-movimientos").addEventListener(
  "change",
  function () {
    //resetear la paginacion
    document.getElementById("pagina").value = 1;
    getData();
  },
  false
);

async function getData() {

  let serverUrl = baseUrl + "cajas/show";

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
    renderRow: (row) => `<tr data-id="${row["id_caja"]}">
                              <td class="text-nowrap">${row["nombre"]}</td>
                              <td class="text-nowrap">${row["ubicacion"]}</td>
                              <td data-descripcion="${row["descripcion"]}" onclick="showDescription(this)"><button class="btn btn-info">Ver</button></td>
                                <td class="cursor-pointer" data-estado="${row["estado"]}">
                                 <label class="switch">
                                 <input type="checkbox" 
                                   data-id="${row['id_caja']}" 
                                      data-estado="${row['estado']}"
                                     ${row["estado"].toLowerCase().trim() === "activa" ? "checked" : ""} 
                                     onclick="return changeStatus(event, this)">
                                     <span class="slider"></span>
                                      </label>
                                       </td>
                              <td class="text-nowrap">${row["fecha_registro"]}</td>
                              <td class="accion-columna">
                                <div class="custom-dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
                            <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <div class="custom-dropdown-menu">
                            <a href="javascript:void(0);" class="dropdown-item-custom" onclick="open_formCashRegister(${row["id_caja"]}, '${row["estado_caja"]}', '${row["nombre_completo_empleado"]}')">
                            <i class="bi bi-cash-coin me-2"></i>
                            Administrar Caja
                            </a>
                            <a href="javascript:void(0);" class="dropdown-item-custom" data-id="${row["id_caja"]}" onclick="openEditPopup(event)">
                            <i class="bi bi-pencil-square me-2"></i>
                            Editar
                            </a>
                            <a href="javascript:void(0);" class="dropdown-item-custom text-danger" onclick="eliminarCaja(${row["id_caja"]})">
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

document
  .getElementById("btn-submit")
  .addEventListener("click", function (event) {
    event.preventDefault();

    const id = document.getElementById("id").value;

    let message = "";
    if (id) {
      serverUrl = baseUrl + "cajas/update";
      message = "¿Deseas actualizar los datos de la caja?";
    } else {
      serverUrl = baseUrl + "cajas/create";
      message = "¿Deseas registrar los datos de la caja?";
    }

    submitFormData("form", serverUrl, message);
  });


//  el evento 'click' del botón "Cancelar"
document.getElementById("btn-cancelar").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById('id').value = "";
  close_popup(); //se cierra la ventana emergente
});


function openEditPopup(event) {
  event.preventDefault();

  const fieldMappings = {
    id: "data-id", //  se mapea a data-id
    nombreCaja: 1, // segunda columna en la tabla
    ubicacion: 2, // tercera columna en la tabla
    descripcion: 3, // cuarta columna en la tabla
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

async function abrirCaja() {


  const form = document.getElementById("formCashRegister");

  // Ahora validamos el formulario completo, que incluye la validación personalizada
  if (!form.checkValidity()) {
    form.classList.add('was-validated');  // Mostrar mensajes de error
    showErrorMessage("Por favor, completa todos los campos correctamente.", 2000);
    return;  // Salimos porque no es válido
  }
  let message = "¿Estás seguro de que deseas abrir esta caja?";
  const isConfirmed = await showConfirmationDialog("Confirmación", message);
  if (isConfirmed) {

    const csrfToken = document.getElementById("csrfToken").value;
    const formData = new FormData(form);
    formData.append("csrfToken", csrfToken);
    let serverUrl = baseUrl + "cajas/abrir_caja";

    try {
      const response = await fetch(serverUrl, { // se envia la peticion al servidor
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const result = await response.json();
      if (result.estatus === true) { // si la peticion es exitosa
        showSuccessMessage(result.mensaje, 2000);
        setTimeout(() => {
          limpiarFormularioAperturaCaja();
          cerrar_formulario_apertura_caja();
        }, 2100);
      } else {
        showErrorMessage(result.mensaje, 2000); // si la peticion no es exitosa
      }
    } catch (error) {
      console.error("Error en la petición:", error);
    }
  }
}

async function open_formCashRegister(id_caja) {
  const formData = new FormData();
  const csrfToken = document.getElementById("csrfToken").value;
  formData.append("id_caja", id_caja);
  formData.append("csrfToken", csrfToken);
  let serverUrl = baseUrl + "cajas/get_caja";

  const btnAction = document.getElementById("btn-open-cashRegister");
  const btnClose = document.getElementById("btn-close-cash-register");
  const btnRegisterMovement = document.getElementById("btn-register-movement");
  let empleado = document.getElementById("empleado_cierre");
  let monto_total_ventas = document.getElementById("monto-ventas-sistema");
  const efectivo_inicial = document.getElementById("efectivo_inicial");
  const entradas_dinero = document.getElementById("entradas_dinero");
  const salida_dinero = document.getElementById("salida_dinero");



  try {
    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    const data = await response.json();

    if (data.estatus === false && data.administrador === false) {
      showErrorMessage(data.mensaje, 2000);
      return;
    }

    if (data.estatus === true && data.datos.estado_caja === "abierta") {
      document.getElementById("idCaja").value = data.datos.id_caja;

      let monto_total =
        Number(data.datos.monto_apertura) +
        Number(data.datos.total_ingresos) -
        Number(data.datos.total_egresos);

      monto_total_ventas.innerText = formatearMonto(monto_total);
      setFechaHoraActual("fecha_cierre");
      btnAction.disabled = true;
      btnClose.disabled = false;
      btnRegisterMovement.disabled = false;
      // Asignar el valor de nombreEmpleado al campo "empleado"
      empleado.value = data.datos.nombre_empleado;
      efectivo_inicial.innerText = formatearMonto(data.datos.monto_apertura);
      entradas_dinero.innerText = formatearMonto(data.datos.total_ingresos);
      salida_dinero.innerText = formatearMonto(data.datos.total_egresos);
    } else {
      setFechaHoraActual("date");
      btnAction.disabled = false;
      btnClose.disabled = true;
      btnRegisterMovement.disabled = true;
    }
    // Mostrar formulario
    document.getElementById("cash-register").style.display = "block";
    // Configurar campos dinámicamente
    document.getElementById("id_caja").value = id_caja;
  } catch (error) {
    console.error("Error en la petición:", error);
  }
}

async function cerrarCaja() {
  let message = "¿Estás seguro de que deseas cerrar esta caja?";
  const isConfirmed = await showConfirmationDialog("Confirmación", message);
  if (isConfirmed) {
    const form = document.getElementById("formCloseCashRegister");
    const formData = new FormData(form);
    // Obtener los valores de los campos hidden
    const idCaja = document.getElementById("idCaja").value;
    const csrfToken = document.querySelector('input[name="csrfToken"]').value;

    // Agregar los valores al FormData
    formData.append("idCaja", idCaja);
    formData.append("csrfToken", csrfToken);
    let serverUrl = baseUrl + "cajas/cerrar_caja";

    try {
      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const result = await response.json();
      if (result.estatus === true) {
        showSuccessMessage(result.mensaje, 2000);
        setTimeout(() => {
          limpiarFormularioCierreCaja();
          cerrar_formulario_apertura_caja();
        }, 2200);
      } else {
        showErrorMessage(result.mensaje, 2000);
      }
    } catch (error) {
      console.error("Error en la petición:", error);
    }
  }
}


//funcion para cerrar ventana modal de Administrar Caja
function cerrar_formulario_apertura_caja() {

  restablecer_pestanas();
}

//funcion para restablecer las pestañas
function restablecer_pestanas() {
  // Volver a la primera pestaña (Apertura de Caja)
  const firstTab = document.getElementById("open-tab");
  const firstTabPane = document.getElementById("open");

  if (firstTab && firstTabPane) {
    // Remover 'active' de todas las pestañas
    document.querySelectorAll('#cashRegisterTabs .nav-link').forEach(tab => {
      tab.classList.remove('active');
      tab.setAttribute('aria-selected', 'false');
    });

    // Remover 'show active' de todos los contenidos
    document.querySelectorAll('#cashRegisterTabs + .tab-content .tab-pane').forEach(pane => {
      pane.classList.remove('show', 'active');
    });

    // Activar la primera pestaña
    firstTab.classList.add('active');
    firstTab.setAttribute('aria-selected', 'true');
    firstTabPane.classList.add('show', 'active');
  }

  // Limpiar datos si es necesario
  limpiarDatosMovimientos();

  // Cerrar/ocultar el formulario
  const cashRegister = document.getElementById("cash-register");
  if (cashRegister) {
    cashRegister.style.display = "none";
    // O si usas clases: cashRegister.classList.add('d-none');
  }
}

function resetAllFormValidations() {
  const allForms = document.querySelectorAll('form');
  allForms.forEach(form => {
    form.reset();
    form.classList.remove("was-validated");
    const inputs = form.querySelectorAll("input, select, textarea");
    inputs.forEach(input => {
      input.classList.remove("is-valid", "is-invalid");
    });
  });
}

//funcion para limpiar los datos de la tabla de movimientos
function limpiarDatosMovimientos() {
  // Limpiar tbody de la tabla
  const tbody = document.getElementById("tabla-tbody-movimientos");
  if (tbody) {
    tbody.innerHTML = "";
  }

  // Limpiar lista de movimientos
  const movementsList = document.getElementById("movementsList");
  if (movementsList) {
    movementsList.innerHTML = "";
  }

  // Limpiar total si existe
  const totalLabel = document.getElementById("lbl-total-movimientos");
  if (totalLabel) {
    totalLabel.textContent = "";
  }
  resetAllFormValidations();
  document.getElementById("monto_caja_cierre").value = " ";
  document.getElementById("diferencia-caja").textContent = "$0.00";
  document.getElementById("empleado_cierre").value = "";

  document.getElementById("efectivo_inicial").innerText = "0.00";
  document.getElementById("entradas_dinero").innerText = "0.00";
  document.getElementById("salida_dinero").innerText = "0.00";

  document.getElementById("fecha_cierre").value = "";
  document.getElementById("monto-ventas-sistema").innerText = "0.00";

}

function setFechaHoraActual(dateinput) {
  const inputFecha = document.getElementById(dateinput);

  // Obtener la fecha y hora actual
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, "0"); // Meses van de 0 a 11
  const day = String(now.getDate()).padStart(2, "0");
  const hours = String(now.getHours()).padStart(2, "0");
  const minutes = String(now.getMinutes()).padStart(2, "0");

  // Formato para datetime-local (YYYY-MM-DDTHH:MM)
  const formattedDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
  inputFecha.value = formattedDateTime;
}

function showDescription(element) {
  const description = element.getAttribute("data-descripcion");
  const modal = document.getElementById("descripcion-modal");
  const caja_description = document.getElementById("caja_description");

  caja_description.textContent = description;
  modal.style.display = "block";
}

function close_descripcion() {
  const modal = document.getElementById("descripcion-modal");
  modal.style.display = "none";
}
// Close the modal when clicking outside of it
window.onclick = function (event) {
  const modal = document.getElementById("descripcion-modal");
  if (event.target == modal) {
    modal.style.display = "none";
  }
};


async function changeStatus(event, checkbox) {
  event.preventDefault();

  const idCaja = checkbox.dataset.id;
  const estadoActual = checkbox.dataset.estado;

  const isConfirmed = await showConfirmationDialog(
    "Confirmación",
    "¿Deseas cambiar el estado de la caja?"
  );

  if (!isConfirmed) {
    return false;
  }

  try {
    const formData = new FormData();
    formData.append("id", idCaja);
    formData.append("csrfToken", document.getElementById("csrfToken").value);
    formData.append("currentStatus", estadoActual); //SOLO el actual

    const response = await fetch(baseUrl + "cajas/changeStatus", {
      method: "POST",
      body: formData,
      headers: {
        "X-Requested-With": "XMLHttpRequest"
      }
    });

    const datos = await response.json();

    if (datos.estatus) {
      showSuccessMessage(datos.mensaje, 2000);

      //aplicar cambio con lo que manda el backend
      const estado = datos.newStatus.toLowerCase().trim();

      checkbox.checked = estado === "activa";
      checkbox.dataset.estado = estado;

    } else {
      showErrorMessage(datos.mensaje, 900);
      checkbox.checked = estadoActual === "activa";
    }

  } catch (error) {
    console.error("Error:", error);
    checkbox.checked = estadoActual === "activa";
  }

  return false;
}
//funcion para cargar los empleados
async function cargarEmpleados() {
  console.log("Cargando empleados...");
  try {
    let response = await fetch(baseUrl + "usuarios/getUsers");
    let data = await response.json();

    if (data.estatus) {
      let dropdown = document.getElementById("empleadoDropdown");
      dropdown.innerHTML = ""; // Limpiar opciones previas

      data.data.forEach((empleado) => {
        let item = document.createElement("a");
        item.className = "dropdown-item";
        item.href = "#";
        item.textContent = empleado.nombreCompleto;
        item.onclick = function (e) {
          e.preventDefault();
          seleccionarEmpleado(empleado.idUsuario, empleado.nombreCompleto);
        };
        dropdown.appendChild(item);
      });
    } else {
      console.error("No se pudieron cargar los empleados");
    }
  } catch (error) {
    console.error("Error al cargar los empleados:", error);
  }
}

const empleadoInput = document.getElementById("empleado");

// Bloquear escritura
empleadoInput.addEventListener('keydown', (e) => e.preventDefault());
empleadoInput.addEventListener('paste', (e) => e.preventDefault());

//funcion para mostrar el dropdown
function toggleDropdown() {
  let dropdown = document.getElementById("empleadoDropdown");
  let empleadoInput = document.getElementById("empleado");

  dropdown.classList.toggle("show");

  // Remover las clases de validación al abrir el dropdown
  if (dropdown.classList.contains("show")) {
    empleadoInput.classList.remove('is-valid', 'is-invalid');
  }

  // Cargar empleados si aún no se han cargado
  if (dropdown.children.length === 0) {
    cargarEmpleados();
  }
}

function seleccionarEmpleado(id, nombre) {
  let empleadoInput = document.getElementById("empleado");
  let idEmpleado = document.getElementById("idEmpleado");
  let dropdown = document.getElementById("empleadoDropdown");

  // Asignar valores
  empleadoInput.value = nombre;
  idEmpleado.value = id;

  // Solo marcar como válido cuando realmente se selecciona
  empleadoInput.classList.remove('is-invalid');
  empleadoInput.classList.add('is-valid');

  // Cerrar dropdown
  dropdown.classList.remove("show");
}

// Cerrar dropdown al hacer clic fuera
document.addEventListener("click", function (e) {
  let empleadoInput = document.getElementById("empleado");
  let dropdown = document.getElementById("empleadoDropdown");

  if (empleadoInput && dropdown &&
    !empleadoInput.contains(e.target) &&
    !dropdown.contains(e.target)) {

    dropdown.classList.remove("show");

    // Validar al cerrar el dropdown sin selección
    let idEmpleado = document.getElementById("idEmpleado");
    if (!idEmpleado.value) {
      // No se seleccionó nada, remover el estado válido si existe
      empleadoInput.classList.remove('is-valid');
      // Opcionalmente marcar como inválido si el usuario interactuó pero no seleccionó
      if (empleadoInput.value === "") {
        empleadoInput.classList.remove('is-invalid');
      }
    }
  }
});



// Evento para buscar movimientos
document.getElementById("campo-busqueda-movimientos").addEventListener(
  "keyup",
  function () {
    getTodayMovements();
  },
  false
);

// Evento para cambiar el número de registros a mostrar
document.getElementById("num_registros-movimientos").addEventListener(
  "change",
  function () {
    //resetear la paginacion
    document.getElementById("pagina-movimientos").value = 1;
    getTodayMovements();
  },
  false
);

//metodo para obtener los movimientos del día
async function getTodayMovements() {

  let serverUrl = baseUrl + "cajaMovimientos/showMovements";
  let valorCaja = document.getElementById("id_caja").value;
  let formData = new FormData();
  formData.append("campo", document.getElementById("campo-busqueda-movimientos").value);
  formData.append("registros", document.getElementById("num_registros-movimientos").value);
  formData.append("pagina", parseInt(document.getElementById("pagina-movimientos").value) || 1);
  formData.append("orderCol", document.getElementById("orderCol-movimientos").value);
  formData.append("orderType", document.getElementById("orderType-movimientos").value);
  formData.append("id_caja", valorCaja);

  await fetchPaginatedData({
    paginationFunction: 'nextPageMovements',
    serverUrl,
    formData,
    tableBody: document.getElementById("tabla-tbody-movimientos"),
    paginationContainer: "nav-paginacion-movimientos",
    totalLabel: document.getElementById("lbl-total-movimientos"),
    renderRow: (row) => `<tr data-id="${row["id_movimiento"]}">
              <td>${row["tipo_movimiento"]}</td> <!-- Tipo Movimiento -->
              <td>${row["monto"]}</td> <!-- Monto -->
              <td class="text-nowrap">${row["concepto"]}</td> <!-- Concepto -->
              <td>${row["fecha_movimiento"]}</td> <!-- Fecha Movimiento -->
              <td class="text-nowrap">${row["usuario"]}</td> <!-- Usuario -->
              <td>${row["codigo_venta"] || "N/A"}</td> <!-- Código Venta -->
              <td class="text-nowrap">${row["referencia"] || "N/A"}</td> <!-- Referencia -->
          </tr>`,
  });
}

// Método para obtener la siguiente página de movimientos
function nextPageMovements(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina-movimientos").value = pageNumber;
  getTodayMovements();
}

// Evento para ordenar por columna de movimientos
let columns_movimientos = document.getElementsByClassName("sort");
let tamanio_movimientos = columns_movimientos.length;
for (let i = 0; i < tamanio_movimientos; i++) {
  columns_movimientos[i].addEventListener("click", ordenar_columna_movimientos);
}
// Función para ordenar por columna de movimientos
function ordenar_columna_movimientos(e) {
  let elemento = e.target;
  let arrow = elemento.querySelector(".sort-arrow");

  document.getElementById("orderCol-movimientos").value = elemento.cellIndex;

  if (elemento.classList.contains("asc")) {
    document.getElementById("orderType-movimientos").value = "asc";
    elemento.classList.remove("asc");
    elemento.classList.add("desc");
    arrow.textContent = "▼";
  } else {
    document.getElementById("orderType-movimientos").value = "desc";
    elemento.classList.remove("desc");
    elemento.classList.add("asc");
    arrow.textContent = "▲";
  }
  console.log("Ordenando por columna: " + elemento.cellIndex);
  getTodayMovements();
}

// Método para obtener los movimientos del día
async function getMovimientosDeHoy() {
  try {
    // URL del servidor donde se realiza la consulta (ajusta esta URL según tu configuración)
    let serverUrl = baseUrl + "cajaMovimientos/getMovimientosDeHoy"; // Aquí ajustamos la URL para obtener los movimientos
    let formData = new FormData();
    formData.append("id_caja", document.getElementById("id_caja").value);
    // Realizamos la solicitud POST al servidor
    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData, // Si necesitas enviar datos, descomenta esto
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    const data = await response.json(); // Parsear la respuesta como JSON

    if (data.estatus == false) {
      return;
    } else {

      let listItems = "";
      // Generar los elementos de la lista con los datos obtenidos
      data.datos.forEach(function (row) {
        // Verificar si el concepto es diferente de "Venta de productos"
        if (row["concepto"] !== "Venta de productos") {
          const esIngreso = row["tipo_movimiento"].toLowerCase() === "ingreso";
          const color = esIngreso ? "text-primary" : "text-danger";
          const signo = esIngreso ? "+" : "-";

          listItems += `
    <li class="list-group-item">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <strong class="${color}">${row["tipo_movimiento"]}</strong> 
          <span class="${color}">${signo}${formatCurrency(row["monto"])}</span><br>
          <small class="text-muted">${row["concepto"]}</small>
        </div>
        <div class="text-end">
          <small>Hora: ${row["hora_movimiento"]}</small><br>
          <small>${row["usuario"]}</small>
        </div>
      </div>
      ${row["referencia"]
              ? `<small class="text-muted">Referencia: ${row["referencia"]}</small>`
              : ""
            }
    </li>
  `;
        }
      });

      // Insertar el contenido generado en la lista
      document.getElementById("movementsList").innerHTML = listItems;
    }
  } catch (error) {
    console.error("Error al obtener los datos:", error);
  }
}

// Función para formatear montos como moneda
function formatCurrency(amount) {
  return new Intl.NumberFormat("es-MX", {
    style: "currency",
    currency: "MXN",
  }).format(amount);
}

// Función para formatear fechas
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString("es-MX", {
    year: "numeric",
    month: "2-digit",
    day: "2-digit",
  });
}

// Evento cuando se carga el contenido de la pestaña
document.addEventListener("DOMContentLoaded", function () {
  // Evento cuando la pestaña de "Historial del Día" se activa
  var historyTab = document.getElementById("history-tab");
  historyTab.addEventListener("shown.bs.tab", function (event) {
    // Llamamos a la función cuando se muestra la pestaña
    getTodayMovements();
  });
  var movements_tab = document.getElementById("movements-tab");
  movements_tab.addEventListener("shown.bs.tab", function (event) {
    // Llamamos a la función cuando se muestra la pestaña
    getMovimientosDeHoy();
  });

  var historial_arqueo_tab = document.getElementById("historial-arqueo-tab");
  historial_arqueo_tab.addEventListener("shown.bs.tab", function (event) {
    // Llamamos a la función cuando se muestra la pestaña
    setFechaCierreCaja(0);
  });
});

async function registrarMovimientoEnCaja() {

  const form = document.getElementById("formRegisterMovement");
  //se valida el formulario completo
  if (!form.checkValidity()) {
    form.classList.add('was-validated');  // Mostrar mensajes de error
    showErrorMessage("Por favor, completa todos los campos correctamente.", 2000);
    return;  //se sale porque no es válido
  }
  let message = "¿Estás seguro de que deseas registrar este movimiento?";
  const isConfirmed = await showConfirmationDialog("Confirmación", message);

  if (isConfirmed) {

    const formData = new FormData(form);
    // Obtener los valores de los campos hidden
    const idCaja = document.getElementById("idCaja").value;
    const csrfToken = document.querySelector('input[name="csrfToken"]').value;
    // Agregar los valores al FormData
    formData.append("idCaja", idCaja);
    formData.append("csrfToken", csrfToken);
    let serverUrl = baseUrl + "cajaMovimientos/registrarMovimientoEnCaja";

    try {
      const response = await fetch(serverUrl, { //envia los datos al servidor
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const result = await response.json(); //obtiene la respuesta del servidor

      if (result.estatus === true) { //si la respuesta es true
        showSuccessMessage(result.mensaje, 2000); //muestra el mensaje de exito
        setTimeout(() => {
          limpiarFormularioMovimiento(); //limpia el formulario
          getMovimientosDeHoy(); //obtiene los movimientos del dia
        }, 2100);
      } else { //si la respuesta es false
        showErrorMessage(result.mensaje, 2000); //muestra el mensaje de error
      }
    } catch (error) { //si hay un error
      console.error("Error en la petición:", error);
    }
  }
}


// Esta función se llama cuando el usuario ingresa el monto en caja
function calcularMontoCaja() {
  // Obtener los valores de los montos
  // Eliminar las comas y convertir el valor en número
  const montoSistema = parseFloat(document.getElementById('monto-ventas-sistema').textContent.replace(/,/g, '')) || 0;
  const input = document.getElementById('monto_caja_cierre');
  const montoCajaTexto = input.value.trim();
  // Obtener el span de la diferencia
  const diferenciaCaja = document.getElementById('diferencia-caja');

  if (montoSistema == 0.00) {
    return;
  }
  //Validar que sea un número válido
  const regex = /^(\d{1,3}(,\d{3})*|\d+)(\.\d{1,2})?$/;

  //No es número válido
  if (!regex.test(montoCajaTexto)) {
    input.classList.add('is-invalid');
    //Resetear diferencia
    diferenciaCaja.textContent = "$0.00";
    diferenciaCaja.classList.remove('saldo-negativo', 'saldo-positivo');
    diferenciaCaja.classList.add('saldo-correcto');
    return;
  }
  input.classList.remove('is-invalid');


  const montoCajaCierre = Number(montoCajaTexto.replace(/,/g, ''));

  // Calcular la diferencia
  const diferencia = montoCajaCierre - montoSistema;


  // Cambiar el color dependiendo del valor de la diferencia
  if (diferencia < 0) {
    diferenciaCaja.classList.remove('saldo-positivo', 'saldo-correcto');
    diferenciaCaja.classList.add('saldo-negativo');
  } else if (diferencia > 0) {
    diferenciaCaja.classList.remove('saldo-negativo', 'saldo-correcto');
    diferenciaCaja.classList.add('saldo-positivo');
  } else {
    diferenciaCaja.classList.remove('saldo-negativo', 'saldo-positivo');
    diferenciaCaja.classList.add('saldo-correcto');
  }
  // Mostrar la diferencia formateada, agregar "+" si la diferencia es positiva
  if (diferencia > 0) {
    diferenciaCaja.textContent = "$" + "+" + formatearMonto(diferencia);
  } else {
    diferenciaCaja.textContent = "$" + formatearMonto(diferencia);
  }

}

// Función para formatear el monto como moneda
function formatearMonto(monto) {
  const formatoMoneda = new Intl.NumberFormat('en-US', {
    style: 'decimal',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });

  return formatoMoneda.format(monto);
}

function limpiarFormularioCierreCaja() {
  // Limpiar los campos de texto
  // Limpiar el formulario utilizando el método reset()
  document.getElementById('formCloseCashRegister').reset();


  // Limpiar el monto en sistema y la diferencia
  document.getElementById('monto-ventas-sistema').textContent = '';
  document.getElementById('diferencia-caja').textContent = '';

  // Limpiar los posibles mensajes de error (si estás usando el formulario con validación)
  document.querySelectorAll('.invalid-feedback').forEach(feedback => {
    feedback.style.display = 'none';
  });

  // Limpiar las clases de los campos en caso de que tengan estados de error
  document.querySelectorAll('.form-control').forEach(input => {
    input.classList.remove('is-invalid', 'is-valid');
  });
}

function limpiarFormularioAperturaCaja() {
  // Limpiar los campos de texto
  // Limpiar el formulario utilizando el método reset()
  document.getElementById('formCashRegister').reset();

  // Limpiar el valor de los campos ocultos
  document.getElementById('id_caja').value = '';

  // Limpiar los posibles mensajes de error (si estás usando el formulario con validación)
  document.querySelectorAll('.invalid-feedback').forEach(feedback => {
    feedback.style.display = 'none';
  });

  // Limpiar las clases de los campos en caso de que tengan estados de error
  document.querySelectorAll('.form-control').forEach(input => {
    input.classList.remove('is-invalid', 'is-valid');
  });


}

function limpiarFormularioMovimiento() {

  // Limpiar el formulario utilizando el método reset()
  document.getElementById('formRegisterMovement').reset();

  // Limpiar los posibles mensajes de error (si estás usando el formulario con validación)
  document.querySelectorAll('.invalid-feedback').forEach(feedback => {
    feedback.style.display = 'none';
  });

  // Limpiar las clases de los campos en caso de que tengan estados de error
  document.querySelectorAll('.form-control').forEach(input => {
    input.classList.remove('is-invalid', 'is-valid');
  });
  // Limpiar los campos de texto y los valores de los selectores
  document.getElementById('tipo_movimiento').value = 'ingreso';  // Restablecer al valor por defecto

  // Restablecer el tipo de movimiento a "ingreso" por defecto
  document.getElementById('tipo_movimiento').classList.remove('is-invalid');
}


async function eliminarCaja(id_caja) {
  const message = "¿Estás seguro de que deseas eliminar esta caja?";
  const isConfirmed = await showConfirmationDialog("Confirmación", message);
  if (isConfirmed) {
    const csrfToken = document.querySelector('input[name="csrfToken"]').value;
    const formData = new FormData();
    formData.append("id", id_caja);
    formData.append("csrfToken", csrfToken);
    let serverUrl = baseUrl + "cajas/delete";

    try {
      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const result = await response.json();
      if (result.estatus === true) {
        showSuccessMessage(result.mensaje, 2000);
        getData();
      } else {
        showErrorMessage(result.mensaje, 2000);
      }
    } catch (error) {
      console.error("Error en la petición:", error);
    }
  }
}


function exportar(action) {
  let serverUrl = baseUrl + "cajas/exportar";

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


function exportarMovimientosCaja(action) {
  let serverUrl = baseUrl + "cajaMovimientos/exportar";

  let formData = new FormData();
  formData.append("campo", document.getElementById("campo-busqueda-movimientos").value);
  formData.append("registros", document.getElementById("num_registros-movimientos").value);
  formData.append("pagina", parseInt(document.getElementById("pagina-movimientos").value) || 1);
  formData.append("orderCol", document.getElementById("orderCol-movimientos").value);
  formData.append("orderType", document.getElementById("orderType-movimientos").value);


  formData.append("action", action);

  // Crear un formulario de forma dinámica
  let formMovimientos = document.createElement("form");
  formMovimientos.setAttribute("method", "POST");
  formMovimientos.setAttribute("action", serverUrl);

  // Agregar los datos del formulario al nuevo formulario dinámicamente
  formData.forEach((value, key) => {
    let input = document.createElement("input");
    input.type = "hidden";
    input.name = key;
    input.value = value;
    formMovimientos.appendChild(input);
  });

  // Agregar el formulario al cuerpo del documento y enviarlo
  document.body.appendChild(formMovimientos);
  formMovimientos.submit(); // Enviar el formulario

  //eliminar el formulario después de enviarlo para no dejarlo en el DOM
  formMovimientos.remove();
}

function cerrar_modal_administrar_cajas() {
  document.getElementById("modal_administrar_cajas").style.display = "none";
}


async function cargarHistorialAperturaCierreCaja() {
  try {
    const fecha = document.getElementById('fecha-arqueo').value;
    const serverUrl = baseUrl + "cajaMovimientos/getHistorialCierreCaja";
    const formData = new FormData();
    formData.append("fecha", fecha);
    const response = await fetch(serverUrl, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    const res = await response.json();

    const contenedor = document.getElementById("contenedor-arqueos");
    contenedor.innerHTML = "";

    if (res.estatus && Array.isArray(res.datos)) {
      res.datos.forEach(arqueo => {
        // Configuramos los colores de los badges de Bootstrap
        const statusBadge = arqueo.estado === 'cerrada' ? 'bg-danger' : 'bg-success';

        const diferenciaNum = parseFloat(arqueo.diferencia) || 0;
        const diferenciaClass = diferenciaNum < 0 ? 'text-danger' : (diferenciaNum > 0 ? 'text-success' : 'text-muted');

        const card = `
          <div class="col-12 mb-4">
            <div class="card shadow-sm bg-dark text-white border-secondary">
              <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                <div>
                  <span class="text-secondary fw-bold me-2">#${arqueo.id_control}</span>
                  <span class="fs-5">${arqueo.empleado}</span>
                </div>
                <span class="badge rounded-pill ${statusBadge}">${arqueo.estado.toUpperCase()}</span>
              </div>
              
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 border-end border-secondary">
                    <h6 class="text-primary fw-bold mb-3">APERTURA</h6>
                    <p class="mb-1"><small class="text-secondary">Fecha y hora:</small><br>${arqueo.fecha_apertura}</p>
                    <p class="mb-1"><small class="text-secondary">Monto inicial:</small><br><strong class="text-white">$${arqueo.monto_apertura}</strong></p>
                    <p class="mb-0"><small class="text-secondary">Observaciones:</small><br><small>${arqueo.observaciones || 'Sin notas'}</small></p>
                  </div>
                  
                  <div class="col-md-6 ps-md-4">
                    <h6 class="text-danger fw-bold mb-3">CIERRE</h6>
                    <p class="mb-1"><small class="text-secondary">Fecha y hora:</small><br>${arqueo.fecha_cierre || '-'}</p>
                    <div class="row">
                       <div class="col-6">
                          <p class="mb-1"><small class="text-secondary">Monto cierre:</small><br>$${arqueo.monto_cierre || '0.00'}</p>
                       </div>
                       <div class="col-6">
                          <p class="mb-1"><small class="text-secondary">Esperado:</small><br>$${arqueo.monto_esperado || '0.00'}</p>
                       </div>
                    </div>
                    <p class="mb-0 fw-bold">Diferencia: <span class="${diferenciaClass}">$${arqueo.diferencia || '0.00'}</span></p>
                  </div>
                </div>
              </div>
              
              <div class="card-footer border-secondary bg-transparent d-flex justify-content-between">
                <small class="text-secondary">Duración del turno:</small>
                <small class="fw-bold text-info">${arqueo.duracion_turno}</small>
              </div>
            </div>
          </div>
        `;
        contenedor.innerHTML += card;
      });
    } else {
      contenedor.innerHTML = "<div class='col-12 text-center text-muted'><p>No se encontraron registros de arqueo.</p></div>";
    }
  } catch (error) {
    console.error("Error al cargar arqueos:", error);
    document.getElementById("contenedor-arqueos").innerHTML = "<div class='col-12 text-center text-danger'><p>Error al conectar con el servidor.</p></div>";
  }
}

function setFechaCierreCaja(offset) {
  const d = new Date();
  d.setDate(d.getDate() + offset);

  const year = d.getFullYear();
  const month = String(d.getMonth() + 1).padStart(2, '0');
  const day = String(d.getDate()).padStart(2, '0');
  document.getElementById('fecha-arqueo').value = `${year}-${month}-${day}`;

  cargarHistorialAperturaCierreCaja();
}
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
  let serverUrl = baseUrl + "ventas/loadVentas";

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
    renderRow: (row) => `<tr data-id="${row["id_venta"]}">
                            <td>${row["id_venta"]}</td>
                            <td class="text-nowrap">${row["nombre_cliente"]}</td>
                            <td>${row["fecha_venta"]}</td>
                            <td>${formatoMonetario(row["subtotal"])}</td>
                            <td>${formatoMonetario(row["iva"])}</td>
                             <td class="text-nowrap">${formatoMonetario(row["total"])}</td>
                            <td class="text-nowrap">${row["estado"]}</td>
                           <td class="accion-columna">
                            <div class="custom-dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
                            <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <div class="custom-dropdown-menu">
                            ${row["nombre_cliente"].trim() === "Público General" ? "" : `
                            
                              <a class="dropdown-item-custom" href="javascript:void(0);" data-id="${row["id_venta"]}" onclick="ver_datos_factura(${row["id_venta"]})">
                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                Imprimir PDF
                              </a>
                          
                            `}
                          
                              <a class="dropdown-item-custom" href="javascript:void(0);" data-id="${row["id_venta"]}" onclick="get_venta(event, ${row["id_venta"]})">
                                <i class="bi bi-eye me-2"></i>
                                Ver
                              </a>
                            
                            
                              <a class="dropdown-item-custom text-danger" href="javascript:void(0);" onclick="deleteData(${row["id_venta"]})">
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


function formatoMonetario(valor) {
  const cantidad = parseFloat(valor);
  if (isNaN(cantidad)) {
    return "0.00";
  }
  return new Intl.NumberFormat("en-US", {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(cantidad);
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
async function deleteData(id) {
  const formData = new FormData();
  formData.append("id", id);

  try {
    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas eliminar el registro?"
    );

    if (isConfirmed) {
      const serveUrl = baseUrl + "ventas/delete";

      const response = await fetch(serveUrl, {
        method: "POST",
        body: formData,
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

function get_venta(event, id) {
  event.preventDefault();
  let serverUrl = baseUrl + "ventas/get_venta";
  const formData = new FormData();
  formData.append("id", id);

  fetch(serverUrl, {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.estatus) {
        const ventaData = data.datos_venta;

        console.log("Nombre cliente:", ventaData.nombre_cliente);

        // Verificar si es público general
        const esPublicoGeneral = ventaData.nombre_cliente.trim() === "Público General";

        // Obtener elementos a ocultar/mostrar
        const infoCliente = document.getElementById("info-datos-cliente");
        const rowDatos = infoCliente.querySelector(".row");
        const direccionHeader = infoCliente.querySelector("p.mt-3");
        const direccionBox = infoCliente.querySelector(".factura-address-box");

        // Asignar el nombre SIEMPRE (antes de ocultar)
        document.getElementById("nombre_cliente").innerText = ventaData.nombre_cliente;

        if (esPublicoGeneral) {
          console.log("Es Público General - Ocultando datos");

          // Cambiar el título
          document.getElementById("titulo_datos_factura").innerHTML = `
            <i class="bi bi-receipt"></i>
            VENTA PÚBLICO EN GENERAL
          `;

          // Ocultar solo los datos adicionales, no toda la sección
          if (rowDatos) rowDatos.style.display = "none";
          if (direccionHeader) direccionHeader.style.display = "none";
          if (direccionBox) direccionBox.style.display = "none";

        } else {
          console.log("No es Público General - Mostrando todos los datos");

          // Restaurar el título original
          document.getElementById("titulo_datos_factura").innerHTML = `
            <i class="bi bi-receipt"></i>
            DATOS PARA LA FACTURA
          `;

          // Mostrar todos los elementos
          if (rowDatos) rowDatos.style.display = "";
          if (direccionHeader) direccionHeader.style.display = "";
          if (direccionBox) direccionBox.style.display = "";

          // Asignar datos de contacto
          document.getElementById("telefono").innerText = ventaData.telefono;
          document.getElementById("email").innerText = ventaData.email;
          document.getElementById("rfc-cliente").innerText = ventaData.rfc;
          document.getElementById("direccion_cliente").innerText = `Calle: ${ventaData.calle}, No: ${ventaData.numero}, Col: ${ventaData.colonia}, Municipio: ${ventaData.municipio}, Estado: ${ventaData.estado}, CP: ${ventaData.cp}`;
        }

        // Asignar datos generales de la venta (siempre visible)
        document.getElementById("fecha_venta").innerText = ventaData.fecha_venta;
        document.getElementById("total_venta").innerText = ventaData.total_venta;
        document.getElementById("codigo-venta").innerText = ventaData.codigo_venta;
        document.getElementById("IVA").innerText = ventaData.IVA;
        document.getElementById("subtotal").innerText = ventaData.subtotal;
        document.getElementById("totalDescuento").innerText = ventaData.total_descuento;

        // Actualizar estado
        actualizarEstadoBadge(ventaData.estado_venta, "icono_estado_venta");

        // Insertar productos
        const productosTable = ventaData.productos
          .map(venta => `
            <tr>
              <td>${venta.nombre_producto}</td>
              <td>${venta.cantidad}</td>
              <td>${venta.precio_unitario}</td>
              <td>${venta.precio_unitario_descuento}</td>
              <td>${venta.subtotal_producto}</td>
            </tr>
          `)
          .join("");
        document.getElementById("productos_table").innerHTML = productosTable;

        abrir_ventana_modal_datos_venta('custom-popup');
      } else {
        console.error("No se encontraron datos para esta venta.");
      }
    })
    .catch((error) => console.error("Error:", error));
}

function actualizarEstadoBadge(estadoventa, elementoBadgeId) {
  const estadoBadge = document.getElementById(elementoBadgeId);

  // Reinicia la clase del badge
  estadoBadge.className = "estado-badge";

  // Agrega la clase del estado
  estadoBadge.classList.add(estadoventa.toLowerCase());
  // Determinar el ícono basado en el estado
  let icono = "";
  switch (estadoventa.toLowerCase()) {
    case "pendiente":
      icono = "clock";
      break;
    case "enviado":
      icono = "truck";
      break;
    case "pagado":
      icono = "check-circle";
      break;
    case "cancelado":
      icono = "times-circle";
      break;
    default:
      icono = "question-circle";
  }

  // Asignar el ícono y el estado en el mismo contenedor sin duplicarlos
  const iconoElemento = document.getElementById("icono_estado_venta");
  const estadoElemento = document.getElementById("estado_venta");

  iconoElemento.className = `fas fa-${icono}`; // Asigna la clase correcta del ícono
  estadoElemento.innerText = estadoventa; // Actualiza el texto del estado
}

function manejarEstadoSelect(selectId, estadoActual) {
  // Obtener el select del DOM
  const selectEstado = document.getElementById(selectId);

  // Verificar si el estado ya está en el select
  let optionExists = false;
  for (let option of selectEstado.options) {
    if (option.value === estadoActual) {
      optionExists = true;
      break;
    }
  }

  // Si no existe, agregar una opción invisible temporalmente
  if (!optionExists) {
    const nuevaOpcion = new Option(estadoActual, estadoActual);
    nuevaOpcion.hidden = true; // Oculta la opción para que no se vea en la lista
    selectEstado.appendChild(nuevaOpcion);
  }

  // Establecer el estado actual como seleccionado
  selectEstado.value = estadoActual;
}

// Función para obtener y llenar subcategorías basado en la categoría seleccionada
async function actualizar_estado() {
  let serverUrl = baseUrl + "ventas/update";
  // Obtener el id_venta del botón
  const idventa = document
    .getElementById("actualizar_estado_btn")
    .getAttribute("data-id");
  const select = document.getElementById("select-estado").value;
  let message = "¿Está seguro de que desea actualizar el estado de la venta?";
  try {
    // Crear el FormData y agregar los datos
    const formData = new FormData();
    formData.append("id_venta", idventa); // Agregar el id_venta
    formData.append("estado", select); // Agregar el estado seleccionado
    const isConfirmed = await showConfirmationDialog("Confirmación", message);
    if (isConfirmed) {
      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
      });

      const datos = await response.json();

      if (datos.estatus === true) {
        showSuccessMessage(datos.mensaje, 2000);

        closePopup();
        getData();
      } else {
        showErrorMessage(datos.mensaje, 2000);
      }
    }
  } catch (error) {
    console.error("Error:", error);
  }
}

function ver_datos_factura(id_venta) {
  // Construir la URL con el parámetro id
  let url = baseUrl + `ventas/ver_datos_factura?id=${id_venta}`;

  // Abrir la URL en una nueva ventana o pestaña
  window.open(url, "_blank");
}


function nueva_venta() {
  window.location.href = baseUrl + "ventas/registro";
}


function exportar(action) {

  let serverUrl = baseUrl + "ventas/exportar";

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

function cerrar_ventana_modal(identificador) {
  document.getElementById(identificador).style.display = 'none';
}


function abrir_ventana_modal_datos_venta(identificador) {
  var popup = document.getElementById(identificador);
  popup.style.display = 'block';

}
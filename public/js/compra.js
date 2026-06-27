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
  let serverUrl = baseUrl + "compras/show";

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
    renderRow: (row) => `<tr data-id="${row["id_compra"]}">
                            <td class="text-nowrap">${row["numero_factura"]}</td>
                            <td class="text-nowrap">${row["fecha_compra"]}</td>
                            <td class="text-nowrap">${row["nombre_empresa"]}</td>
                            <td class="text-nowrap">${row["total"]}</td>
                           <td class="accion-columna">
                           <div class="custom-dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
                <i class="bi bi-three-dots-vertical"></i>
            </button>
            <div class="custom-dropdown-menu">
                <a href="javascript:void(0);" class="dropdown-item-custom" onclick="showCompra(${row["id_compra"]})">
                    <i class="bi bi-eye me-2"></i>
                    Ver
                </a>
                <a href="javascript:void(0);" class="dropdown-item-custom" onclick="open_modal_actualizar(${row["id_compra"]})">
                    <i class="bi bi-pencil-square me-2"></i>
                    Editar
                </a>
               
            </div>
        </div>
    </td>

                        </tr>`,
  });
}


let columns = document.getElementsByClassName("sort");
let tamanio1 = columns.length;
for (let i = 0; i < tamanio1; i++) {
  columns[i].addEventListener("click", ordenarColumna);
}

function ordenarColumna(e) {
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








// Función para cargar una factura por ID

async function cargarFactura(id) {
  const serverUrl = baseUrl + "compras/showCompra";
  try {
    // Crear el objeto FormData
    let formData = new FormData();
    formData.append("id", id);

    // Realizar la solicitud fetch
    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    // Parsear la respuesta JSON
    const data = await response.json();
    const compraData = data.datos[0];


    // Actualizar campos del formulario
    document.getElementById("proveedor").value = compraData.nombre_empresa;
    document.getElementById("proveedor-id").value = compraData.id_compra;
    document.getElementById("numero-factura").value = compraData.numero_factura;
    document.getElementById("fecha").value = cambiar_formato_fecha(compraData.fecha_compra);

    // Limpiar la tabla de productos antes de agregar nuevas filas

    const invoiceBody = document.getElementById("invoice_body");
    invoiceBody.innerHTML = "";

    // Iterar sobre los productos y agregarlos a la tabla
    data.datos.forEach((producto) => {
      let invoiceBody = document.getElementById("invoice_body");

      let newRow = document.createElement("tr");
      newRow.innerHTML = `
             <td>${producto.nombre_producto}</td>
             <td><input type="number" class="form-control product-qty" value="${producto.cantidad}" data-price="1"></td>
             <td>${producto.unidad_medida}</td>
            <td><input type="number" class="form-control product-buy-price  no-arrow" value="${producto.precio_compra.replace(/,/g, '')}"></td>
            <td><input type="number" class="form-control product-sell-price no-arrow" value="${producto.precio_venta.replace(/,/g, '')}" placeholder="0"></td>
            <td><input type="text" class="form-control product-subtotal no-arrow" readonly></td>
            <td><i class="bi bi-trash-fill icono-eliminar delete-row"></i></td>
           <input type="hidden" class="product-id" value="${producto.id_producto}" /> <!-- Agregar el ID del producto -->
           <input type="hidden" id="id-compra" value="${id}" />  <!-- Campo oculto para almacenar el ID de la compra -->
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
    });

    // Actualizar totales después de cargar los productos
    calculateInvoiceTotals();
    document.getElementById('emptyState').style.display = "none";
    document.getElementById('productsTable').style.display = "block";
  } catch (error) {
    console.error("Error cargando la factura:", error);
  }
}

function open_modal_actualizar(id) {
  open_modal_popup("compra-modalPopup");
  //cambiar el texto dinámicamente texto
  // document.getElementById("create-invoice").innerHTML = "Actualizar compra";
  //document.getElementById("tituloCompra").innerHTML = "Actualizar Compra";
  cargarFactura(id);

  // Asignar la fecha al campo de entrada
  document.getElementById("fecha").value = getFormattedDate();
}

function cambiar_formato_fecha(fecha_compra) {
  // Suponiendo que "compraData.fecha_compra" tiene el valor "15 December 2024"
  let fechaCompra = fecha_compra;

  // Convertir la fecha de formato "15 December 2024" a "dd/mm/yyyy"
  let fecha = new Date(fechaCompra);

  // Formatear la fecha a "dd/mm/yyyy"
  let dia = String(fecha.getDate()).padStart(2, '0');
  let mes = String(fecha.getMonth() + 1).padStart(2, '0'); // getMonth() devuelve 0 para enero, por eso sumamos 1
  let año = fecha.getFullYear();

  // Crear el formato "dd/mm/yyyy"
  let fechaFormateada = `${dia}/${mes}/${año}`;
  return fechaFormateada;
}

async function deleteCompra(id_compra) {
  try {
    const formData = new FormData();
    formData.append("id_compra", id_compra);
    formData.append("csrfToken", csrfToken);

    const serverUrl = baseUrl + "compras/delete";

    const isConfirmed = await showConfirmationDialog('Confirmación', '¿Desea eliminar el registro de la compra?');
    if (isConfirmed) {
      const response = await fetch(serverUrl, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const datos = await response.json();

      if (datos.estatus === true) {
        showSuccessMessage(datos.mensaje, 2000);
        // Eliminar la fila correspondiente de la tabla
        const fila = document.querySelector(
          '#tabla-tbody tr[data-id="' + id_compra + '"]'
        );
        if (fila) {
          fila.remove();
        }
      } else {
        showErrorMessage(datos.mensaje, 2000);
      }
    }
  } catch (error) {
    console.error('Error:', error);
  }
}


function exportar(action) {

  let serverUrl = baseUrl + "compras/exportar";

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

//función para cargar los datos de una compra
async function load_Compra(id) {
  try {
    let serverUrl = baseUrl + "compras/showCompra";
    const formData = new FormData();
    formData.append("id", id);

    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    const data = await response.json();

    // Revisar si la consulta fue exitosa
    if (data.estatus) {
      const compraData = data.datos[0];

      // Asignar los datos del proveedor y compra

      document.getElementById("nombre-empleado").innerText = `${compraData.empleado}`;
      document.getElementById("nombre_proveedor").innerText = `${compraData.proveedor}`;
      document.getElementById("nombre_empresa").innerText = compraData.nombre_empresa;
      document.getElementById("email_proveedor").innerText = compraData.email;
      document.getElementById("fecha_compra").innerText = compraData.fecha_compra;
      document.getElementById("numero_factura").innerText = compraData.numero_factura;
      document.getElementById("total_compra").innerText = compraData.total_compra;
      document.getElementById("codigo-compra").innerText = compraData.id_compra;

      // Insertar los productos en la tabla
      const productosTable = data.datos
        .map(
          (producto) => `
            <tr>
              <td>${producto.nombre_producto}</td>
              <td><img src="../public/images/productos/${producto.imageName}" alt="${producto.nombre_producto}" style="width: 50px; height: 50px;"></td>
              <td>${producto.cantidad}</td>
              <td>${producto.precio_compra}</td>
              <td>${producto.subtotal}</td>
            </tr>
          `
        )
        .join("");

      document.getElementById("productos_table").innerHTML = productosTable;
    } else {
      console.error("No se encontraron datos para esta compra.");
    }
  } catch (error) {
    console.error("Error en el bloque try-catch:", error);
  }
}


// función para mostrar los detalles de una compra
// Esta función se llama cuando se hace clic en el botón "Ver" de una compra en la tabla
// Muestra un modal con los detalles de la compra
// El ID de la compra se pasa como parámetro
function showCompra(id) {

  load_Compra(id);
  // Mostrar el modal de la compra
  document.getElementById('verCompra-modal').style.display = "block";

}
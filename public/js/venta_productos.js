// Establecer la fecha actual al cargar la página
document.addEventListener("DOMContentLoaded", () => {
  const fechaInput = document.getElementById("fecha");
  fechaInput.value = getFormattedDate();
});


let invoiceBody = document.getElementById("invoice_body");

// Función para mostrar lista de productos
function get_productos() {
  open_modal("productos-modal");
}

// Función para obtener la fecha en formato dd/mm/yyyy
function getFormattedDate() {
  const today = new Date();
  const day = String(today.getDate()).padStart(2, "0");
  const month = String(today.getMonth() + 1).padStart(2, "0");
  const year = today.getFullYear();
  return `Fecha: ${day}/${month}/${year}`; // Incluye "Fecha:"
}


function close_modal(identificador) {
  document.getElementById(identificador).style.display = 'none';
  document.querySelector('.modalOverlay').style.display = 'none';
  document.body.style.overflow = 'auto';  // Habilitar el scroll de la página
  //limpiar_datos_compra();
}

function open_modal(identificador) {
  document.getElementById(identificador).style.display = 'block';

  document.querySelector('.modalOverlay').style.display = 'block';
  document.body.style.overflow = 'hidden';  // Bloquear el scroll de la página

}


async function acciones_venta(accion, idProducto = 0, cantidad = 1) {
  const formData = new FormData();

  formData.append("accion", accion);
  if (idProducto) formData.append("idProducto", idProducto);
  if (cantidad) formData.append("cantidad", cantidad);

  try {
    const response = await fetch(baseUrl + "ventas/gestionar_venta", {
      method: "POST",
      body: formData,
    });
    const data = await response.json();

    if (data.estatus) {
      // Actualizar la vista del carrito después de realizar la acción
      mostrar_venta(data.datos_producto, data.resumenVenta);
      if (typeof data.accion !== "undefined" && data.accion === "agregar") {
        close_modal("productos-modal");
      }
    } else {
      showErrorMessage(data.mensaje, 2000);

      mostrar_venta(data.datos_producto, data.resumenVenta);
    }
  } catch (error) {
    console.error(error);
  }
}

// Función para agregar un nuevo producto a la tabla
function mostrar_venta(datos_producto, resumenVenta) {
  let invoiceBody = document.getElementById("invoice_body");

  // Referencias a los elementos de estado vacío y tabla
  let emptyState = document.getElementById("emptyState");
  let productsTable = document.getElementById("productsTable");

  // Si no hay datos de productos, muestra el estado vacío y oculta la tabla
  if (datos_producto.length === 0) {
    emptyState.style.display = "block";
    productsTable.style.display = "none";
  } else {
    // Si hay productos, muestra la tabla y oculta el estado vacío
    emptyState.style.display = "none";
    productsTable.style.display = "block";
  }

  // Limpiar la tabla antes de actualizar (opcional)
  invoiceBody.innerHTML = "";

  // Recorrer los productos y agregarlos a la tabla
  datos_producto.forEach((producto) => {
    let newRow = document.createElement("tr");
    newRow.innerHTML = `
      <td>${producto.nombre}</td>
      <td><input type="number" class="form-control product-qty input-underline" value="${producto.cantidad}" data-id="${producto.id}"></td>
      <td><input type="text" class="form-control product-qty input-underline" value="${producto.nombre_presentacion}" readonly></td>
      <td><input type="text" class="form-control product-buy-price no-arrow input-underline" value="${producto.precio}" readonly></td>
      <td><input type="text" class="form-control product-discount-price no-arrow input-underline" value="${producto.precio_descuento}" readonly></td>
      <td><input type="text" class="form-control product-subtotal no-arrow input-underline" value="${producto.subtotal}" readonly></td>
      <td> 
        <i class="bi bi-trash-fill icono-eliminar delete-row" data-id="${producto.id}"></i>
      </td>
    `;
    invoiceBody.appendChild(newRow);

    // Escuchar el evento para eliminar la fila
    newRow.querySelector(".delete-row").addEventListener("click", (event) => {
      const idProducto = event.target.getAttribute("data-id");
      newRow.remove();
      acciones_venta("eliminar", idProducto);
    });

    newRow.querySelector(".product-qty").addEventListener("change", (event) => {
      const nuevaCantidad = parseInt(event.target.value, 10);
      const idProducto = event.target.getAttribute("data-id");

      if (nuevaCantidad > 0) {
        // Acción de incrementar
        acciones_venta("incrementar", idProducto, nuevaCantidad);
      } else if (nuevaCantidad === 0) {
        // Acción de decrementar
        acciones_venta("decrementar", idProducto, nuevaCantidad);
      }
    });
  });

  // Mostrar el subtotal y la cantidad total de productos (opcional)
  // Actualizar totales
  document.querySelector(".invoice-sub-total").textContent =
    resumenVenta.subtotal;
  document.querySelector(".invoice-descuento").textContent =
    resumenVenta.descuento;
  document.querySelector(".invoice-iva").textContent = resumenVenta.iva;

  document.querySelector(".invoice-total").textContent = resumenVenta.total;
  document.querySelector(".invoice-total-letras").textContent = resumenVenta.totalLetras;
}

function agregarProducto(idProducto) {
  acciones_venta("agregar", idProducto);
}

function removeItem(idProducto) {
  acciones_venta("eliminar", idProducto);
}

//funcion para realizar la venta
function eliminarVenta() {

  let invoiceBody = document.getElementById("invoice_body");

  if (!invoiceBody || invoiceBody.children.length === 0) {
    showErrorMessage("No hay productos en la venta!", 2000);
    return;
  }

  showConfirmationDialog("Confirmación", "¿Deseas eliminar la venta?").then(
    (isConfirmed) => {
      if (isConfirmed) {
        acciones_venta("vaciar");
        limpiarVenta();


      }
    }
  );
  return; // Si el usuario cancela, salir de la función
}

function limpiarVenta() {
  // Obtener el contenedor de la tabla
  const invoiceBody = document.getElementById("invoice_body");

  // Limpiar el contenido de la tabla
  invoiceBody.innerHTML = "";

  // Limpiar los valores de totales
  document.querySelector(".invoice-sub-total").textContent = "0.00";
  document.querySelector(".invoice-descuento").textContent = "0.00";
  document.querySelector(".invoice-iva").textContent = "0.00";
  document.querySelector(".invoice-total").textContent = "0.00";
  document.getElementById("cambio").value = "";
  // Limpiar el campo de cliente
  document.getElementById('cliente').value = '';
  document.getElementById('idCliente').value = '';

  // Limpiar el campo de tipo de comprobante
  let tipoComprobante = document.getElementById('tipo-comprobante');
  tipoComprobante.value = ''; // Establecer el valor predeterminado

}


document.addEventListener("DOMContentLoaded", function () {
  cargarCajas();
});

/* Escuchar un evento keyup en el campo de entrada y luego llamar a la función getData. */
document.getElementById("campo").addEventListener(
  "keyup",
  function () {
    getClientes();
  },
  false
);
document.getElementById("num_registros").addEventListener(
  "change",
  function () {
    document.getElementById("pagina").value = 1;
    getClientes();
  },
  false
);


async function getClientes() {
  let serverUrl = baseUrl + "clientes/loadClientes";

  let formData = new FormData();
  formData.append("campo", document.getElementById("campo").value);
  formData.append("registros", document.getElementById("num_registros").value);
  formData.append("pagina", parseInt(document.getElementById("pagina").value) || 1);
  formData.append("orderCol", document.getElementById("orderCol").value);
  formData.append("orderType", document.getElementById("orderType").value);

  await fetchPaginatedData({
    paginationFunction: 'nextPageClientes',
    serverUrl,
    formData,
    tableBody: document.getElementById("tabla-tbody-clientes"),
    paginationContainer: "nav-paginacion",
    totalLabel: document.getElementById("lbl-total"),
    renderRow: (row) =>
      `
                <tr data-id="${row["idCliente"]}">
                   
                    <td class="text-nowrap">${row["nombre"]} ${row["apellidoPaterno"]} ${row["apellidoMaterno"]}</td>
                    <td>${row["telefono"]}</td>
                    <td>${row["email"]}</td>
                    <td class="accion-columna">
                        <button class="btn btn-success btn-sm" 
                        onclick="seleccionarCliente(${row["idCliente"]}, '${row["nombre"]} ${row["apellidoPaterno"]} ${row["apellidoMaterno"]}')">
                        Agregar
                        </button>
                    </td>
                </tr>`,

  });
}


/* Escuchar un evento keyup en el campo de entrada y luego llamar a la función getData. */
document.getElementById("campo").addEventListener(
  "keyup",
  function () {
    getClientes();
  },
  false
);
document.getElementById("num_registros").addEventListener(
  "change",
  function () {
    getClientes();
  },
  false
);


function nextPageClientes(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina").value = pageNumber;
  getClientes();
}

function handleClienteChange() {
  getClientes();
  // Abre el modal de selección de clientes
  open_modal("clientes-modal");
}

function seleccionarClienteGeneral() {
  document.getElementById("cliente").value = 'Público en General'; // Cambia el valor del input

  // Si selecciona "Público en General", limpia el ID y desactiva búsquedas
  document.getElementById("idCliente").value = "";

}


// Seleccionar cliente
function seleccionarCliente(id, nombreCompleto) {
  // Actualiza el campo oculto con el ID del cliente
  document.getElementById("idCliente").value = id;
  // Muestra el nombre completo del cliente en el formulario
  document.getElementById("cliente").value = nombreCompleto;
  // Cierra el modal de clientes
  close_modal("clientes-modal");
}

/*al seleccionar el tipo de comprobante, se abre el modal de clientes si es factura, 
si es nota de compra o ticket de venta, se selecciona el cliente general*/
document.getElementById("tipo-comprobante").addEventListener("change", function () {
  const tipo = this.value;

  if (tipo === "factura") {
    handleClienteChange(); // Abrir modal para cliente registrado
  } else {
    seleccionarClienteGeneral(); // Asignar "Público en General"
  }
});

//al dar click en el campo cliente, si es factura, se abre el modal de clientes
document.getElementById("cliente").addEventListener("focus", () => {
  const tipo = document.getElementById("tipo-comprobante").value;

  if (tipo === "factura") {
    handleClienteChange(); // Abrir modal para cliente registrado
  }
});




//funcion para el cálculo del cambio después de recibir el dinero ingresado por el cliente,

document
  .getElementById("dinero-recibido")
  .addEventListener("keyup", function () {
    const totalField = document.querySelector(".invoice-total"); // Seleccionar el span del total
    const recibidoField = document.getElementById("dinero-recibido");
    const cambioField = document.getElementById("cambio");
    const mensajeError = document.getElementById("mensaje-error"); // Elemento para mostrar mensajes de error

    // Validar si el contenido de total es un número válido
    const totalText = totalField.textContent
      .replace("$", "")
      .replace(",", "")
      .trim();
    if (totalText) {
      if (!/^\d+(\.\d{1,2})?$/.test(totalText)) {
        cambioField.value = "0.00";
        if (mensajeError) {
          mensajeError.textContent = "El total no es un cantidad válida.";
          mensajeError.style.display = "block";  // Mostrar mensaje de error
        }
        return;
      }

      // Convertir el texto del total a número
      const total = parseFloat(totalText);

      // Validar que el total sea mayor a 0
      if (isNaN(total) || total <= 0) {
        cambioField.value = "0.00";
        if (mensajeError) {
          mensajeError.textContent = "El total debe ser una cantidad mayor a 0.";
          mensajeError.style.display = "block";  // Mostrar mensaje de error
        }
        return;
      }

      // Obtener el valor ingresado en recibido
      const recibidoText = recibidoField.value.trim();
      if (!/^\d+(\.\d{1,2})?$/.test(recibidoText)) {
        cambioField.value = "0.00";
        if (mensajeError) {
          mensajeError.textContent = "El dinero recibido debe ser una cantidad válida.";
          mensajeError.style.display = "block";  // Mostrar mensaje de error
        }
        return;
      }

      const recibido = parseFloat(recibidoText);

      // Verificar si el dinero recibido es suficiente
      if (recibido < total) {
        cambioField.value = "0.00"; // Mostrar 0.00 como cambio
        if (mensajeError) {
          mensajeError.textContent = "El dinero recibido es menor que el total.";
          mensajeError.style.display = "block";  // Mostrar mensaje de error
        }
        return;
      }

      // Calcular el cambio
      const cambio = recibido - total;
      // Formatear el cambio en formato de miles
      const formatoMiles = new Intl.NumberFormat("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      }).format(cambio);
      // Mostrar el cambio
      // Mostrar el cambio formateado
      cambioField.value = cambio > 0 ? formatoMiles : "0.00";
      // Limpiar cualquier mensaje de error
      if (mensajeError) {
        mensajeError.textContent = "";
        mensajeError.style.display = "none";  // Ocultar el mensaje de error
      }
    }
  });

function abrirFormularioPago() {
  let invoiceBody = document.getElementById("invoice_body");
  const idCaja = document.getElementById("idCaja").value || 0; // Default: Sin caja
  const cliente = document.getElementById("cliente").value; // Obtener el valor del input "cliente"
  const tipoComprobante = document.getElementById("tipo-comprobante").value;


  if (tipoComprobante == "") {
    showErrorMessage("Seleccione un tipo de comprobante.", 2000);
    return;
  }
  // Verificar si el cliente tiene un valor seleccionado
  if (!cliente) {
    showErrorMessage("Seleccione un cliente.", 2000);
    return;
  }
  if (!idCaja) {
    showErrorMessage("Seleccione una caja para registrar la venta.", 2000);
    return;
  }

  if (!invoiceBody || invoiceBody.children.length === 0) {
    showErrorMessage("Debes agregar al menos un producto a la venta!", 2000);
    return;
  }

  // Copiar valores del resumen al modal
  /*
  document.querySelector('.invoice-sub-total-modal').textContent =
    document.querySelector('.invoice-sub-total').textContent;
  document.querySelector('.invoice-descuento-modal').textContent =
    document.querySelector('.invoice-descuento').textContent;
  document.querySelector('.invoice-iva-modal').textContent =
    document.querySelector('.invoice-iva').textContent;
    */
  document.querySelector('.invoice-total-modal').textContent =
    document.querySelector('.invoice-total').textContent;

  const letras = document.querySelector('.invoice-total-letras');
  if (letras) {
    document.querySelector('.invoice-total-letras-modal').textContent = letras.textContent;
  }

  // Mostrar modal
  document.getElementById('modalPago').classList.add('active');
  // Focus en input
  setTimeout(() => {
    document.getElementById('dinero-recibido').focus();
  }, 300);

}



// Cerrar modal de pago
function cerrarModalPago() {
  document.getElementById('modalPago').classList.remove('active');
  document.getElementById('dinero-recibido').value = '';
  document.getElementById('cambio').value = '';
  document.getElementById('mensaje-error').style.display = 'none';
}

// Cerrar modal al hacer clic fuera
document.getElementById('modalPago').addEventListener('click', function (e) {
  if (e.target === this) {
    cerrarModalPago();
  }
});

async function registrarventa() {
  let invoiceBody = document.getElementById("invoice_body");
  const idCaja = document.getElementById("idCaja").value || 0; //0 = Sin caja
  const idCliente = document.getElementById("idCliente").value || 0; //0 = Público en General
  const dineroRecibido = document.getElementById("dinero-recibido").value.trim();
  const cambio = document.getElementById("cambio").value.trim();
  const mensajeError = document.getElementById("mensaje-error");
  const tipoComprobante = document.getElementById("tipo-comprobante").value;
  const csrfToken = document.getElementById("csrfToken").value;

  // Obtener el total de la venta
  const totalVenta = parseFloat(document.querySelector(".invoice-total").textContent.replace(",", ""));

  const dineroRecibidoValor = parseFloat(dineroRecibido);

  // Validar vacío, NaN o cero
  if (!dineroRecibido || isNaN(dineroRecibidoValor) || dineroRecibidoValor === 0) {
    mensajeError.textContent = "Debe ingresar un monto válido  igual o mayor al total de la venta.";
    mensajeError.style.display = "block";
    return;
  }

  // Verificar que el dinero recibido sea mayor o igual al total
  if (parseFloat(dineroRecibido) < totalVenta) {
    mensajeError.textContent = "El dinero recibido debe ser igual o mayor al total de la venta.";
    mensajeError.style.display = "block";  // Mostrar mensaje de error
    return;
  }

  // Crear un objeto FormData
  const formData = new FormData();
  formData.append("idCaja", idCaja);
  formData.append("idCliente", idCliente);
  formData.append("dineroRecibido", parseFloat(dineroRecibido));
  formData.append("cambio", parseFloat(cambio));
  formData.append("totalVenta", totalVenta);
  formData.append("tipoComprobante", tipoComprobante);
  formData.append("csrfToken", csrfToken);

  const serverUrl = baseUrl + "ventas/create";
  try {
    // Realizar la petición fetch al servidor con FormData
    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    const resultado = await response.json();

    if (resultado.estatus) {
      // Venta registrada con éxito
      showSuccessMessage(resultado.mensaje, 2000);
      setTimeout(() => {
        cerrarModalPago();
        limpiarDatosVenta();
        document.getElementById("emptyState").style.display = "block";
        document.getElementById("productsTable").style.display = "none";
      }, 2200);

      if (tipoComprobante == "factura") {
        verDatosFactura(resultado.datosVenta)
      } else {
        // Llamar a la función de impresión después de un breve retraso
        setTimeout(() => {
          imprimirTicket(resultado.datosVenta);
        }, 2200);
      }
    } else {
      // Error en la respuesta del servidor
      mensajeError.textContent =
        "Error al registrar la venta: " + resultado.mensaje;
    }
  } catch (error) {
    // Error en la petición o conexión
    mensajeError.textContent = "Error en el servidor.";
    console.error("Error:", error);
  }

}



async function buscarProducto() {
  const inputBuscarProducto = document.getElementById('buscarProducto');

  //const regex = /^[a-zA-Z0-9\sÁÉÍÓÚáéíóúÑñ]+$/;
  //validar que solo se ingresen letras, numeros, espacios, guiones, diagonales y puntos
  const regex = /^[a-zA-Z0-9\s\-\/\.ÁÉÍÓÚáéíóúÑñ]+$/;


  if (!inputBuscarProducto.value.trim()) {
    inputBuscarProducto.classList.remove('is-valid', 'is-invalid');
    return;
  }

  if (!regex.test(inputBuscarProducto.value)) {
    inputBuscarProducto.classList.add('is-invalid');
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
    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    const data = await response.json();

    if (data.resultado && data.resultado.length > 0) {
      // Construye las filas de la tabla
      const filas = data.resultado
        .map(
          (producto) =>
            `<tr onclick="agregar_producto(${producto.id_producto}, event)" style="cursor: pointer;">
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

function agregar_producto(idProducto, event) {
  // Detiene la propagación del evento al contenedor
  if (event) {
    event.stopPropagation();
  }

  // Ejecuta la acción de agregar el producto
  acciones_venta("agregar", idProducto);

  // Oculta el dropdown después de hacer clic
  document.getElementById("resultadoBusqueda").style.display = "none";

  // Opcional: limpia el input de búsqueda
  document.getElementById("buscarProducto").value = "";
}

function cerrarDropdown(event) {
  const dropdown = document.getElementById("resultadoBusqueda");
  const input = document.getElementById("buscarProducto");

  if (!dropdown.contains(event.target) && event.target !== input) {
    dropdown.style.display = "none";
    document.removeEventListener("click", cerrarDropdown); // Remueve el listener
  }
}



async function cargarCajas() {
  try {
    let cajasResponse = await fetch(baseUrl + "cajas/get_cajas");
    let cajasData = await cajasResponse.json();

    if (cajasData.estatus && cajasData.datos.length > 0) {

      // Seleccionar automáticamente la primera caja visualmente
      const primeraCaja = cajasData.datos[0];

      document.getElementById("nombreCajaTexto").textContent = primeraCaja.nombre_caja; // Mostrar el nombre de la caja seleccionada en el input
      document.getElementById("idCaja").value = primeraCaja.id_caja; // Guardar el ID de la caja seleccionada


      document.getElementById("mensajeAbrirCaja").style.display = "none";
    } else {
      showErrorMessage("No hay cajas abiertas para este usuario. Por favor, abre una caja para poder registrar la venta.", 2000);
      document.getElementById("mensajeAbrirCaja").style.display = "block";
    }
  } catch (error) {
    console.error("Error al cargar las cajas:", error);
  }
}







function imprimirTicket(datosVenta) {
  // Crear contenido HTML del ticket
  let contenidoTicket = `
    <html>
      <head>
        <title>Ticket de Venta</title>
        <style>
          @media print {
            @page {
             size: 80mm 297mm; /* Tamaño similar a un rollo de papel térmico */
              margin: 5mm;
            }

            body {
              font-family: Arial, sans-serif;
              font-size: 12px;
            }

            .ticket {
              width: 80mm;
              padding: 10px;
              background: white;
            }

            .ticket h3 {
              font-size: 16px;
              text-align: center;
            }

            .ticket p {
              font-size: 12px;
              margin: 2px 0;
            }

            .ticket table {
              width: 100%;
              border-collapse: collapse;
              font-size: 11px;
            }

            .ticket th, .ticket td {
              padding: 3px;
              text-align: left;
            }
          }
        </style>
      </head>
      <body>
        <div class="ticket">
          <div>
            <h3>TICKET DE VENTA</h3>
          </div>
          <div>
            <p><strong>Venta #:</strong> ${datosVenta.codigo_venta}</p>
            <p><strong>Fecha:</strong> ${datosVenta.fecha_venta}</p>
            <p><strong>Cliente:</strong> ${datosVenta.nombre_cliente}</p>
          </div>
          <hr>
          <table>
            <thead>
              <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>`;

  // Bucle para agregar cada producto
  datosVenta.productos.forEach(prod => {
    const precioUnitario = prod.precio_unitario_descuento || prod.precio_Unitario;
    // const subtotal = (prod.cantidad * precioUnitario).toFixed(2);

    contenidoTicket += `
      <tr>
        <td>${prod.nombre_producto}</td>
        <td>${prod.cantidad}</td>
        <td>${precioUnitario}</td>
        <td>${prod.subtotal_producto}</td>
      </tr>`;
  });

  contenidoTicket += `
            </tbody>
          </table>
          <hr>
          <div>
            <p><strong>Subtotal:</strong> $${datosVenta.subtotal}</p>
            <p><strong>IVA:</strong> $${datosVenta.IVA}</p>
            <p class="fw-bold"><strong>Total:</strong> $${datosVenta.total}</p>
          </div>
          <div>
            <p><strong>Vendedor:</strong> ${datosVenta.nombre_vendedor}</p>
            <p><strong>Forma de pago:</strong> ${datosVenta.referencia || 'Efectivo'}</p>
            <p><strong>Referencia:</strong> ${datosVenta.concepto || 'N/A'}</p>
          </div>
          <div>
            <p>¡Gracias por su compra!</p>
          </div>
        </div>
        <script>
          window.onload = function() {
            window.print();
            setTimeout(() => { window.close(); }, 1000);
          };
        </script>
      </body>
    </html>`;

  // Crear un iframe oculto
  let iframe = document.createElement("iframe");
  iframe.style.position = "absolute";
  iframe.style.width = "0";
  iframe.style.height = "0";
  iframe.style.border = "none";
  document.body.appendChild(iframe);

  // Escribir el contenido en el iframe
  let doc = iframe.contentWindow.document;
  doc.open();
  doc.write(contenidoTicket);
  doc.close();
}

function verDatosFactura(datosVenta) {
  // Actualizar los campos con los datos de la venta
  document.getElementById('codigo-venta').innerText = datosVenta.codigo_venta;
  document.getElementById('nombre-cliente').innerText = datosVenta.nombre_cliente;
  document.getElementById('rfc-cliente').innerText = datosVenta.rfc;
  document.getElementById('email-cliente').innerText = datosVenta.email;
  document.getElementById('telefono-cliente').innerText = datosVenta.telefono;

  document.getElementById('fecha-venta').innerText = datosVenta.fecha_venta;
  document.getElementById('estado-venta').innerText = datosVenta.estado_venta;
  document.getElementById('direccion-cliente').innerHTML = `
    <ul>
        <li><strong>Calle:</strong> ${datosVenta.calle}  No.${datosVenta.numero}</li>
        <li><strong>Colonia:</strong> ${datosVenta.colonia}</li>
        <li><strong>Municipio:</strong> ${datosVenta.municipio}</li>
        <li><strong>Estado:</strong> ${datosVenta.estado}</li>
        <li><strong>Código Postal:</strong> ${datosVenta.cp}</li>
    </ul>
  `;
  document.getElementById('subtotal-venta').innerText = '$' + datosVenta.subtotal;
  document.getElementById('iva-venta').innerText = '$' + datosVenta.IVA;
  document.getElementById('descuento-venta').innerText = '$' + datosVenta.total_descuento;
  document.getElementById('total-venta').innerText = '$' + datosVenta.total_venta;
  document.getElementById('total-venta-texto').innerText = datosVenta.total_venta_letras;

  // Verificar si productos es un arreglo válido antes de acceder a él
  const productosLista = document.getElementById('productos-venta');

  if (Array.isArray(datosVenta.productos) && datosVenta.productos.length > 0) {
    datosVenta.productos.forEach(producto => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${producto.nombre_producto}</td>
        <td class="text-end">$${producto.precio_unitario}</td>
        <td class="text-center">${producto.cantidad}</td>
        <td class="text-end">$${producto.precio_unitario_descuento}</td>
        <td class="text-end">$${producto.subtotal_producto}</td>
      `;
      productosLista.appendChild(row);
    });
  } else {
    // Si no hay productos, mostrar un mensaje de no productos
    const row = document.createElement('tr');
    row.innerHTML = `<td colspan="4" class="text-center">No hay productos disponibles en esta venta.</td>`;
    productosLista.appendChild(row);
  }

  // Mostrar el modal
  document.getElementById('datosFactura-modal').style.display = 'block';
}


function limpiarDatosVenta() {
  // Limpiar campos del cliente
  document.getElementById('cliente').value = '';
  document.getElementById('idCliente').value = '';

  // Limpiar campo de fecha (opcional, si no quieres que se reinicie)
  // document.getElementById('fecha').value = getFormattedDate(); // Si deseas mantener la fecha actual

  // Limpiar tipo de comprobante
  document.getElementById('tipo-comprobante').selectedIndex = 0;

  // Limpiar campo de búsqueda de producto
  document.getElementById('buscarProducto').value = '';
  // document.getElementById('resultadosProductos').innerHTML = ''; // Limpiar resultados de búsqueda

  // Limpiar tabla de productos
  document.getElementById('invoice_body').innerHTML = '';

  // Limpiar totales
  document.querySelector('.invoice-sub-total').textContent = '0.00';
  document.querySelector('.invoice-descuento').textContent = '0.00';
  document.querySelector('.invoice-iva').textContent = '0.00';
  document.querySelector('.invoice-total').textContent = '0.00';
  document.querySelector('.invoice-total-letras').textContent = '';

  // Limpiar caja
  //document.getElementById('caja').value = '';
  //document.getElementById('idCaja').value = '';

  // Limpiar campos de pago
  document.getElementById('dinero-recibido').value = '';
  document.getElementById('cambio').value = '';
  document.getElementById('mensaje-error').textContent = '';

  // Ocultar mensaje de caja (si está visible)
  document.getElementById('mensajeAbrirCaja').style.display = 'none';
}


function cerrar_ventana_modal(identificador) {
  document.getElementById(identificador).style.display = 'none';
}


//bloquear caracteres especiales y palabras prohibidas en el campo de búsqueda de producto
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
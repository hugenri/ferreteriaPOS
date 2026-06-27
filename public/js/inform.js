async function fetchPaginatedData({
  paginationFunction = 'nextPage',
  serverUrl,
  formData,
  tableBody,
  paginationContainer,
  totalLabel,
  renderRow
}) {
  try {
    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    const data = await response.json();

    const adaptedData = {
      resultado: data.data,
      totalFiltro: data.pagination.total_registros,
      inicioRegistro: data.pagination.inicio,
      finRegistro: data.pagination.fin,
      pagina: data.pagination.pagina_actual,
      totalPaginas: data.pagination.total_paginas,
    };

    let tbody = "";
    if (adaptedData.totalFiltro > 0) {
      adaptedData.resultado.forEach((row) => {
        tbody += renderRow(row);
      });
      totalLabel.textContent = `Mostrando ${adaptedData.inicioRegistro} a ${adaptedData.finRegistro} de ${adaptedData.totalFiltro} registros`;
    } else {
      tbody = `<tr><td colspan="7">Sin resultados</td></tr>`;
    }

    tableBody.innerHTML = tbody;
    document.getElementById(paginationContainer).innerHTML =
      adaptedData.totalFiltro > 0 ? generarPaginacion(adaptedData.pagina, adaptedData.totalPaginas, paginationContainer, paginationFunction) : "";

    //RETORNAR LOS DATOS
    return adaptedData.resultado;

  } catch (error) {
    console.error("Error al obtener los datos paginados:", error);
    return [];
  }
}

function generarPaginacion(pagina, totalPaginas, paginationId, paginationFunction) {
  // CRÍTICO: Convertir a número para evitar concatenación de strings
  pagina = parseInt(pagina);
  totalPaginas = parseInt(totalPaginas);

  let paginacion = '';
  if (totalPaginas > 1) {
    paginacion += `<ul class="pagination pagination-list" id="${paginationId}">`;
    // Botón "Anterior"
    const prevDisabled = pagina == 1 ? 'disabled' : '';
    paginacion += `
        <li class="${prevDisabled}">
          <a href="javascript:void(0);" 
             onclick="${paginationFunction}(${pagina - 1})" 
             class="pagination-prev"
             ${prevDisabled ? 'style="pointer-events: none;"' : ''}>Atrás</a>
        </li>`;

    // Cálculo de páginas visibles
    const visiblePages = 5;
    let startPage = Math.max(1, pagina - Math.floor(visiblePages / 2));
    let endPage = Math.min(totalPaginas, startPage + visiblePages - 1);

    // Ajuste si estamos cerca del final
    if (endPage - startPage + 1 < visiblePages) {
      startPage = Math.max(1, endPage - visiblePages + 1);
    }

    // Primera página y elipsis si es necesario
    if (startPage > 1) {
      paginacion += `
          <li>
            <a href="javascript:void(0);" onclick="${paginationFunction}(1)">1</a>
          </li>`;
      if (startPage > 2) {
        paginacion += '<li class="pagination-ellipsis">...</li>';
      }
    }

    // Números de página visibles
    for (let i = startPage; i <= endPage; i++) {
      if (pagina == i) {
        paginacion += `
            <li class="active">
              <a href="javascript:void(0);">${i}</a>
            </li>`;
      } else {
        paginacion += `
            <li>
              <a href="javascript:void(0);" 
                 onclick="${paginationFunction}(${i})">${i}</a>
            </li>`;
      }
    }

    // Última página y elipsis si es necesario
    if (endPage < totalPaginas) {
      if (endPage < totalPaginas - 1) {
        paginacion += '<li class="pagination-ellipsis">...</li>';
      }
      paginacion += `
          <li>
            <a href="javascript:void(0);" 
               onclick="${paginationFunction}(${totalPaginas})">${totalPaginas}</a>
          </li>`;
    }

    // Botón "Siguiente"
    const nextDisabled = pagina == totalPaginas ? 'disabled' : '';
    paginacion += `
        <li class="${nextDisabled}">
          <a href="javascript:void(0);" 
             onclick="${paginationFunction}(${pagina + 1})" 
             class="pagination-next"
             ${nextDisabled ? 'style="pointer-events: none;"' : ''}>Siguiente</a>
        </li>`;

    paginacion += "</ul>";
  }
  return paginacion;
}


function get_numero_registros_rotacion() {
  getRotacionInventario();
}


//funcion para obtener los datos de la rotacion
async function getRotacionInventario() {
  let serverUrl = baseUrl + "informes/rotacion";
  let formData = new FormData();
  formData.append("campo", document.getElementById("datoBusquedaRotacion").value);
  formData.append("registros_por_pagina", document.getElementById("num_registros_rotacion").value);
  formData.append("pagina", parseInt(document.getElementById("pagina_rotacion").value) || 1);
  formData.append("fecha_inicio", document.getElementById("fecha_inicio_rot").value);
  formData.append("fecha_fin", document.getElementById("fecha_fin_rot").value);

  const datos = await fetchPaginatedData({
    paginationFunction: 'nextPageRotacion',
    serverUrl,
    formData,
    tableBody: document.getElementById("tablaBodyRotacion"),
    paginationContainer: "nav-paginacion-rotacion",
    totalLabel: document.getElementById("total-rotacion"),
    renderRow: renderRowRotacion
  });

  //Usar los datos después
  verificarAlertasInventario(datos);
}

function nextPageRotacion(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina_rotacion").value = pageNumber;
  getRotacionInventario();
}



// Función separada para renderizar filas
function renderRowRotacion(row) {
  let estadoRotacion = row.estado_inventario;;
  let claseEstado = '';
/*
  if (row.rotacion_inventario >= 0.8) {
    estadoRotacion = 'Excelente';
    claseEstado = 'bg-success';
  } else if (row.rotacion_inventario >= 0.5) {
    estadoRotacion = 'Buena';
    claseEstado = 'bg-info';
  } else if (row.rotacion_inventario >= 0.3) {
    estadoRotacion = 'Regular';
    claseEstado = 'bg-warning';
  } else {
    estadoRotacion = 'Baja';
    claseEstado = 'bg-danger';
  }
    */


switch (estadoRotacion) {
  case 'Buena':
    claseEstado = 'bg-success';
    break;
  case 'Regular':
    claseEstado = 'bg-warning';
    break;
  case 'Baja':
    claseEstado = 'bg-danger';
    break;
  case 'Sin ventas':
    claseEstado = 'bg-secondary';
    break;
  case 'Sin movimiento':
    claseEstado = 'bg-dark';
    break;
  default:
    claseEstado = 'bg-secondary';
}

  return `
    <tr>
      <td>${row.codigo_producto}</td>
      <td>${row.nombre_producto}</td>
      <td>${row.inventario_actual}</td>
      <td>${row.total_comprado}</td>
      <td>${row.total_vendido}</td>
      <td>${parseFloat(row.rotacion_inventario).toFixed(2)}</td>
      <td>
          ${row.dias_inventario !== null 
         ? row.dias_inventario + ' días' 
        : '<span class="badge bg-secondary">Sin ventas</span>'}
       </td>
      <td>
        <span class="badge ${claseEstado}">${estadoRotacion}</span>
      </td>
    </tr>
  `;
}

// Función para verificar alertas
function verificarAlertasInventario(data) {
  const alerta = document.getElementById('alerta-inventario');
  const textoAlerta = document.getElementById('texto-alerta');

 // const productosRotacionBaja = data.filter(p => p.rotacion_inventario < 0.3).length;
 const productosRotacionBaja = data.filter(p => p.estado_inventario === 'Baja').length;

  if (productosRotacionBaja > 0) {
    textoAlerta.textContent = `${productosRotacionBaja} producto(s) con rotación baja.`;
    alerta.style.display = 'block';
  } else {
    alerta.style.display = 'none';
  }
}



function cambiarNumeroRegistrosMargen() {
  getMargenGanancia();
}



async function getMargenGanancia() {
  let serverUrl = baseUrl + "informes/margen_ganancia";

  const { fechaInicio, fechaFin } = window.filtrosFechas.obtenerFechas('margen');



  let formData = new FormData();
  formData.append("fecha_inicio", fechaInicio);
  formData.append("fecha_fin", fechaFin);
  formData.append("campo", document.getElementById("datoBusquedaMargen").value);
  formData.append("registros_por_pagina", document.getElementById("num_registros_margen").value);
  formData.append("pagina", parseInt(document.getElementById("pagina_margen").value) || 1);


  await fetchPaginatedData({
    paginationFunction: 'nextPageMargen',
    serverUrl,
    formData,
    tableBody: document.getElementById("tablaBodyMargen"),
    paginationContainer: "nav-paginacion-margen",
    totalLabel: document.getElementById("total-margen"),
    renderRow: (row) => `
       <tr>
                    <td>${row.codigo_producto}</td>
                    <td>${row.nombre_producto}</td>
                    <td>${row.presentacion || 'N/A'}</td>
                    <td>$${parseFloat(row.costo).toFixed(2)}</td>
                    <td>$${parseFloat(row.precio_venta).toFixed(2)}</td>
                    <td>$${parseFloat(row.margen_ganancia_bruta).toFixed(2)}</td>
                    <td>
                        <span class="badge ${row.porcentaje_margen >= 50 ? 'bg-success' : row.porcentaje_margen >= 30 ? 'bg-warning' : 'bg-danger'}">
                            ${parseFloat(row.porcentaje_margen).toFixed(2)}%
                        </span>
                    </td>
                    <td>${row.unidades_vendidas}</td>
                    <td class="fw-bold">$${parseFloat(row.margen_total).toFixed(2)}</td>
                </tr>
    `,
  });
}



function nextPageMargen(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina_margen").value = pageNumber;
  getMargenGanancia();
}



function get_numero_registros_clientes() {
  getTopClientes();
}


async function getTopClientes() {
  let serverUrl = baseUrl + "informes/top_clientes";

  let formData = new FormData();
  formData.append("campo", document.getElementById("datoBusquedaClientes").value);
  formData.append("registros_por_pagina", document.getElementById("num_registros_clientes").value);
  formData.append("pagina", parseInt(document.getElementById("pagina_clientes").value) || 1);
  formData.append("fecha_inicio", document.getElementById("fecha_inicio_cli").value);
  formData.append("fecha_fin", document.getElementById("fecha_fin_cli").value);


  const datos = await fetchPaginatedData({
    paginationFunction: 'nextPageClientes',
    serverUrl,
    formData,
    tableBody: document.getElementById("tablaBodyClientes"),
    paginationContainer: "nav-paginacion-clientes",
    totalLabel: document.getElementById("total-clientes"),
    renderRow: renderRowClientes
  });

  actualizarResumenClientes(datos);
}

function renderRowClientes(row) {


  return `
  <tr>
   <td>${row.nombre_cliente}</td>
   <td>${row.telefono || 'N/A'}</td>
   <td class="fw-bold text-success">$${parseFloat(row.total_comprado).toFixed(2)}</td>
   <td>
   <span class="badge bg-primary">${row.frecuencia_compras} compras</span>
   </td>
   <td>$${parseFloat(row.promedio_compra).toFixed(2)}</td>
   <td>${row.ultima_compra ? new Date(row.ultima_compra).toLocaleDateString('es-MX') : 'N/A'}</td>
   <td>
   <button class="btn btn-sm btn-outline-primary" onclick="verDetalleCliente(${row.idCliente})">
   <i class="bi bi-eye"></i> Ver
   </button>
   </td>
   </tr>
   
  `;
}

function actualizarResumenClientes(data) {
  if (!data || data.length === 0) {
    document.getElementById('total-ventas-clientes').textContent = '$0.00';
    document.getElementById('promedio-cliente').textContent = '$0.00';
    return;
  }

  let totalVentas = 0;
  data.forEach(row => {
    totalVentas += parseFloat(row.total_comprado || 0);
  });
  /*
    document.getElementById('total-ventas-clientes').textContent = `$${totalVentas.toFixed(2)}`;
    document.getElementById('promedio-cliente').textContent = `$${(totalVentas / data.length).toFixed(2)}`;
  */
}

function nextPageClientes(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina_clientes").value = pageNumber;
  getTopClientes();
}



/*proveedores*/


function get_numero_registros_proveedores() {
  getInformeProveedores();
}



async function getInformeProveedores() {
  let serverUrl = baseUrl + "informes/ventas_proveedor";

  let formData = new FormData();
  formData.append("campo", document.getElementById("datoBusquedaProveedores").value);
  formData.append("registros_por_pagina", document.getElementById("num_registros_proveedores").value);
  formData.append("pagina", parseInt(document.getElementById("pagina_proveedores").value) || 1);
  formData.append("fecha_inicio", document.getElementById("fecha_inicio_prov").value);
  formData.append("fecha_fin", document.getElementById("fecha_fin_prov").value);


  const datos = await fetchPaginatedData({
    paginationFunction: 'nextPageProveedores',
    serverUrl,
    formData,
    tableBody: document.getElementById("tablaBodyProveedores"),
    paginationContainer: "nav-paginacion-proveedores",
    totalLabel: document.getElementById("total-proveedores"),
    renderRow: renderRowProveedores
  });

}

function renderRowProveedores(row) {
  return `
      <tr>
                <td class="fw-bold">${row.nombre_empresa}</td>
                <td class="fw-bold text-success">$${parseFloat(row.total_vendido).toFixed(2)}</td>
                <td>${row.unidades_vendidas}</td>
                <td class="text-primary">$${parseFloat(row.margen_ganancia).toFixed(2)}</td>
                <td>
                    <div style="position: relative;">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: ${row.porcentaje_participacion}%;" 
                                 aria-valuenow="${row.porcentaje_participacion}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <span style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-weight: 600; color: #000;">
                            ${parseFloat(row.porcentaje_participacion).toFixed(2)}%
                        </span>
                    </div>
                </td>
            </tr>   
  `;
}



function nextPageProveedores(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina_proveedores").value = pageNumber;
  getInformeProveedores();
}



function cargarInforme(tipo) {
  let titulo = "";
  let contenido = "";

  switch (tipo) {
    case "margen":
      contenido = document.getElementById("contenedor-informe-margen").innerHTML;
      break;

    case "rotacion":
      contenido = document.getElementById("contenedor-informe-rotacion").innerHTML;
      break;

    case "clientes":
      contenido = document.getElementById("contenedor-informe-clientes").innerHTML;
      break;

    case "proveedores":
      contenido = document.getElementById("contenedor-informe-proveedores").innerHTML;
      break;
  }

  document.getElementById("contenidoModalInforme").innerHTML = contenido;

  // Mostrar modal
  document.getElementById("modalInforme").style.display = "block";

  // Ejecutar funciones de carga
  if (tipo === "margen") getMargenGanancia();
  if (tipo === "rotacion") getRotacionInventario();
  if (tipo === "clientes") getTopClientes();
  if (tipo === "proveedores") getInformeProveedores();
}

// Cerrar modal
document.getElementById("modalCerrar").onclick = function () {
  document.getElementById("modalInforme").style.display = "none";
};

// Cerrar si se hace clic fuera
window.onclick = function (event) {
  const modal = document.getElementById("modalInforme");
  if (event.target === modal) modal.style.display = "none";
};



function exportar(tipoInforme) {
  let serverUrl = baseUrl + "informes/exportar";
  let formData = new FormData();

  // Variables para almacenar los IDs según el tipo de informe
  let idFechaInicio, idFechaFin, idNumRegistros, idPagina, idCampo;

  // Determinar qué IDs usar según el tipo de informe
  switch (tipoInforme) {
    case 'proveedores':
      idFechaInicio = 'fecha_inicio_prov';
      idFechaFin = 'fecha_fin_prov';
      idNumRegistros = 'num_registros_proveedores';
      idPagina = 'pagina_proveedores';
      idCampo = 'dato_busqueda_proveedores';
      break;

    case 'clientes':
      idFechaInicio = 'fecha_inicio_cli';
      idFechaFin = 'fecha_fin_cli';
      idNumRegistros = 'num_registros_clientes';
      idPagina = 'pagina_clientes';
      idCampo = 'dato_busqueda_clientes';
      break;

    case 'rotacion':
      idFechaInicio = 'fecha_inicio_rot';
      idFechaFin = 'fecha_fin_rot';
      idNumRegistros = 'num_registros_rotacion';
      idPagina = 'pagina_rotacion';
      idCampo = 'dato_busqueda_rotacion';
      break;

    case 'margenGanancia':
      idFechaInicio = 'fecha_inicio_margen';
      idFechaFin = 'fecha_fin_margen';
      idNumRegistros = 'num_registros_margen';
      idPagina = 'pagina_margen';
      idCampo = 'dato_busqueda_margen';
      break;

    default:
      console.error('Tipo de informe no válido:', tipoInforme);
      return;
  }

  // Agregar los datos al FormData
  formData.append("action", tipoInforme);
  formData.append("campo", document.getElementById(idCampo)?.value || '');
  formData.append("registros_por_pagina", document.getElementById(idNumRegistros)?.value || 10);
  formData.append("pagina", parseInt(document.getElementById(idPagina)?.value) || 1);
  formData.append("fecha_inicio", document.getElementById(idFechaInicio)?.value || '');
  formData.append("fecha_fin", document.getElementById(idFechaFin)?.value || '');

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
  form.submit();

  // Eliminar el formulario después de enviarlo
  form.remove();
}

/**
 * Sistema genérico de filtros de fechas para informes
 */

class FiltrosFechas {
  constructor() {
    this.informeActual = null;
    this.callbackActual = null;
    this.init();
  }

  init() {

    // Event delegation para botones de filtrar
    document.addEventListener('click', (e) => {
      const btnFiltrar = e.target.closest('.btn-filtrar-fechas');
      if (btnFiltrar) {
        e.preventDefault();
        console.log('Click en botón filtrar:', btnFiltrar.dataset);
        this.abrirModal(btnFiltrar);
        return;
      }

      const btnLimpiar = e.target.closest('.btn-limpiar-filtros');
      if (btnLimpiar) {
        e.preventDefault();
        console.log('Click en botón limpiar');
        this.limpiarFiltros(btnLimpiar);
        return;
      }

      // REMOVIDO el listener del btn-close del alert
      // Ya no interceptamos el cierre del banner
    });

    // Event listener para botón de aplicar en el modal
    const btnAplicar = document.getElementById('btn-aplicar-filtros-modal');
    if (btnAplicar) {
      btnAplicar.addEventListener('click', (e) => {
        e.preventDefault();
        console.log('Aplicar filtros');
        this.aplicarFiltros();
      });
    } else {
      console.error('No se encontró el botón btn-aplicar-filtros-modal');
    }
  }

  abrirModal(button) {
    console.log('Abriendo modal...');

    this.informeActual = button.dataset.informe;
    this.callbackActual = button.dataset.callback;
    const color = button.dataset.color || 'primary';

    console.log('Informe:', this.informeActual, 'Callback:', this.callbackActual);

    // Cambiar color del header del modal
    const modalHeader = document.getElementById('modal-header-filtros');
    if (modalHeader) {
      modalHeader.className = `modal-header text-white bg-${color}`;
    }

    // Cargar fechas guardadas si existen
    const fechaInicio = this.getFechaInicio(this.informeActual);
    const fechaFin = this.getFechaFin(this.informeActual);

    console.log('Fechas guardadas:', fechaInicio, fechaFin);

    document.getElementById('fecha_inicio_filtro').value = fechaInicio || '';
    document.getElementById('fecha_fin_filtro').value = fechaFin || '';

    // Mostrar modal usando Bootstrap
    const modalElement = document.getElementById('modalFiltrosFechas');
    if (modalElement) {
      const modal = new bootstrap.Modal(modalElement);
      modal.show();
      console.log('Modal mostrado');
    } else {
      console.error('No se encontró el elemento modalFiltrosFechas');
    }
  }

  aplicarFiltros() {
    const fechaInicio = document.getElementById('fecha_inicio_filtro').value;
    const fechaFin = document.getElementById('fecha_fin_filtro').value;

    console.log('Aplicando filtros:', fechaInicio, fechaFin);

    // Validaciones
    if (!fechaInicio || !fechaFin) {
      let mensaje = 'Por favor, seleccione ambas fechas';
      showErrorMessage(mensaje, 2000);
      return;
    }

    if (fechaInicio > fechaFin) {
      let mensaje = 'La fecha de inicio debe ser anterior a la fecha fin';
      showErrorMessage(mensaje, 2000);
      return;
    }

    // Guardar fechas en los inputs ocultos
    this.setFechaInicio(this.informeActual, fechaInicio);
    this.setFechaFin(this.informeActual, fechaFin);

    // Mostrar indicador de filtros activos
    this.mostrarFiltrosActivos(this.informeActual, fechaInicio, fechaFin);

    // Mostrar botón limpiar
    this.mostrarBotonLimpiar(this.informeActual);

    // Ejecutar callback de consulta
    if (this.callbackActual && typeof window[this.callbackActual] === 'function') {
      console.log('Ejecutando callback:', this.callbackActual);
      window[this.callbackActual]();
    } else {
      console.error('Callback no encontrado:', this.callbackActual);
    }
    // SOLUCIÓN: quitar focus antes de cerrar
    document.activeElement.blur();
    // Cerrar modal
    const modalElement = document.getElementById('modalFiltrosFechas');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) {
      modal.hide();
    }
  }

  limpiarFiltros(button) {
    const informe = button.dataset.informe;
    console.log('Limpiando filtros para:', informe);

    // Limpiar fechas almacenadas
    this.setFechaInicio(informe, '');
    this.setFechaFin(informe, '');

    // Ocultar indicador
    const filtrosActivos = document.getElementById(`filtros-activos-${informe}`);
    if (filtrosActivos) {
      filtrosActivos.classList.add('d-none');
    }

    // Ocultar botón limpiar
    this.ocultarBotonLimpiar(informe);

    // Buscar y ejecutar callback asociado al informe
    const btnFiltrar = document.querySelector(`.btn-filtrar-fechas[data-informe="${informe}"]`);
    if (btnFiltrar && btnFiltrar.dataset.callback) {
      const callback = btnFiltrar.dataset.callback;
      if (typeof window[callback] === 'function') {
        console.log('Ejecutando callback al limpiar:', callback);
        window[callback]();
      }
    }
  }

  mostrarFiltrosActivos(informe, fechaInicio, fechaFin) {
    const filtrosActivos = document.getElementById(`filtros-activos-${informe}`);
    if (filtrosActivos) {
      const textoSpan = filtrosActivos.querySelector('.texto-filtros-activos');
      if (textoSpan) {
        textoSpan.textContent = `Desde ${this.formatearFecha(fechaInicio)} hasta ${this.formatearFecha(fechaFin)}`;
      }
      filtrosActivos.classList.remove('d-none');
    }
  }

  // Método para mostrar el botón limpiar
  mostrarBotonLimpiar(informe) {
    const btnLimpiar = document.querySelector(`.btn-limpiar-filtros[data-informe="${informe}"]`);
    if (btnLimpiar) {
      btnLimpiar.classList.remove('d-none');
      console.log(`Botón limpiar mostrado para ${informe}`);
    }
  }

  // Método para ocultar el botón limpiar
  ocultarBotonLimpiar(informe) {
    const btnLimpiar = document.querySelector(`.btn-limpiar-filtros[data-informe="${informe}"]`);
    if (btnLimpiar) {
      btnLimpiar.classList.add('d-none');
      console.log(`Botón limpiar ocultado para ${informe}`);
    }
  }

  formatearFecha(fecha) {
    const [year, month, day] = fecha.split('-');
    return `${day}/${month}/${year}`;
  }

  // Métodos para obtener/guardar fechas por informe
  getFechaInicio(informe) {
    const input = document.getElementById(`fecha_inicio_${informe}`);
    return input ? input.value : '';
  }

  getFechaFin(informe) {
    const input = document.getElementById(`fecha_fin_${informe}`);
    return input ? input.value : '';
  }

  setFechaInicio(informe, valor) {
    const input = document.getElementById(`fecha_inicio_${informe}`);
    if (input) {
      input.value = valor;
      console.log(`fecha_inicio_${informe} = ${valor}`);
    } else {
      console.error(`No se encontró input fecha_inicio_${informe}`);
    }
  }

  setFechaFin(informe, valor) {
    const input = document.getElementById(`fecha_fin_${informe}`);
    if (input) {
      input.value = valor;
    } else {
      console.error(`No se encontró input fecha_fin_${informe}`);
    }
  }

  // Método público para obtener fechas desde funciones externas
  obtenerFechas(informe) {
    return {
      fechaInicio: this.getFechaInicio(informe),
      fechaFin: this.getFechaFin(informe)
    };
  }
}

// Inicializar cuando el DOM esté completamente cargado
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    window.filtrosFechas = new FiltrosFechas();
  });
} else {
  window.filtrosFechas = new FiltrosFechas();
}


//cliente

async function verDetalleCliente(idCliente) {
  console.log("idCliente", idCliente);
  try {
    const modal = new bootstrap.Modal(document.getElementById('modalDetalleCliente'));
    modal.show();

    let serverUrl = baseUrl + "informes/detalle_ventas_cliente";
    let formData = new FormData();
    formData.append("id_cliente", idCliente);

    const response = await fetch(serverUrl, {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (!result.success) {
      throw new Error(result.message);
    }

    cargarInfoCliente(result.data.cliente);
    cargarHistorialCompras(result.data.historial_compras);
    cargarProductosFavoritos(result.data.productos_favoritos);

  } catch (error) {
    console.error(error);

  }
}


async function cargarInfoCliente(cliente) {

  if (cliente) {
    // Llenar información básica
    document.getElementById('detalle-nombre').textContent = cliente.nombre_cliente || 'N/A';
    document.getElementById('detalle-telefono').textContent = cliente.telefono || 'N/A';
    document.getElementById('detalle-email').textContent = cliente.email || 'N/A';
    document.getElementById('detalle-direccion').textContent = cliente.direccion || 'N/A';

    // Llenar estadísticas
    document.getElementById('detalle-total-comprado').textContent =
      `$${parseFloat(cliente.total_comprado || 0).toFixed(2)}`;
    document.getElementById('detalle-frecuencia').textContent =
      `${cliente.frecuencia_compras || 0} compras`;
    document.getElementById('detalle-promedio').textContent =
      `$${parseFloat(cliente.promedio_compra || 0).toFixed(2)}`;
    document.getElementById('detalle-ultima-compra').textContent =
      cliente.ultima_compra ? new Date(cliente.ultima_compra).toLocaleDateString('es-MX') : 'N/A';
  }

}

async function cargarHistorialCompras(historialCompras) {

  const tbody = document.getElementById('detalle-historial-compras');

  if (historialCompras.length > 0) {
    tbody.innerHTML = historialCompras.map(compra => `
                <tr>
                    <td>${new Date(compra.fecha_venta).toLocaleDateString('es-MX')}</td>
                    <td>
                        <small>${compra.productos ? compra.productos.substring(0, 50) + '...' : 'N/A'}</small>
                    </td>
                    <td><span class="badge bg-info">${compra.cantidad_items || 0} items</span></td>
                    <td class="fw-bold">$${parseFloat(compra.total || 0).toFixed(2)}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-info" onclick="verDetalleVenta(${compra.id_venta})">
                            <i class="bi bi-receipt"></i> Ver Ticket
                        </button>
                    </td>
                </tr>
            `).join('');
  } else {
    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No hay compras registradas</td></tr>';
  }
}

async function cargarProductosFavoritos(productosFavoritos) {

  const tbody = document.getElementById('detalle-productos-favoritos');

  if (productosFavoritos.length > 0) {
    tbody.innerHTML = productosFavoritos.map(producto => `
                <tr>
                    <td>${producto.nombre_producto}</td>
                    <td><span class="badge bg-primary">${producto.cantidad_total} unidades</span></td>
                    <td class="fw-bold text-success">$${parseFloat(producto.total_gastado || 0).toFixed(2)}</td>
                </tr>
            `).join('');
  } else {
    tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">No hay productos</td></tr>';
  }
}

function verDetalleVenta(idVenta) {
  // Aquí puedes implementar la lógica para ver el detalle de una venta específica
  // Por ejemplo, redirigir a la página de ventas con el filtro de esa venta
  console.log('Ver venta:', idVenta);
  // O abrir otro modal con el ticket completo
}
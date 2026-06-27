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

    let tbody = "";
    if (data.totalFiltro > 0) {
      data.resultado.forEach((row) => {
        tbody += renderRow(row);
      });

      totalLabel.textContent = `Mostrando ${data.inicioRegistro} a ${data.finRegistro} de ${data.totalFiltro} registros`;
    } else {
      totalLabel.textContent = '';
      tbody = `<tr><td colspan="7">Sin resultados</td></tr>`;
    }

    tableBody.innerHTML = tbody;

    document.getElementById(paginationContainer).innerHTML =
      data.totalFiltro > 0 ? generarPaginacion(data.pagina, data.totalPaginas, paginationContainer, paginationFunction) : "";
  } catch (error) {
    console.error("Error al obtener los datos paginados:", error);
  }
}


function nextPage(page) {
  // Convertir a número y validar
  const pageNumber = parseInt(page);

  if (isNaN(pageNumber) || pageNumber < 1) {
    console.warn("Página no válida:", page);
    return;
  }

  // Actualizar el valor de la página actual y recargar los datos
  document.getElementById("pagina").value = pageNumber;
  getData();
}
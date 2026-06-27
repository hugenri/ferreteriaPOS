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
  let serverUrl = baseUrl + "subcategorias/loadSubcategorias";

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
    renderRow: (
      row
    ) => `<tr data-id="${row["id_subcategoria"]}" data-id-categoria="${row["id_categoria"]}">
                            <td>${row["nombre_subcategoria"]}</td>
                            <td>${row["nombre_categoria"]}</td>
                           <td class="accion-columna">
                                <div class="custom-dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-btn" type="button">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>

                                    <div class="custom-dropdown-menu">
                                        <a href="jav  ascript:void(0);" 
                                            class="dropdown-item-custom"
                                            data-id="${row["id_subcategoria"]}" 
                                            onclick="openEditPopup(event)">
                                            <i class="bi bi-pencil-square me-2"></i>
                                            Editar
                                        </a>

                                        <a href="javascript:void(0);" 
                                            class="dropdown-item-custom text-danger"
                                            onclick="deleteSubcategoria(${row["id_subcategoria"]})">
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

// Función para manejar el evento de click en el botón "Eliminar"
async function deleteSubcategoria(id) {
  const formData = new FormData();
  formData.append("csrfToken", document.getElementById("csrfToken").value);
  formData.append("id", id);

  try {
    const isConfirmed = await showConfirmationDialog(
      "Confirmación",
      "¿Deseas eliminar el registro?"
    );

    if (isConfirmed) {
      const serveUrl = baseUrl + "subcategorias/delete";

      const response = await fetch(serveUrl, {
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });
     
      const datos = await response.json();
        //manejar el 403
      if (!response.ok) {
        showErrorMessage(datos.mensaje, 2000);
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

function openEditPopup(event, id_categoria) {
  event.preventDefault();
  let selecttextContent = "";
  let selectValue = "";

  /*
    El objeto fieldMappings asigna identificadores a diferentes campos del
    formulario basándose en la posición de esos campos en una fila de la tabla. 
    */
  const fieldMappings = {
    id: "data-id",
    nombre: 1,
    categoria: 2,
  };

  const row = event.target.closest("tr");
  if (!row) return;
  for (const [field, position] of Object.entries(fieldMappings)) {
    const value =
      field === "id"
        ? event.target.getAttribute(position)
        : row.querySelector(`td:nth-child(${position})`).textContent;
    document.getElementById(field).value = value;
    // Asigna el valor del proveedor a la variable select
    if (field === "categoria") {
      selecttextContent = value;
      selectValue = row.getAttribute("data-id-categoria");
    }
  }

  let server_url = baseUrl + "categorias/getCategorias";
  fillSelect(
    "categoria",
    server_url,
    selecttextContent,
    selectValue,
    "id_categoria",
    "nombre"
  );
  open_popup();
}

async function fillSelect(
  selectId,
  server_Url,
  selecttextContent = "",
  selectValue,
  idField = "",
  nombre = ""
) {
  const select = document.getElementById(selectId);

  // Limpiar las opciones existentes en el <select>
  select.innerHTML = "";

  // Agregar la opción predeterminada antes de la solicitud fetch
  const defaultOption = document.createElement("option");
  defaultOption.selected = true;
  if (selecttextContent.trim() !== "" && selectValue.trim() !== "") {
    defaultOption.value = selectValue;
    defaultOption.textContent = selecttextContent;
  } else {
    defaultOption.disabled = true;
    defaultOption.value = "";
    defaultOption.textContent = selecttextContent;
  }

  select.appendChild(defaultOption);

  try {
    // Crear el objeto FormData y agregar los campos que deseas enviar
    const formData = new FormData();
    formData.append("id", idField); // Envía el valor del ID
    const response = await fetch(server_Url, {
      method: "POST",
      body: formData,
    });

    const data = await response.json();

    // Verifica que data.datos sea un array antes de iterar sobre él
    if (data.estatus) {
      // Itera sobre los datos y agrega opciones al select
      data.datos.forEach((datos) => {
        const option = document.createElement("option");
        option.value = datos[idField];
        option.textContent = datos[nombre];
        select.appendChild(option);
      });
    } else {
      console.error(data.mensaje);
    }
  } catch (error) {
    console.error("Error fetching data from the server:", error);
  }
}

function exportar(action) {
  let serverUrl = baseUrl + "subcategorias/exportar";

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


let serverUrl = baseUrl; // Inicializar con la URL base

document.getElementById('btn-submit').addEventListener('click', function (event) {
  event.preventDefault();

  const id = document.getElementById('id').value;
  let endpoint = id ? "subcategorias/update" : "subcategorias/create";
  let message = id ? '¿Deseas actualizar los datos de la subcategoría?' : '¿Deseas registrar los datos de la subcategoría?';

  // Construir la URL completa
  serverUrl = baseUrl + endpoint;

  submitFormData('form', serverUrl, message);
});

document.getElementById('btn-crear').addEventListener('click', function (event) {
  event.preventDefault();
  open_popup();
  let categoria_url = baseUrl + 'categorias/getCategorias';
  fillSupplierSelect('categoria', categoria_url, 'Seleccionar categoría', "id_categoria", 'nombre');

});

//  el evento 'click' del botón "Cancelar"
document.getElementById("btn-cancelar").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById('id').value = "";
  close_popup(); //se cierra la ventana emergente
});
async function submitFormData(formId, serverUrl, message) {
  try {
    const form = document.getElementById(formId);
    // Verificamos si el formulario es válido
    if (!form.checkValidity()) {
      form.classList.add('was-validated');  // Añadimos la clase para mostrar errores
      showErrorMessage("Por favor, completa todos los campos correctamente.", 2000);
      return;  // Salimos si el formulario no es válido
    }

    const formData = new FormData(form);

    const isConfirmed = await showConfirmationDialog('Confirmación', message);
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
        // Limpia el valor del atributo id de actualizar
        document.getElementById("id").value = '';
        setTimeout(() => {
          resetForm();
          close_popup();
          getData();
          // document.getElementById("id").value = '';
        }, 2100);
      } else {
        showErrorMessage(datos.mensaje, 2000);
      }
    }
  } catch (error) {
    console.error('Error:', error);
  }
}


function open_popup() {

  // Guarda la posición actual del scroll y evita que el fondo se mueva
   const scrollY = window.scrollY; // guarda la posición actual
  document.body.style.top = `-${scrollY}px`;
  document.body.classList.add('popup-open');

  // Muestra la ventana emergente y oculta la tabla
  document.getElementById('custom-popup').style.display = 'block';
  //document.getElementById('table-contenido').style.display = 'none';
  updateButtonText();
}

function close_popup() {

  // Restaura la posición del scroll y permite que el fondo se mueva nuevamente
  const scrollY = document.body.style.top; // recupera la posición
  document.body.classList.remove('popup-open');
  document.body.style.top = '';
  window.scrollTo(0, parseInt(scrollY || '0') * -1); // restaura el scroll

  // Obtén el elemento con el ID custom-popup
  const popup = document.getElementById('custom-popup');

  // Verifica si el elemento existe
  if (popup) {
    /*
     // Obtiene el formulario directamente por su ID
     const form = document.getElementById('form');
 
     // Verifica si el formulario existe
     if (form) {
        // Restablece el formulario
        form.reset();
     }
        */
    document.getElementById("id").value = '';
    resetForm();

    // Oculta la ventana emergente y muestra la tabla
    popup.style.display = 'none';
  }
}

function updateButtonText() {
  const btnSubmit = document.getElementById('btn-submit');
  const idInput = document.getElementById('id');
  const id = idInput ? idInput.value : '';
  if (id) {
    btnSubmit.textContent = 'Actualizar';
  } else {
    btnSubmit.textContent = 'Guardar';
  }
}
document.addEventListener("DOMContentLoaded", function () {
  /* Llamando a la función */
  abrirRecuperacionPassword();
});


async function obtenerRecaptchaToken(action) {
  try {
    // Obtener el token de reCAPTCHA para la acción especificada
    return await grecaptcha.execute(recaptchaPublicKey, { action });
  } catch (error) {
    console.error("Error al obtener el token de reCAPTCHA:", error);
    throw new Error("No se pudo obtener el token de reCAPTCHA.");
  }
}

async function login(evento) {
  evento.preventDefault();

  try {

    const form = document.getElementById("formLogin");
    // Verificamos si el formulario es válido
    if (!form.checkValidity()) {
      form.classList.add('was-validated');  // Añadimos la clase para mostrar errores
      document.getElementById("validationMessages").innerText = "Por favor, completa todos los campos correctamente.";
      return;  // Salimos si el formulario no es válido
    }
    // Obtener el token de reCAPTCHA de manera asíncrona
    const token = await obtenerRecaptchaToken("login");

    // Agregar el token al campo oculto en el formulario
    // Añadir el token al formulario
    const formData = new FormData(form);
    formData.append("token", token);
    formData.append("action", "login");

    // Construir la URL de servicio
    const serverUrl = baseUrl + "login/login";

    // Realizar la petición POST utilizando async/await
    const response = await fetch(serverUrl, {
      method: "POST",
      body: formData,
    });

    // Procesar la respuesta JSON
    const datos = await response.json();

    // Manejar la respuesta
    if (datos.estatus === true) {
      if (datos.redirect == false) {
        return;
      }
      // Redirigir a la URL proporcionada en los datos
      location.href = datos.url;
    } else {
      // Mostrar el mensaje de error en el elemento validationMessages
      document.getElementById("validationMessages").innerText = datos.mensaje;
    }
  } catch (error) {
    console.error("Error:", error);
  }
}

async function solicitarRestablecimientoPasword() {
  const form = document.getElementById("recoveryPassword");
  // Validar el formulario
  if (!form.reportValidity()) {
    return; // Salir de la función si el formulario no es válido
  }
  const formData = new FormData(form);

  message = "Desea recuperara su contraseña!";
  const isConfirmed = await showConfirmationDialog("Confirmación", message);
  if (isConfirmed) {
    try {
      const token = await obtenerRecaptchaToken("solicitarRestablecimiento");
      formData.append("token", token);
      formData.append("action", "solicitarRestablecimiento");
      // Construir la URL de servicio
      const serverUrl = baseUrl + "usuarios/solicitarRestablecerPassword";

      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
      });

      // Procesar la respuesta JSON
      const datos = await response.json();

      // Manejar la respuesta
      if (datos.estatus === true) {
        //Establecer el valor de "email"
        localStorage.setItem("email_usuario", datos.email);
        //Establecer el valor de "activarCuenta"
        localStorage.setItem("recuperacionPassword", "on");
        closePopup("recuperacionPasswordContainer");
        openPopup("cambioPasswordContainer");
      } else {
        // Mostrar el mensaje de error en el elemento validationMessages
        showErrorMessage(datos.mensaje, 2000);
      }
    } catch (error) {
      console.error("Error:", error);
    }
  }
}

async function restablecerPasword() {
  document.getElementById("email-user").value = localStorage.getItem("email_usuario");
  const form = document.getElementById("passwordRecovery-form");
  // Validar el formulario
  if (!form.reportValidity()) {
    return; // Salir de la función si el formulario no es válido
  }

  const formData = new FormData(form);
  message = "Desea cambiar su contraseña!";
  const isConfirmed = await showConfirmationDialog("Confirmación", message);
  if (isConfirmed) {
    try {
      const token = await obtenerRecaptchaToken("restablecer");
      formData.append("token", token);
      formData.append("action", "restablecer");
      // Construir la URL de servicio
      const serverUrl = baseUrl + "usuarios/restablecer_password";

      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
      });

      // Procesar la respuesta JSON
      const datos = await response.json();

      // Manejar la respuesta
      if (datos.estatus === true) {
        showSuccessMessage(datos.mensaje, 3000);
        setTimeout(() => {

          // Eliminar el valor de "email_usuario" de localStorage
          localStorage.removeItem("email_usuario");
          // Eliminar el valor de "activarCuenta" de localStorage
          localStorage.removeItem("recuperacionPassword");
          form.reset();
          form.classList.remove("was-validated");
          closePopup("recuperacionPassword");
          closePopup("cambioPasswordContainer");
        }, 3200);

      } else {
        // Mostrar el mensaje de error en el elemento validationMessages
        showErrorMessage(datos.mensaje, 2000);
        if (datos.maximoIntentos == true) {
          // Eliminar el valor de "email_usuario" de localStorage
          localStorage.removeItem("email_usuario");
          localStorage.removeItem("recuperacionPassword");
          form.reset();
          form.classList.remove("was-validated");
          closePopup("recuperacionPassword");
          closePopup("cambioPasswordContainer");
        }
      }
    } catch (error) {
      console.error("Error:", error);
    }
  }
}

function abrirRecuperacionPassword() {
  // Recuperando el valor almacenado en localStorage con la clave "activarCuenta"
  const recuperacionPassword = localStorage.getItem("recuperacionPassword");

  // Verificar si el valor de "activarCuenta" no es null y es igual a "on"
  if (recuperacionPassword !== null && recuperacionPassword == "on") {
    document.getElementById("email-user").value = localStorage.getItem("email_usuario");
    // Si el valor es "on", mostramos el contenedor
    openPopup("recuperacionPassword");
    openPopup("cambioPasswordContainer");
    closePopup("recuperacionPasswordContainer");
  }
}

function openRecuperacionPassword() {
  openPopup("recuperacionPassword");
  openPopup("recuperacionPasswordContainer");

}
function closePopup(container) {
  var popupContainer = document.getElementById(container);
  popupContainer.style.display = "none";
  //cerrarFormulario(container, 'recoveryPassword');
}

function openPopup(container) {
  let popupContainer = document.getElementById(container);
  popupContainer.style.display = "block";
}

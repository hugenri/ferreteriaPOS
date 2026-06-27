function openContainerRegistro(container, reCaptchaPublicKey) {
  // Recuperando el valor almacenado en localStorage con la clave "activarCuenta"
  const activarCuenta = localStorage.getItem("activarCuenta");

  // Obtener el contenedor HTML donde se mostrará "activarCuenta"
  const container_activar = document.getElementById("activarCuentaContainer");

  // Verificar si el valor de "activarCuenta" no es null y es igual a "on"
  if (activarCuenta !== null && activarCuenta === "on") {
    document.getElementById("email_cliente").value =
      localStorage.getItem("email_cliente");
    // Si el valor es "on", mostramos el contenedor
    container_activar.style.display = "block";
    return;
  }

  // Llamamos a la función para abrir el popup
  openPopup(container, reCaptchaPublicKey);
}

function abrirRecuperacionPassword(container, reCaptchaPublicKey) {
  // Recuperando el valor almacenado en localStorage con la clave "activarCuenta"
  const recuperacionPassword = localStorage.getItem("recuperacionPassword");

  // Llamamos a la función para abrir el popup
  openPopup(container, reCaptchaPublicKey);

  // Obtener el contenedor HTML donde se mostrará cambio de Password
  const recuperacionPasswor_container = document.getElementById(
    "recuperacionPasswordContainer"
  );
  const cambioPassword_container = document.getElementById(
    "cambioPasswordContainer"
  );
  // Verificar si el valor de "activarCuenta" no es null y es igual a "on"
  if (recuperacionPassword !== null && recuperacionPassword === "on") {
    document.getElementById("Email").value =
      localStorage.getItem("emailCliente");
    // Si el valor es "on", mostramos el contenedor
    recuperacionPasswor_container.style.display = "none";
    cambioPassword_container.style.display = "block";
   
    return;
  }
}

async function registroCliente(recaptchaPublicKey) {
  const form = document.getElementById("formRegistro");
  // Validar el formulario
  if (!form.reportValidity()) {
    return; // Salir de la función si el formulario no es válido
  }
  // Obtener el token de reCAPTCHA de manera asíncrona
  const token = await grecaptcha.execute(recaptchaPublicKey, {
    action: "crear",
  });
  // Agregar el token al campo oculto en el formulario
  document.getElementById("recaptchaToken1").value = token;
  document.getElementById("recaptchaAction1").value = "crear";

  const formData = new FormData(form);
  message = "Desea registrarse";
  const isConfirmed = await showConfirmationDialog("Confirmación", message);
  if (isConfirmed) {
    try {
      // Construir la URL de servicio
      const serverUrl = baseUrl + "clientes/crear";
      // Realizar la petición POST utilizando async/await
      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
      });

      // Procesar la respuesta JSON
      const datos = await response.json();

      // Manejar la respuesta
      if (datos.estatus === true) {
        document.getElementById("email_cliente").value = datos.email;
        closePopup("registroContainer");
        //Establecer el valor de "email"
        localStorage.setItem("email_cliente", datos.email);
        //Establecer el valor de "activarCuenta"
        localStorage.setItem("activarCuenta", "on");
        //mostramos el contenedor activar cuenta

        let container = document.getElementById("activarCuentaContainer");
        container.style.display = "block";
      } else {
        // Mostrar el mensaje de error en el elemento validationMessages
        showErrorMessage(datos.mensaje, 2000);
      }
    } catch (error) {
      console.error("Error:", error);
    }
  }
}

async function activarCuenta() {
  const form = document.getElementById("activation-form");
  /*
   // Obtener el token de reCAPTCHA de manera asíncrona
   const token = await grecaptcha.execute(recaptchaPublicKey, { action: 'crear' });
   // Agregar el token al campo oculto en el formulario
   document.getElementById("recaptchaToken1").value = token;
   document.getElementById("recaptchaAction1").value = 'crear';
  */
  // Validar el formulario
  if (!form.reportValidity()) {
    return; // Salir de la función si el formulario no es válido
  }
  const formData = new FormData(form);
  message = "Desea activar su cuenta!";
  const isConfirmed = await showConfirmationDialog("Confirmación", message);
  if (isConfirmed) {
    try {
      // Construir la URL de servicio
      const serverUrl = baseUrl + "clientes/verificarCodigo";

      // Realizar la petición POST utilizando async/await
      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
      });
      // Procesar la respuesta JSON
      const datos = await response.json();

      // Manejar la respuesta
      if (datos.estatus === true) {
        showSuccessMessage(datos.mensaje, 3000);

        // Eliminar el valor de "email_cliente" de localStorage
        localStorage.removeItem("email_cliente");
        // Eliminar el valor de "activarCuenta" de localStorage
        localStorage.removeItem("activarCuenta");
        //ocultar el contenedor activar cuenta
        let container = document.getElementById("activarCuentaContainer");
        container.style.display = "none";
      } else {
        // Mostrar el mensaje de error en el elemento validationMessages
        showErrorMessage(datos.mensaje, 2000);
      }
    } catch (error) {
      console.error("Error:", error);
    }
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
      // Construir la URL de servicio
      const serverUrl = baseUrl + "clientes/solicitarRestablecerPassword";

      // Realizar la petición POST utilizando async/await
      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
      });

      // Procesar la respuesta JSON
      const datos = await response.json();

      // Manejar la respuesta
      if (datos.estatus === true) {
        //Establecer el valor de "email"
        localStorage.setItem("emailCliente", datos.email);
        //Establecer el valor de "activarCuenta"
        localStorage.setItem("recuperacionPassword", "on");
        document.getElementById("Email").value = datos.email;
        let recuperacionPasswordContainer = document.getElementById(
          "recuperacionPasswordContainer"
        );
        recuperacionPasswordContainer.style.display = "none";
        let cambioPasswordContainer = document.getElementById("cambioPasswordContainer");
        cambioPasswordContainer.style.display = "block";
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
      // Construir la URL de servicio
      const serverUrl = baseUrl + "clientes/restablecer_password";

      // Realizar la petición POST utilizando async/await
      const response = await fetch(serverUrl, {
        method: "POST",
        body: formData,
      });

      // Procesar la respuesta JSON
      const datos = await response.json();

      // Manejar la respuesta
      if (datos.estatus === true) {
        showSuccessMessage(datos.mensaje, 3000);
        // Eliminar el valor de "email_cliente" de localStorage
        localStorage.removeItem("emailCliente");
        // Eliminar el valor de "activarCuenta" de localStorage
        localStorage.removeItem("recuperacionPassword");
        form.reset();
        form.classList.remove('was-validated');
        let container = document.getElementById("recuperacionPassword");
        container.style.display = "none";
      } else {
        // Mostrar el mensaje de error en el elemento validationMessages
        showErrorMessage(datos.mensaje, 2000);
      }
    } catch (error) {
      console.error("Error:", error);
    }
  }
}

document.addEventListener("DOMContentLoaded", function () {
  const formularios = document.getElementsByClassName("formulario"); // Selecciona todos los elementos con la clase 'formulario'

  Array.from(formularios).forEach((formulario) => {
    formulario.addEventListener("input", function (event) {
      if (event.target.checkValidity()) {
        event.target.classList.remove("is-invalid");
        event.target.classList.add("is-valid"); // Añadir clase 'is-valid' si el campo es válido
      } else {
        event.target.classList.add("is-invalid");
        event.target.classList.remove("is-valid"); // Eliminar clase 'is-valid' si el campo no es válido
      }
    });
  });
});

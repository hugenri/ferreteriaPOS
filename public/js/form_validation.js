let formularios = document.querySelectorAll('form');

formularios.forEach(function (formulario) {
  // Buscar TODOS los botones dentro del formulario
  // const submitButton = formulario.querySelector('.submitBtn');

  // Función para validar todo el formulario
  function validarFormulario() {
    const inputs = formulario.querySelectorAll(
      'input:not([type="hidden"]), select, textarea'
    );

    let todosValidos = true;

    inputs.forEach(input => {
      // Ignorar campos deshabilitados
      if (input.disabled) return;

      //Si es required y está vacío → inválido
      if (input.required && !input.value) {
        todosValidos = false;
        return;
      }

      //Si tiene valor y no cumple validación → inválido
      if (input.value && !input.checkValidity()) {
        todosValidos = false;
      }
    });

    /*
    if (submitButton) {
      submitButton.disabled = !todosValidos;
    }
    */

    return todosValidos;
  }

  // Validación al salir del campo
  formulario.addEventListener('blur', function (event) {
    const input = event.target;
    if (!input.matches("input, select, textarea")) return;

    //Si está vacío, no mostrar nada
    if (!input.value) {
      input.classList.remove('is-valid', 'is-invalid');
      validarFormulario();
      return;
    }

    //Si tiene valor, validar
    if (input.checkValidity()) {
      input.classList.remove('is-invalid');
      input.classList.add('is-valid');
    } else {
      input.classList.remove('is-valid');
      input.classList.add('is-invalid');
    }

    validarFormulario();
  }, true);

  // Validación al enviar
  formulario.addEventListener('submit', function (event) {
    if (!formulario.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
    }
    formulario.classList.add('was-validated');
  });

  // Validación inicial
  validarFormulario();
});



function resetForm() {
  const form = document.getElementById('form');
  const inputs = form.querySelectorAll("input, select, textarea");

  form.reset();
  form.classList.remove("was-validated");

  inputs.forEach(i => {
    i.classList.remove("is-valid", "is-invalid");
  });
}


//bloquear caracteres especiales y palabras prohibidas en el campo de descripción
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
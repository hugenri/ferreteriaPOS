
/*
  document.addEventListener('DOMContentLoaded', function () {
    const formularios = document.getElementsByClassName('formulario'); // Selecciona todos los elementos con la clase 'formulario'

    Array.from(formularios).forEach(formulario => {
        formulario.addEventListener('input', function (event) {
            if (event.target.checkValidity()) {
                event.target.classList.remove('is-invalid');
            } else {
                event.target.classList.add('is-invalid');
            }
        });

        formulario.addEventListener('submit', function (event) {
            if (!formulario.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            formulario.classList.add('was-validated');
        });
    });
});
*/

document.addEventListener('DOMContentLoaded', function () {
    const formularios = document.getElementsByClassName('formulario'); // Selecciona todos los elementos con la clase 'formulario'
  
    Array.from(formularios).forEach(formulario => {
      formulario.addEventListener('input', function (event) {
        if (event.target.checkValidity()) {
          event.target.classList.remove('is-invalid');
          event.target.classList.add('is-valid'); // Añadir clase 'is-valid' si el campo es válido
        } else {
          event.target.classList.add('is-invalid');
          event.target.classList.remove('is-valid'); // Eliminar clase 'is-valid' si el campo no es válido
        }
      });
  
      formulario.addEventListener('submit', function (event) {
        if (!formulario.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
  
          // Enfocar el primer campo inválido
          const firstInvalidField = formulario.querySelector(':invalid');
          if (firstInvalidField) {
            firstInvalidField.focus();
          }
  
          // Asegurarse de que el modal esté abierto
          const modalContainer = formulario.closest('.modalPopup');
          if (modalContainer && !modalContainer.classList.contains('show')) {
            modalContainer.classList.add('show');
          }
        }
  
        formulario.classList.add('was-validated');
      });
    });
  });
  
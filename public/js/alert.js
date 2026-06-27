
  function showCustomAlert(title, text, type, autoCloseDelay = null) {
    const container = document.getElementById('alert-popup');
  
    const alertDiv = document.createElement('div');
    alertDiv.className = `custom-alert  show-custom-alert`;
    alertDiv.innerHTML = `
      <div class="message-alert-header ${type}-header">
        <h3>${title}</h3>
      </div>
      <div class="message-alert-content ${type}-content">
        <p>${text}</p>
      </div>
    `;
  
    container.appendChild(alertDiv);
    // Mostrar el formulario
    container.style.display = "block"; // Estilo para mostrar el popup
  
    if (autoCloseDelay !== null) {
      setTimeout(() => {
        closeCustomAlert(alertDiv);
      }, autoCloseDelay);
    }
  }
  
  
  function showSuccessMessage(message, autoCloseDelay = null) {
    showCustomAlert('Éxito!', message, 'success', autoCloseDelay);
  }
  
  function showErrorMessage(message, autoCloseDelay = null) {
    showCustomAlert('Error!', message, 'error', autoCloseDelay);
  }
  
  function showConfirmationDialog(title, text) {
    const container = document.getElementById('alert-popup');
    
    return new Promise((resolve) => {
      const alertDiv = document.createElement('div');
      alertDiv.className = 'custom-alert confirmation-dialog';
    
      alertDiv.innerHTML = `
        <div class="confirmation-dialog-header">
          <h3>${title}</h3>
        </div>
        <div class="confirmation-dialog-content">
          <p>${text}</p>
          <div class="confirmation-dialog-buttons">
            <button id="cancelButton" class="custom-button">Cancelar</button>
            <button id="confirmButton" class="custom-button">Confirmar</button>
          </div>
        </div>
      `;
      container.style.display = "block";//estilo para mostrar el popup
      // Mostrar el formulario
    document.getElementById("alert-popup").style.display = "block";//estilo para mostrar el popup
      container.appendChild(alertDiv);
    
      // Adjuntar manejadores de eventos a los botones
      const confirmButton = alertDiv.querySelector('#confirmButton');
      const cancelButton = alertDiv.querySelector('#cancelButton');
    
      confirmButton.addEventListener('click', () => {
        resolve(true);
        closeCustomAlert(alertDiv);
      });
    
      cancelButton.addEventListener('click', () => {
        resolve(false);
        closeCustomAlert(alertDiv);
      });
    });
  }
  
  function closeCustomAlert(closeButton) {
    const alertDiv = closeButton.closest('.custom-alert');
    if (alertDiv) {
      document.getElementById("alert-popup").style.display = "none";//estilo para ocultar el popup
      alertDiv.remove();
    }
  }
  
  
  
  
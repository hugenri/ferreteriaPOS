function fillSupplierSelect(selectId, server_Url,  selecttextContent='', idField='', nombre='', selectValue='') {
    const select = document.getElementById(selectId);

      // Limpiar las opciones existentes en el <select>
      select.innerHTML = '';
       // Agregar la opción predeterminada antes de la solicitud fetch
      const defaultOption = document.createElement('option');
      defaultOption.selected = true;
      if (selecttextContent.trim() !== '' && selectValue.trim() !== '') {
       
       defaultOption.value = selectValue;
       defaultOption.textContent = selecttextContent;

      } else {
        defaultOption.disabled = true;
        defaultOption.value = '';
        defaultOption.textContent = selecttextContent;
    }
      
   
    select.appendChild(defaultOption);
   
    
    fetch(server_Url,{
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => {
            // Limpiar las opciones existentes en el <select>
           // select.innerHTML = '';
            // Verifica que data.datos sea un array antes de iterar sobre él
            if (data.estatus) {
                // Itera sobre los datos y agrega opciones al select
                data.datos.forEach(datos => {
                    const option = document.createElement('option');
                    option.value = datos[idField];
                    option.textContent = datos[nombre]; // Assuming 'nombre' is the property for the supplier's name
                    select.appendChild(option);
                   
                });
            } else {
                console.error(data.mensaje);
            }
        })
        .catch(error => {
            console.error('Error fetching data from the server:', error);
        });
        
}

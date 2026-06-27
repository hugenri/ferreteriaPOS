async function getDatosVentas() {
    try {
      const response = await fetch(baseUrl + "ventas/getDatosVentas", {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });
      const respuesta = await response.json();
    
      // Acceder al objeto 'datos' dentro de la respuesta
      const data = respuesta;
      if (data.estatus === true) {

        if(data.datos_ventas == null || data.datos_transacciones == null || data.datos_productos_vendidos == null || data.datos_ticket_promedio == null){
          return;
        }
       renderizarTotalVentasDia(data.datos_ventas);
       renderizarDatosTransacciones(data.datos_transacciones);
       renderizarDatosProductosVendidos(data.datos_productos_vendidos);
       renderizarTicketPromedio(data.datos_ticket_promedio);
      } else {
        showErrorMessage(data.mensaje, 2000);
      }
    } catch (error) {
      console.error('Error:', error);
    }
  }

  
function renderizarTotalVentasDia(datos) {
 
  const monto = `$${parseFloat(datos.total_hoy).toLocaleString('es-MX', { minimumFractionDigits: 2 })}`;
  const comparacion = `${datos.porcentaje > 0 ? '+' : ''}${datos.porcentaje}% frente a ayer`;
  const icon = datos.direccion === 'up' ? 'fa-arrow-up' : 'fa-arrow-down';
  const colorClass = datos.direccion === 'up' ? 'text-success' : 'text-danger';

  // Asignar el monto
  document.getElementById('ventas-dia').textContent = monto;

  // Obtener el elemento <small>
  const comparacionElemento = document.getElementById('comparacion-dia');

  // Actualizar clase de color dinámicamente
  comparacionElemento.className = colorClass;

  // Actualizar contenido del <small>
  comparacionElemento.innerHTML = `<i class="fas ${icon} ${colorClass}"></i> ${comparacion}`;
}



function renderizarDatosTransacciones(datos) {
  // Mostrar el total del día
  document.getElementById('transacciones-dia').textContent = datos.total_hoy;

  // Obtener el elemento <small>
  const comparacion = document.getElementById('comparacion-transacciones');

  // Limpiar clases de color anteriores
  comparacion.classList.remove('text-success', 'text-danger');

  // Definir dirección y clase
  const esSubida = datos.direccion === 'up';
  const claseColor = esSubida ? 'text-success' : 'text-danger';
  const icono = esSubida ? 'fa-arrow-up' : 'fa-arrow-down';

  // Asignar la clase correcta al <small>
  comparacion.classList.add(claseColor);

  // Calcular diferencia y signo
  const signo = datos.diferencia > 0 ? '+' : datos.diferencia < 0 ? '-' : '';
  const diferencia = Math.abs(datos.diferencia);

  // Renderizar contenido
  comparacion.innerHTML = `<i class="fas ${icono}"></i> ${signo}${diferencia} frente a ayer`;
}


function renderizarTicketPromedio(datos) {
  // Mostrar ticket promedio del día
  document.getElementById('ticket-promedio-dia').textContent = `$${datos.ticket_promedio_hoy}`;

  const comparacion = document.getElementById('comparacion-ticket');

  // Limpiar clases anteriores
  comparacion.classList.remove('text-success', 'text-danger');

  // Estilo y dirección
  const esSubida = datos.direccion === 'up';
  const claseColor = esSubida ? 'text-success' : 'text-danger';
  const icono = esSubida ? 'fa-arrow-up' : 'fa-arrow-down';

  // Asignar clase y contenido
  comparacion.classList.add(claseColor);

  const signo = datos.porcentaje > 0 ? '+' : datos.porcentaje < 0 ? '-' : '';
  const porcentaje = Math.abs(datos.porcentaje);

  comparacion.innerHTML = `<i class="fas ${icono}"></i> ${signo}${porcentaje}% frente a ayer`;
}

  

function renderizarDatosProductosVendidos(datos) {
  // Asignar el total vendido hoy
  document.getElementById('productos-vendidos-dia').textContent = datos.total_hoy;

  // Seleccionar el contenedor del texto comparativo
  const comparacion = document.getElementById('comparacion-productos-vendidos');

  // Determinar dirección e icono
  const direccion = datos.direccion === 'up' ? 'fa-arrow-up' : 'fa-arrow-down';
  const signo = datos.direccion === 'down' ? '-' : '+';
  const diferencia = Math.abs(datos.diferencia);

  // Limpiar clases de texto de color y agregar la correspondiente
  comparacion.classList.remove('text-success', 'text-danger');
  comparacion.classList.add(datos.direccion === 'up' ? 'text-success' : 'text-danger');

  // Renderizar el contenido del texto comparativo
  comparacion.innerHTML = `<i class="fas ${direccion}"></i> ${signo}${diferencia} frente a ayer`;
}


  async function cargarUltimasVentas() {
  const contenedor = document.querySelector('.list-group.list-group-flush');
  contenedor.innerHTML = ''; // limpiar

  try {
    const res = await fetch(baseUrl + 'ventas/getUltimasVentasHoraActual', {
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    const data = await res.json();

    if (data.estatus === false) {
      showErrorMessage(data.mensaje, 2000);
      return;
    }

    //VERIFICAR QUE data.datos EXISTA ANTES DEL forEach
    if (data.datos == null || !Array.isArray(data.datos)) {
      console.log('No hay datos de ventas disponibles');
      return;
    }

    // Ahora sí hacer el forEach
    data.datos.forEach(venta => {
      const ventaHTML = `
        <div class="list-group-item sale-item">
          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
              <div class="me-3">
                <i class="fas fa-box"></i>
              </div>
              <div>
                <div class="product-name">${venta.nombre_producto}</div>
                <small class="text-muted">Cliente: ${venta.cliente}</small>
              </div>
            </div>
            <div class="text-end">
              <div class="price">$${parseFloat(venta.total).toFixed(2)}</div>
              <span class="time-badge">${venta.hora_venta.substring(0,5)}</span>
            </div>
          </div>
        </div>
      `;

      contenedor.insertAdjacentHTML('beforeend', ventaHTML);
    });

  } catch (error) {
    console.error('Error cargando ventas:', error);
  }
}



  document.addEventListener('DOMContentLoaded', function() {
    getDatosVentas();
    // Llamar la función y  hacer refresh automático con setInterval
      cargarUltimasVentas();
setInterval(cargarUltimasVentas, 60000); // refresca cada minuto
  });
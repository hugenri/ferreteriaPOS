function cargarEstadisticasVentas() {
  let serveUrl = baseUrl + "ventas/mostrar_ventas_mensuales";

  // Fetch de los datos de ventas desde PHP
  fetch(serveUrl, {
    headers: {
      'X-Requested-With': 'XMLHttpRequest'
    }
  })
    .then((response) => response.json())
    .then((data) => {
      if (!data || !data.labels || !data.labels.length) {
        ["ventasTotalesChart", "numeroVentasChart"].forEach(id => {
          const el = document.getElementById(id);
          if (el) {
            el.style.display = "none";
            el.insertAdjacentHTML("afterend", "<p class='text-center text-muted'>No hay datos disponibles para mostrar la gráfica.</p>");
          }
        });
        return;
      }
      // Gráfico de Ventas Totales
      const ctxVentasTotales = document
        .getElementById("ventasTotalesChart")
        .getContext("2d");
      new Chart(ctxVentasTotales, {
        type: "bar",
        data: {
          labels: data.labels,
          datasets: [
            {
              label: "Ventas Totales",
              data: data.ventas_totales,
              backgroundColor: "rgba(75, 192, 192, 0.2)",
              borderColor: "rgba(75, 192, 192, 1)",
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function (value) {
                  return "$" + value.toLocaleString(); // Formatear con signo de $ y separación de miles
                },
              },
              title: {
                display: true,
                text: "Monto de Ventas ($)", // Aquí agregamos el título del eje Y
                font: {
                  size: 12,
                }
              },
            },
          },
        },
      });

      // Gráfico de Número de Ventas
      const ctxNumeroVentas = document
        .getElementById("numeroVentasChart")
        .getContext("2d");
      new Chart(ctxNumeroVentas, {
        type: "line",
        data: {
          labels: data.labels,
          datasets: [
            {
              label: "Número de Ventas",
              data: data.numero_ventas,
              backgroundColor: "rgba(153, 102, 255, 0.2)",
              borderColor: "rgba(153, 102, 255, 1)",
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                stepSize: 1, // Forzar incremento de 1 en las etiquetas del eje Y
                callback: function (value) {
                  return Number.isInteger(value) ? value : null; // Mostrar solo números enteros
                },
              },
              title: {
                display: true,
                text: "Número de Ventas", // Título del eje Y
                font: {
                  size: 12,
                },
              },
            },
          },
        },
      });
    });
}

//Función para cargar las estadísticas de los productos más vendidos
async function cargarEstadisticasProductos() {
  let serveUrl = baseUrl + "productos/mostarProductosMasVendidos";

  try {
    let response = await fetch(serveUrl, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    let data = await response.json();

    if (!data || !data.mas_vendidos || !data.mas_vendidos.length) {
      const el = document.getElementById("chartMasVendidos");
      if (el) {
        el.style.display = "none";
        el.insertAdjacentHTML("afterend", "<p class='text-center text-muted'>No hay datos disponibles para mostrar la gráfica.</p>");
      }
      return;
    }

    // Extraer nombres y cantidades para los gráficos
    let nombresMas = data.mas_vendidos.map(item => item.nombre_producto);
    let ventasMas = data.mas_vendidos.map(item => item.total_vendido);

    // Configurar gráfico de productos más vendidos
    new Chart(document.getElementById('chartMasVendidos'), {
      type: 'bar',
      data: {
        labels: nombresMas,
        datasets: [{
          label: 'Más Vendidos',
          data: ventasMas,
          backgroundColor: 'rgba(75, 192, 192, 0.6)',
          borderColor: 'rgba(75, 192, 192, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            min: 0,  // Asegura que la escala Y comienza en 0
            stepSize: 1,  // Establece el tamaño de los intervalos
            ticks: {
              stepSize: 1,  // Intervalos de 1 entre 0, 1, 2, 3
              callback: function (value) {
                // personalizar los valores que se muestran en el eje Y
                return value;
              }
            },
            title: {
              display: true,
              text: 'Cantidad Vendida', // Título del eje Y
              font: {
                size: 12,
              },
            }
          }
        }
      }
    });

  } catch (error) {
    console.error("Error al obtener las estadísticas:", error);
  }
}

//Función para cargar las ventas por categoría
async function cargarVentasPorCategoria() {
  let serveUrl = baseUrl + "ventas/mostrarVentasPorCategoria";
  try {
    let response = await fetch(serveUrl, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    let resultado = await response.json();
    let data = resultado.datos;
    if (!data || !data.length) {
      const el = document.getElementById("ventasPorCategoriaChart");
      if (el) {
        el.style.display = "none";
        el.insertAdjacentHTML("afterend", "<p class='text-center text-muted'>No hay datos disponibles para mostrar la gráfica.</p>");
      }
      return;
    }

    // Extraer categorías y totales de ventas
    let categorias = data.map(item => item.categoria);
    let totalesVentas = data.map(item => parseFloat(item.total_ventas));

    // Colores para las barras
    const colores = [
      'rgba(54, 162, 235, 0.7)',
      'rgba(75, 192, 192, 0.7)',
      'rgba(255, 206, 86, 0.7)',
      'rgba(153, 102, 255, 0.7)',
      'rgba(255, 99, 132, 0.7)',
      'rgba(255, 159, 64, 0.7)',
      'rgba(201, 203, 207, 0.7)',
      'rgba(100, 181, 246, 0.7)',
    ];

    const bordes = [
      'rgba(54, 162, 235, 1)',
      'rgba(75, 192, 192, 1)',
      'rgba(255, 206, 86, 1)',
      'rgba(153, 102, 255, 1)',
      'rgba(255, 99, 132, 1)',
      'rgba(255, 159, 64, 1)',
      'rgba(201, 203, 207, 1)',
      'rgba(100, 181, 246, 1)',
    ];

    const ctx = document.getElementById('ventasPorCategoriaChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar', // ← CAMBIO PRINCIPAL: de 'doughnut' a 'bar'
      data: {
        labels: categorias,
        datasets: [{
          label: 'Total de Ventas ($)',
          data: totalesVentas,
          backgroundColor: colores,
          borderColor: bordes,
          borderWidth: 2,
          borderRadius: 5, // Bordes redondeados en las barras
          borderSkipped: false,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function (value) {
                return '$' + value.toLocaleString('es-MX');
              }
            },
            title: {
              display: true,
              text: 'Monto de Ventas ($)'
            }
          },
          x: {
            title: {
              display: true,
              text: 'Categorías'
            }
          }
        },
        plugins: {
          legend: {
            display: true,
            position: 'top'
          },
          tooltip: {
            callbacks: {
              label: function (context) {
                let value = context.parsed.y || 0;
                return 'Total: $' + value.toLocaleString('es-MX', {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2
                });
              }
            }
          }
        }
      }
    });
  } catch (error) {
    console.error("Error al cargar ventas por categoría:", error);
  }
}

// Ejecutar la función cuando el DOM esté completamente cargado

document.addEventListener('DOMContentLoaded', function () {
  /* Llamando a la función getData() */
  cargarEstadisticasProductos();
  cargarEstadisticasVentas();
  cargarVentasPorCategoria();
});
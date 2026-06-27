 //funcion para busqueda de producto
 function busquedaProducto() {
  // Obtener el valor del campo de búsqueda y quitar espacios en blanco al principio y al final
  const valor_searchInput = document.getElementById("searchInput").value.trim();

  // Verificar si el campo de búsqueda no está vacío
  if (valor_searchInput === "") {
    showErrorMessage("Por favor ingresa un término de búsqueda", 2000);

    return; // Detener la ejecución si no hay texto en el campo de búsqueda
  }else{
    localStorage.setItem("categoria", '');
    localStorage.setItem("id_subcategoria", '');
      // Establecer el nuevo valor en localStorage
      localStorage.setItem("searchInput", valor_searchInput);

    window.location.href = baseUrl+'tienda/productos';
}
}

 
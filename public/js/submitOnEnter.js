function submitOnEnter(event) {
    if (event.key === 'Enter') {
        event.preventDefault(); // Evita la acción predeterminada (puede variar según tu caso)
        document.getElementById('form').submit(); // Envía el formulario
    }
}
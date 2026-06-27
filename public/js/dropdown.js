document.addEventListener('click', function(e) {
    // Cerrar dropdown al hacer click en un item
    if (e.target.closest('.dropdown-item-custom')) {
        document.querySelectorAll('.custom-dropdown').forEach(d => d.classList.remove('show'));
        return; // Permitir que el onclick se ejecute
    }
    
    // Toggle del dropdown
    if (e.target.closest('.dropdown-btn')) {
        e.preventDefault();
        const dropdown = e.target.closest('.custom-dropdown');
        const menu = dropdown.querySelector('.custom-dropdown-menu');
        const button = dropdown.querySelector('.dropdown-btn');
        const row = dropdown.closest('tr');
        const table = dropdown.closest('table');
       
        // Cerrar otros dropdowns
        document.querySelectorAll('.custom-dropdown').forEach(d => {
            if (d !== dropdown) d.classList.remove('show');
        });
       
        // Toggle dropdown
        dropdown.classList.toggle('show');
       
        if (dropdown.classList.contains('show')) {
            const buttonRect = button.getBoundingClientRect();
            const rows = table.querySelectorAll('tbody tr');
            const currentRowIndex = Array.from(rows).indexOf(row);
            const totalRows = rows.length;
           
            menu.style.position = 'fixed';
            menu.style.right = (window.innerWidth - buttonRect.right) + 'px';
           
            if (currentRowIndex >= totalRows - 1 || currentRowIndex >= totalRows / 2) {
                menu.style.bottom = (window.innerHeight - buttonRect.top + 2) + 'px';
                menu.style.top = 'auto';
            } else {
                menu.style.top = (buttonRect.bottom + 2) + 'px';
                menu.style.bottom = 'auto';
            }
        }
        return;
    }
    
    // Cerrar al hacer click fuera del dropdown
    if (!e.target.closest('.custom-dropdown')) {
        document.querySelectorAll('.custom-dropdown').forEach(d => d.classList.remove('show'));
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.custom-dropdown').forEach(d => d.classList.remove('show'));
    }
});
document.getElementById('toggle-menu').addEventListener('click', function () {
  const menu = document.getElementById('verticalMenu');
  menu.classList.toggle('show');
});

// Ocultar el menú cuando se hace clic fuera de él
document.addEventListener('click', function (event) {
  const menu = document.getElementById('verticalMenu');
  const isClickInsideMenu = menu.contains(event.target);
  const isClickOnHamburger = document.getElementById('toggle-menu').contains(event.target);

  if (!isClickInsideMenu && !isClickOnHamburger) {
    menu.classList.remove('show');
  }
});


document.addEventListener("DOMContentLoaded", () => {
  const currentUrl = window.location.pathname;
  const menuLinks = document.querySelectorAll(".vertical-menu a");

  menuLinks.forEach(link => {
    const linkPath = new URL(link.href).pathname;

    if (currentUrl === linkPath) {
      link.classList.add("active");

      const dropdown = link.closest(".dropdown");
      if (dropdown) {
        dropdown.classList.add("active");
      }
    }
  });
});


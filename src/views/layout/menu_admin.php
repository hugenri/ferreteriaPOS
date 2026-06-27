<nav class="horizontal-menu">
  <div class="menu-superior">
    <a href="<?= $_ENV['URL'] . $_SESSION['route'] . '/index'; ?>">
      <img src="<?= $_ENV['URL'] ?>public/images/logo.png" alt="Home" class="logo-extended">
    </a>

    <div class="user-menu horizontal-menu-dropdown">
      <div class="user-info dropbtn">
        <img src="<?= $_ENV['URL'] ?>public/images/usuario.png" alt="imagen">
        <span><?php echo $_SESSION['user']; ?></span>
      </div>
      <div class="dropdown-content">
        <a href="<?= $_ENV['URL'] ?>logout">
          <i class="bi bi-box-arrow-right"></i> Salir
        </a>
      </div>

    </div>
  </div>

  <button class="toggle-menu" id="toggle-menu" aria-label="Toggle menu">
    &#9776;
  </button>

</nav>

<nav class="vertical-menu" id="verticalMenu">
  <ul>
    <li><a href="<?= $_ENV['URL'] . $_SESSION['route'] . '/index'; ?>">Inicio</a></li>

    <li><a href="<?= $_ENV['URL'] . 'usuarios/index' ?>">Usuarios</a></li>
    <li><a href="<?= $_ENV['URL'] . 'proveedores/index' ?>">Proveedores</a></li>
    <li class="dropdown">
      <a href="javascript:void(0);" class="dropbtn">Catalogos Generales</a>
      <ul class="dropdown-content">
        <li><a href="<?= $_ENV['URL'] . 'productos/index' ?>">Productos</a></li>
        <li><a href="<?= $_ENV['URL'] . 'categorias/index' ?>">Categorias Productos</a></li>
        <li><a href="<?= $_ENV['URL'] . 'subcategorias/index' ?>">Subcategoria Productos</a></li>
        <li><a href="<?= $_ENV['URL'] . 'presentaciones/index' ?>">Presentaciones</a></li>
      </ul>
    </li>
    <li><a href="<?= $_ENV['URL'] . 'clientes/index' ?>">Clientes</a></li>
    <li class="dropdown">
      <a href="javascript:void(0);" class="dropbtn">Ventas</a>
      <ul class="dropdown-content">
        <li><a href="<?= $_ENV['URL'] . 'ventas/index' ?>">Administrar Ventas</a></li>
        <li><a href="<?= $_ENV['URL'] . 'ventas/registro' ?>">Registro Venta</a></li>
      </ul>
    </li>
    <li class="dropdown">
      <a href="javascript:void(0);" class="dropbtn">Compras</a>
      <ul class="dropdown-content">
        <li><a href="<?= $_ENV['URL'] . 'compras/index' ?>">Administrar Compras</a></li>
        <li><a href="<?= $_ENV['URL'] . 'compras/registrar_compra' ?>">Registro Compra</a></li>
      </ul>
    </li>

    <li><a href="<?= $_ENV['URL'] . 'cajas/index' ?>">Cajas</a></li>
    <li><a href="<?= $_ENV['URL'] . 'informes/index' ?>">Informes</a></li>




  </ul>
</nav>
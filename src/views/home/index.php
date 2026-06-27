<?php $titulo = 'Home'; ?>

<?php require_once __DIR__ . '/../layout/header_admin1.php'; ?>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php
    require_once __DIR__ . '/../layout/menu_admin.php';
    ?>

    <div class="contenido-main"><!-- contenido main-->

    <div class="container-fluid" style="margin-top: 75px;">

    <?php 
       if ($_SESSION['rol'] == 'ventas') {
         require_once __DIR__ . '/ventas.php'; 
         echo '<script src="' . $_ENV['URL'] . 'public/js/datos_ventas.js"></script>';
       } elseif ($_SESSION['rol'] == 'compras') {
         require_once __DIR__ . '/compras.php'; 
         echo '<script src="' . $_ENV['URL'] . 'public/js/datos_compras.js"></script>';
       }
       ?>


    </div>
    <script>
        const baseUrl = "<?= $_ENV['URL']; ?>";
    </script>
    </div><!-- fin contenido main-->

    <script>
        // Actualizar fecha actual
        function updateCurrentDate() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            document.getElementById('current-date').textContent = now.toLocaleDateString('es-ES', options);
        }
        updateCurrentDate();
    </script>
    <!-- popup -->
    <?php require_once __DIR__ . '/../layout/alert_popup.php'; ?>


    <script src="<?= $_ENV['URL']; ?>public/js/menu.js"></script>
    <script src="<?= $_ENV['URL']; ?>public/js/alert.js"></script>


    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>

</html>
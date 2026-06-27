<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Acceso no autorizado</title>
    <!-- Incluye la hoja de estilos de Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card">
                    <div class="card-body text-center">
                        <h2 class="text-danger">Acceso no autorizado</h2>
                        <p class="lead">Lo sentimos, no tienes permisos para acceder a esta página.</p>
                        <a href="<?= $_ENV['URL'] ?>" class="btn btn-primary">Volver a la página de inicio</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
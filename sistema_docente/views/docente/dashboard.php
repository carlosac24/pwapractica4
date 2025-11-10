<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../../index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Docente</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">Sistema de Calificaciones</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="estudiantes.php">Estudiantes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="asignaturas.php">Asignaturas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="notas.php">Calificaciones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="lugares.php">Lugares</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="../../controllers/logout.php">Cerrar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Bienvenido, <?php echo $_SESSION['nombre']; ?></h2>
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                        <h5 class="mt-2">Estudiantes</h5>
                        <p class="h2" id="totalEstudiantes"><i class="bi bi-three-dots"></i></p>
                        <a href="estudiantes.php" class="btn btn-primary mt-2">Gestionar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-book-fill text-success" style="font-size: 3rem;"></i>
                        <h5 class="mt-2">Asignaturas</h5>
                        <p class="h2" id="totalAsignaturas"><i class="bi bi-three-dots"></i></p>
                        <a href="asignaturas.php" class="btn btn-primary mt-2">Gestionar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-geo-alt-fill text-warning" style="font-size: 3rem;"></i>
                        <h5 class="mt-2">Lugares</h5>
                        <p class="h2" id="totalLugares"><i class="bi bi-three-dots"></i></p>
                        <a href="lugares.php" class="btn btn-primary mt-2">Gestionar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-clipboard-data-fill text-info" style="font-size: 3rem;"></i>
                        <h5 class="mt-2">Calificaciones</h5>
                        <p class="h2" id="totalNotas"><i class="bi bi-three-dots"></i></p>
                        <a href="notas.php" class="btn btn-primary mt-2">Gestionar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
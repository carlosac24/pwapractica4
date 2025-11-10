<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 2) {
    header('Location: ../../index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Estudiante</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
                        <a class="nav-link" href="dashboard.php#mis-calificaciones">Mis Calificaciones</a>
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
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 id="mis-calificaciones" class="card-title">Mis Calificaciones</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Asignatura</th>
                                        <th>Parcial</th>
                                        <th>Teoría</th>
                                        <th>Práctica</th>
                                        <th>Promedio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    require_once __DIR__ . '/../../models/Nota.php';
                                    $notaModel = new Nota();
                                    $notas = $notaModel->getByStudent($_SESSION['user_id']);
                                    foreach ($notas as $n):
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($n['asignatura_nombre']); ?></td>
                                        <td><?php echo $n['parcial']; ?></td>
                                        <td><?php echo $n['teoria']; ?></td>
                                        <td><?php echo $n['practica']; ?></td>
                                        <td><?php echo number_format((float)($n['teoria']+$n['practica'])/2,2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/estudiante.js"></script>
</body>
</html>
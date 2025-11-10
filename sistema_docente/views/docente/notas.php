<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../../index.php');
    exit();
}
require_once __DIR__ . '/../../models/Nota.php';
require_once __DIR__ . '/../../models/Asignatura.php';
require_once __DIR__ . '/../../models/User.php';

$notaModel = new Nota();
$asigModel = new Asignatura();
$userModel = new User();
$asignaturas = $asigModel->getAll();
$estudiantes = $userModel->getEstudiantes();
$notas = $notaModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calificaciones - Docente</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include 'dashboard_header.php'; ?>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Estudiantes y Sedes</h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($estudiantes as $e): ?>
                                <a href="estudiante_notas.php?id=<?php echo $e['id']; ?>" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <span><?php echo htmlspecialchars($e['nombre']); ?></span>
                                    <span class="badge badge-info badge-pill">
                                        <?php echo htmlspecialchars($e['sede'] ?? 'Sin sede'); ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
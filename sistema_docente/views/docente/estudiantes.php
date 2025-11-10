<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../../index.php');
    exit();
}
require_once __DIR__ . '/../../models/User.php';

$userModel = new User();
// Mostrar únicamente usuarios con rol=2 (estudiantes)
$estudiantes = $userModel->getEstudiantes();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes - Docente</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include 'dashboard_header.php' ?? ''; ?>
    <div class="container mt-4">
        <div class="d-flex justify-content-between mb-3">
            <h3>Estudiantes</h3>
            <a href="estudiante_form.php" class="btn btn-primary">Nuevo Estudiante</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Sede</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estudiantes as $e): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($e['id']); ?></td>
                        <td><?php echo htmlspecialchars($e['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($e['email']); ?></td>
                        <td><span class="badge badge-info"><?php echo htmlspecialchars($e['sede'] ?? 'Sin sede'); ?></span></td>
                        <td>
                            <a href="estudiante_form.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-secondary">Editar</a>
                            <a href="../../controllers/estudiantes.php?action=delete&id=<?php echo $e['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Eliminar estudiante?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
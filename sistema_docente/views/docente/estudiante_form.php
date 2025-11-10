<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../../index.php');
    exit();
}
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Lugar.php';

$userModel = new User();
$lugarModel = new Lugar();
$lugares = $lugarModel->getAll();
$editing = false;
$usuario = null;
if (isset($_GET['id'])) {
    $editing = true;
    $usuario = $userModel->getById((int)$_GET['id']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editing ? 'Editar' : 'Nuevo'; ?> Estudiante</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include 'dashboard_header.php' ?? ''; ?>
    <div class="container mt-4">
        <h3><?php echo $editing ? 'Editar' : 'Nuevo'; ?> Estudiante</h3>
        <form method="POST" action="../../controllers/estudiantes.php">
            <?php if ($editing): ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
            <?php else: ?>
                <input type="hidden" name="action" value="create">
            <?php endif; ?>

            <div class="form-group">
                <label>Apellidos y Nombres</label>
                <input type="text" name="nombre" class="form-control" required value="<?php echo $editing ? htmlspecialchars($usuario['nombre']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required value="<?php echo $editing ? htmlspecialchars($usuario['email']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Sede / Lugar Educativo</label>
                <select name="lugar_id" class="form-control">
                    <option value="">Sin sede asignada</option>
                    <?php foreach ($lugares as $lugar): ?>
                        <option value="<?php echo $lugar['id']; ?>" <?php echo ($editing && $usuario['lugar_id'] == $lugar['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($lugar['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (!$editing): ?>
            <div class="form-group">
                <label>Contraseña (inicial)</label>
                <input type="text" name="contrasena" class="form-control" required>
            </div>
            <?php endif; ?>
            <button class="btn btn-primary"><?php echo $editing ? 'Actualizar' : 'Crear'; ?></button>
            <a href="estudiantes.php" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</body>
</html>
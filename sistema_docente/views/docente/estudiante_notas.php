<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../../index.php');
    exit();
}
require_once __DIR__ . '/../../models/Nota.php';
require_once __DIR__ . '/../../models/Asignatura.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Lugar.php';

$notaModel = new Nota();
$asigModel = new Asignatura();
$userModel = new User();
$lugarModel = new Lugar();

$estudiante_id = $_GET['id'] ?? null;
$estudiante = $userModel->getById($estudiante_id);
$notas = $notaModel->getByStudent($estudiante_id);
$asignaturas = $asigModel->getAll();

// Obtener el nombre de la sede si tiene asignada
$sedeName = 'Sin sede';
if (!empty($estudiante['lugar_id'])) {
    $lugares = $lugarModel->getAll();
    foreach ($lugares as $lugar) {
        if ($lugar['id'] == $estudiante['lugar_id']) {
            $sedeName = $lugar['nombre'];
            break;
        }
    }
}

if (!$estudiante) {
    echo '<div class="alert alert-danger">Estudiante no encontrado.</div>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calificaciones de <?php echo htmlspecialchars($estudiante['nombre']); ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3><i class="bi bi-person-circle text-primary"></i> <?php echo htmlspecialchars($estudiante['nombre']); ?></h3>
                <p class="text-muted mb-0">
                    <i class="bi bi-geo-alt-fill"></i> Sede: <strong><?php echo htmlspecialchars($sedeName); ?></strong>
                </p>
            </div>
            <div>
                <button class="btn btn-success" data-toggle="modal" data-target="#modalNota">
                    <i class="bi bi-plus-circle"></i> Añadir Nota
                </button>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-clipboard-data"></i> Historial de Calificaciones</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th><i class="bi bi-book"></i> Asignatura</th>
                                <th>Parcial</th>
                                <th>Teoría</th>
                                <th>Práctica</th>
                                <th>Promedio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($notas)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mb-0">No hay calificaciones registradas</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($notas as $n): 
                                    $promedio = ($n['teoria'] + $n['practica']) / 2;
                                    $colorPromedio = $promedio >= 7 ? 'text-success' : ($promedio >= 5 ? 'text-warning' : 'text-danger');
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($n['asignatura_nombre']); ?></strong></td>
                                    <td><span class="badge badge-secondary"><?php echo $n['parcial']; ?></span></td>
                                    <td><?php echo number_format($n['teoria'], 2); ?></td>
                                    <td><?php echo number_format($n['practica'], 2); ?></td>
                                    <td><strong class="<?php echo $colorPromedio; ?>"><?php echo number_format($promedio, 2); ?></strong></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning btn-edit" data-toggle="modal" data-target="#modalEditNota" 
                                            data-id="<?php echo $n['id']; ?>" 
                                            data-asignatura="<?php echo $n['asignatura_id']; ?>" 
                                            data-asignatura-nombre="<?php echo htmlspecialchars($n['asignatura_nombre']); ?>"
                                            data-parcial="<?php echo $n['parcial']; ?>" 
                                            data-teoria="<?php echo $n['teoria']; ?>" 
                                            data-practica="<?php echo $n['practica']; ?>">
                                            <i class="bi bi-pencil"></i> Editar
                                        </button>
                                        <form method="POST" action="../../controllers/notas.php" style="display:inline-block" onsubmit="return confirm('¿Eliminar esta nota?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $n['id']; ?>">
                                            <input type="hidden" name="estudiante_id" value="<?php echo $estudiante_id; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Añadir Nota -->
    <div class="modal fade" id="modalNota" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="../../controllers/notas.php">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Añadir Nueva Nota</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">
                        <input type="hidden" name="usuario_id" value="<?php echo $estudiante_id; ?>">
                        <div class="form-group">
                            <label><i class="bi bi-book"></i> Asignatura</label>
                            <select name="asignatura_id" class="form-control" required>
                                <option value="">Seleccione una asignatura</option>
                                <?php foreach ($asignaturas as $a): ?>
                                    <option value="<?php echo $a['id']; ?>"><?php echo htmlspecialchars($a['nombre']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Parcial (1, 2 o 3)</label>
                            <select name="parcial" class="form-control" required>
                                <option value="">Seleccione el parcial</option>
                                <option value="1">Parcial 1</option>
                                <option value="2">Parcial 2</option>
                                <option value="3">Parcial 3</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Teoría</label>
                                <input type="number" step="0.01" name="teoria" class="form-control" min="0" max="10" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Práctica</label>
                                <input type="number" step="0.01" name="practica" class="form-control" min="0" max="10" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Nota (Asignatura solo lectura) -->
    <div class="modal fade" id="modalEditNota" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="../../controllers/notas.php">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title"><i class="bi bi-pencil"></i> Editar Nota</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" id="edit-id">
                        <input type="hidden" name="usuario_id" value="<?php echo $estudiante_id; ?>">
                        <input type="hidden" name="asignatura_id" id="edit-asignatura">
                        <div class="form-group">
                            <label><i class="bi bi-book"></i> Asignatura</label>
                            <input type="text" id="edit-asignatura-nombre" class="form-control" disabled readonly style="background:#e9ecef;">
                            <small class="form-text text-muted">La asignatura no puede cambiarse al editar una nota.</small>
                        </div>
                        <div class="form-group">
                            <label>Parcial (1, 2 o 3)</label>
                            <select name="parcial" id="edit-parcial" class="form-control" required>
                                <option value="1">Parcial 1</option>
                                <option value="2">Parcial 2</option>
                                <option value="3">Parcial 3</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Teoría</label>
                                <input type="number" step="0.01" name="teoria" id="edit-teoria" class="form-control" min="0" max="10" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Práctica</label>
                                <input type="number" step="0.01" name="practica" id="edit-practica" class="form-control" min="0" max="10" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).on('click', '.btn-edit', function() {
            $('#edit-id').val($(this).data('id'));
            $('#edit-asignatura').val($(this).data('asignatura'));
            $('#edit-asignatura-nombre').val($(this).data('asignatura-nombre'));
            $('#edit-parcial').val($(this).data('parcial'));
            $('#edit-teoria').val($(this).data('teoria'));
            $('#edit-practica').val($(this).data('practica'));
        });
    </script>
</body>
</html>
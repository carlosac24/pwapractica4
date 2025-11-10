<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../../index.php');
    exit();
}
require_once __DIR__ . '/../../models/Asignatura.php';

$asignaturaModel = new Asignatura();
$asignaturas = $asignaturaModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignaturas - Sistema de Calificaciones</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include 'dashboard_header.php'; ?>
    <div class="container mt-4">
        <div class="d-flex justify-content-between mb-3">
            <h3>Asignaturas</h3>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#nuevaAsignaturaModal">
                Nueva Asignatura
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Observaciones</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($asignaturas as $asignatura): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($asignatura['id']); ?></td>
                                <td><?php echo htmlspecialchars($asignatura['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($asignatura['obs'] ?? ''); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary btn-edit-asignatura" 
                                        data-id="<?php echo htmlspecialchars($asignatura['id']); ?>" 
                                        data-nombre="<?php echo htmlspecialchars($asignatura['nombre']); ?>" 
                                        data-obs="<?php echo htmlspecialchars($asignatura['obs'] ?? ''); ?>"
                                    >Editar</button>

                                    <form action="../../controllers/asignaturas.php" method="POST" style="display:inline-block; margin-left:6px;" onsubmit="return confirm('¿Seguro que desea eliminar esta asignatura?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($asignatura['id']); ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Nueva Asignatura -->
    <div class="modal fade" id="nuevaAsignaturaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nueva Asignatura</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="../../controllers/asignaturas.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">
                        <div class="form-group">
                            <label>Nombre de la Asignatura</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Observaciones</label>
                            <textarea name="obs" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

            <!-- Modal Editar Asignatura -->
            <div class="modal fade" id="editAsignaturaModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Editar Asignatura</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="../../controllers/asignaturas.php" method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" id="edit-asignatura-id">
                                <div class="form-group">
                                    <label>Nombre de la Asignatura</label>
                                    <input type="text" name="nombre" id="edit-asignatura-nombre" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Observaciones</label>
                                    <textarea name="obs" id="edit-asignatura-obs" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.btn-edit-asignatura').on('click', function() {
                var id = $(this).data('id');
                var nombre = $(this).data('nombre');
                var obs = $(this).data('obs');

                $('#edit-asignatura-id').val(id);
                $('#edit-asignatura-nombre').val(nombre);
                $('#edit-asignatura-obs').val(obs);

                $('#editAsignaturaModal').modal('show');
            });
        });
    </script>
</body>
</html>
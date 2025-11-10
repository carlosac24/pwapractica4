<!-- CAMBIOS A REALIZAR EN estudiante_notas.php -->

<!-- 1. En el botón de editar (línea ~103), agregar data-asignatura-nombre -->
<button class="btn btn-sm btn-warning btn-edit" data-toggle="modal" data-target="#modalEditNota" 
    data-id="<?php echo $n['id']; ?>" 
    data-asignatura="<?php echo $n['asignatura_id']; ?>" 
    data-asignatura-nombre="<?php echo htmlspecialchars($n['asignatura_nombre']); ?>"
    data-parcial="<?php echo $n['parcial']; ?>" 
    data-teoria="<?php echo $n['teoria']; ?>" 
    data-practica="<?php echo $n['practica']; ?>">
    <i class="bi bi-pencil"></i> Editar
</button>

<!-- 2. En el modal de editar (líneas ~189-218), reemplazar el select de asignatura por: -->
<div class="modal-body">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" id="edit-id">
    <input type="hidden" name="usuario_id" value="<?php echo $estudiante_id; ?>">
    <input type="hidden" name="asignatura_id" id="edit-asignatura">
    
    <div class="form-group">
        <label><i class="bi bi-book"></i> Asignatura</label>
        <input type="text" id="edit-asignatura-nombre" class="form-control" disabled readonly style="background-color: #e9ecef;">
        <small class="form-text text-muted">La asignatura no puede modificarse. Solo puede editar las calificaciones.</small>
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

<!-- 3. En el script JavaScript (línea ~230), actualizar para incluir el nombre de la asignatura: -->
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

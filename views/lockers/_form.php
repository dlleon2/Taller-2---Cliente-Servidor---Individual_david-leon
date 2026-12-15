<?php
/**
 * Formulario compartido de Casillero (crear / editar / asignar).
 * Variables: $formAction, $old, $errors, $members
 */
$fieldError = function (string $field) use ($errors): void {
    if (isset($errors[$field])) {
        echo '<span class="error-message">' . htmlspecialchars($errors[$field]) . '</span>';
    }
};
?>
<form method="POST" action="<?php echo htmlspecialchars($formAction); ?>" class="form">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
    <?php if (!empty($old['id'])) : ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $old['id']); ?>">
    <?php endif; ?>

    <div class="form-row">
        <div class="form-group">
            <label for="number">Número *</label>
            <input type="text" id="number" name="number" required maxlength="10" placeholder="A-01"
                   value="<?php echo htmlspecialchars((string) ($old['number'] ?? '')); ?>">
            <?php $fieldError('number'); ?>
        </div>
        <div class="form-group">
            <label for="size">Tamaño *</label>
            <select id="size" name="size">
                <?php foreach (['small' => 'Pequeño', 'medium' => 'Mediano', 'large' => 'Grande'] as $value => $label) : ?>
                    <option value="<?php echo htmlspecialchars($value); ?>" <?php echo htmlspecialchars(($old['size'] ?? '') === $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
            </select>
            <?php $fieldError('size'); ?>
        </div>
    </div>

    <div class="form-group">
        <label for="location">Ubicación *</label>
        <input type="text" id="location" name="location" required maxlength="100" placeholder="Vestidor hombres"
               value="<?php echo htmlspecialchars((string) ($old['location'] ?? '')); ?>">
        <?php $fieldError('location'); ?>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status">
            <?php foreach (['available' => 'Disponible', 'occupied' => 'Ocupado', 'maintenance' => 'Mantenimiento'] as $value => $label) : ?>
                <option value="<?php echo htmlspecialchars($value); ?>" <?php echo htmlspecialchars(($old['status'] ?? '') === $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
            <?php endforeach; ?>
        </select>
        <?php $fieldError('status'); ?>
    </div>

    <h3>Asignación</h3>
    <div class="form-row">
        <div class="form-group">
            <label for="member_id">Miembro (si se asigna, queda Ocupado)</label>
            <select id="member_id" name="member_id">
                <option value="">— Sin asignar —</option>
                <?php foreach ($members as $member) : ?>
                    <option value="<?php echo htmlspecialchars((string) $member['id']); ?>" <?php echo htmlspecialchars((string) ($old['member_id'] ?? '') === (string) $member['id'] ? 'selected' : ''); ?>>
                        <?php echo htmlspecialchars($member['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php $fieldError('member_id'); ?>
        </div>
        <div class="form-group">
            <label for="assigned_until">Asignado hasta</label>
            <input type="date" id="assigned_until" name="assigned_until"
                   value="<?php echo htmlspecialchars((string) ($old['assigned_until'] ?? '')); ?>">
            <?php $fieldError('assigned_until'); ?>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=locker&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php
/**
 * Formulario compartido de Rutina (crear / editar).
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

    <div class="form-group">
        <label for="name">Nombre de la rutina *</label>
        <input type="text" id="name" name="name" required maxlength="100" placeholder="Fuerza tren superior"
               value="<?php echo htmlspecialchars((string) ($old['name'] ?? '')); ?>">
        <?php $fieldError('name'); ?>
    </div>

    <div class="form-group">
        <label for="member_id">Miembro</label>
        <select id="member_id" name="member_id">
            <option value="">— General (plantilla para todos) —</option>
            <?php foreach ($members as $member) : ?>
                <option value="<?php echo htmlspecialchars((string) $member['id']); ?>" <?php echo htmlspecialchars((string) ($old['member_id'] ?? '') === (string) $member['id'] ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($member['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php $fieldError('member_id'); ?>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="level">Nivel *</label>
            <select id="level" name="level">
                <?php foreach (['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'] as $value => $label) : ?>
                    <option value="<?php echo htmlspecialchars($value); ?>" <?php echo htmlspecialchars(($old['level'] ?? '') === $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
            </select>
            <?php $fieldError('level'); ?>
        </div>
        <div class="form-group">
            <label for="days_per_week">Días por semana *</label>
            <input type="number" id="days_per_week" name="days_per_week" min="1" max="7" required
                   value="<?php echo htmlspecialchars((string) ($old['days_per_week'] ?? '')); ?>">
            <?php $fieldError('days_per_week'); ?>
        </div>
    </div>

    <div class="form-group">
        <label for="objective">Objetivo *</label>
        <input type="text" id="objective" name="objective" required maxlength="150" placeholder="Hipertrofia, resistencia, bajar de peso..."
               value="<?php echo htmlspecialchars((string) ($old['objective'] ?? '')); ?>">
        <?php $fieldError('objective'); ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=routine&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

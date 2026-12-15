<?php
/**
 * Formulario compartido de Plan de Alimentación (crear / editar).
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
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" required>
            <option value="">Seleccione un miembro</option>
            <?php foreach ($members as $member) : ?>
                <option value="<?php echo htmlspecialchars((string) $member['id']); ?>" <?php echo htmlspecialchars((string) ($old['member_id'] ?? '') === (string) $member['id'] ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($member['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php $fieldError('member_id'); ?>
    </div>

    <div class="form-group">
        <label for="name">Nombre del plan *</label>
        <input type="text" id="name" name="name" required maxlength="100" placeholder="Plan definición semana 1"
               value="<?php echo htmlspecialchars((string) ($old['name'] ?? '')); ?>">
        <?php $fieldError('name'); ?>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="goal">Objetivo *</label>
            <select id="goal" name="goal">
                <?php foreach (DietPlan::GOALS as $value => $label) : ?>
                    <option value="<?php echo htmlspecialchars($value); ?>" <?php echo htmlspecialchars(($old['goal'] ?? '') === $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
            </select>
            <?php $fieldError('goal'); ?>
        </div>
        <div class="form-group">
            <label for="week_start">Semana (lunes) *</label>
            <input type="date" id="week_start" name="week_start" required
                   value="<?php echo htmlspecialchars((string) ($old['week_start'] ?? '')); ?>">
            <?php $fieldError('week_start'); ?>
        </div>
        <div class="form-group">
            <label for="daily_calories">Kcal diarias meta *</label>
            <input type="number" id="daily_calories" name="daily_calories" min="800" max="6000" required
                   value="<?php echo htmlspecialchars((string) ($old['daily_calories'] ?? '')); ?>">
            <?php $fieldError('daily_calories'); ?>
        </div>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <textarea id="notes" name="notes" rows="3"><?php echo htmlspecialchars((string) ($old['notes'] ?? '')); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=diet&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

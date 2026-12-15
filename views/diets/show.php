<?php
/**
 * Vista: Dieta semanal (tabla Lunes a Domingo x comidas)
 * Variables: $plan, $grid, $totals, $days, $mealTypes, $goals, $errors, $old
 */

require_once __DIR__ . '/../layouts/header.php';
$fieldError = function (string $field) use ($errors): void {
    if (isset($errors[$field])) {
        echo '<span class="error-message">' . htmlspecialchars($errors[$field]) . '</span>';
    }
};
$target = (int) $plan['daily_calories'];
?>

<h2>Dieta semanal: <?php echo htmlspecialchars($plan['name']); ?></h2>

<div class="detail-card">
    <p><strong>Miembro:</strong> <?php echo htmlspecialchars($plan['member_name']); ?></p>
    <p><strong>Objetivo:</strong> <?php echo htmlspecialchars($goals[$plan['goal']] ?? $plan['goal']); ?></p>
    <p><strong>Semana desde:</strong> <?php echo htmlspecialchars($plan['week_start']); ?> &nbsp; <strong>Meta:</strong> <?php echo htmlspecialchars((string) $target); ?> kcal/día</p>
    <?php if (!empty($plan['notes'])) : ?>
        <p><strong>Notas:</strong> <?php echo htmlspecialchars($plan['notes']); ?></p>
    <?php endif; ?>
</div>

<div class="actions">
    <a href="/index.php?controller=diet&action=edit&id=<?php echo htmlspecialchars((string) $plan['id']); ?>" class="btn btn-secondary">Editar plan</a>
    <a href="/index.php?controller=diet&action=index" class="btn btn-secondary">← Volver</a>
</div>

<table class="week-grid">
    <thead>
        <tr>
            <th>Comida</th>
            <?php foreach ($days as $dayLabel) : ?>
                <th><?php echo htmlspecialchars($dayLabel); ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($mealTypes as $typeKey => $typeLabel) : ?>
            <tr>
                <th><?php echo htmlspecialchars($typeLabel); ?></th>
                <?php foreach (array_keys($days) as $dayNumber) : ?>
                    <td>
                        <?php foreach ($grid[$dayNumber][$typeKey] ?? [] as $meal) : ?>
                            <div class="meal">
                                <?php echo htmlspecialchars($meal['description']); ?>
                                <small>(<?php echo htmlspecialchars((string) $meal['calories']); ?> kcal)</small>
                                <form method="POST" action="/index.php?controller=diet&action=deleteMeal" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                                    <input type="hidden" name="diet_plan_id" value="<?php echo htmlspecialchars((string) $plan['id']); ?>">
                                    <input type="hidden" name="meal_id" value="<?php echo htmlspecialchars((string) $meal['id']); ?>">
                                    <button type="submit" class="btn-link" title="Quitar">✕</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th>Total kcal</th>
            <?php foreach ($totals as $total) : ?>
                <td>
                    <span class="badge badge-<?php echo htmlspecialchars(($total > $target * 1.1 || $total < $target * 0.9) ? 'warning' : 'success'); ?>">
                        <?php echo htmlspecialchars((string) $total); ?>
                    </span>
                </td>
            <?php endforeach; ?>
        </tr>
    </tbody>
</table>

<h3>Agregar comida</h3>
<form method="POST" action="/index.php?controller=diet&action=addMeal" class="form form-wide">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
    <input type="hidden" name="diet_plan_id" value="<?php echo htmlspecialchars((string) $plan['id']); ?>">
    <div class="form-row">
        <div class="form-group">
            <label for="day_of_week">Día *</label>
            <select id="day_of_week" name="day_of_week">
                <?php foreach ($days as $value => $label) : ?>
                    <option value="<?php echo htmlspecialchars((string) $value); ?>" <?php echo htmlspecialchars((string) ($old['day_of_week'] ?? '') === (string) $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
            </select>
            <?php $fieldError('day_of_week'); ?>
        </div>
        <div class="form-group">
            <label for="meal_type">Comida *</label>
            <select id="meal_type" name="meal_type">
                <?php foreach ($mealTypes as $value => $label) : ?>
                    <option value="<?php echo htmlspecialchars($value); ?>" <?php echo htmlspecialchars(($old['meal_type'] ?? '') === $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
            </select>
            <?php $fieldError('meal_type'); ?>
        </div>
        <div class="form-group">
            <label for="calories">Kcal *</label>
            <input type="number" id="calories" name="calories" min="0" max="3000" required
                   value="<?php echo htmlspecialchars((string) ($old['calories'] ?? 0)); ?>">
            <?php $fieldError('calories'); ?>
        </div>
    </div>
    <div class="form-group">
        <label for="description">Descripción *</label>
        <input type="text" id="description" name="description" required maxlength="255" placeholder="Avena con frutas y yogur"
               value="<?php echo htmlspecialchars((string) ($old['description'] ?? '')); ?>">
        <?php $fieldError('description'); ?>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">➕ Agregar comida</button>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php
/**
 * Vista: Detalle de Rutina con sus ejercicios
 * Variables: $routine, $exercises, $errors, $old
 */

require_once __DIR__ . '/../layouts/header.php';
$levelLabels = ['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'];
$fieldError = function (string $field) use ($errors): void {
    if (isset($errors[$field])) {
        echo '<span class="error-message">' . htmlspecialchars($errors[$field]) . '</span>';
    }
};
?>

<h2>Rutina: <?php echo htmlspecialchars($routine['name']); ?></h2>

<div class="detail-card">
    <p><strong>Miembro:</strong> <?php echo htmlspecialchars($routine['member_name'] ?? 'General (plantilla)'); ?></p>
    <p><strong>Nivel:</strong> <?php echo htmlspecialchars($levelLabels[$routine['level']] ?? $routine['level']); ?></p>
    <p><strong>Objetivo:</strong> <?php echo htmlspecialchars($routine['objective']); ?></p>
    <p><strong>Días por semana:</strong> <?php echo htmlspecialchars((string) $routine['days_per_week']); ?></p>
</div>

<div class="actions">
    <a href="/index.php?controller=routine&action=edit&id=<?php echo htmlspecialchars((string) $routine['id']); ?>" class="btn btn-secondary">Editar rutina</a>
    <a href="/index.php?controller=routine&action=index" class="btn btn-secondary">← Volver</a>
</div>

<h3>Ejercicios</h3>
<table class="table">
    <thead>
        <tr>
            <th>Día</th>
            <th>Ejercicio</th>
            <th>Grupo muscular</th>
            <th>Series</th>
            <th>Reps</th>
            <th>Descanso</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($exercises)) : ?>
            <tr><td colspan="7" class="text-center">Esta rutina aún no tiene ejercicios</td></tr>
        <?php else : ?>
            <?php foreach ($exercises as $exercise) : ?>
                <tr>
                    <td>Día <?php echo htmlspecialchars((string) $exercise['day_number']); ?></td>
                    <td><?php echo htmlspecialchars($exercise['exercise_name']); ?></td>
                    <td><?php echo htmlspecialchars($exercise['muscle_group']); ?></td>
                    <td><?php echo htmlspecialchars((string) $exercise['sets']); ?></td>
                    <td><?php echo htmlspecialchars((string) $exercise['reps']); ?></td>
                    <td><?php echo htmlspecialchars((string) $exercise['rest_seconds']); ?> s</td>
                    <td>
                        <form method="POST" action="/index.php?controller=routine&action=deleteExercise" class="inline-form">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                            <input type="hidden" name="routine_id" value="<?php echo htmlspecialchars((string) $routine['id']); ?>">
                            <input type="hidden" name="exercise_id" value="<?php echo htmlspecialchars((string) $exercise['id']); ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Quitar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<h3>Agregar ejercicio</h3>
<form method="POST" action="/index.php?controller=routine&action=addExercise" class="form form-wide">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
    <input type="hidden" name="routine_id" value="<?php echo htmlspecialchars((string) $routine['id']); ?>">
    <div class="form-row">
        <div class="form-group">
            <label for="exercise_name">Ejercicio *</label>
            <input type="text" id="exercise_name" name="exercise_name" required maxlength="100" placeholder="Press de banca"
                   value="<?php echo htmlspecialchars((string) ($old['exercise_name'] ?? '')); ?>">
            <?php $fieldError('exercise_name'); ?>
        </div>
        <div class="form-group">
            <label for="muscle_group">Grupo muscular *</label>
            <input type="text" id="muscle_group" name="muscle_group" required maxlength="50" placeholder="Pectorales"
                   value="<?php echo htmlspecialchars((string) ($old['muscle_group'] ?? '')); ?>">
            <?php $fieldError('muscle_group'); ?>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="day_number">Día (1-<?php echo htmlspecialchars((string) $routine['days_per_week']); ?>) *</label>
            <input type="number" id="day_number" name="day_number" min="1" max="<?php echo htmlspecialchars((string) $routine['days_per_week']); ?>" required
                   value="<?php echo htmlspecialchars((string) ($old['day_number'] ?? 1)); ?>">
            <?php $fieldError('day_number'); ?>
        </div>
        <div class="form-group">
            <label for="sets">Series *</label>
            <input type="number" id="sets" name="sets" min="1" max="20" required value="<?php echo htmlspecialchars((string) ($old['sets'] ?? 3)); ?>">
            <?php $fieldError('sets'); ?>
        </div>
        <div class="form-group">
            <label for="reps">Repeticiones *</label>
            <input type="number" id="reps" name="reps" min="1" max="100" required value="<?php echo htmlspecialchars((string) ($old['reps'] ?? 12)); ?>">
            <?php $fieldError('reps'); ?>
        </div>
        <div class="form-group">
            <label for="rest_seconds">Descanso (s) *</label>
            <input type="number" id="rest_seconds" name="rest_seconds" min="0" max="600" required value="<?php echo htmlspecialchars((string) ($old['rest_seconds'] ?? 60)); ?>">
            <?php $fieldError('rest_seconds'); ?>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">➕ Agregar ejercicio</button>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

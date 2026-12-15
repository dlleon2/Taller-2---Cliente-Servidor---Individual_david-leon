<?php
/**
 * Formulario compartido de Servicio (crear / editar).
 * CLIENTE: captura los datos y los envía por POST al SERVIDOR.
 *
 * Variables: $formAction, $old, $errors
 */
?>
<form method="POST" action="<?php echo htmlspecialchars($formAction); ?>" class="form">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
    <?php if (!empty($old['id'])) : ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $old['id']); ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="name">Nombre del servicio *</label>
        <input type="text" id="name" name="name" required maxlength="100"
               value="<?php echo htmlspecialchars((string) ($old['name'] ?? '')); ?>"
               class="<?php echo htmlspecialchars(isset($errors['name']) ? 'error' : ''); ?>">
        <?php if (isset($errors['name'])) : ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['name']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars((string) ($old['description'] ?? '')); ?></textarea>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="price">Precio ($) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required
                   value="<?php echo htmlspecialchars((string) ($old['price'] ?? '')); ?>"
                   class="<?php echo htmlspecialchars(isset($errors['price']) ? 'error' : ''); ?>">
            <?php if (isset($errors['price'])) : ?>
                <span class="error-message"><?php echo htmlspecialchars($errors['price']); ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="duration_minutes">Duración (min) *</label>
            <input type="number" id="duration_minutes" name="duration_minutes" min="5" max="600" required
                   value="<?php echo htmlspecialchars((string) ($old['duration_minutes'] ?? '')); ?>"
                   class="<?php echo htmlspecialchars(isset($errors['duration_minutes']) ? 'error' : ''); ?>">
            <?php if (isset($errors['duration_minutes'])) : ?>
                <span class="error-message"><?php echo htmlspecialchars($errors['duration_minutes']); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status">
            <?php foreach (['active' => 'Activo', 'inactive' => 'Inactivo'] as $value => $label) : ?>
                <option value="<?php echo htmlspecialchars($value); ?>" <?php echo htmlspecialchars(($old['status'] ?? '') === $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=service&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

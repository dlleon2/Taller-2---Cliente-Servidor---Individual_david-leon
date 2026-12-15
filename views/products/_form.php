<?php
/**
 * Formulario compartido de Producto (crear / editar).
 * Variables: $formAction, $old, $errors, $categories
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
        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" required maxlength="100"
               value="<?php echo htmlspecialchars((string) ($old['name'] ?? '')); ?>">
        <?php $fieldError('name'); ?>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="category">Categoría *</label>
            <select id="category" name="category">
                <?php foreach ($categories as $value => $label) : ?>
                    <option value="<?php echo htmlspecialchars($value); ?>" <?php echo htmlspecialchars(($old['category'] ?? '') === $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
            </select>
            <?php $fieldError('category'); ?>
        </div>
        <div class="form-group">
            <label for="price">Precio ($) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required
                   value="<?php echo htmlspecialchars((string) ($old['price'] ?? '')); ?>">
            <?php $fieldError('price'); ?>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="stock">Stock *</label>
            <input type="number" id="stock" name="stock" min="0" required
                   value="<?php echo htmlspecialchars((string) ($old['stock'] ?? '')); ?>">
            <?php $fieldError('stock'); ?>
        </div>
        <div class="form-group">
            <label for="min_stock">Stock mínimo (alerta) *</label>
            <input type="number" id="min_stock" name="min_stock" min="0" required
                   value="<?php echo htmlspecialchars((string) ($old['min_stock'] ?? '')); ?>">
            <?php $fieldError('min_stock'); ?>
        </div>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars((string) ($old['description'] ?? '')); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=product&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

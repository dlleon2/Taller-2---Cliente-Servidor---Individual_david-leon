<?php
/**
 * Vista: Registrar entrada al gimnasio
 * CLIENTE: envía el intento de acceso; el SERVIDOR decide si se permite o se deniega.
 * Variables: $members, $old, $errors
 */

require_once __DIR__ . '/../layouts/header.php';
$fieldError = function (string $field) use ($errors): void {
    if (isset($errors[$field])) {
        echo '<span class="error-message">' . htmlspecialchars($errors[$field]) . '</span>';
    }
};
?>

<h2>Registrar Entrada</h2>
<p>El servidor verifica que el miembro esté activo, tenga la membresía vigente y no esté ya dentro.</p>

<form method="POST" action="/index.php?controller=access&action=store" class="form">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">

    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" required>
            <option value="">Seleccione un miembro</option>
            <?php foreach ($members as $member) : ?>
                <option value="<?php echo htmlspecialchars((string) $member['id']); ?>" <?php echo htmlspecialchars((string) ($old['member_id'] ?? '') === (string) $member['id'] ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($member['name'] . ' - ' . $member['email']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php $fieldError('member_id'); ?>
    </div>

    <div class="form-group">
        <label for="method">Método de acceso *</label>
        <select id="method" name="method">
            <?php foreach (['card' => 'Tarjeta', 'qr' => 'Código QR', 'manual' => 'Manual (recepción)'] as $value => $label) : ?>
                <option value="<?php echo htmlspecialchars($value); ?>" <?php echo htmlspecialchars(($old['method'] ?? '') === $value ? 'selected' : ''); ?>><?php echo htmlspecialchars($label); ?></option>
            <?php endforeach; ?>
        </select>
        <?php $fieldError('method'); ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Validar y registrar</button>
        <a href="/index.php?controller=access&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

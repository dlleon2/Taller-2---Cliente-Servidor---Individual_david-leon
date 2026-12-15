<?php
/**
 * Vista: Editar Casillero
 */
require_once __DIR__ . '/../layouts/header.php';
$formAction = '/index.php?controller=locker&action=update';
?>
<h2>Editar Casillero</h2>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

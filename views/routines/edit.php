<?php
/**
 * Vista: Editar Rutina
 */
require_once __DIR__ . '/../layouts/header.php';
$formAction = '/index.php?controller=routine&action=update';
?>
<h2>Editar Rutina</h2>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

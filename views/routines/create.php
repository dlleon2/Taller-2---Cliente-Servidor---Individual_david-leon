<?php
/**
 * Vista: Crear Rutina
 */
require_once __DIR__ . '/../layouts/header.php';
$formAction = '/index.php?controller=routine&action=store';
?>
<h2>Nueva Rutina</h2>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

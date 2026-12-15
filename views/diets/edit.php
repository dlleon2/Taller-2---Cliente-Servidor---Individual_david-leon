<?php
/**
 * Vista: Editar Plan de Alimentación
 */
require_once __DIR__ . '/../layouts/header.php';
$formAction = '/index.php?controller=diet&action=update';
?>
<h2>Editar Plan de Alimentación</h2>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

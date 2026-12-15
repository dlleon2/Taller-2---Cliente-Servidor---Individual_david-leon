<?php
/**
 * Vista: Crear Plan de Alimentación
 */
require_once __DIR__ . '/../layouts/header.php';
$formAction = '/index.php?controller=diet&action=store';
?>
<h2>Nuevo Plan de Alimentación</h2>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

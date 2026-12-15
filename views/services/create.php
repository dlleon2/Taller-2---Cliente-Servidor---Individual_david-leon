<?php
/**
 * Vista: Crear Servicio
 */
require_once __DIR__ . '/../layouts/header.php';
$formAction = '/index.php?controller=service&action=store';
?>
<h2>Nuevo Servicio</h2>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

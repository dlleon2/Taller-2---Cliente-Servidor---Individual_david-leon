<?php
/**
 * Vista: Crear Producto
 */
require_once __DIR__ . '/../layouts/header.php';
$formAction = '/index.php?controller=product&action=store';
?>
<h2>Nuevo Producto</h2>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

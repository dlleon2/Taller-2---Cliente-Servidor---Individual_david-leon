<?php
/**
 * Vista: Lista de Productos del gimnasio
 * Variables: $products, $categories, $category
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Productos</h2>

<div class="actions">
    <a href="/index.php?controller=product&action=create" class="btn btn-primary">➕ Nuevo Producto</a>
    <a href="/index.php?controller=product&action=index" class="btn btn-sm btn-secondary">Todas</a>
    <?php foreach ($categories as $key => $label) : ?>
        <a href="/index.php?controller=product&action=index&category=<?php echo htmlspecialchars($key); ?>" class="btn btn-sm btn-secondary"><?php echo htmlspecialchars($label); ?></a>
    <?php endforeach; ?>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Movimiento de stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)) : ?>
            <tr><td colspan="6" class="text-center">No hay productos registrados</td></tr>
        <?php else : ?>
            <?php foreach ($products as $product) : ?>
                <tr>
                    <td>
                        <?php echo htmlspecialchars($product['name']); ?>
                        <?php if (!empty($product['description'])) : ?>
                            <br><small><?php echo htmlspecialchars($product['description']); ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($categories[$product['category']] ?? $product['category']); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format((float) $product['price'], 2)); ?></td>
                    <td>
                        <span class="badge badge-<?php echo htmlspecialchars($product['low_stock'] ? 'danger' : 'success'); ?>">
                            <?php echo htmlspecialchars((string) $product['stock']); ?><?php echo htmlspecialchars($product['low_stock'] ? ' · stock bajo' : ''); ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="/index.php?controller=product&action=adjustStock" class="inline-form">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $product['id']); ?>">
                            <input type="number" name="quantity" value="1" min="-1000" max="1000" style="width: 70px"
                                   title="Positivo = entrada, negativo = venta/salida">
                            <button type="submit" class="btn btn-sm btn-secondary">Aplicar</button>
                        </form>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=product&action=edit&id=<?php echo htmlspecialchars((string) $product['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <form method="POST" action="/index.php?controller=product&action=delete" class="inline-form"
                              onsubmit="return confirm('¿Eliminar este producto?')">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $product['id']); ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<p><small>Movimiento de stock: número positivo = entrada de mercadería; negativo = venta o salida.</small></p>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

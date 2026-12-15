<?php
/**
 * Vista: Lista de Servicios
 *
 * CLIENTE: muestra los servicios que el SERVIDOR obtuvo de la base de datos.
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Servicios</h2>

<div class="actions">
    <a href="/index.php?controller=service&action=create" class="btn btn-primary">➕ Nuevo Servicio</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Servicio</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Duración</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($services)) : ?>
            <tr><td colspan="7" class="text-center">No hay servicios registrados</td></tr>
        <?php else : ?>
            <?php foreach ($services as $service) : ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $service['id']); ?></td>
                    <td><?php echo htmlspecialchars($service['name']); ?></td>
                    <td><?php echo htmlspecialchars($service['description'] ?? '-'); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format((float) $service['price'], 2)); ?></td>
                    <td><?php echo htmlspecialchars((string) $service['duration_minutes']); ?> min</td>
                    <td>
                        <span class="badge badge-<?php echo htmlspecialchars($service['status'] === 'active' ? 'success' : 'warning'); ?>">
                            <?php echo htmlspecialchars($service['status'] === 'active' ? 'Activo' : 'Inactivo'); ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=service&action=edit&id=<?php echo htmlspecialchars((string) $service['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <!-- SEGURIDAD: eliminar es POST con token CSRF -->
                        <form method="POST" action="/index.php?controller=service&action=delete" class="inline-form"
                              onsubmit="return confirm('¿Eliminar este servicio?')">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $service['id']); ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php
/**
 * Vista: Lista de Casilleros
 *
 * CLIENTE: muestra los casilleros, su estado y a quién están asignados.
 */

require_once __DIR__ . '/../layouts/header.php';

$sizeLabels = ['small' => 'Pequeño', 'medium' => 'Mediano', 'large' => 'Grande'];
$statusLabels = ['available' => 'Disponible', 'occupied' => 'Ocupado', 'maintenance' => 'Mantenimiento'];
$statusBadges = ['available' => 'success', 'occupied' => 'info', 'maintenance' => 'warning'];
?>

<h2>Gestión de Casilleros</h2>

<div class="stats">
    <?php foreach ($statusLabels as $key => $label) : ?>
        <div class="stat-card">
            <div class="stat-value"><?php echo htmlspecialchars((string) $counts[$key]); ?></div>
            <div class="stat-label"><?php echo htmlspecialchars($label); ?></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="actions">
    <a href="/index.php?controller=locker&action=create" class="btn btn-primary">➕ Nuevo Casillero</a>
    <a href="/index.php?controller=locker&action=index" class="btn btn-secondary">Todos</a>
    <?php foreach ($statusLabels as $key => $label) : ?>
        <a href="/index.php?controller=locker&action=index&status=<?php echo htmlspecialchars($key); ?>" class="btn btn-sm btn-secondary"><?php echo htmlspecialchars($label); ?></a>
    <?php endforeach; ?>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Número</th>
            <th>Tamaño</th>
            <th>Ubicación</th>
            <th>Estado</th>
            <th>Asignado a</th>
            <th>Hasta</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($lockers)) : ?>
            <tr><td colspan="7" class="text-center">No hay casilleros registrados</td></tr>
        <?php else : ?>
            <?php foreach ($lockers as $locker) : ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($locker['number']); ?></strong></td>
                    <td><?php echo htmlspecialchars($sizeLabels[$locker['size']] ?? $locker['size']); ?></td>
                    <td><?php echo htmlspecialchars($locker['location']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo htmlspecialchars($statusBadges[$locker['status']] ?? 'warning'); ?>">
                            <?php echo htmlspecialchars($statusLabels[$locker['status']] ?? $locker['status']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($locker['member_name'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($locker['assigned_until'] ?? '-'); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=locker&action=edit&id=<?php echo htmlspecialchars((string) $locker['id']); ?>" class="btn btn-sm btn-secondary">Editar / Asignar</a>
                        <?php if ($locker['status'] === 'occupied') : ?>
                            <form method="POST" action="/index.php?controller=locker&action=release" class="inline-form">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $locker['id']); ?>">
                                <button type="submit" class="btn btn-sm btn-primary">Liberar</button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" action="/index.php?controller=locker&action=delete" class="inline-form"
                              onsubmit="return confirm('¿Eliminar este casillero?')">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $locker['id']); ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

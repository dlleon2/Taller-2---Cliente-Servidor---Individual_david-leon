<?php
/**
 * Vista: Control de Accesos
 * Variables: $logs, $date, $inside, $granted, $denied
 */

require_once __DIR__ . '/../layouts/header.php';
$methodLabels = ['card' => 'Tarjeta', 'qr' => 'Código QR', 'manual' => 'Manual'];
?>

<h2>Gestión de Accesos</h2>

<div class="stats">
    <div class="stat-card"><div class="stat-value"><?php echo htmlspecialchars((string) $inside); ?></div><div class="stat-label">Personas dentro ahora</div></div>
    <div class="stat-card"><div class="stat-value"><?php echo htmlspecialchars((string) $granted); ?></div><div class="stat-label">Accesos permitidos (día)</div></div>
    <div class="stat-card"><div class="stat-value"><?php echo htmlspecialchars((string) $denied); ?></div><div class="stat-label">Accesos denegados (día)</div></div>
</div>

<div class="actions">
    <a href="/index.php?controller=access&action=create" class="btn btn-primary">🚪 Registrar Entrada</a>
</div>

<form method="GET" action="/index.php" class="filters">
    <input type="hidden" name="controller" value="access">
    <input type="hidden" name="action" value="index">
    <div class="form-group">
        <label for="date">Fecha</label>
        <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
    </div>
    <button type="submit" class="btn btn-secondary">Filtrar</button>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Miembro</th>
            <th>Entrada</th>
            <th>Salida</th>
            <th>Método</th>
            <th>Resultado</th>
            <th>Motivo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($logs)) : ?>
            <tr><td colspan="7" class="text-center">No hay accesos registrados en esta fecha</td></tr>
        <?php else : ?>
            <?php foreach ($logs as $log) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($log['member_name']); ?></td>
                    <td><?php echo htmlspecialchars(substr((string) $log['check_in'], 11, 5)); ?></td>
                    <td><?php echo htmlspecialchars($log['check_out'] ? substr((string) $log['check_out'], 11, 5) : ($log['result'] === 'granted' ? 'Dentro' : '-')); ?></td>
                    <td><?php echo htmlspecialchars($methodLabels[$log['method']] ?? $log['method']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo htmlspecialchars($log['result'] === 'granted' ? 'success' : 'danger'); ?>">
                            <?php echo htmlspecialchars($log['result'] === 'granted' ? 'Permitido' : 'Denegado'); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($log['reason'] ?? '-'); ?></td>
                    <td class="actions-cell">
                        <?php if ($log['result'] === 'granted' && $log['check_out'] === null) : ?>
                            <form method="POST" action="/index.php?controller=access&action=checkout" class="inline-form">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $log['id']); ?>">
                                <button type="submit" class="btn btn-sm btn-primary">Registrar salida</button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" action="/index.php?controller=access&action=delete" class="inline-form"
                              onsubmit="return confirm('¿Eliminar este registro de acceso?')">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $log['id']); ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

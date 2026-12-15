<?php
/**
 * Vista: Lista de Rutinas de Ejercicios
 */

require_once __DIR__ . '/../layouts/header.php';
$levelLabels = ['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'];
?>

<h2>Gestión de Rutinas de Ejercicios</h2>

<div class="actions">
    <a href="/index.php?controller=routine&action=create" class="btn btn-primary">➕ Nueva Rutina</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Rutina</th>
            <th>Miembro</th>
            <th>Nivel</th>
            <th>Objetivo</th>
            <th>Días/semana</th>
            <th>Ejercicios</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($routines)) : ?>
            <tr><td colspan="8" class="text-center">No hay rutinas registradas</td></tr>
        <?php else : ?>
            <?php foreach ($routines as $routine) : ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $routine['id']); ?></td>
                    <td><?php echo htmlspecialchars($routine['name']); ?></td>
                    <td><?php echo htmlspecialchars($routine['member_name'] ?? 'General (plantilla)'); ?></td>
                    <td><span class="badge badge-info"><?php echo htmlspecialchars($levelLabels[$routine['level']] ?? $routine['level']); ?></span></td>
                    <td><?php echo htmlspecialchars($routine['objective']); ?></td>
                    <td><?php echo htmlspecialchars((string) $routine['days_per_week']); ?></td>
                    <td><?php echo htmlspecialchars((string) $routine['exercise_count']); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=routine&action=show&id=<?php echo htmlspecialchars((string) $routine['id']); ?>" class="btn btn-sm btn-primary">Ver ejercicios</a>
                        <a href="/index.php?controller=routine&action=edit&id=<?php echo htmlspecialchars((string) $routine['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <form method="POST" action="/index.php?controller=routine&action=delete" class="inline-form"
                              onsubmit="return confirm('¿Eliminar la rutina y sus ejercicios?')">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $routine['id']); ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

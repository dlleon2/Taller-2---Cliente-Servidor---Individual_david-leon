<?php
/**
 * Vista: Lista de Planes de Alimentación (dieta semanal)
 */

require_once __DIR__ . '/../layouts/header.php';
$goals = DietPlan::GOALS;
?>

<h2>Gestión de Alimentación — Dieta Semanal</h2>

<div class="actions">
    <a href="/index.php?controller=diet&action=create" class="btn btn-primary">➕ Nuevo Plan Semanal</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Plan</th>
            <th>Miembro</th>
            <th>Objetivo</th>
            <th>Semana desde</th>
            <th>Kcal/día</th>
            <th>Comidas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($plans)) : ?>
            <tr><td colspan="8" class="text-center">No hay planes de alimentación registrados</td></tr>
        <?php else : ?>
            <?php foreach ($plans as $plan) : ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $plan['id']); ?></td>
                    <td><?php echo htmlspecialchars($plan['name']); ?></td>
                    <td><?php echo htmlspecialchars($plan['member_name']); ?></td>
                    <td><span class="badge badge-info"><?php echo htmlspecialchars($goals[$plan['goal']] ?? $plan['goal']); ?></span></td>
                    <td><?php echo htmlspecialchars($plan['week_start']); ?></td>
                    <td><?php echo htmlspecialchars((string) $plan['daily_calories']); ?></td>
                    <td><?php echo htmlspecialchars((string) $plan['meal_count']); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=diet&action=show&id=<?php echo htmlspecialchars((string) $plan['id']); ?>" class="btn btn-sm btn-primary">Ver semana</a>
                        <a href="/index.php?controller=diet&action=edit&id=<?php echo htmlspecialchars((string) $plan['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <form method="POST" action="/index.php?controller=diet&action=delete" class="inline-form"
                              onsubmit="return confirm('¿Eliminar el plan y todas sus comidas?')">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(Csrf::token()); ?>">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $plan['id']); ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

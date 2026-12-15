<?php

/**
 * Modelo de Plan de Alimentación (Dieta Semanal)
 *
 * Maneja el plan semanal de un miembro y sus comidas por día.
 * Se ejecuta en el SERVIDOR.
 */

require_once __DIR__ . '/../config/database.php';

class DietPlan
{
    public const DAYS = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes',
        6 => 'Sábado', 7 => 'Domingo'];

    public const MEAL_TYPES = ['breakfast' => 'Desayuno', 'snack_am' => 'Media mañana', 'lunch' => 'Almuerzo',
        'snack_pm' => 'Media tarde', 'dinner' => 'Cena'];

    public const GOALS = ['lose' => 'Bajar de peso', 'maintain' => 'Mantener', 'gain' => 'Ganar masa'];

    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            "SELECT d.*, m.name AS member_name,
                    (SELECT COUNT(*) FROM diet_meals x WHERE x.diet_plan_id = d.id) AS meal_count
             FROM diet_plans d JOIN members m ON m.id = d.member_id
             ORDER BY d.week_start DESC, d.id DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT d.*, m.name AS member_name
             FROM diet_plans d JOIN members m ON m.id = d.member_id
             WHERE d.id = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO diet_plans (member_id, name, goal, week_start, daily_calories, notes)
             VALUES (:member_id, :name, :goal, :week_start, :daily_calories, :notes)"
        );
        $stmt->execute($this->params($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE diet_plans SET member_id = :member_id, name = :name, goal = :goal, week_start = :week_start,
                    daily_calories = :daily_calories, notes = :notes
             WHERE id = :id"
        );
        return $stmt->execute(array_merge($this->params($data), ['id' => $id]));
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM diet_plans WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // ---------- Comidas del plan ----------

    /**
     * Devuelve las comidas agrupadas por día y tipo: [dia][tipo] => lista de comidas.
     */
    public function getWeekGrid(int $planId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM diet_meals WHERE diet_plan_id = :plan_id ORDER BY day_of_week, id"
        );
        $stmt->execute(['plan_id' => $planId]);
        $grid = [];
        foreach ($stmt->fetchAll() as $meal) {
            $grid[(int) $meal['day_of_week']][$meal['meal_type']][] = $meal;
        }
        return $grid;
    }

    /**
     * Total de calorías por día de la semana: [dia] => calorías.
     */
    public function getDailyTotals(int $planId): array
    {
        $stmt = $this->db->prepare(
            "SELECT day_of_week, SUM(calories) AS total FROM diet_meals
             WHERE diet_plan_id = :plan_id GROUP BY day_of_week"
        );
        $stmt->execute(['plan_id' => $planId]);
        $totals = array_fill_keys(array_keys(self::DAYS), 0);
        foreach ($stmt->fetchAll() as $row) {
            $totals[(int) $row['day_of_week']] = (int) $row['total'];
        }
        return $totals;
    }

    public function addMeal(int $planId, array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO diet_meals (diet_plan_id, day_of_week, meal_type, description, calories)
             VALUES (:plan_id, :day_of_week, :meal_type, :description, :calories)"
        );
        $stmt->execute([
            'plan_id' => $planId,
            'day_of_week' => (int) $data['day_of_week'],
            'meal_type' => $data['meal_type'],
            'description' => trim($data['description']),
            'calories' => (int) $data['calories'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function deleteMeal(int $planId, int $mealId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM diet_meals WHERE id = :id AND diet_plan_id = :plan_id");
        $stmt->execute(['id' => $mealId, 'plan_id' => $planId]);
        return $stmt->rowCount() > 0;
    }

    private function params(array $data): array
    {
        return [
            'member_id' => (int) $data['member_id'],
            'name' => trim($data['name']),
            'goal' => $data['goal'],
            'week_start' => $data['week_start'],
            'daily_calories' => (int) $data['daily_calories'],
            'notes' => trim($data['notes'] ?? '') ?: null,
        ];
    }
}

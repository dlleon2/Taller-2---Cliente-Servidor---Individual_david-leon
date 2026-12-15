<?php

/**
 * Modelo de Rutina de Ejercicios
 *
 * Maneja la rutina (cabecera) y sus ejercicios (detalle).
 * Se ejecuta en el SERVIDOR.
 */

require_once __DIR__ . '/../config/database.php';

class Routine
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, m.name AS member_name,
                    (SELECT COUNT(*) FROM routine_exercises e WHERE e.routine_id = r.id) AS exercise_count
             FROM routines r LEFT JOIN members m ON m.id = r.member_id
             ORDER BY r.created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, m.name AS member_name
             FROM routines r LEFT JOIN members m ON m.id = r.member_id
             WHERE r.id = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO routines (name, member_id, level, objective, days_per_week)
             VALUES (:name, :member_id, :level, :objective, :days_per_week)"
        );
        $stmt->execute($this->params($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE routines SET name = :name, member_id = :member_id, level = :level,
                    objective = :objective, days_per_week = :days_per_week
             WHERE id = :id"
        );
        return $stmt->execute(array_merge($this->params($data), ['id' => $id]));
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM routines WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // ---------- Ejercicios de la rutina ----------

    public function getExercises(int $routineId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM routine_exercises WHERE routine_id = :routine_id ORDER BY day_number, id"
        );
        $stmt->execute(['routine_id' => $routineId]);
        return $stmt->fetchAll();
    }

    public function addExercise(int $routineId, array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO routine_exercises
                    (routine_id, day_number, exercise_name, muscle_group, sets, reps, rest_seconds)
             VALUES (:routine_id, :day_number, :exercise_name, :muscle_group, :sets, :reps, :rest_seconds)"
        );
        $stmt->execute([
            'routine_id' => $routineId,
            'day_number' => (int) $data['day_number'],
            'exercise_name' => trim($data['exercise_name']),
            'muscle_group' => trim($data['muscle_group']),
            'sets' => (int) $data['sets'],
            'reps' => (int) $data['reps'],
            'rest_seconds' => (int) $data['rest_seconds'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Elimina un ejercicio comprobando que pertenece a la rutina indicada.
     */
    public function deleteExercise(int $routineId, int $exerciseId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM routine_exercises WHERE id = :id AND routine_id = :routine_id");
        $stmt->execute(['id' => $exerciseId, 'routine_id' => $routineId]);
        return $stmt->rowCount() > 0;
    }

    private function params(array $data): array
    {
        return [
            'name' => trim($data['name']),
            'member_id' => !empty($data['member_id']) ? (int) $data['member_id'] : null,
            'level' => $data['level'],
            'objective' => trim($data['objective']),
            'days_per_week' => (int) $data['days_per_week'],
        ];
    }
}

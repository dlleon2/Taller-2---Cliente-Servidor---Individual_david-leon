<?php

/**
 * Modelo de Servicio
 *
 * Capa de acceso a datos de los servicios del gimnasio (entrenamiento personal,
 * nutrición, sauna...). Se ejecuta en el SERVIDOR y usa prepared statements.
 */

require_once __DIR__ . '/../config/database.php';

class Service
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM services ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO services (name, description, price, duration_minutes, status)
             VALUES (:name, :description, :price, :duration_minutes, :status)"
        );
        $stmt->execute($this->params($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE services SET name = :name, description = :description, price = :price,
                    duration_minutes = :duration_minutes, status = :status
             WHERE id = :id"
        );
        return $stmt->execute(array_merge($this->params($data), ['id' => $id]));
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM services WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM services WHERE LOWER(name) = LOWER(:name) AND id <> :exclude_id"
        );
        $stmt->execute(['name' => $name, 'exclude_id' => $excludeId ?? 0]);
        return $stmt->fetchColumn() > 0;
    }

    private function params(array $data): array
    {
        return [
            'name' => trim($data['name']),
            'description' => trim($data['description'] ?? '') ?: null,
            'price' => $data['price'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'status' => $data['status'] ?? 'active',
        ];
    }
}

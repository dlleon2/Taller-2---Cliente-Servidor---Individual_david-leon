<?php

/**
 * Modelo de Casillero
 *
 * Capa de acceso a datos de los casilleros y su asignación a miembros.
 * Se ejecuta en el SERVIDOR.
 */

require_once __DIR__ . '/../config/database.php';

class Locker
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Lista los casilleros con el nombre del miembro asignado (si lo hay).
     */
    public function getAll(?string $status = null): array
    {
        $sql = "SELECT l.*, m.name AS member_name
                FROM lockers l LEFT JOIN members m ON m.id = l.member_id";
        $params = [];
        if ($status !== null) {
            $sql .= " WHERE l.status = :status";
            $params['status'] = $status;
        }
        $stmt = $this->db->prepare($sql . " ORDER BY l.number");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM lockers WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function countByStatus(): array
    {
        $stmt = $this->db->prepare("SELECT status, COUNT(*) AS total FROM lockers GROUP BY status");
        $stmt->execute();
        $counts = ['available' => 0, 'occupied' => 0, 'maintenance' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }
        return $counts;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO lockers (number, size, location, status, member_id, assigned_until)
             VALUES (:number, :size, :location, :status, :member_id, :assigned_until)"
        );
        $stmt->execute($this->params($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE lockers SET number = :number, size = :size, location = :location, status = :status,
                    member_id = :member_id, assigned_until = :assigned_until
             WHERE id = :id"
        );
        return $stmt->execute(array_merge($this->params($data), ['id' => $id]));
    }

    /**
     * Libera un casillero: queda disponible y sin miembro.
     */
    public function release(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE lockers SET status = 'available', member_id = NULL, assigned_until = NULL WHERE id = :id"
        );
        return $stmt->execute(['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM lockers WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function numberExists(string $number, ?int $excludeId = null): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM lockers WHERE UPPER(number) = UPPER(:number) AND id <> :exclude_id"
        );
        $stmt->execute(['number' => $number, 'exclude_id' => $excludeId ?? 0]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Regla de negocio: un miembro solo puede tener un casillero ocupado a la vez.
     */
    public function memberHasLocker(int $memberId, ?int $excludeId = null): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM lockers WHERE member_id = :member_id AND id <> :exclude_id"
        );
        $stmt->execute(['member_id' => $memberId, 'exclude_id' => $excludeId ?? 0]);
        return $stmt->fetchColumn() > 0;
    }

    private function params(array $data): array
    {
        $memberId = !empty($data['member_id']) ? (int) $data['member_id'] : null;
        $until = ($memberId !== null && !empty($data['assigned_until'])) ? $data['assigned_until'] : null;
        return [
            'number' => strtoupper(trim($data['number'])),
            'size' => $data['size'],
            'location' => trim($data['location']),
            'status' => $memberId !== null ? 'occupied' : $data['status'],
            'member_id' => $memberId,
            'assigned_until' => $until,
        ];
    }
}

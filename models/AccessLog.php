<?php

/**
 * Modelo de Control de Accesos
 *
 * Registra las entradas y salidas de los miembros al gimnasio.
 * También guarda los intentos DENEGADOS (miembro inactivo o sin membresía vigente).
 * Se ejecuta en el SERVIDOR.
 */

require_once __DIR__ . '/../config/database.php';

class AccessLog
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Lista los accesos de una fecha (Y-m-d).
     */
    public function getByDate(string $date): array
    {
        $stmt = $this->db->prepare(
            "SELECT a.*, m.name AS member_name
             FROM access_logs a JOIN members m ON m.id = a.member_id
             WHERE a.check_in::date = :date
             ORDER BY a.check_in DESC"
        );
        $stmt->execute(['date' => $date]);
        return $stmt->fetchAll();
    }

    public function getById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM access_logs WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Número de personas que están dentro del gimnasio ahora mismo.
     */
    public function countInside(): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM access_logs WHERE result = 'granted' AND check_out IS NULL"
        );
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function isInside(int $memberId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM access_logs
             WHERE member_id = :member_id AND result = 'granted' AND check_out IS NULL"
        );
        $stmt->execute(['member_id' => $memberId]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Fecha hasta la que está vigente la membresía del miembro (último pago + duración), o null.
     */
    public function membershipValidUntil(int $memberId): ?string
    {
        $stmt = $this->db->prepare(
            "SELECT MAX(p.payment_date + t.duration_days) AS valid_until
             FROM payments p JOIN membership_types t ON t.id = p.membership_type_id
             WHERE p.member_id = :member_id"
        );
        $stmt->execute(['member_id' => $memberId]);
        $value = $stmt->fetchColumn();
        return $value ? (string) $value : null;
    }

    public function register(int $memberId, string $method, string $result, ?string $reason): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO access_logs (member_id, method, result, reason)
             VALUES (:member_id, :method, :result, :reason)"
        );
        $stmt->execute([
            'member_id' => $memberId,
            'method' => $method,
            'result' => $result,
            'reason' => $reason,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function checkout(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE access_logs SET check_out = CURRENT_TIMESTAMP
             WHERE id = :id AND result = 'granted' AND check_out IS NULL"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM access_logs WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

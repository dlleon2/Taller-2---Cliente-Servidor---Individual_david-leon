<?php

/**
 * Controlador de Accesos
 *
 * Controla la entrada y salida de miembros. El SERVIDOR decide si el acceso
 * se PERMITE o se DENIEGA según el estado del miembro y su membresía vigente,
 * y deja registro de ambos casos.
 */

require_once __DIR__ . '/../models/AccessLog.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/BaseController.php';

class AccessController extends BaseController
{
    private const METHODS = ['card', 'qr', 'manual'];

    private $accessModel;
    private $memberModel;

    public function __construct()
    {
        $this->accessModel = new AccessLog();
        $this->memberModel = new Member();
    }

    /**
     * GET: accesos del día (o de la fecha indicada) y número de personas dentro.
     */
    public function index(): void
    {
        $date = $_GET['date'] ?? date('Y-m-d');
        if (!is_string($date) || !$this->isValidDate($date)) {
            $date = date('Y-m-d');
        }
        $logs = $this->accessModel->getByDate($date);
        $inside = $this->accessModel->countInside();
        $granted = count(array_filter($logs, fn ($log) => $log['result'] === 'granted'));
        $denied = count($logs) - $granted;
        require __DIR__ . '/../views/access/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = ['method' => 'card'];
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/access/create.php';
    }

    /**
     * POST: intento de entrada. Se valida y se registra como permitido o denegado.
     */
    public function store(): void
    {
        $this->requirePostWithCsrf();
        $errors = [];
        $memberId = $this->intParam($_POST, 'member_id');
        $member = $memberId ? $this->memberModel->getById($memberId) : false;
        if (!$member) {
            $errors['member_id'] = 'Seleccione un miembro válido';
        }
        $method = $_POST['method'] ?? '';
        if (!in_array($method, self::METHODS, true)) {
            $errors['method'] = 'Método no válido';
        }
        if (!empty($errors)) {
            $old = $_POST;
            $members = $this->memberModel->getAll();
            require __DIR__ . '/../views/access/create.php';
            return;
        }

        $reason = $this->denyReason($member);
        if ($reason !== null) {
            $this->accessModel->register($memberId, $method, 'denied', $reason);
            $this->redirect('access', 'index', ['error' => 'access_denied', 'reason' => $reason]);
        }
        $this->accessModel->register($memberId, $method, 'granted', null);
        $this->redirect('access', 'index', ['success' => 'access_granted']);
    }

    /**
     * POST: registra la salida del miembro.
     */
    public function checkout(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if ($id && $this->accessModel->checkout($id)) {
            $this->redirect('access', 'index', ['success' => 'checkout']);
        }
        $this->redirect('access', 'index', ['error' => 'not_found']);
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if ($id && $this->accessModel->delete($id)) {
            $this->redirect('access', 'index', ['success' => 'deleted']);
        }
        $this->redirect('access', 'index', ['error' => 'delete_failed']);
    }

    /**
     * Reglas de negocio del control de acceso. Devuelve el motivo de rechazo o null si se permite.
     */
    private function denyReason(array $member): ?string
    {
        if ($member['status'] !== 'active') {
            return 'El miembro está ' . ($member['status'] === 'suspended' ? 'suspendido' : 'inactivo');
        }
        $validUntil = $this->accessModel->membershipValidUntil((int) $member['id']);
        if ($validUntil === null) {
            return 'El miembro no tiene pagos registrados';
        }
        if ($validUntil < date('Y-m-d')) {
            return 'Membresía vencida desde ' . $validUntil;
        }
        if ($this->accessModel->isInside((int) $member['id'])) {
            return 'El miembro ya está dentro (registre primero su salida)';
        }
        return null;
    }
}

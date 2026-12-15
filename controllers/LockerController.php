<?php

/**
 * Controlador de Casilleros
 *
 * Gestiona los casilleros y su asignación/liberación a miembros.
 * El SERVIDOR aplica las reglas de negocio (un casillero por miembro,
 * un casillero en mantenimiento no se puede asignar).
 */

require_once __DIR__ . '/../models/Locker.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/BaseController.php';

class LockerController extends BaseController
{
    private const SIZES = ['small', 'medium', 'large'];
    private const STATUSES = ['available', 'occupied', 'maintenance'];

    private $lockerModel;
    private $memberModel;

    public function __construct()
    {
        $this->lockerModel = new Locker();
        $this->memberModel = new Member();
    }

    public function index(): void
    {
        $status = $_GET['status'] ?? '';
        $status = in_array($status, self::STATUSES, true) ? $status : null;
        $lockers = $this->lockerModel->getAll($status);
        $counts = $this->lockerModel->countByStatus();
        require __DIR__ . '/../views/lockers/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = ['size' => 'medium', 'status' => 'available'];
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/lockers/create.php';
    }

    public function store(): void
    {
        $this->requirePostWithCsrf();
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->lockerModel->create($_POST);
            $this->redirect('locker', 'index', ['success' => 'created']);
        }
        $old = $_POST;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/lockers/create.php';
    }

    public function edit(): void
    {
        $id = $this->intParam($_GET, 'id');
        $locker = $id ? $this->lockerModel->getById($id) : false;
        if (!$locker) {
            $this->redirect('locker', 'index', ['error' => 'not_found']);
        }
        $errors = [];
        $old = $locker;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/lockers/edit.php';
    }

    public function update(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if (!$id || !$this->lockerModel->getById($id)) {
            $this->redirect('locker', 'index', ['error' => 'not_found']);
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->lockerModel->update($id, $_POST);
            $this->redirect('locker', 'index', ['success' => 'updated']);
        }
        $old = $_POST;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/lockers/edit.php';
    }

    /**
     * POST: libera el casillero (lo deja disponible).
     */
    public function release(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if ($id && $this->lockerModel->release($id)) {
            $this->redirect('locker', 'index', ['success' => 'released']);
        }
        $this->redirect('locker', 'index', ['error' => 'not_found']);
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        $locker = $id ? $this->lockerModel->getById($id) : false;
        if (!$locker) {
            $this->redirect('locker', 'index', ['error' => 'not_found']);
        }
        if ($locker['status'] === 'occupied') {
            $this->redirect('locker', 'index', ['error' => 'in_use', 'reason' => 'libere el casillero primero']);
        }
        $this->lockerModel->delete($id);
        $this->redirect('locker', 'index', ['success' => 'deleted']);
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];
        $number = strtoupper(trim($data['number'] ?? ''));
        if (!preg_match('/^[A-Z0-9-]{1,10}$/', $number)) {
            $errors['number'] = 'Número requerido: letras, números o guion (máx. 10)';
        } elseif ($this->lockerModel->numberExists($number, $excludeId)) {
            $errors['number'] = 'Ya existe un casillero con ese número';
        }
        if (!in_array($data['size'] ?? '', self::SIZES, true)) {
            $errors['size'] = 'Tamaño no válido';
        }
        $location = trim($data['location'] ?? '');
        if ($location === '' || mb_strlen($location) > 100) {
            $errors['location'] = 'La ubicación es requerida';
        }
        $status = $data['status'] ?? '';
        if (!in_array($status, self::STATUSES, true)) {
            $errors['status'] = 'Estado no válido';
        }

        $memberId = !empty($data['member_id']) ? $this->intParam($data, 'member_id') : null;
        if (!empty($data['member_id'])) {
            if ($memberId === null || !$this->memberModel->getById($memberId)) {
                $errors['member_id'] = 'Miembro no válido';
            } elseif ($status === 'maintenance') {
                $errors['member_id'] = 'Un casillero en mantenimiento no se puede asignar';
            } elseif ($this->lockerModel->memberHasLocker($memberId, $excludeId)) {
                $errors['member_id'] = 'Ese miembro ya tiene otro casillero asignado';
            }
            if (!empty($data['assigned_until'])) {
                if (!$this->isValidDate($data['assigned_until'])) {
                    $errors['assigned_until'] = 'Fecha no válida';
                } elseif ($data['assigned_until'] < date('Y-m-d')) {
                    $errors['assigned_until'] = 'La fecha no puede estar en el pasado';
                }
            }
        } elseif ($status === 'occupied') {
            $errors['member_id'] = 'Para marcarlo como ocupado seleccione un miembro';
        }
        return $errors;
    }
}

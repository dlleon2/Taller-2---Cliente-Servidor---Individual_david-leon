<?php

/**
 * Controlador de Servicios
 *
 * Recibe las peticiones HTTP del CLIENTE para gestionar los servicios del gimnasio,
 * valida los datos en el SERVIDOR y responde con HTML o una redirección.
 */

require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/BaseController.php';

class ServiceController extends BaseController
{
    private $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    public function index(): void
    {
        $services = $this->serviceModel->getAll();
        require __DIR__ . '/../views/services/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = ['status' => 'active'];
        require __DIR__ . '/../views/services/create.php';
    }

    public function store(): void
    {
        $this->requirePostWithCsrf();
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->serviceModel->create($_POST);
            $this->redirect('service', 'index', ['success' => 'created']);
        }
        $old = $_POST;
        require __DIR__ . '/../views/services/create.php';
    }

    public function edit(): void
    {
        $id = $this->intParam($_GET, 'id');
        $service = $id ? $this->serviceModel->getById($id) : false;
        if (!$service) {
            $this->redirect('service', 'index', ['error' => 'not_found']);
        }
        $errors = [];
        $old = $service;
        require __DIR__ . '/../views/services/edit.php';
    }

    public function update(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if (!$id || !$this->serviceModel->getById($id)) {
            $this->redirect('service', 'index', ['error' => 'not_found']);
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->serviceModel->update($id, $_POST);
            $this->redirect('service', 'index', ['success' => 'updated']);
        }
        $old = $_POST;
        require __DIR__ . '/../views/services/edit.php';
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if ($id && $this->serviceModel->delete($id)) {
            $this->redirect('service', 'index', ['success' => 'deleted']);
        }
        $this->redirect('service', 'index', ['error' => 'delete_failed']);
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];
        $name = trim($data['name'] ?? '');
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'El nombre es requerido (máx. 100 caracteres)';
        } elseif ($this->serviceModel->nameExists($name, $excludeId)) {
            $errors['name'] = 'Ya existe un servicio con ese nombre';
        }
        if (!$this->isNumberInRange($data, 'price', 0, 10000)) {
            $errors['price'] = 'El precio debe ser un número entre 0 y 10000';
        }
        if (!$this->isNumberInRange($data, 'duration_minutes', 5, 600)) {
            $errors['duration_minutes'] = 'La duración debe estar entre 5 y 600 minutos';
        }
        if (!in_array($data['status'] ?? '', ['active', 'inactive'], true)) {
            $errors['status'] = 'Estado no válido';
        }
        return $errors;
    }
}

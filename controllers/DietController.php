<?php

/**
 * Controlador de Alimentación - Dieta Semanal
 *
 * Gestiona los planes de alimentación semanales de los miembros
 * y las comidas de cada día (Lunes a Domingo).
 */

require_once __DIR__ . '/../models/DietPlan.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/BaseController.php';

class DietController extends BaseController
{
    private $dietModel;
    private $memberModel;

    public function __construct()
    {
        $this->dietModel = new DietPlan();
        $this->memberModel = new Member();
    }

    public function index(): void
    {
        $plans = $this->dietModel->getAll();
        require __DIR__ . '/../views/diets/index.php';
    }

    /**
     * GET: muestra la semana completa del plan (tabla días x comidas).
     */
    public function show(): void
    {
        $id = $this->intParam($_GET, 'id');
        $plan = $id ? $this->dietModel->getById($id) : false;
        if (!$plan) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }
        $errors = [];
        $old = ['day_of_week' => 1, 'meal_type' => 'breakfast', 'calories' => 0];
        $this->renderShow($plan, $errors, $old);
    }

    public function create(): void
    {
        $errors = [];
        $old = [
            'goal' => 'maintain',
            'daily_calories' => 2000,
            'week_start' => date('Y-m-d', (int) strtotime('monday this week')),
        ];
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/diets/create.php';
    }

    public function store(): void
    {
        $this->requirePostWithCsrf();
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $id = $this->dietModel->create($_POST);
            $this->redirect('diet', 'show', ['id' => $id, 'success' => 'created']);
        }
        $old = $_POST;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/diets/create.php';
    }

    public function edit(): void
    {
        $id = $this->intParam($_GET, 'id');
        $plan = $id ? $this->dietModel->getById($id) : false;
        if (!$plan) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }
        $errors = [];
        $old = $plan;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/diets/edit.php';
    }

    public function update(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if (!$id || !$this->dietModel->getById($id)) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->dietModel->update($id, $_POST);
            $this->redirect('diet', 'show', ['id' => $id, 'success' => 'updated']);
        }
        $old = $_POST;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/diets/edit.php';
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if ($id && $this->dietModel->delete($id)) {
            $this->redirect('diet', 'index', ['success' => 'deleted']);
        }
        $this->redirect('diet', 'index', ['error' => 'delete_failed']);
    }

    /**
     * POST: agrega una comida a un día del plan.
     */
    public function addMeal(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'diet_plan_id');
        $plan = $id ? $this->dietModel->getById($id) : false;
        if (!$plan) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }
        $errors = $this->validateMeal($_POST);
        if (empty($errors)) {
            $this->dietModel->addMeal($id, $_POST);
            $this->redirect('diet', 'show', ['id' => $id, 'success' => 'created']);
        }
        $this->renderShow($plan, $errors, $_POST);
    }

    /**
     * POST: elimina una comida del plan.
     */
    public function deleteMeal(): void
    {
        $this->requirePostWithCsrf();
        $planId = $this->intParam($_POST, 'diet_plan_id');
        $mealId = $this->intParam($_POST, 'meal_id');
        if ($planId && $mealId && $this->dietModel->deleteMeal($planId, $mealId)) {
            $this->redirect('diet', 'show', ['id' => $planId, 'success' => 'deleted']);
        }
        $this->redirect('diet', 'index', ['error' => 'delete_failed']);
    }

    private function renderShow(array $plan, array $errors, array $old): void
    {
        $grid = $this->dietModel->getWeekGrid((int) $plan['id']);
        $totals = $this->dietModel->getDailyTotals((int) $plan['id']);
        $days = DietPlan::DAYS;
        $mealTypes = DietPlan::MEAL_TYPES;
        $goals = DietPlan::GOALS;
        require __DIR__ . '/../views/diets/show.php';
    }

    private function validate(array $data): array
    {
        $errors = [];
        $memberId = $this->intParam($data, 'member_id');
        if ($memberId === null || !$this->memberModel->getById($memberId)) {
            $errors['member_id'] = 'Seleccione un miembro válido';
        }
        $name = trim($data['name'] ?? '');
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'El nombre del plan es requerido';
        }
        if (!array_key_exists($data['goal'] ?? '', DietPlan::GOALS)) {
            $errors['goal'] = 'Objetivo no válido';
        }
        if (!$this->isValidDate($data['week_start'] ?? null)) {
            $errors['week_start'] = 'Fecha no válida';
        } elseif (date('N', (int) strtotime($data['week_start'])) !== '1') {
            $errors['week_start'] = 'La semana debe empezar un lunes';
        }
        if (!$this->isNumberInRange($data, 'daily_calories', 800, 6000)) {
            $errors['daily_calories'] = 'Calorías diarias: entre 800 y 6000';
        }
        return $errors;
    }

    private function validateMeal(array $data): array
    {
        $errors = [];
        if (!$this->isNumberInRange($data, 'day_of_week', 1, 7)) {
            $errors['day_of_week'] = 'Día no válido';
        }
        if (!array_key_exists($data['meal_type'] ?? '', DietPlan::MEAL_TYPES)) {
            $errors['meal_type'] = 'Tipo de comida no válido';
        }
        $description = trim($data['description'] ?? '');
        if ($description === '' || mb_strlen($description) > 255) {
            $errors['description'] = 'La descripción es requerida (máx. 255 caracteres)';
        }
        if (!$this->isNumberInRange($data, 'calories', 0, 3000)) {
            $errors['calories'] = 'Calorías: entre 0 y 3000';
        }
        return $errors;
    }
}

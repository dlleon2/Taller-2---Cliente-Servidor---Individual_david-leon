<?php

/**
 * Controlador de Rutinas de Ejercicios
 *
 * Gestiona las rutinas (CRUD) y los ejercicios de cada rutina.
 * El CLIENTE envía formularios y el SERVIDOR valida y guarda en la BD.
 */

require_once __DIR__ . '/../models/Routine.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/BaseController.php';

class RoutineController extends BaseController
{
    private const LEVELS = ['beginner', 'intermediate', 'advanced'];

    private $routineModel;
    private $memberModel;

    public function __construct()
    {
        $this->routineModel = new Routine();
        $this->memberModel = new Member();
    }

    public function index(): void
    {
        $routines = $this->routineModel->getAll();
        require __DIR__ . '/../views/routines/index.php';
    }

    /**
     * GET: detalle de la rutina con sus ejercicios.
     */
    public function show(): void
    {
        $id = $this->intParam($_GET, 'id');
        $routine = $id ? $this->routineModel->getById($id) : false;
        if (!$routine) {
            $this->redirect('routine', 'index', ['error' => 'not_found']);
        }
        $exercises = $this->routineModel->getExercises($id);
        $errors = [];
        $old = ['day_number' => 1, 'sets' => 3, 'reps' => 12, 'rest_seconds' => 60];
        require __DIR__ . '/../views/routines/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = ['level' => 'beginner', 'days_per_week' => 3];
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/routines/create.php';
    }

    public function store(): void
    {
        $this->requirePostWithCsrf();
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $id = $this->routineModel->create($_POST);
            $this->redirect('routine', 'show', ['id' => $id, 'success' => 'created']);
        }
        $old = $_POST;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/routines/create.php';
    }

    public function edit(): void
    {
        $id = $this->intParam($_GET, 'id');
        $routine = $id ? $this->routineModel->getById($id) : false;
        if (!$routine) {
            $this->redirect('routine', 'index', ['error' => 'not_found']);
        }
        $errors = [];
        $old = $routine;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/routines/edit.php';
    }

    public function update(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if (!$id || !$this->routineModel->getById($id)) {
            $this->redirect('routine', 'index', ['error' => 'not_found']);
        }
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->routineModel->update($id, $_POST);
            $this->redirect('routine', 'show', ['id' => $id, 'success' => 'updated']);
        }
        $old = $_POST;
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/routines/edit.php';
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if ($id && $this->routineModel->delete($id)) {
            $this->redirect('routine', 'index', ['success' => 'deleted']);
        }
        $this->redirect('routine', 'index', ['error' => 'delete_failed']);
    }

    /**
     * POST: agrega un ejercicio a la rutina.
     */
    public function addExercise(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'routine_id');
        $routine = $id ? $this->routineModel->getById($id) : false;
        if (!$routine) {
            $this->redirect('routine', 'index', ['error' => 'not_found']);
        }
        $errors = $this->validateExercise($_POST, (int) $routine['days_per_week']);
        if (empty($errors)) {
            $this->routineModel->addExercise($id, $_POST);
            $this->redirect('routine', 'show', ['id' => $id, 'success' => 'created']);
        }
        $exercises = $this->routineModel->getExercises($id);
        $old = $_POST;
        require __DIR__ . '/../views/routines/show.php';
    }

    /**
     * POST: elimina un ejercicio de la rutina.
     */
    public function deleteExercise(): void
    {
        $this->requirePostWithCsrf();
        $routineId = $this->intParam($_POST, 'routine_id');
        $exerciseId = $this->intParam($_POST, 'exercise_id');
        if ($routineId && $exerciseId && $this->routineModel->deleteExercise($routineId, $exerciseId)) {
            $this->redirect('routine', 'show', ['id' => $routineId, 'success' => 'deleted']);
        }
        $this->redirect('routine', 'index', ['error' => 'delete_failed']);
    }

    private function validate(array $data): array
    {
        $errors = [];
        $name = trim($data['name'] ?? '');
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'El nombre es requerido (máx. 100 caracteres)';
        }
        if (!empty($data['member_id'])) {
            $memberId = $this->intParam($data, 'member_id');
            if ($memberId === null || !$this->memberModel->getById($memberId)) {
                $errors['member_id'] = 'Miembro no válido';
            }
        }
        if (!in_array($data['level'] ?? '', self::LEVELS, true)) {
            $errors['level'] = 'Nivel no válido';
        }
        $objective = trim($data['objective'] ?? '');
        if ($objective === '' || mb_strlen($objective) > 150) {
            $errors['objective'] = 'El objetivo es requerido (máx. 150 caracteres)';
        }
        if (!$this->isNumberInRange($data, 'days_per_week', 1, 7)) {
            $errors['days_per_week'] = 'Debe ser entre 1 y 7 días';
        }
        return $errors;
    }

    private function validateExercise(array $data, int $daysPerWeek): array
    {
        $errors = [];
        $name = trim($data['exercise_name'] ?? '');
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['exercise_name'] = 'El nombre del ejercicio es requerido';
        }
        $group = trim($data['muscle_group'] ?? '');
        if ($group === '' || mb_strlen($group) > 50) {
            $errors['muscle_group'] = 'El grupo muscular es requerido';
        }
        if (!$this->isNumberInRange($data, 'day_number', 1, $daysPerWeek)) {
            $errors['day_number'] = "El día debe estar entre 1 y {$daysPerWeek} (días de la rutina)";
        }
        if (!$this->isNumberInRange($data, 'sets', 1, 20)) {
            $errors['sets'] = 'Series: entre 1 y 20';
        }
        if (!$this->isNumberInRange($data, 'reps', 1, 100)) {
            $errors['reps'] = 'Repeticiones: entre 1 y 100';
        }
        if (!$this->isNumberInRange($data, 'rest_seconds', 0, 600)) {
            $errors['rest_seconds'] = 'Descanso: entre 0 y 600 segundos';
        }
        return $errors;
    }
}

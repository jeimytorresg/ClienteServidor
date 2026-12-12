<?php
/**
 * Controlador de Rutinas de Ejercicios
 *
 * Este controlador maneja las peticiones HTTP del CLIENTE y coordina
 * la comunicación entre la VISTA (cliente) y el MODELO (servidor).
 */

require_once __DIR__ . '/../models/Routine.php';
require_once __DIR__ . '/../models/RoutineExercise.php';
require_once __DIR__ . '/../models/Member.php';

class RoutineController
{
    private const LEVELS = ['beginner', 'intermediate', 'advanced'];
    private const DAYS = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

    private $routineModel;
    private $exerciseModel;
    private $memberModel;

    public function __construct()
    {
        $this->routineModel = new Routine();
        $this->exerciseModel = new RoutineExercise();
        $this->memberModel = new Member();
    }

    /**
     * Maneja la petición GET del CLIENTE para listar rutinas
     */
    public function index()
    {
        // SERVIDOR: Obtiene datos de la base de datos
        $routines = $this->routineModel->getAll();

        // SERVIDOR: Genera respuesta HTML para el CLIENTE
        require_once __DIR__ . '/../views/routines/index.php';
    }

    /**
     * Maneja la petición GET del CLIENTE para ver el detalle de una rutina
     * con sus ejercicios y el formulario para agregar más
     */
    public function show()
    {
        $id = $_GET['id'] ?? null;
        $routine = $id ? $this->routineModel->getById($id) : false;

        if (!$routine) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        $exercises = $this->exerciseModel->getByRoutine($id);
        $days = self::DAYS;
        $errors = [];
        require_once __DIR__ . '/../views/routines/show.php';
    }

    /**
     * Maneja la petición GET del CLIENTE para mostrar formulario de creación
     */
    public function create()
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/create.php';
    }

    /**
     * Maneja la petición POST del CLIENTE para crear una nueva rutina
     */
    public function store()
    {
        // SERVIDOR: Valida datos recibidos del CLIENTE
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            // SERVIDOR: Guarda en base de datos y lleva al CLIENTE al detalle
            $id = $this->routineModel->create($_POST);
            header('Location: /index.php?controller=routine&action=show&id=' . (int) $id . '&success=created');
            exit;
        }

        // SERVIDOR: Devuelve formulario con errores al CLIENTE
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/create.php';
    }

    /**
     * Maneja la petición GET del CLIENTE para mostrar formulario de edición
     */
    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        // SERVIDOR: Obtiene datos de la rutina
        $routine = $this->routineModel->getById($id);

        if (!$routine) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/edit.php';
    }

    /**
     * Maneja la petición POST del CLIENTE para actualizar una rutina
     */
    public function update()
    {
        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        // SERVIDOR: Valida datos del CLIENTE
        $errors = $this->validate($_POST, $id);

        if (empty($errors)) {
            // SERVIDOR: Actualiza en base de datos
            $this->routineModel->update($id, $_POST);

            // SERVIDOR: Redirige al CLIENTE
            header('Location: /index.php?controller=routine&action=index&success=updated');
            exit;
        }

        // SERVIDOR: Devuelve formulario con errores
        $routine = $this->routineModel->getById($id);
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/edit.php';
    }

    /**
     * Maneja la petición GET del CLIENTE para eliminar una rutina
     */
    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            // SERVIDOR: Elimina de la base de datos (ejercicios en cascada)
            $this->routineModel->delete($id);
            header('Location: /index.php?controller=routine&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=routine&action=index&error=delete_failed');
        }
        exit;
    }

    /**
     * Maneja la petición POST del CLIENTE para agregar un ejercicio a una rutina
     */
    public function addExercise()
    {
        $routineId = $_POST['routine_id'] ?? null;
        $routine = $routineId ? $this->routineModel->getById($routineId) : false;

        if (!$routine) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        // SERVIDOR: Valida datos del ejercicio recibidos del CLIENTE
        $errors = $this->validateExercise($_POST);

        if (empty($errors)) {
            $this->exerciseModel->create($routineId, $_POST);
            header('Location: /index.php?controller=routine&action=show&id=' . (int) $routineId . '&success=created');
            exit;
        }

        // SERVIDOR: Devuelve el detalle con errores en el formulario
        $exercises = $this->exerciseModel->getByRoutine($routineId);
        $days = self::DAYS;
        require_once __DIR__ . '/../views/routines/show.php';
    }

    /**
     * Maneja la petición GET del CLIENTE para quitar un ejercicio de una rutina
     */
    public function removeExercise()
    {
        $id = $_GET['id'] ?? null;
        $exercise = $id ? $this->exerciseModel->getById($id) : false;

        if (!$exercise) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        $this->exerciseModel->delete($id);
        header('Location: /index.php?controller=routine&action=show&id=' . (int) $exercise['routine_id'] . '&success=deleted');
        exit;
    }

    /**
     * SERVIDOR: Valida los datos de la rutina recibidos del CLIENTE
     *
     * @param array $data Datos del formulario del CLIENTE
     * @param int|null $excludeId ID a excluir en validación de nombre
     * @return array Errores de validación
     */
    private function validate($data, $excludeId = null)
    {
        $errors = [];

        $name = trim($data['name'] ?? '');
        if ($name === '') {
            $errors['name'] = 'El nombre es requerido';
        } elseif (strlen($name) > 100) {
            $errors['name'] = 'El nombre no puede superar 100 caracteres';
        } elseif ($this->routineModel->nameExists($name, $excludeId)) {
            $errors['name'] = 'Ya existe una rutina con ese nombre';
        }

        if (!in_array($data['level'] ?? '', self::LEVELS, true)) {
            $errors['level'] = 'El nivel no es válido';
        }

        $memberId = $data['member_id'] ?? '';
        if ($memberId !== '' && !$this->memberModel->getById($memberId)) {
            $errors['member_id'] = 'El miembro seleccionado no existe';
        }

        return $errors;
    }

    /**
     * SERVIDOR: Valida los datos de un ejercicio recibidos del CLIENTE
     *
     * @param array $data Datos del formulario del CLIENTE
     * @return array Errores de validación
     */
    private function validateExercise($data)
    {
        $errors = [];

        $name = trim($data['exercise_name'] ?? '');
        if ($name === '') {
            $errors['exercise_name'] = 'El nombre del ejercicio es requerido';
        } elseif (strlen($name) > 100) {
            $errors['exercise_name'] = 'El nombre no puede superar 100 caracteres';
        }

        if (!in_array($data['day_of_week'] ?? '', self::DAYS, true)) {
            $errors['day_of_week'] = 'El día no es válido';
        }

        $sets = filter_var($data['sets'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
        if ($sets === false) {
            $errors['sets'] = 'Las series deben ser un número entre 1 y 20';
        }

        $reps = filter_var($data['reps'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
        if ($reps === false) {
            $errors['reps'] = 'Las repeticiones deben ser un número entre 1 y 100';
        }

        $rest = $data['rest_seconds'] ?? '';
        if ($rest !== '' && filter_var($rest, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 600]]) === false) {
            $errors['rest_seconds'] = 'El descanso debe estar entre 0 y 600 segundos';
        }

        return $errors;
    }
}

<?php
/**
 * Controlador de Casilleros
 *
 * Este controlador maneja las peticiones HTTP del CLIENTE y coordina
 * la comunicación entre la VISTA (cliente) y el MODELO (servidor).
 */

require_once __DIR__ . '/../models/Locker.php';
require_once __DIR__ . '/../models/Member.php';

class LockerController
{
    private const STATUSES = ['available', 'assigned', 'maintenance'];

    private $lockerModel;
    private $memberModel;

    public function __construct()
    {
        $this->lockerModel = new Locker();
        $this->memberModel = new Member();
    }

    /**
     * Maneja la petición GET del CLIENTE para listar casilleros
     */
    public function index()
    {
        // SERVIDOR: Obtiene datos de la base de datos
        $lockers = $this->lockerModel->getAll();

        // SERVIDOR: Genera respuesta HTML para el CLIENTE
        require_once __DIR__ . '/../views/lockers/index.php';
    }

    /**
     * Maneja la petición GET del CLIENTE para mostrar formulario de creación
     */
    public function create()
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/create.php';
    }

    /**
     * Maneja la petición POST del CLIENTE para crear un nuevo casillero
     */
    public function store()
    {
        // SERVIDOR: Valida datos recibidos del CLIENTE
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            // SERVIDOR: Guarda en base de datos
            $this->lockerModel->create($_POST);

            // SERVIDOR: Redirige al CLIENTE a la lista
            header('Location: /index.php?controller=locker&action=index&success=created');
            exit;
        }

        // SERVIDOR: Devuelve formulario con errores al CLIENTE
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/create.php';
    }

    /**
     * Maneja la petición GET del CLIENTE para mostrar formulario de edición
     */
    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }

        // SERVIDOR: Obtiene datos del casillero
        $locker = $this->lockerModel->getById($id);

        if (!$locker) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/edit.php';
    }

    /**
     * Maneja la petición POST del CLIENTE para actualizar un casillero
     */
    public function update()
    {
        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }

        // SERVIDOR: Valida datos del CLIENTE
        $errors = $this->validate($_POST, $id);

        if (empty($errors)) {
            // SERVIDOR: Actualiza en base de datos
            $this->lockerModel->update($id, $_POST);

            // SERVIDOR: Redirige al CLIENTE
            header('Location: /index.php?controller=locker&action=index&success=updated');
            exit;
        }

        // SERVIDOR: Devuelve formulario con errores
        $locker = $this->lockerModel->getById($id);
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/edit.php';
    }

    /**
     * Maneja la petición GET del CLIENTE para liberar un casillero asignado
     */
    public function release()
    {
        $id = $_GET['id'] ?? null;

        if ($id && $this->lockerModel->getById($id)) {
            // SERVIDOR: Deja el casillero disponible y sin miembro
            $this->lockerModel->release($id);
            header('Location: /index.php?controller=locker&action=index&success=updated');
        } else {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
        }
        exit;
    }

    /**
     * Maneja la petición GET del CLIENTE para eliminar un casillero
     */
    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            // SERVIDOR: Elimina de la base de datos
            $this->lockerModel->delete($id);
            header('Location: /index.php?controller=locker&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=locker&action=index&error=delete_failed');
        }
        exit;
    }

    /**
     * SERVIDOR: Valida los datos recibidos del CLIENTE
     *
     * @param array $data Datos del formulario del CLIENTE
     * @param int|null $excludeId ID a excluir en validación de número
     * @return array Errores de validación
     */
    private function validate($data, $excludeId = null)
    {
        $errors = [];

        $number = trim($data['number'] ?? '');
        if ($number === '') {
            $errors['number'] = 'El número de casillero es requerido';
        } elseif (strlen($number) > 20) {
            $errors['number'] = 'El número no puede superar 20 caracteres';
        } elseif ($this->lockerModel->numberExists($number, $excludeId)) {
            $errors['number'] = 'El número de casillero ya existe';
        }

        $status = $data['status'] ?? '';
        if (!in_array($status, self::STATUSES, true)) {
            $errors['status'] = 'El estado no es válido';
        } elseif ($status === 'assigned') {
            $memberId = $data['member_id'] ?? '';
            if ($memberId === '') {
                $errors['member_id'] = 'Debe seleccionar un miembro para asignar el casillero';
            } elseif (!$this->memberModel->getById($memberId)) {
                $errors['member_id'] = 'El miembro seleccionado no existe';
            } elseif ($this->lockerModel->memberHasLocker($memberId, $excludeId)) {
                $errors['member_id'] = 'El miembro ya tiene un casillero asignado';
            }
        }

        return $errors;
    }
}

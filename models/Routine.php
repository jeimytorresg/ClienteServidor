<?php
/**
 * Modelo de Rutina
 *
 * Este modelo representa la capa de acceso a datos para las rutinas de ejercicios.
 * Se ejecuta en el SERVIDOR y se comunica con la base de datos.
 */

require_once __DIR__ . '/../config/database.php';

class Routine
{
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todas las rutinas (con miembro asignado y cantidad de ejercicios)
     *
     * @return array Lista de rutinas
     */
    public function getAll()
    {
        $sql = "SELECT r.*, m.name AS member_name,
                       (SELECT COUNT(*) FROM routine_exercises e WHERE e.routine_id = r.id) AS exercise_count
                FROM routines r
                LEFT JOIN members m ON m.id = r.member_id
                ORDER BY r.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una rutina por ID desde el SERVIDOR
     *
     * @param int $id ID de la rutina
     * @return array|false Datos de la rutina o false si no existe
     */
    public function getById($id)
    {
        $sql = "SELECT r.*, m.name AS member_name
                FROM routines r
                LEFT JOIN members m ON m.id = r.member_id
                WHERE r.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea una nueva rutina en el SERVIDOR de base de datos
     *
     * @param array $data Datos de la rutina
     * @return int ID de la rutina creada
     */
    public function create($data)
    {
        $sql = "INSERT INTO routines (name, description, level, goal, member_id)
                VALUES (:name, :description, :level, :goal, :member_id)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->buildParams($data));
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza una rutina existente en el SERVIDOR
     *
     * @param int $id ID de la rutina
     * @param array $data Datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function update($id, $data)
    {
        $sql = "UPDATE routines
                SET name = :name, description = :description, level = :level,
                    goal = :goal, member_id = :member_id
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $params = $this->buildParams($data);
        $params['id'] = $id;
        return $stmt->execute($params);
    }

    /**
     * Elimina una rutina (sus ejercicios se eliminan en cascada)
     *
     * @param int $id ID de la rutina
     * @return bool True si se eliminó correctamente
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM routines WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica si un nombre de rutina ya existe
     *
     * @param string $name Nombre a verificar
     * @param int|null $excludeId ID a excluir de la verificación (para edición)
     * @return bool True si el nombre existe
     */
    public function nameExists($name, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM routines WHERE name = :name";
        $params = ['name' => $name];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Normaliza los datos del formulario para las consultas preparadas
     *
     * @param array $data Datos del formulario
     * @return array Parámetros para la consulta
     */
    private function buildParams($data)
    {
        return [
            'name' => trim($data['name']),
            'description' => ($data['description'] ?? '') !== '' ? $data['description'] : null,
            'level' => $data['level'] ?? 'beginner',
            'goal' => ($data['goal'] ?? '') !== '' ? $data['goal'] : null,
            'member_id' => ($data['member_id'] ?? '') !== '' ? $data['member_id'] : null,
        ];
    }
}

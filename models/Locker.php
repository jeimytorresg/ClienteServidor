<?php
/**
 * Modelo de Casillero
 *
 * Este modelo representa la capa de acceso a datos para los casilleros.
 * Se ejecuta en el SERVIDOR y se comunica con la base de datos.
 */

require_once __DIR__ . '/../config/database.php';

class Locker
{
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todos los casilleros (con el nombre del miembro asignado)
     *
     * @return array Lista de casilleros
     */
    public function getAll()
    {
        $sql = "SELECT l.*, m.name AS member_name
                FROM lockers l
                LEFT JOIN members m ON m.id = l.member_id
                ORDER BY l.number ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un casillero por ID desde el SERVIDOR
     *
     * @param int $id ID del casillero
     * @return array|false Datos del casillero o false si no existe
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM lockers WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo casillero en el SERVIDOR de base de datos
     *
     * @param array $data Datos del casillero
     * @return int ID del casillero creado
     */
    public function create($data)
    {
        $sql = "INSERT INTO lockers (number, location, status, member_id, assigned_date, notes)
                VALUES (:number, :location, :status, :member_id, :assigned_date, :notes)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->buildParams($data));
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un casillero existente en el SERVIDOR
     *
     * @param int $id ID del casillero
     * @param array $data Datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function update($id, $data)
    {
        $sql = "UPDATE lockers
                SET number = :number, location = :location, status = :status,
                    member_id = :member_id, assigned_date = :assigned_date, notes = :notes
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $params = $this->buildParams($data);
        $params['id'] = $id;
        return $stmt->execute($params);
    }

    /**
     * Libera un casillero (queda disponible y sin miembro)
     *
     * @param int $id ID del casillero
     * @return bool True si se liberó correctamente
     */
    public function release($id)
    {
        $sql = "UPDATE lockers
                SET status = 'available', member_id = NULL, assigned_date = NULL
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Elimina un casillero del SERVIDOR de base de datos
     *
     * @param int $id ID del casillero
     * @return bool True si se eliminó correctamente
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM lockers WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica si un número de casillero ya existe
     *
     * @param string $number Número a verificar
     * @param int|null $excludeId ID a excluir de la verificación (para edición)
     * @return bool True si el número existe
     */
    public function numberExists($number, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM lockers WHERE number = :number";
        $params = ['number' => $number];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Verifica si un miembro ya tiene un casillero asignado
     *
     * @param int $memberId ID del miembro
     * @param int|null $excludeId ID de casillero a excluir (para edición)
     * @return bool True si el miembro ya tiene casillero
     */
    public function memberHasLocker($memberId, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM lockers WHERE member_id = :member_id";
        $params = ['member_id' => $memberId];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Normaliza los datos del formulario para las consultas preparadas.
     * Solo un casillero "assigned" conserva miembro y fecha de asignación.
     *
     * @param array $data Datos del formulario
     * @return array Parámetros para la consulta
     */
    private function buildParams($data)
    {
        $status = $data['status'] ?? 'available';
        $assigned = $status === 'assigned';

        return [
            'number' => trim($data['number']),
            'location' => ($data['location'] ?? '') !== '' ? $data['location'] : null,
            'status' => $status,
            'member_id' => $assigned ? $data['member_id'] : null,
            'assigned_date' => $assigned ? (($data['assigned_date'] ?? '') ?: date('Y-m-d')) : null,
            'notes' => ($data['notes'] ?? '') !== '' ? $data['notes'] : null,
        ];
    }
}

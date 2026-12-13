<?php
/**
 * Modelo de Ejercicio de Rutina
 *
 * Representa cada ejercicio (series, repeticiones, descanso, día) que
 * pertenece a una rutina. Se ejecuta en el SERVIDOR.
 */

require_once __DIR__ . '/../config/database.php';

class RoutineExercise
{
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene los ejercicios de una rutina
     *
     * @param int $routineId ID de la rutina
     * @return array Lista de ejercicios
     */
    public function getByRoutine($routineId)
    {
        $sql = "SELECT * FROM routine_exercises
                WHERE routine_id = :routine_id
                ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['routine_id' => $routineId]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un ejercicio por ID
     *
     * @param int $id ID del ejercicio
     * @return array|false Datos del ejercicio o false si no existe
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM routine_exercises WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Agrega un ejercicio a una rutina
     *
     * @param int $routineId ID de la rutina
     * @param array $data Datos del ejercicio
     * @return int ID del ejercicio creado
     */
    public function create($routineId, $data)
    {
        $sql = "INSERT INTO routine_exercises
                    (routine_id, exercise_name, day_of_week, sets, reps, rest_seconds, notes)
                VALUES
                    (:routine_id, :exercise_name, :day_of_week, :sets, :reps, :rest_seconds, :notes)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'routine_id' => $routineId,
            'exercise_name' => trim($data['exercise_name']),
            'day_of_week' => $data['day_of_week'],
            'sets' => (int) $data['sets'],
            'reps' => (int) $data['reps'],
            'rest_seconds' => ($data['rest_seconds'] ?? '') !== '' ? (int) $data['rest_seconds'] : 60,
            'notes' => ($data['notes'] ?? '') !== '' ? $data['notes'] : null,
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Elimina un ejercicio de una rutina
     *
     * @param int $id ID del ejercicio
     * @return bool True si se eliminó correctamente
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM routine_exercises WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

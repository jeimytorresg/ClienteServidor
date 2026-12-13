<?php
/**
 * Vista: Detalle de Rutina
 *
 * CLIENTE: Muestra la rutina con sus ejercicios y permite agregar más.
 */

require_once __DIR__ . '/../layouts/header.php';

$levelLabels = [
    'beginner' => 'Principiante',
    'intermediate' => 'Intermedio',
    'advanced' => 'Avanzado'
];
// Si el POST falló la validación se conservan los valores enviados
$values = $_POST;
?>

<h2>Rutina: <?php echo htmlspecialchars($routine['name']); ?></h2>

<p>
    <strong>Nivel:</strong> <?php echo htmlspecialchars($levelLabels[$routine['level']] ?? $routine['level']); ?> |
    <strong>Objetivo:</strong> <?php echo htmlspecialchars($routine['goal'] ?? '-'); ?> |
    <strong>Miembro:</strong> <?php echo htmlspecialchars($routine['member_name'] ?? 'General'); ?>
</p>
<?php if (!empty($routine['description'])): ?>
    <p><?php echo htmlspecialchars($routine['description']); ?></p>
<?php endif; ?>

<table class="table">
    <thead>
        <tr>
            <th>Día</th>
            <th>Ejercicio</th>
            <th>Series</th>
            <th>Repeticiones</th>
            <th>Descanso (s)</th>
            <th>Notas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($exercises)): ?>
            <tr>
                <td colspan="7" class="text-center">Esta rutina aún no tiene ejercicios</td>
            </tr>
        <?php else: ?>
            <?php foreach ($exercises as $exercise): ?>
                <tr>
                    <td><?php echo htmlspecialchars($exercise['day_of_week']); ?></td>
                    <td><?php echo htmlspecialchars($exercise['exercise_name']); ?></td>
                    <td><?php echo (int) $exercise['sets']; ?></td>
                    <td><?php echo (int) $exercise['reps']; ?></td>
                    <td><?php echo (int) $exercise['rest_seconds']; ?></td>
                    <td><?php echo htmlspecialchars($exercise['notes'] ?? '-'); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=routine&action=removeExercise&id=<?php echo (int) $exercise['id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Quitar este ejercicio de la rutina?')">Quitar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<h3>Agregar ejercicio</h3>

<!-- CLIENTE: Formulario que envía el ejercicio al SERVIDOR mediante POST -->
<form method="POST" action="/index.php?controller=routine&action=addExercise" class="form">
    <input type="hidden" name="routine_id" value="<?php echo (int) $routine['id']; ?>">

    <div class="form-group">
        <label for="exercise_name">Ejercicio *</label>
        <input type="text" id="exercise_name" name="exercise_name" required maxlength="100"
               value="<?php echo htmlspecialchars($values['exercise_name'] ?? ''); ?>"
               class="<?php echo isset($errors['exercise_name']) ? 'error' : ''; ?>">
        <?php if (isset($errors['exercise_name'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['exercise_name']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="day_of_week">Día *</label>
        <select id="day_of_week" name="day_of_week" required class="<?php echo isset($errors['day_of_week']) ? 'error' : ''; ?>">
            <?php foreach ($days as $day): ?>
                <option value="<?php echo $day; ?>" <?php echo ($values['day_of_week'] ?? '') === $day ? 'selected' : ''; ?>>
                    <?php echo $day; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['day_of_week'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['day_of_week']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="sets">Series *</label>
        <input type="number" id="sets" name="sets" required min="1" max="20"
               value="<?php echo htmlspecialchars($values['sets'] ?? '3'); ?>"
               class="<?php echo isset($errors['sets']) ? 'error' : ''; ?>">
        <?php if (isset($errors['sets'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['sets']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="reps">Repeticiones *</label>
        <input type="number" id="reps" name="reps" required min="1" max="100"
               value="<?php echo htmlspecialchars($values['reps'] ?? '10'); ?>"
               class="<?php echo isset($errors['reps']) ? 'error' : ''; ?>">
        <?php if (isset($errors['reps'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['reps']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="rest_seconds">Descanso (segundos)</label>
        <input type="number" id="rest_seconds" name="rest_seconds" min="0" max="600"
               value="<?php echo htmlspecialchars($values['rest_seconds'] ?? '60'); ?>"
               class="<?php echo isset($errors['rest_seconds']) ? 'error' : ''; ?>">
        <?php if (isset($errors['rest_seconds'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['rest_seconds']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <input type="text" id="notes" name="notes"
               value="<?php echo htmlspecialchars($values['notes'] ?? ''); ?>">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Agregar</button>
        <a href="/index.php?controller=routine&action=index" class="btn btn-secondary">Volver</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php
/**
 * Vista: Lista de Rutinas
 *
 * CLIENTE: Esta vista se renderiza en el navegador del usuario.
 * Muestra los datos que el SERVIDOR envió después de procesar la petición.
 */

require_once __DIR__ . '/../layouts/header.php';

$levelLabels = [
    'beginner' => 'Principiante',
    'intermediate' => 'Intermedio',
    'advanced' => 'Avanzado'
];
?>

<h2>Gestión de Rutinas de Ejercicios</h2>

<div class="actions">
    <a href="/index.php?controller=routine&action=create" class="btn btn-primary">➕ Nueva Rutina</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nivel</th>
            <th>Objetivo</th>
            <th>Miembro</th>
            <th>Ejercicios</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($routines)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay rutinas registradas</td>
            </tr>
        <?php else: ?>
            <?php foreach ($routines as $routine): ?>
                <tr>
                    <td><?php echo htmlspecialchars($routine['id']); ?></td>
                    <td><?php echo htmlspecialchars($routine['name']); ?></td>
                    <td><?php echo htmlspecialchars($levelLabels[$routine['level']] ?? $routine['level']); ?></td>
                    <td><?php echo htmlspecialchars($routine['goal'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($routine['member_name'] ?? 'General'); ?></td>
                    <td><?php echo (int) $routine['exercise_count']; ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=routine&action=show&id=<?php echo (int) $routine['id']; ?>" class="btn btn-sm btn-primary">Ejercicios</a>
                        <a href="/index.php?controller=routine&action=edit&id=<?php echo (int) $routine['id']; ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=routine&action=delete&id=<?php echo (int) $routine['id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar esta rutina y sus ejercicios?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

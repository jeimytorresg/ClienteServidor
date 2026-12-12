<?php
/**
 * Vista: Lista de Casilleros
 *
 * CLIENTE: Esta vista se renderiza en el navegador del usuario.
 * Muestra los datos que el SERVIDOR envió después de procesar la petición.
 */

require_once __DIR__ . '/../layouts/header.php';

$statusLabels = [
    'available' => 'Disponible',
    'assigned' => 'Asignado',
    'maintenance' => 'Mantenimiento'
];
$statusBadges = [
    'available' => 'success',
    'assigned' => 'warning',
    'maintenance' => 'warning'
];
?>

<h2>Gestión de Casilleros</h2>

<!-- CLIENTE: Botón que envía petición GET al SERVIDOR -->
<div class="actions">
    <a href="/index.php?controller=locker&action=create" class="btn btn-primary">➕ Nuevo Casillero</a>
</div>

<!-- CLIENTE: Tabla que muestra datos recibidos del SERVIDOR -->
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Número</th>
            <th>Ubicación</th>
            <th>Estado</th>
            <th>Miembro</th>
            <th>Fecha Asignación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($lockers)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay casilleros registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($lockers as $locker): ?>
                <tr>
                    <td><?php echo htmlspecialchars($locker['id']); ?></td>
                    <td><?php echo htmlspecialchars($locker['number']); ?></td>
                    <td><?php echo htmlspecialchars($locker['location'] ?? '-'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $statusBadges[$locker['status']] ?? 'warning'; ?>">
                            <?php echo htmlspecialchars($statusLabels[$locker['status']] ?? $locker['status']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($locker['member_name'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($locker['assigned_date'] ?? '-'); ?></td>
                    <td class="actions-cell">
                        <!-- CLIENTE: Enlaces que envían peticiones al SERVIDOR -->
                        <a href="/index.php?controller=locker&action=edit&id=<?php echo (int) $locker['id']; ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <?php if ($locker['status'] === 'assigned'): ?>
                            <a href="/index.php?controller=locker&action=release&id=<?php echo (int) $locker['id']; ?>"
                               class="btn btn-sm btn-secondary"
                               onclick="return confirm('¿Liberar este casillero?')">Liberar</a>
                        <?php endif; ?>
                        <a href="/index.php?controller=locker&action=delete&id=<?php echo (int) $locker['id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este casillero?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

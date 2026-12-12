<?php
/**
 * Parcial: Campos del formulario de Casillero
 *
 * Espera $values (array con los valores actuales), $errors y $members.
 */
?>
<div class="form-group">
    <label for="number">Número *</label>
    <input type="text" id="number" name="number" required maxlength="20"
           value="<?php echo htmlspecialchars($values['number'] ?? ''); ?>"
           class="<?php echo isset($errors['number']) ? 'error' : ''; ?>">
    <?php if (isset($errors['number'])): ?>
        <span class="error-message"><?php echo htmlspecialchars($errors['number']); ?></span>
    <?php endif; ?>
</div>

<div class="form-group">
    <label for="location">Ubicación</label>
    <input type="text" id="location" name="location" maxlength="100"
           value="<?php echo htmlspecialchars($values['location'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="status">Estado *</label>
    <?php $currentStatus = $values['status'] ?? 'available'; ?>
    <select id="status" name="status" required
            class="<?php echo isset($errors['status']) ? 'error' : ''; ?>">
        <option value="available" <?php echo $currentStatus === 'available' ? 'selected' : ''; ?>>Disponible</option>
        <option value="assigned" <?php echo $currentStatus === 'assigned' ? 'selected' : ''; ?>>Asignado</option>
        <option value="maintenance" <?php echo $currentStatus === 'maintenance' ? 'selected' : ''; ?>>Mantenimiento</option>
    </select>
    <?php if (isset($errors['status'])): ?>
        <span class="error-message"><?php echo htmlspecialchars($errors['status']); ?></span>
    <?php endif; ?>
</div>

<div class="form-group">
    <label for="member_id">Miembro (solo si está Asignado)</label>
    <select id="member_id" name="member_id"
            class="<?php echo isset($errors['member_id']) ? 'error' : ''; ?>">
        <option value="">-- Sin asignar --</option>
        <?php foreach ($members as $member): ?>
            <option value="<?php echo (int) $member['id']; ?>"
                <?php echo (string) ($values['member_id'] ?? '') === (string) $member['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($member['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['member_id'])): ?>
        <span class="error-message"><?php echo htmlspecialchars($errors['member_id']); ?></span>
    <?php endif; ?>
</div>

<div class="form-group">
    <label for="assigned_date">Fecha de Asignación</label>
    <input type="date" id="assigned_date" name="assigned_date"
           value="<?php echo htmlspecialchars($values['assigned_date'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="notes">Notas</label>
    <textarea id="notes" name="notes" rows="3"><?php echo htmlspecialchars($values['notes'] ?? ''); ?></textarea>
</div>

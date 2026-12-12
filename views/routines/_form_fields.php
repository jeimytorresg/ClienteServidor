<?php
/**
 * Parcial: Campos del formulario de Rutina
 *
 * Espera $values (valores actuales), $errors y $members.
 */
$levelLabels = [
    'beginner' => 'Principiante',
    'intermediate' => 'Intermedio',
    'advanced' => 'Avanzado'
];
$currentLevel = $values['level'] ?? 'beginner';
?>
<div class="form-group">
    <label for="name">Nombre *</label>
    <input type="text" id="name" name="name" required maxlength="100"
           value="<?php echo htmlspecialchars($values['name'] ?? ''); ?>"
           class="<?php echo isset($errors['name']) ? 'error' : ''; ?>">
    <?php if (isset($errors['name'])): ?>
        <span class="error-message"><?php echo htmlspecialchars($errors['name']); ?></span>
    <?php endif; ?>
</div>

<div class="form-group">
    <label for="level">Nivel *</label>
    <select id="level" name="level" required class="<?php echo isset($errors['level']) ? 'error' : ''; ?>">
        <?php foreach ($levelLabels as $value => $label): ?>
            <option value="<?php echo $value; ?>" <?php echo $currentLevel === $value ? 'selected' : ''; ?>>
                <?php echo $label; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['level'])): ?>
        <span class="error-message"><?php echo htmlspecialchars($errors['level']); ?></span>
    <?php endif; ?>
</div>

<div class="form-group">
    <label for="goal">Objetivo</label>
    <input type="text" id="goal" name="goal" maxlength="100"
           value="<?php echo htmlspecialchars($values['goal'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="member_id">Miembro asignado</label>
    <select id="member_id" name="member_id" class="<?php echo isset($errors['member_id']) ? 'error' : ''; ?>">
        <option value="">-- Rutina general --</option>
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
    <label for="description">Descripción</label>
    <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($values['description'] ?? ''); ?></textarea>
</div>

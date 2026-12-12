<?php
/**
 * Vista: Editar Casillero
 *
 * CLIENTE: Formulario que muestra datos del SERVIDOR y permite editarlos
 */

require_once __DIR__ . '/../layouts/header.php';
// Si el POST falló la validación se conservan los valores enviados
$values = !empty($_POST) ? $_POST : $locker;
?>

<h2>Editar Casillero</h2>

<!-- CLIENTE: Formulario que envía datos actualizados al SERVIDOR -->
<form method="POST" action="/index.php?controller=locker&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo (int) $locker['id']; ?>">

    <?php require __DIR__ . '/_form_fields.php'; ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/index.php?controller=locker&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

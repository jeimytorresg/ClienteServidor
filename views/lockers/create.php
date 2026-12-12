<?php
/**
 * Vista: Crear Casillero
 *
 * CLIENTE: Formulario que captura datos del usuario y los envía al SERVIDOR
 */

require_once __DIR__ . '/../layouts/header.php';
$values = $_POST;
?>

<h2>Nuevo Casillero</h2>

<!-- CLIENTE: Formulario que envía datos al SERVIDOR mediante POST -->
<form method="POST" action="/index.php?controller=locker&action=store" class="form">
    <?php require __DIR__ . '/_form_fields.php'; ?>

    <div class="form-actions">
        <!-- CLIENTE: Botón que envía datos al SERVIDOR -->
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=locker&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

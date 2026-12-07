<h1><?= empty($rol['id_rol']) ? 'Nuevo rol' : 'Editar rol' ?></h1>

<?php foreach ($errores as $err): ?>
    <div class="alerta error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" action="<?= url('rol', 'guardar') ?>" class="tarjeta">
    <input type="hidden" name="id_rol" value="<?= e($rol['id_rol'] ?? 0) ?>">

    <label>Nombre
        <input type="text" name="nombre" value="<?= e($rol['nombre'] ?? '') ?>" required>
    </label>
    <label>Descripción
        <input type="text" name="descripcion" value="<?= e($rol['descripcion'] ?? '') ?>">
    </label>

    <fieldset>
        <legend>Permisos del rol</legend>
        <?php foreach ($permisos as $p): ?>
            <label class="casilla">
                <input type="checkbox" name="permisos[]" value="<?= e($p['id_permiso']) ?>"
                    <?= in_array($p['id_permiso'], $marcados) ? 'checked' : '' ?>>
                <?= e($p['descripcion']) ?> <small>(<?= e($p['codigo']) ?>)</small>
            </label>
        <?php endforeach; ?>
    </fieldset>

    <button type="submit">Guardar</button>
    <a href="<?= url('rol') ?>">Cancelar</a>
</form>
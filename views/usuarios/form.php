<?php $esNuevo = empty($usuario['id_usuario']); ?>
<h1><?= $esNuevo ? 'Nuevo usuario' : 'Editar usuario' ?></h1>

<?php foreach ($errores as $err): ?>
    <div class="alerta error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" action="<?= url('usuario', 'guardar') ?>" class="tarjeta">
    <input type="hidden" name="id_usuario" value="<?= e($usuario['id_usuario'] ?? 0) ?>">

    <label>Nombre
        <input type="text" name="nombre" value="<?= e($usuario['nombre'] ?? '') ?>" required>
    </label>
    <label>Correo
        <input type="email" name="email" value="<?= e($usuario['email'] ?? '') ?>" required>
    </label>
    <label>Contraseña <?= $esNuevo ? '' : '(dejar en blanco para no cambiarla)' ?>
        <input type="password" name="password" <?= $esNuevo ? 'required' : '' ?>>
    </label>
    <label>Rol
        <select name="id_rol" required>
            <option value="">Seleccione...</option>
            <?php foreach ($roles as $r): ?>
                <option value="<?= e($r['id_rol']) ?>"
                    <?= ($usuario['id_rol'] ?? 0) == $r['id_rol'] ? 'selected' : '' ?>>
                    <?= e($r['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="casilla">
        <input type="checkbox" name="activo" <?= ($usuario['activo'] ?? 1) ? 'checked' : '' ?>>
        Usuario activo
    </label>

    <button type="submit">Guardar</button>
    <a href="<?= url('usuario') ?>">Cancelar</a>
</form>
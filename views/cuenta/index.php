<h1>Mi cuenta</h1>

<?php foreach ($errores as $error): ?>
    <div class="alerta error"><?= e($error) ?></div>
<?php endforeach; ?>

<form method="post" action="<?= e(url('cuenta', 'guardar')) ?>">
    <p><label>Nombre<br>
        <input type="text" name="nombre" value="<?= e($nombre) ?>" maxlength="100" required></label></p>
    <p><label>Correo<br>
        <input type="email" name="email" value="<?= e($email) ?>" maxlength="120" required></label></p>
    <p><label>Nueva contraseña (déjala vacía para no cambiarla)<br>
        <input type="password" name="clave" minlength="8"></label></p>
    <p><label>Repite la nueva contraseña<br>
        <input type="password" name="clave2" minlength="8"></label></p>
    <p><label>Contraseña actual (para confirmar los cambios)<br>
        <input type="password" name="clave_actual" required></label></p>
    <p><button type="submit">Guardar cambios</button></p>
</form>

<?php if ($esCliente): ?>
    <h2>Eliminar mi cuenta</h2>
    <p>Esta acción no se puede deshacer.</p>
    <form method="post" action="<?= e(url('cuenta', 'eliminar')) ?>"
          onsubmit="return confirm('¿Seguro que quieres eliminar tu cuenta?');">
        <p><label>Contraseña actual<br>
            <input type="password" name="clave_actual" required></label></p>
        <p><button type="submit">Eliminar mi cuenta</button></p>
    </form>
<?php endif; ?>
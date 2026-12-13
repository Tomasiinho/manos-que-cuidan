<h1>Crear cuenta</h1>

<?php foreach ($errores as $error): ?>
    <div class="alerta error"><?= e($error) ?></div>
<?php endforeach; ?>

<form method="post" action="<?= e(url('cuenta', 'registro')) ?>">
    <p><label>Nombre<br>
        <input type="text" name="nombre" value="<?= e($nombre) ?>" maxlength="100" required></label></p>
    <p><label>Correo<br>
        <input type="email" name="email" value="<?= e($email) ?>" maxlength="120" required></label></p>
    <p><label>Contraseña (mínimo 8 caracteres)<br>
        <input type="password" name="clave" minlength="8" required></label></p>
    <p><label>Repite la contraseña<br>
        <input type="password" name="clave2" minlength="8" required></label></p>
    <p><button type="submit">Crear cuenta</button></p>
</form>

<p>¿Ya tienes cuenta? <button type="submit"><a style="color: inherit; text-decoration: none;" href="<?= e(url('auth', 'login')) ?>">Inicia sesión</a></button></p>
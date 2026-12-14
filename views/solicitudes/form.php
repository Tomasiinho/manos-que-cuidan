<h1>Únete como socia</h1>
<p>Revisa tus datos y envía la solicitud. La administración la revisará.</p>

<?php foreach ($errores as $er): ?>
    <div class="alerta error"><?= e($er) ?></div>
<?php endforeach; ?>

<form method="post" action="<?= e(url('solicitud', 'enviar')) ?>">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <p><label>Nombre<br>
        <input type="text" name="nombre" maxlength="100" required value="<?= e($datos['nombre']) ?>"></label></p>
    <p><label>Correo<br>
        <input type="email" name="email" maxlength="120" required value="<?= e($datos['email']) ?>"></label></p>
    <p><label>Teléfono<br>
        <input type="text" name="telefono" maxlength="20" required value="<?= e($datos['telefono']) ?>"></label></p>
    <p>
        <button type="submit">Enviar solicitud</button>
        <a href="<?= e(url('home')) ?>">Cancelar</a>
    </p>
</form>
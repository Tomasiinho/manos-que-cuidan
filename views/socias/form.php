<?php $id = (int) ($socia['id_socia'] ?? 0); ?>

<h1><?= $id > 0 ? 'Editar socia' : 'Nueva socia' ?></h1>

<?php if ($errores): ?>
    <ul>
        <?php foreach ($errores as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= e(url('socia', 'guardar')) ?>">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">

    <p>
        <label for="nombre">Nombre</label><br>
        <input type="text" id="nombre" name="nombre" required
               value="<?= e((string) ($socia['nombre'] ?? '')) ?>">
    </p>

    <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email"
               value="<?= e((string) ($socia['email'] ?? '')) ?>">
    </p>

    <p>
        <label for="telefono">Teléfono</label><br>
        <input type="text" id="telefono" name="telefono"
               value="<?= e((string) ($socia['telefono'] ?? '')) ?>">
    </p>

    <button type="submit">Guardar</button>
    <a href="<?= e(url('socia')) ?>">Cancelar</a>
</form>
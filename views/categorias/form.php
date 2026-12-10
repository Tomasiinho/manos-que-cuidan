<?php $id = (int) ($categoria['id_categoria'] ?? 0); ?>

<h1><?= $id > 0 ? 'Editar categoría' : 'Nueva categoría' ?></h1>

<?php if (!empty($errores)): ?>
    <ul style="color:red">
        <?php foreach ($errores as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= e(url('categoria', 'guardar')) ?>">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="id" value="<?= e($id) ?>">

    <p>
        <label for="nombre">Nombre</label><br>
        <input type="text" id="nombre" name="nombre" required
               value="<?= e($categoria['nombre'] ?? '') ?>">
    </p>

    <button type="submit">Guardar</button>
    <a href="<?= e(url('categoria')) ?>">Cancelar</a>
</form>
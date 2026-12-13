<?php $id = (int) ($producto['id_producto'] ?? 0); ?>

<h1><?= $id > 0 ? 'Editar producto' : 'Nuevo producto' ?></h1>

<?php if ($errores): ?>
    <ul>
        <?php foreach ($errores as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= e(url('producto', 'guardar')) ?>">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">

    <p>
        <label for="nombre">Nombre</label><br>
        <input type="text" id="nombre" name="nombre" required
               value="<?= e((string) ($producto['nombre'] ?? '')) ?>">
    </p>

    <p>
        <label for="precio">Precio</label><br>
        <input type="number" id="precio" name="precio" step="0.01" min="0" required
               value="<?= e((string) ($producto['precio'] ?? '')) ?>">
    </p>

    <p>
        <label for="stock">Stock</label><br>
        <input type="number" id="stock" name="stock" step="1" min="0" required
               value="<?= e((string) ($producto['stock'] ?? '0')) ?>">
    </p>

    <p>
        <label for="id_categoria">Categoría</label><br>
        <select id="id_categoria" name="id_categoria" required>
            <option value="">-- Elige una categoría --</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= (int) $c['id_categoria'] ?>"
                    <?= (string) ($producto['id_categoria'] ?? '') === (string) $c['id_categoria'] ? 'selected' : '' ?>>
                    <?= e($c['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="id_socia">Socia</label><br>
        <select id="id_socia" name="id_socia" required>
            <option value="">-- Elige una socia --</option>
            <?php foreach ($socias as $s): ?>
                <option value="<?= (int) $s['id_socia'] ?>"
                    <?= (string) ($producto['id_socia'] ?? '') === (string) $s['id_socia'] ? 'selected' : '' ?>>
                    <?= e($s['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <button type="submit">Guardar</button>
    <a href="<?= e(url('producto')) ?>">Cancelar</a>
</form>
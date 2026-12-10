<h1>Categorías</h1>

<p><a href="<?= e(url('categoria', 'form')) ?>">Nueva categoría</a></p>

<?php if (empty($categorias)): ?>
    <p>No hay categorías registradas.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $cat): ?>
                <tr>
                    <td><?= e($cat['id_categoria']) ?></td>
                    <td><?= e($cat['nombre']) ?></td>
                    <td>
                        <a href="<?= e(url('categoria', 'form', ['id' => $cat['id_categoria']])) ?>">Editar</a>

                        <form method="post" action="<?= e(url('categoria', 'eliminar')) ?>"
                              style="display:inline"
                              onsubmit="return confirm('¿Eliminar esta categoría?');">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="id" value="<?= e($cat['id_categoria']) ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
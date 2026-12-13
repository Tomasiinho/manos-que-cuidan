<h1>Productos</h1>

<p><a href="<?= e(url('producto', 'form')) ?>">Nuevo producto</a></p>

<?php if (!$productos): ?>
    <p>No hay productos registrados.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Categoría</th>
                <th>Socia</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?= e($p['nombre']) ?></td>
                    <td><?= e(number_format((float) $p['precio'], 2)) ?></td>
                    <td><?= e((string) $p['stock']) ?></td>
                    <td><?= e($p['categoria']) ?></td>
                    <td><?= e($p['socia'] ?? '') ?></td>
                    <td>
                        <a href="<?= e(url('producto', 'form')) ?>&id=<?= (int) $p['id_producto'] ?>">Editar</a>

                        <form method="post" action="<?= e(url('producto', 'eliminar')) ?>" style="display:inline"
                                onsubmit="return confirm('¿Eliminar este producto?');">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int) $p['id_producto'] ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
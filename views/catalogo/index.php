<h1>Nuestros productos</h1>

<p>
    <a href="<?= e(url('catalogo')) ?>">Todas</a>
    <?php foreach ($categorias as $c): ?>
        | <a href="<?= e(url('catalogo')) ?>&categoria=<?= (int) $c['id_categoria'] ?>">
            <?php if ($categoriaActual === (int) $c['id_categoria']): ?>
                <strong><?= e($c['nombre']) ?></strong>
            <?php else: ?>
                <?= e($c['nombre']) ?>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</p>

<?php if (!$productos): ?>
    <p>No hay productos disponibles.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Elaborado por</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?= e($p['nombre']) ?></td>
                    <td><?= e($p['categoria']) ?></td>
                    <td><?= e($p['socia']) ?></td>
                    <td>$<?= number_format((int) $p['precio'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<h1>Catálogo</h1>

<p><a class="boton-secundario" href="<?= e(url('pedido', 'carrito')) ?>">Ver carrito (<?= (int) $enCarrito ?>)</a></p>

<?php if (!$productos): ?>
    <p>Por ahora no hay productos disponibles.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Disponibles</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= e($p['nombre']) ?></td>
                <td><?= e($p['categoria']) ?></td>
                <td>$<?= number_format($p['precio'], 0, ',', '.') ?></td>
                <td><?= (int) $p['stock'] ?></td>
                <td>
                    <form method="post" action="<?= e(url('pedido', 'agregar')) ?>">
                        <input type="hidden" name="id_producto" value="<?= (int) $p['id_producto'] ?>">
                        <input type="number" name="cantidad" value="1" min="1" max="<?= (int) $p['stock'] ?>" style="width: 4em;">
                        <button type="submit">Agregar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
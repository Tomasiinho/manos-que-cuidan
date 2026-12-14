<h1>Mi carrito</h1>

<?php if (!$lineas): ?>
    <p>Tu carrito está vacío.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($lineas as $l): ?>
            <tr>
                <td><?= e($l['nombre']) ?></td>
                <td>$<?= number_format($l['precio'], 0, ',', '.') ?></td>
                <td>
                    <form method="post" action="<?= e(url('pedido', 'actualizar')) ?>">
                        <input type="hidden" name="id_producto" value="<?= (int) $l['id_producto'] ?>">
                        <input type="number" name="cantidad" value="<?= (int) $l['cantidad'] ?>" min="1" max="<?= (int) $l['stock'] ?>" style="width: 4em;">
                        <button type="submit">Actualizar</button>
                    </form>
                </td>
                <td>$<?= number_format($l['subtotal'], 0, ',', '.') ?></td>
                <td>
                    <form method="post" action="<?= e(url('pedido', 'actualizar')) ?>">
                        <input type="hidden" name="id_producto" value="<?= (int) $l['id_producto'] ?>">
                        <input type="hidden" name="cantidad" value="0">
                        <button type="submit">Quitar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p><strong>Total: $<?= number_format($total, 0, ',', '.') ?></strong></p>

    <form method="post" action="<?= e(url('pedido', 'confirmar')) ?>">
        <button type="submit">Confirmar pedido</button>
    </form>
<?php endif; ?>

<p><a href="<?= e(url('pedido')) ?>">Seguir comprando</a></p>
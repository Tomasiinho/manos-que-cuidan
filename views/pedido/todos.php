<h1>Pedidos</h1>

<h2>Ventas por socia</h2>
<?php if (!$ventas): ?>
    <p>Todavía no hay ventas.</p>
<?php else: ?>
    <table>
        <tr><th>Socia</th><th>Pedidos</th><th>Unidades vendidas</th><th>Total vendido</th></tr>
        <?php foreach ($ventas as $v): ?>
            <tr>
                <td><?= e($v['socia']) ?></td>
                <td><?= (int) $v['pedidos'] ?></td>
                <td><?= (int) $v['unidades'] ?></td>
                <td>$<?= number_format((int) $v['total'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<h2>Historial de pedidos</h2>
<?php if (!$pedidos): ?>
    <p>Todavía no hay pedidos.</p>
<?php else: ?>
    <table>
        <tr><th>Pedido</th><th>Fecha</th><th>Cliente</th><th>Productos</th><th>Total</th></tr>
        <?php foreach ($pedidos as $p): ?>
            <tr>
                <td>#<?= (int) $p['id_pedido'] ?></td>
                <td><?= e(date('d/m/Y H:i', strtotime($p['fecha']))) ?></td>
                <td><?= e($p['cliente']) ?></td>
                <td>
                    <?php foreach ($p['lineas'] as $l): ?>
                        <?= (int) $l['cantidad'] ?> × <?= e($l['nombre']) ?>
                        (<?= e($l['socia'] ?? 'sin socia') ?>,
                        $<?= number_format($l['precio_unitario'], 0, ',', '.') ?> c/u)<br>
                    <?php endforeach; ?>
                </td>
                <td>$<?= number_format($p['total'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
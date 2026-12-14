<h1>Mis pedidos</h1>

<?php if (!$pedidos): ?>
    <p>Todavía no has hecho pedidos.</p>
<?php endif; ?>

<?php foreach ($pedidos as $pedido): ?>
    <h2>Pedido #<?= (int) $pedido['id_pedido'] ?> · <?= e(date('d/m/Y H:i', strtotime($pedido['fecha']))) ?></h2>
    <ul>
        <?php foreach ($pedido['lineas'] as $l): ?>
            <li><?= (int) $l['cantidad'] ?> × <?= e($l['nombre']) ?> ($<?= number_format($l['precio_unitario'], 0, ',', '.') ?> c/u)</li>
        <?php endforeach; ?>
    </ul>
    <p><strong>Total: $<?= number_format($pedido['total'], 0, ',', '.') ?></strong></p>
<?php endforeach; ?>

<p><a href="<?= e(url('pedido')) ?>">Ir al catálogo</a></p>
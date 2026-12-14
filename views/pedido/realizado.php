<h1>Pedido #<?= (int) $pedido['id_pedido'] ?></h1>
<p>Fecha: <?= e(date('d/m/Y H:i', strtotime($pedido['fecha']))) ?></p>

<ul>
    <?php foreach ($pedido['lineas'] as $l): ?>
        <li><?= (int) $l['cantidad'] ?> × <?= e($l['nombre']) ?> ($<?= number_format($l['precio_unitario'], 0, ',', '.') ?> c/u)</li>
    <?php endforeach; ?>
</ul>
<p><strong>Total: $<?= number_format($pedido['total'], 0, ',', '.') ?></strong></p>

<p>
    <a href="<?= e(url('pedido', 'historial')) ?>">Ver todos mis pedidos</a> ·
    <a href="<?= e(url('pedido')) ?>">Ir al catálogo</a>
</p>
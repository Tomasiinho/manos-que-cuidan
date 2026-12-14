<?php
$mensajesBienvenida = [
    'administrador' => 'Use el menú superior para administrar el sistema.',
    'socia'         => 'Desde el menú superior puede gestionar sus productos.',
    'cliente'       => 'Revisa el catálogo, arma tu carrito y haz tu pedido.',
];
$nombreRol = $nombreRol ?? '';
$solicitud = $solicitud ?? null;
?>
<h1>Bienvenida, <?= e($_SESSION['usuario']['nombre']) ?></h1>
<p><?= e($mensajesBienvenida[$nombreRol] ?? 'Use el menú superior para navegar por el sistema.') ?></p>

<?php if ($nombreRol === 'cliente'): ?>
    <p>
        <a class="boton-secundario" href="<?= e(url('pedido')) ?>">Ver catálogo</a>
        <a class="boton-secundario" href="<?= e(url('pedido', 'historial')) ?>">Mis pedidos</a>
    </p>

    <?php if ($solicitud && $solicitud['estado'] === 'pendiente'): ?>
        <p>Tu solicitud para ser socia está en revisión. Te avisaremos aquí cuando tenga respuesta.</p>
    <?php else: ?>
        <h2>¿Quieres unirte a nuestro equipo?</h2>
        <?php if ($solicitud && $solicitud['estado'] === 'rechazada'): ?>
            <p>Tu solicitud anterior no fue aprobada, pero puedes enviar otra.</p>
        <?php else: ?>
            <p>Hazte socia y vende tus productos con nosotras.</p>
        <?php endif; ?>
        <p><a class="boton-secundario" href="<?= e(url('solicitud', 'form')) ?>">Quiero ser socia</a></p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($nombreRol === 'socia'): ?>
    <h2>Categorías disponibles</h2>
    <?php if (empty($categorias)): ?>
        <p>Todavía no hay categorías.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($categorias as $c): ?>
                <li><?= e($c['nombre']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <p>Si necesitas una categoría nueva, pídela a la administración.</p>
<?php endif; ?>
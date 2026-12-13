<section class="presentacion">
    <h1>Manos que Cuidan</h1>
    <p class="lema">Productos hechos a mano por mujeres que merecen una oportunidad.</p>
    <p>
        <a class="boton" href="<?= e(url('catalogo')) ?>">Ver productos</a>
    </p>
</section>

<section class="bloque">
    <h2>Quiénes somos</h2>
    <p>
        Manos que Cuidan es un espacio de venta para mujeres a las que les resulta
        difícil conseguir trabajo debido a su situación física o emocional.
        Aquí pueden ofrecer lo que elaboran con sus propias manos y recibir un
        ingreso por su trabajo.
    </p>
</section>

<section class="bloque">
    <h2>Qué encontrarás</h2>
    <p>
        Ropa hecha a mano y manualidades de todo tipo. Cada producto indica el
        nombre de la socia que lo elaboró, para que sepas a quién estás apoyando
        con tu compra.
    </p>
</section>

<section class="bloque">
    <h2>Nuestro aporte a la comunidad</h2>
    <ul>
        <li><strong>Trabajo digno:</strong> cada socia vende lo que ella misma produce, a su ritmo y según sus posibilidades.</li>
        <li><strong>Autonomía:</strong> un ingreso propio ayuda a recuperar independencia y confianza.</li>
        <li><strong>Comunidad:</strong> las socias no están solas; forman parte de un grupo que se acompaña.</li>
        <li><strong>Consumo con sentido:</strong> quien compra recibe un producto único y apoya directamente a quien lo hizo.</li>
    </ul>
</section>

<?php if ($destacados): ?>
    <section class="bloque">
        <h2>Algunos de nuestros productos</h2>
        <div class="tarjetas">
            <?php foreach ($destacados as $p): ?>
                <div class="tarjeta">
                    <strong><?= e($p['nombre']) ?></strong><br>
                    Elaborado por <?= e($p['socia']) ?><br>
                    $<?= number_format((int) $p['precio'], 0, ',', '.') ?>
                </div>
            <?php endforeach; ?>
        </div>
        <p><a href="<?= e(url('catalogo')) ?>">Ver todo el catálogo</a></p>
    </section>
<?php endif; ?>
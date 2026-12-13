<h1>Socias</h1>

<p><a href="<?= e(url('socia', 'form')) ?>">Nueva socia</a></p>

<?php if (!$socias): ?>
    <p>No hay socias registradas.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($socias as $s): ?>
                <tr>
                    <td><?= e($s['nombre']) ?></td>
                    <td><?= e($s['email'] ?? '') ?></td>
                    <td><?= e($s['telefono'] ?? '') ?></td>
                    <td>
                        <a href="<?= e(url('socia', 'form')) ?>&id=<?= (int) $s['id_socia'] ?>">Editar</a>

                        <form method="post" action="<?= e(url('socia', 'eliminar')) ?>" style="display:inline"
                              onsubmit="return confirm('¿Eliminar esta socia?');">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int) $s['id_socia'] ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
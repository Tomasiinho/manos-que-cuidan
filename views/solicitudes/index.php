<h1>Solicitudes de socias</h1>

<?php if (!$solicitudes): ?>
    <p>No hay solicitudes pendientes.</p>
<?php else: ?>
<table>
    <tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Fecha</th><th></th></tr>
    <?php foreach ($solicitudes as $s): ?>
    <tr>
        <td><?= e($s['nombre']) ?></td>
        <td><?= e($s['email']) ?></td>
        <td><?= e($s['telefono']) ?></td>
        <td><?= e($s['fecha']) ?></td>
        <td>
            <form method="post" action="<?= e(url('solicitud', 'aprobar')) ?>" style="display:inline">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="id" value="<?= e($s['id_solicitud']) ?>">
                <button type="submit">Aprobar</button>
            </form>
            <form method="post" action="<?= e(url('solicitud', 'rechazar')) ?>" style="display:inline">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="id" value="<?= e($s['id_solicitud']) ?>">
                <button type="submit">Rechazar</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
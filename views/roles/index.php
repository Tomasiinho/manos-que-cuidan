<h1>Roles</h1>
<p><a class="boton" href="<?= url('rol', 'form') ?>">+ Nuevo rol</a></p>
<table>
    <tr><th>Nombre</th><th>Descripción</th><th>Permisos</th><th>Usuarios</th><th>Acciones</th></tr>
    <?php foreach ($roles as $r): ?>
    <tr>
        <td><?= e($r['nombre']) ?></td>
        <td><?= e($r['descripcion']) ?></td>
        <td><?= e($r['n_permisos']) ?></td>
        <td><?= e($r['n_usuarios']) ?></td>
        <td>
            <a href="<?= url('rol', 'form', ['id' => $r['id_rol']]) ?>">Editar y asignar permisos</a>
            <form method="post" action="<?= url('rol', 'eliminar') ?>" class="en-linea"
                  onsubmit="return confirm('¿Eliminar este rol?')">
                <input type="hidden" name="id" value="<?= e($r['id_rol']) ?>">
                <button type="submit" class="enlace">Eliminar</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
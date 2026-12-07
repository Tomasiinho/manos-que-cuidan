<h1>Usuarios</h1>
<p><a class="boton" href="<?= url('usuario', 'form') ?>">+ Nuevo usuario</a></p>
<table>
    <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr>
    <?php foreach ($usuarios as $u): ?>
    <tr>
        <td><?= e($u['nombre']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><?= e($u['rol']) ?></td>
        <td><?= $u['activo'] ? 'Activo' : 'Inactivo' ?></td>
        <td>
            <a href="<?= url('usuario', 'form', ['id' => $u['id_usuario']]) ?>">Editar</a>
            <form method="post" action="<?= url('usuario', 'eliminar') ?>" class="en-linea"
                  onsubmit="return confirm('¿Eliminar este usuario?')">
                <input type="hidden" name="id" value="<?= e($u['id_usuario']) ?>">
                <button type="submit" class="enlace">Eliminar</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
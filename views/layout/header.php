<!DOCTYPE html>
<html lang="es">
<script>
    window.addEventListener('pageshow', function (evento) {
        if (evento.persisted) {
            window.location.reload();
        }
    });
</script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manos que Cuidan</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/public/estilos.css">
</head>
<body>
<?php $sesion = $_SESSION['usuario'] ?? null; ?>
<nav>
    <a class="marca" href="<?= e(url($sesion ? 'home' : 'inicio')) ?>">Manos que Cuidan</a>
    <a href="<?= e(url('catalogo')) ?>">Catálogo</a>
    <?php if (puede('USUARIOS_GESTIONAR')): ?>
        <a href="<?= url('usuario') ?>">Usuarios</a>
    <?php endif; ?>
    <?php if (puede('CATEGORIAS_GESTIONAR')): ?>
        <a href="<?= e(url('categoria')) ?>">Categorias</a>
    <?php endif; ?>
    <?php if (puede('ROLES_GESTIONAR')): ?>
        <a href="<?= url('rol') ?>">Roles</a>
    <?php endif; ?>
    <?php if (puede('PRODUCTOS_GESTIONAR')): ?>
        <a href="<?= e(url('producto')) ?>">Productos</a>
    <?php endif; ?>
    <?php if (puede('SOCIAS_GESTIONAR')): ?>
        <a href="<?= e(url('socia')) ?>">Socias</a>
        <a href="<?= e(url('solicitud')) ?>">Solicitudes</a>
    <?php endif; ?>
    <?php if (puede('PEDIDOS_VER')): ?>
        <a href="<?= e(url('pedido', 'todos')) ?>">Pedidos</a>
    <?php endif; ?>
    <?php if ($sesion): ?>
        <a href="<?= e(url('pedido')) ?>">Comprar</a>
        <a href="<?= e(url('pedido', 'carrito')) ?>">Carrito</a>
        <a href="<?= e(url('pedido', 'historial')) ?>">Mis pedidos</a>
    <?php endif; ?>
    <span class="derecha">
        <?php if ($sesion): ?>
            <a href="<?= e(url('cuenta')) ?>"><?= e($sesion['nombre']) ?></a> ·
            <a href="<?= url('auth', 'logout') ?>">Cerrar sesión</a>
        <?php else: ?>
            <a href="<?= e(url('auth', 'login')) ?>">Iniciar sesión</a>
        <?php endif; ?>
    </span>
</nav>
<main>
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alerta <?= e($f['tipo']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?> 
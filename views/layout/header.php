<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manos que Cuidan</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/public/estilos.css">
</head>
<body>
<nav>
    <a class="marca" href="<?= url('home') ?>">Manos que Cuidan</a>
    <?php if (puede('USUARIOS_GESTIONAR')): ?>
        <a href="<?= url('usuario') ?>">Usuarios</a>
    <?php endif; ?>
    <?php if (puede('CATEGORIAS_GESTIONAR')): ?>
        <a href="<?= e(url('categoria')) ?>">Categorías</a>
    <?php endif; ?>
    <?php if (puede('ROLES_GESTIONAR')): ?>
        <a href="<?= url('rol') ?>">Roles</a>
    <?php endif; ?>
    <span class="derecha">
        <?= e($_SESSION['usuario']['nombre']) ?> ·
        <a href="<?= url('auth', 'logout') ?>">Cerrar sesión</a>
    </span>
</nav>
<main>
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alerta <?= e($f['tipo']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>
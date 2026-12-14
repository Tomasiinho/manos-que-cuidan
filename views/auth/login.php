<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar · Manos que Cuidan</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/public/estilos.css">
</head>
<body class="login">
<?php if (!empty($_SESSION['flash'])): ?>
    <?php $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div id="nube-aviso" style="
        position: fixed; top: 24px; left: 50%; transform: translateX(-50%);
        z-index: 9999; max-width: 90%;
        background: #fff; color: #222;
        border: 2px solid <?= $flash['tipo'] === 'ok' ? '#2e7d32' : '#c62828' ?>;
        border-radius: 999px; padding: 12px 28px;
        box-shadow: 0 8px 24px rgba(0,0,0,.2);
        font-weight: bold; text-align: center;
        transition: opacity .6s;">
        <?= $flash['tipo'] === 'ok' ? '✔' : '✖' ?>
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <script>
        setTimeout(function () {
            var n = document.getElementById('nube-aviso');
            n.style.opacity = '0';
            setTimeout(function () { n.remove(); }, 600);
        }, 6000);
    </script>
<?php endif; ?>
<form method="post" action="<?= url('auth', 'login') ?>" class="tarjeta">
    <h1><a href="<?= e(url('inicio')) ?>" style="color: inherit; text-decoration: none;">Manos que Cuidan</a></h1>
    <?php if ($error): ?>
        <div class="alerta error"><?= e($error) ?></div>
    <?php endif; ?>
    <label>Correo
        <input type="email" name="email" required autofocus>
    </label>
    <label>Contraseña
        <input type="password" name="password" required>
    </label>
    <button type="submit">Ingresar</button>
    <p class="cambio-cuenta">
        ¿No tienes cuenta?
        <a class="boton-secundario" href="<?= e(url('cuenta', 'registro')) ?>" style="color: inherit; text-decoration: none;">Crear cuenta</a>
    </p>
</form>

</body>
</html>
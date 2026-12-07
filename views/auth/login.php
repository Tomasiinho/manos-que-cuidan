<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar · Manos que Cuidan</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/public/estilos.css">
</head>
<body class="login">
<form method="post" action="<?= url('auth', 'login') ?>" class="tarjeta">
    <h1>Manos que Cuidan</h1>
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
</form>
</body>
</html>
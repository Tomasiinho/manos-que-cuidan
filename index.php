<?php
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
require_once __DIR__ . '/config/config.php';

// Carga automática de clases desde core/, models/ y controllers/
spl_autoload_register(function ($clase) {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $archivo = __DIR__ . "/$dir/$clase.php";
        if (is_file($archivo)) {
            require_once $archivo;
            return;
        }
    }
});

// --- Funciones de ayuda para las vistas ---
function e($texto)   // escapa HTML (evita XSS)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
function url($c, $a = 'index', $params = [])
{
    return BASE_URL . '?' . http_build_query(array_merge(['c' => $c, 'a' => $a], $params));
}
function puede($codigo)   // ¿el usuario actual tiene este permiso?
{
    return in_array($codigo, $_SESSION['permisos'] ?? [], true);
}

// --- Enrutamiento: index.php?c=usuario&a=form ---
$rutas = [
    'auth'    => 'AuthController',
    'inicio' => 'InicioController',
    'home'    => 'HomeController',
    'usuario' => 'UsuarioController',
    'rol'     => 'RolController',
    'categoria' => 'CategoriaController',
    'producto' => 'ProductoController',
    'socia' => 'SociaController',
    'catalogo' => 'CatalogoController',
    'cuenta' => 'CuentaController',
    'pedido' => 'PedidoController',
    'solicitud' => 'SolicitudController',
];

$c = $_GET['c'] ?? 'inicio';
$a = $_GET['a'] ?? 'index';

if (
    !is_string($c) || !is_string($a)
    || !isset($rutas[$c]) || $a === '' || $a[0] === '_'
    || ($c === 'categoria'
        && !in_array($a, ['index', 'form', 'guardar', 'eliminar'], true))
) {
    http_response_code(404);
    exit('Página no encontrada');
}

$controlador = new $rutas[$c]();
if (!is_callable([$controlador, $a])) {
    http_response_code(404);
    exit('Página no encontrada');
}
$controlador->$a();
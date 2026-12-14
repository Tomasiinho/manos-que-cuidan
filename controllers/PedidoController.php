<?php

class PedidoController extends Controller
{
    private Pedido $modelo;
    private int $idUsuario;

    public function __construct()
    {
        if (empty($_SESSION['usuario'])) {
            $this->ir('auth', 'login');
        }

        $this->idUsuario = (int) $_SESSION['usuario']['id'];
        $this->modelo = new Pedido(Database::getInstancia()->getConexion());
        $_SESSION['carrito'] ??= [];
    }

    // Catálogo
    public function index()
    {
        $this->render('pedido/catalogo', [
            'productos' => $this->modelo->catalogo(),
            'enCarrito' => array_sum($_SESSION['carrito']),
        ]);
    }

    public function agregar()
    {
        $this->soloPost();

        $id = (int) ($_POST['id_producto'] ?? 0);
        $cantidad = max(1, (int) ($_POST['cantidad'] ?? 1));
        $producto = $this->modelo->productos([$id])[$id] ?? null;

        if ($producto === null || (int) $producto['stock'] < 1) {
            $this->aviso('error', 'Ese producto no está disponible.');
            $this->ir('pedido');
        }

        $nueva = ($_SESSION['carrito'][$id] ?? 0) + $cantidad;
        $_SESSION['carrito'][$id] = min($nueva, (int) $producto['stock']);

        $this->aviso('ok', '«' . $producto['nombre'] . '» se agregó al carrito.');
        $this->ir('pedido');
    }

    public function carrito()
    {
        $productos = $this->modelo->productos(array_keys($_SESSION['carrito']));

        $lineas = [];
        $total = 0;
        foreach ($_SESSION['carrito'] as $id => $cantidad) {
            if (!isset($productos[$id])) {
                unset($_SESSION['carrito'][$id]);   // el producto ya no existe
                continue;
            }
            $subtotal = $cantidad * (int) $productos[$id]['precio'];
            $lineas[] = $productos[$id] + ['cantidad' => $cantidad, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        $this->render('pedido/carrito', ['lineas' => $lineas, 'total' => $total]);
    }

    // Cambia la cantidad de un producto; con 0 lo quita
    public function actualizar()
    {
        $this->soloPost();

        $id = (int) ($_POST['id_producto'] ?? 0);
        $cantidad = (int) ($_POST['cantidad'] ?? 0);

        if ($cantidad < 1) {
            unset($_SESSION['carrito'][$id]);
        } elseif (isset($_SESSION['carrito'][$id])) {
            $stock = (int) ($this->modelo->productos([$id])[$id]['stock'] ?? 0);
            $_SESSION['carrito'][$id] = min($cantidad, $stock);
            if ($_SESSION['carrito'][$id] < 1) {
                unset($_SESSION['carrito'][$id]);
            }
        }

        $this->ir('pedido', 'carrito');
    }

    public function confirmar()
    {
        $this->soloPost();

        if (!$_SESSION['carrito']) {
            $this->aviso('error', 'Tu carrito está vacío.');
            $this->ir('pedido');
        }

        try {
            $idPedido = $this->modelo->crear($this->idUsuario, $_SESSION['carrito']);
        } catch (RuntimeException $e) {
            $this->aviso('error', $e->getMessage());
            $this->ir('pedido', 'carrito');
        }

        $_SESSION['carrito'] = [];
        $_SESSION['ultimo_pedido'] = $idPedido;
        $this->aviso('ok', "Pedido #$idPedido registrado. ¡Gracias por tu compra!");
        $this->ir('pedido', 'realizado');
    }

    public function historial()
    {
        $this->render('pedido/historial', [
            'pedidos' => $this->modelo->deUsuario($this->idUsuario),
        ]);
    }

    // Muestra solo el pedido recién confirmado
    public function realizado()
    {
        $id = (int) ($_SESSION['ultimo_pedido'] ?? 0);
        $pedido = $this->modelo->deUsuario($this->idUsuario)[$id] ?? null;

        if ($pedido === null) {
            $this->ir('pedido', 'historial');
        }

        $this->render('pedido/realizado', ['pedido' => $pedido]);
    }

    // Todos los pedidos y las ventas por socia (solo administración)
    public function todos()
    {
        if (!puede('PEDIDOS_VER')) {
            $this->aviso('error', 'No tienes permiso para ver los pedidos.');
            $this->ir('home');
        }

        $this->render('pedido/todos', [
            'pedidos' => $this->modelo->todos(),
            'ventas'  => $this->modelo->ventasPorSocia(),
        ]);
    }

    // --- Ayudas privadas ---

    private function aviso(string $tipo, string $msg): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg];
    }

    private function ir(string $c, string $a = 'index'): void
    {
        header('Location: ' . url($c, $a));
        exit;
    }
}
<?php

class Pedido
{
    public function __construct(private PDO $db)
    {
    }

    // Productos con stock, para el catálogo
    public function catalogo(): array
    {
        $sql = 'SELECT p.id_producto, p.nombre, p.precio, p.stock, c.nombre AS categoria
                FROM producto p
                JOIN categoria c ON c.id_categoria = p.id_categoria
                WHERE p.stock > 0
                ORDER BY c.nombre, p.nombre';

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Devuelve los productos pedidos, indexados por id_producto
    public function productos(array $ids): array
    {
        if (!$ids) {
            return [];
        }

        $marcas = implode(',', array_fill(0, count($ids), '?'));
        $st = $this->db->prepare(
            "SELECT id_producto, nombre, precio, stock FROM producto WHERE id_producto IN ($marcas)"
        );
        $st->execute(array_values($ids));

        $lista = [];
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $p) {
            $lista[(int) $p['id_producto']] = $p;
        }

        return $lista;
    }

    // Crea el pedido completo. $carrito = [id_producto => cantidad]
    public function crear(int $idUsuario, array $carrito): int
    {
        ksort($carrito);
        $this->db->beginTransaction();

        try {
            $buscar = $this->db->prepare(
                'SELECT nombre, precio, stock FROM producto WHERE id_producto = ? FOR UPDATE'
            );

            $total = 0;
            $lineas = [];
            foreach ($carrito as $idProducto => $cantidad) {
                $buscar->execute([$idProducto]);
                $p = $buscar->fetch(PDO::FETCH_ASSOC);

                if (!$p) {
                    throw new RuntimeException('Un producto del carrito ya no está disponible.');
                }
                if ((int) $p['stock'] < $cantidad) {
                    throw new RuntimeException(
                        "No hay stock suficiente de «{$p['nombre']}» (quedan {$p['stock']})."
                    );
                }

                $lineas[] = [(int) $idProducto, (int) $cantidad, (int) $p['precio']];
                $total += $cantidad * (int) $p['precio'];
            }

            $this->db->prepare('INSERT INTO pedido (total, id_usuario) VALUES (?, ?)')
                ->execute([$total, $idUsuario]);
            $idPedido = (int) $this->db->lastInsertId();

            $detalle = $this->db->prepare(
                'INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario)
                 VALUES (?, ?, ?, ?)'
            );
            $descontar = $this->db->prepare(
                'UPDATE producto SET stock = stock - ? WHERE id_producto = ?'
            );
            foreach ($lineas as [$idProducto, $cantidad, $precio]) {
                $detalle->execute([$idPedido, $idProducto, $cantidad, $precio]);
                $descontar->execute([$cantidad, $idProducto]);
            }

            $this->db->commit();
            return $idPedido;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Pedidos de un usuario con sus líneas, del más reciente al más antiguo
    public function deUsuario(int $idUsuario): array
    {
        $st = $this->db->prepare(
            'SELECT pe.id_pedido, pe.fecha, pe.total, d.cantidad, d.precio_unitario, pr.nombre
             FROM pedido pe
             JOIN detalle_pedido d ON d.id_pedido = pe.id_pedido
             JOIN producto pr ON pr.id_producto = d.id_producto
             WHERE pe.id_usuario = ?
             ORDER BY pe.fecha DESC, pe.id_pedido DESC, pr.nombre'
        );
        $st->execute([$idUsuario]);

        $pedidos = [];
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $f) {
            $id = (int) $f['id_pedido'];
            $pedidos[$id] ??= ['id_pedido' => $id, 'fecha' => $f['fecha'], 'total' => $f['total'], 'lineas' => []];
            $pedidos[$id]['lineas'][] = $f;
        }

        return $pedidos;
    }

    // Todos los pedidos con cliente, líneas y socia de cada producto
    public function todos(): array
    {
        $sql = 'SELECT pe.id_pedido, pe.fecha, pe.total, u.nombre AS cliente,
                       d.cantidad, d.precio_unitario, pr.nombre, s.nombre AS socia
                FROM pedido pe
                JOIN usuario u ON u.id_usuario = pe.id_usuario
                JOIN detalle_pedido d ON d.id_pedido = pe.id_pedido
                JOIN producto pr ON pr.id_producto = d.id_producto
                LEFT JOIN socia s ON s.id_socia = pr.id_socia
                ORDER BY pe.fecha DESC, pe.id_pedido DESC, pr.nombre';

        $pedidos = [];
        foreach ($this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $f) {
            $id = (int) $f['id_pedido'];
            $pedidos[$id] ??= [
                'id_pedido' => $id,
                'fecha'     => $f['fecha'],
                'total'     => $f['total'],
                'cliente'   => $f['cliente'],
                'lineas'    => [],
            ];
            $pedidos[$id]['lineas'][] = $f;
        }

        return $pedidos;
    }

    // Reporte: ventas por socia (cruza detalle_pedido, producto y socia)
    public function ventasPorSocia(): array
    {
        $sql = 'SELECT s.nombre AS socia,
                       COUNT(DISTINCT d.id_pedido) AS pedidos,
                       SUM(d.cantidad) AS unidades,
                       SUM(d.cantidad * d.precio_unitario) AS total
                FROM detalle_pedido d
                JOIN producto pr ON pr.id_producto = d.id_producto
                JOIN socia s ON s.id_socia = pr.id_socia
                GROUP BY s.id_socia, s.nombre
                ORDER BY total DESC';

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
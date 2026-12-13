<?php

class Producto
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(): array
    {
        $sql = 'SELECT p.*, c.nombre AS categoria, s.nombre AS socia
                FROM producto p
                JOIN categoria c ON c.id_categoria = p.id_categoria
                LEFT JOIN socia s ON s.id_socia = p.id_socia
                ORDER BY p.nombre';

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function socias(): array
    {
        return $this->pdo
            ->query('SELECT id_socia, nombre FROM socia ORDER BY nombre')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array
    {
        $st = $this->pdo->prepare('SELECT * FROM producto WHERE id_producto = ?');
        $st->execute([$id]);

        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function crear(array $d): void
    {
        $st = $this->pdo->prepare(
            'INSERT INTO producto (nombre, precio, stock, id_categoria, id_socia)
             VALUES (?, ?, ?, ?, ?)'
        );
        $st->execute($this->valores($d));
    }

    public function editar(int $id, array $d): void
    {
        $st = $this->pdo->prepare(
            'UPDATE producto
             SET nombre = ?, precio = ?, stock = ?, id_categoria = ?, id_socia = ?
             WHERE id_producto = ?'
        );
        $st->execute(array_merge($this->valores($d), [$id]));
    }

    public function eliminar(int $id): void
    {
        $st = $this->pdo->prepare('DELETE FROM producto WHERE id_producto = ?');
        $st->execute([$id]);
    }

    private function valores(array $d): array
    {
        return [$d['nombre'], $d['precio'], $d['stock'], $d['id_categoria'], $d['id_socia']];
    }
}
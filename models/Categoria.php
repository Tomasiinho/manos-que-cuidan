<?php

class Categoria
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(): array
    {
        return $this->pdo
            ->query('SELECT id_categoria, nombre FROM categoria ORDER BY nombre')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_categoria, nombre FROM categoria WHERE id_categoria = ?'
        );
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function crear(string $nombre): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO categoria (nombre) VALUES (?)');
        $stmt->execute([trim($nombre)]);
    }

    public function editar(int $id, string $nombre): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE categoria SET nombre = ? WHERE id_categoria = ?'
        );
        $stmt->execute([trim($nombre), $id]);
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM categoria WHERE id_categoria = ?');
        $stmt->execute([$id]);
    }
}
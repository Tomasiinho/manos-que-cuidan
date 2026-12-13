<?php

class Socia
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(): array
    {
        return $this->pdo
            ->query('SELECT * FROM socia ORDER BY nombre')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array
    {
        $st = $this->pdo->prepare('SELECT * FROM socia WHERE id_socia = ?');
        $st->execute([$id]);

        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function crear(array $d): void
    {
        $st = $this->pdo->prepare(
            'INSERT INTO socia (nombre, email, telefono) VALUES (?, ?, ?)'
        );
        $st->execute([$d['nombre'], $d['email'], $d['telefono']]);
    }

    public function editar(int $id, array $d): void
    {
        $st = $this->pdo->prepare(
            'UPDATE socia SET nombre = ?, email = ?, telefono = ? WHERE id_socia = ?'
        );
        $st->execute([$d['nombre'], $d['email'], $d['telefono'], $id]);
    }

    public function eliminar(int $id): void
    {
        $st = $this->pdo->prepare('DELETE FROM socia WHERE id_socia = ?');
        $st->execute([$id]);
    }
}
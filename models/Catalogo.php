<?php

class Catalogo
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function categorias(): array
    {
        return $this->pdo
            ->query('SELECT id_categoria, nombre FROM categoria ORDER BY nombre')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function productos(?int $idCategoria = null): array
    {
        $sql = 'SELECT p.id_producto, p.nombre, p.precio, p.stock,
                       c.nombre AS categoria, s.nombre AS socia
                FROM producto p
                JOIN categoria c ON c.id_categoria = p.id_categoria
                JOIN socia s ON s.id_socia = p.id_socia
                WHERE p.stock > 0';
        $params = [];

        if ($idCategoria !== null) {
            $sql .= ' AND p.id_categoria = ?';
            $params[] = $idCategoria;
        }

        $sql .= ' ORDER BY p.nombre';

        $st = $this->pdo->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
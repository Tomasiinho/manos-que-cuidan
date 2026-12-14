<?php

class Cuenta
{
    private const ROL_CLIENTE = 'Cliente';

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function idRolCliente(): ?int
    {
        $st = $this->pdo->prepare('SELECT id_rol FROM rol WHERE nombre = ?');
        $st->execute([self::ROL_CLIENTE]);
        $id = $st->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    public function buscar(int $id): ?array
    {
        $st = $this->pdo->prepare(
            'SELECT id_usuario, nombre, email, password_hash, id_rol
             FROM usuario WHERE id_usuario = ?'
        );
        $st->execute([$id]);
        $fila = $st->fetch(PDO::FETCH_ASSOC);

        return $fila ?: null;
    }

    public function emailEnUso(string $email, ?int $exceptoId = null): bool
    {
        $st = $this->pdo->prepare(
            'SELECT COUNT(*) FROM usuario WHERE email = ? AND id_usuario <> ?'
        );
        $st->execute([$email, $exceptoId ?? 0]);

        return (int) $st->fetchColumn() > 0;
    }

    public function crear(string $nombre, string $email, string $hash, int $idRol): void
    {
        $st = $this->pdo->prepare(
            'INSERT INTO usuario (nombre, email, password_hash, id_rol)
             VALUES (?, ?, ?, ?)'
        );
        $st->execute([$nombre, $email, $hash, $idRol]);
    }

    public function actualizar(int $id, string $nombre, string $email, ?string $hash): void
    {
        $this->pdo->beginTransaction();

        try {
            if ($hash === null) {
                $st = $this->pdo->prepare(
                    'UPDATE usuario SET nombre = ?, email = ? WHERE id_usuario = ?'
                );
                $st->execute([$nombre, $email, $id]);
            } else {
                $st = $this->pdo->prepare(
                    'UPDATE usuario SET nombre = ?, email = ?, password_hash = ?
                     WHERE id_usuario = ?'
                );
                $st->execute([$nombre, $email, $hash, $id]);
            }

            // Si la cuenta pertenece a una socia, su nombre cambia también en las listas
            $st = $this->pdo->prepare('UPDATE socia SET nombre = ? WHERE id_usuario = ?');
            $st->execute([$nombre, $id]);

            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // Con pedidos no se puede borrar (los pedidos apuntan al usuario),
    // así que en ese caso la cuenta se desactiva.
    public function eliminar(int $id): void
    {
        $st = $this->pdo->prepare('SELECT COUNT(*) FROM pedido WHERE id_usuario = ?');
        $st->execute([$id]);

        if ((int) $st->fetchColumn() > 0) {
            $st = $this->pdo->prepare('UPDATE usuario SET activo = 0 WHERE id_usuario = ?');
        } else {
            $st = $this->pdo->prepare('DELETE FROM usuario WHERE id_usuario = ?');
        }
        $st->execute([$id]);
    }
}
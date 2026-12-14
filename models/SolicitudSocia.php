<?php

class SolicitudSocia
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Última solicitud de un usuario (o null si nunca envió una)
    public function ultimaDe(int $idUsuario): ?array
    {
        $st = $this->pdo->prepare(
            'SELECT * FROM solicitud_socia WHERE id_usuario = ?
             ORDER BY id_solicitud DESC LIMIT 1'
        );
        $st->execute([$idUsuario]);

        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function pendientes(): array
    {
        return $this->pdo
            ->query("SELECT * FROM solicitud_socia WHERE estado = 'pendiente' ORDER BY fecha")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array
    {
        $st = $this->pdo->prepare('SELECT * FROM solicitud_socia WHERE id_solicitud = ?');
        $st->execute([$id]);

        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function crear(int $idUsuario, string $nombre, string $email, string $telefono): void
    {
        $st = $this->pdo->prepare(
            'INSERT INTO solicitud_socia (id_usuario, nombre, email, telefono) VALUES (?, ?, ?, ?)'
        );
        $st->execute([$idUsuario, $nombre, $email, $telefono]);
    }

    public function rechazar(int $id): void
    {
        $st = $this->pdo->prepare(
            "UPDATE solicitud_socia SET estado = 'rechazada' WHERE id_solicitud = ?"
        );
        $st->execute([$id]);
    }

    // Crea la ficha de socia, cambia el rol de la cuenta y cierra la solicitud
    public function aprobar(array $s): void
    {
        $idRol = $this->pdo
            ->query("SELECT id_rol FROM rol WHERE LOWER(nombre) = 'socia'")
            ->fetchColumn();

        if ($idRol === false) {
            throw new RuntimeException('No existe un rol llamado "Socia".');
        }

        $this->pdo->beginTransaction();
        try {
            $st = $this->pdo->prepare(
                'INSERT INTO socia (nombre, email, telefono, id_usuario) VALUES (?, ?, ?, ?)'
            );
            $st->execute([$s['nombre'], $s['email'], $s['telefono'], $s['id_usuario']]);

            $st = $this->pdo->prepare('UPDATE usuario SET id_rol = ? WHERE id_usuario = ?');
            $st->execute([$idRol, $s['id_usuario']]);

            $st = $this->pdo->prepare(
                "UPDATE solicitud_socia SET estado = 'aprobada' WHERE id_solicitud = ?"
            );
            $st->execute([$s['id_solicitud']]);

            $this->pdo->commit();
        } catch (Throwable $ex) {
            $this->pdo->rollBack();
            throw $ex;
        }
    }
}
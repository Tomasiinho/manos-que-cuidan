<?php
class Usuario
{
    private static function db()
    {
        return Database::getInstancia()->getConexion();
    }

    public static function todos()
    {
        $sql = 'SELECT u.id_usuario, u.nombre, u.email, u.activo, r.nombre AS rol
                FROM usuario u JOIN rol r ON r.id_rol = u.id_rol
                ORDER BY u.nombre';
        return self::db()->query($sql)->fetchAll();
    }

    public static function buscar($id)
    {
        $stmt = self::db()->prepare('SELECT * FROM usuario WHERE id_usuario = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function buscarPorEmail($email)
    {
        $stmt = self::db()->prepare('SELECT * FROM usuario WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public static function crear($nombre, $email, $password, $idRol, $activo)
    {
        $stmt = self::db()->prepare(
            'INSERT INTO usuario (nombre, email, password_hash, id_rol, activo) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$nombre, $email, password_hash($password, PASSWORD_DEFAULT), $idRol, $activo]);
    }

    // Si $password viene vacío, se conserva la contraseña actual
    public static function actualizar($id, $nombre, $email, $password, $idRol, $activo)
    {
        $stmt = self::db()->prepare(
            'UPDATE usuario SET nombre = ?, email = ?, id_rol = ?, activo = ? WHERE id_usuario = ?'
        );
        $stmt->execute([$nombre, $email, $idRol, $activo, $id]);

        if ($password !== '') {
            $stmt = self::db()->prepare('UPDATE usuario SET password_hash = ? WHERE id_usuario = ?');
            $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
        }
    }

    public static function eliminar($id)
    {
        $stmt = self::db()->prepare('DELETE FROM usuario WHERE id_usuario = ?');
        $stmt->execute([$id]);
    }
}
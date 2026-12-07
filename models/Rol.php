<?php
class Rol
{
    private static function db()
    {
        return Database::getInstancia()->getConexion();
    }

    public static function todos()
    {
        $sql = 'SELECT r.*,
                  (SELECT COUNT(*) FROM rol_permiso rp WHERE rp.id_rol = r.id_rol) AS n_permisos,
                  (SELECT COUNT(*) FROM usuario u WHERE u.id_rol = r.id_rol)       AS n_usuarios
                FROM rol r ORDER BY r.nombre';
        return self::db()->query($sql)->fetchAll();
    }

    public static function buscar($id)
    {
        $stmt = self::db()->prepare('SELECT * FROM rol WHERE id_rol = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // IDs de los permisos del rol (para marcar las casillas del formulario)
    public static function idsPermisos($idRol)
    {
        $stmt = self::db()->prepare('SELECT id_permiso FROM rol_permiso WHERE id_rol = ?');
        $stmt->execute([$idRol]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Códigos de los permisos del rol (para controlar el acceso)
    public static function codigosPermisos($idRol)
    {
        $stmt = self::db()->prepare(
            'SELECT p.codigo FROM rol_permiso rp
             JOIN permiso p ON p.id_permiso = rp.id_permiso
             WHERE rp.id_rol = ?'
        );
        $stmt->execute([$idRol]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Crea o actualiza el rol y reemplaza sus permisos, todo en una transacción
    public static function guardar($id, $nombre, $descripcion, $permisos)
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            if ($id) {
                $stmt = $db->prepare('UPDATE rol SET nombre = ?, descripcion = ? WHERE id_rol = ?');
                $stmt->execute([$nombre, $descripcion, $id]);
            } else {
                $stmt = $db->prepare('INSERT INTO rol (nombre, descripcion) VALUES (?, ?)');
                $stmt->execute([$nombre, $descripcion]);
                $id = (int) $db->lastInsertId();
            }

            $db->prepare('DELETE FROM rol_permiso WHERE id_rol = ?')->execute([$id]);
            $ins = $db->prepare('INSERT INTO rol_permiso (id_rol, id_permiso) VALUES (?, ?)');
            foreach ($permisos as $idPermiso) {
                $ins->execute([$id, (int) $idPermiso]);
            }
            $db->commit();
        } catch (Exception $ex) {
            $db->rollBack();
            throw $ex;
        }
    }

    public static function eliminar($id)
    {
        $stmt = self::db()->prepare('DELETE FROM rol WHERE id_rol = ?');
        $stmt->execute([$id]);
    }
}
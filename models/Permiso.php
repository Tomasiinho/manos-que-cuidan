<?php
class Permiso
{
    public static function todos()
    {
        return Database::getInstancia()->getConexion()
            ->query('SELECT * FROM permiso ORDER BY codigo')->fetchAll();
    }
}
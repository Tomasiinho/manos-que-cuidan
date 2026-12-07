<?php
/**
 * SINGLETON: una única conexión a la base de datos para toda la petición.
 */
class Database
{
    private static $instancia = null;   // la única instancia
    private $conexion;

    // Constructor privado: nadie puede hacer "new Database()" desde fuera
    private function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $this->conexion = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    // Punto de acceso global: crea la instancia solo la primera vez
    public static function getInstancia()
    {
        if (self::$instancia === null) {
            self::$instancia = new Database();
        }
        return self::$instancia;
    }

    public function getConexion()
    {
        return $this->conexion;
    }

    // Evita que se duplique la instancia clonándola
    private function __clone() {}
}
<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';

$db = Database::getInstancia()->getConexion();

$idRol = $db->query("SELECT id_rol FROM rol WHERE nombre = 'ADMIN'")->fetchColumn();
if (!$idRol) {
    exit('Primero importa el archivo SQL (no existe el rol ADMIN).');
}

$stmt = $db->prepare('INSERT INTO usuario (nombre, email, password_hash, id_rol) VALUES (?, ?, ?, ?)');
$stmt->execute(['Administrador', 'admin@manos.cl', password_hash('admin123', PASSWORD_DEFAULT), $idRol]);

echo 'Usuario creado: admin@manos.cl / admin123. BORRA ESTE ARCHIVO AHORA.';
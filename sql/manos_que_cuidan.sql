CREATE DATABASE IF NOT EXISTS manos_que_cuidan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE manos_que_cuidan;

-- ===== Seguridad: roles y permisos =====
CREATE TABLE rol (
  id_rol      INT AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(50) NOT NULL UNIQUE,
  descripcion VARCHAR(200)
);

CREATE TABLE permiso (
  id_permiso  INT AUTO_INCREMENT PRIMARY KEY,
  codigo      VARCHAR(50) NOT NULL UNIQUE,
  descripcion VARCHAR(200) NOT NULL
);

CREATE TABLE rol_permiso (
  id_rol     INT NOT NULL,
  id_permiso INT NOT NULL,
  PRIMARY KEY (id_rol, id_permiso),
  FOREIGN KEY (id_rol)     REFERENCES rol(id_rol)         ON DELETE CASCADE,
  FOREIGN KEY (id_permiso) REFERENCES permiso(id_permiso) ON DELETE CASCADE
);

CREATE TABLE usuario (
  id_usuario    INT AUTO_INCREMENT PRIMARY KEY,
  nombre        VARCHAR(100) NOT NULL,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  id_rol        INT NOT NULL,
  activo        TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (id_rol) REFERENCES rol(id_rol)
);

-- ===== Negocio (se usarán en la Parte 2 y 3) =====
CREATE TABLE socia (
  id_socia INT AUTO_INCREMENT PRIMARY KEY,
  nombre   VARCHAR(100) NOT NULL,
  email    VARCHAR(120),
  telefono VARCHAR(30)
);

CREATE TABLE categoria (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nombre       VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE producto (
  id_producto  INT AUTO_INCREMENT PRIMARY KEY,
  nombre       VARCHAR(120) NOT NULL,
  precio       INT NOT NULL,
  stock        INT NOT NULL DEFAULT 0,
  id_categoria INT NOT NULL,
  id_socia     INT NOT NULL,
  FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria),
  FOREIGN KEY (id_socia)     REFERENCES socia(id_socia)
);

CREATE TABLE pedido (
  id_pedido  INT AUTO_INCREMENT PRIMARY KEY,
  fecha      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total      INT NOT NULL DEFAULT 0,
  id_usuario INT NOT NULL,
  FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
);

CREATE TABLE detalle_pedido (
  id_detalle      INT AUTO_INCREMENT PRIMARY KEY,
  id_pedido       INT NOT NULL,
  id_producto     INT NOT NULL,
  cantidad        INT NOT NULL,
  precio_unitario INT NOT NULL,
  FOREIGN KEY (id_pedido)   REFERENCES pedido(id_pedido) ON DELETE CASCADE,
  FOREIGN KEY (id_producto) REFERENCES producto(id_producto)
);

-- ===== Datos iniciales =====
INSERT INTO permiso (codigo, descripcion) VALUES
  ('USUARIOS_GESTIONAR', 'Gestionar usuarios'),
  ('ROLES_GESTIONAR',    'Gestionar roles y permisos'),
  ('PEDIDOS_REGISTRAR',  'Registrar pedidos'),
  ('CATEGORIAS_GESTIONAR', 'Gestionar Categorias');

INSERT INTO rol (nombre, descripcion) VALUES
  ('ADMIN',      'Administradora del sistema'),
  ('VENDEDORA',  'Registra pedidos de venta');

-- ADMIN recibe todos los permisos; VENDEDORA solo registra pedidos
INSERT INTO rol_permiso (id_rol, id_permiso)
  SELECT r.id_rol, p.id_permiso FROM rol r, permiso p WHERE r.nombre = 'ADMIN';
INSERT INTO rol_permiso (id_rol, id_permiso)
  SELECT r.id_rol, p.id_permiso FROM rol r, permiso p
  WHERE r.nombre = 'VENDEDORA' AND p.codigo = 'PEDIDOS_REGISTRAR';
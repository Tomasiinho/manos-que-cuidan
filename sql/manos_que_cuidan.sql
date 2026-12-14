-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-12-2026 a las 04:16:44
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `manos_que_cuidan`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nombre`) VALUES
(1, 'Articulos de belleza'),
(3, 'manualidades'),
(2, 'ropa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id_detalle`, `id_pedido`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 2, 2, 1111),
(2, 2, 2, 1, 1111),
(3, 2, 3, 1, 12222),
(4, 2, 4, 1, 12333),
(5, 2, 5, 1, 12344),
(6, 3, 2, 1, 1111),
(7, 3, 3, 1, 12222),
(8, 3, 5, 2, 12344),
(9, 4, 2, 1, 1111),
(10, 4, 3, 1, 12222),
(11, 4, 5, 2, 12344),
(12, 5, 2, 6, 1111),
(13, 5, 3, 1, 12222),
(14, 5, 4, 1, 12333),
(15, 5, 5, 1, 12344);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido`
--

CREATE TABLE `pedido` (
  `id_pedido` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `total` int(11) NOT NULL DEFAULT 0,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedido`
--

INSERT INTO `pedido` (`id_pedido`, `fecha`, `total`, `id_usuario`) VALUES
(1, '2026-12-13 13:38:26', 2222, 2),
(2, '2026-12-13 14:55:48', 38010, 2),
(3, '2026-12-13 15:40:25', 38021, 6),
(4, '2026-12-13 21:29:11', 38021, 3),
(5, '2026-12-13 21:30:36', 43565, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permiso`
--

CREATE TABLE `permiso` (
  `id_permiso` int(11) NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `descripcion` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permiso`
--

INSERT INTO `permiso` (`id_permiso`, `codigo`, `descripcion`) VALUES
(1, 'USUARIOS_GESTIONAR', 'Gestionar usuarios'),
(2, 'ROLES_GESTIONAR', 'Gestionar roles y permisos'),
(3, 'PEDIDOS_REGISTRAR', 'Registrar pedidos'),
(4, 'CATEGORIAS_GESTIONAR', 'Gestionar categorías'),
(5, 'PRODUCTOS_GESTIONAR', 'Gestionar Productos'),
(6, 'SOCIAS_GESTIONAR', 'Gestionar Socias'),
(7, 'PEDIDOS_VER', 'Puede ver Pedidos y Gestionarlos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `precio` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `id_categoria` int(11) NOT NULL,
  `id_socia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id_producto`, `nombre`, `precio`, `stock`, `id_categoria`, `id_socia`) VALUES
(2, 'ADMIN', 1111, 100, 1, 1),
(3, 'Producto Socia 1', 12222, 6, 1, 2),
(4, 'Producto Socia 1.1', 12333, 10, 3, 2),
(5, 'Producto Socia 1.2', 12344, 8, 2, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `nombre`, `descripcion`) VALUES
(1, 'ADMIN', 'Administrador del sistema'),
(2, 'SOCIA', 'Registra pedidos de venta'),
(3, 'CLIENTE', 'Quien puede comprar o ver productos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol_permiso`
--

CREATE TABLE `rol_permiso` (
  `id_rol` int(11) NOT NULL,
  `id_permiso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol_permiso`
--

INSERT INTO `rol_permiso` (`id_rol`, `id_permiso`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(2, 3),
(2, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `socia`
--

CREATE TABLE `socia` (
  `id_socia` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `socia`
--

INSERT INTO `socia` (`id_socia`, `nombre`, `email`, `telefono`, `id_usuario`) VALUES
(1, 'Usuario prueba', 'usuario.prueba@gmail.com', '+56 9 9999 9999', 2),
(2, 'Socia Prueba', 'Socia.Prueba@manos.cl', '+56 9 9999 8888', 3),
(3, 'Socia Prueba 2', 'usuario.prueba2@gmail.com', '+56 9 9999 8877', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_socia`
--

CREATE TABLE `solicitud_socia` (
  `id_solicitud` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `estado` enum('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `solicitud_socia`
--

INSERT INTO `solicitud_socia` (`id_solicitud`, `id_usuario`, `nombre`, `email`, `telefono`, `estado`, `fecha`) VALUES
(1, 3, 'Socia Prueba', 'Socia.Prueba@manos.cl', '+56 9 9999 8888', 'aprobada', '2026-12-13 14:22:46'),
(2, 4, 'Socia Prueba 2', 'usuario.prueba2@gmail.com', '+56 9 9999 8877', 'aprobada', '2026-12-13 14:40:05'),
(3, 5, 'Socia Prueba 3', 'Socia.Prueba3@manos.cl', '+56 9 9999 8876', 'pendiente', '2026-12-13 15:11:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `email`, `password_hash`, `id_rol`, `activo`) VALUES
(1, 'Administrador', 'admin@manos.cl', '$2y$10$SFexywDmmmeTRd7tM0wBuOCk/HVPx4BIqz9d1JxU4gH3He5canko.', 1, 1),
(2, 'Usuario prueba', 'usuario.prueba@gmail.com', '$2y$10$vNj/9cM1NQ0yOHxfflg9dO1ZTj2J564.QqhslXV8cxCjyhDniUXAG', 3, 1),
(3, 'Socia Prueba', 'Socia.Prueba@manos.cl', '$2y$10$EUW3Fzt8sesgjMTLok6bW.gmWQMcEtaynXZE8udETr6xX.t7lrBD2', 2, 1),
(4, 'Socia Prueba 2', 'usuario.prueba2@gmail.com', '$2y$10$x6zKQJkl/QrRGV..nt9s9.bvtYEjj0E1N6cl9VjZTKXO3V/a.JLku', 2, 1),
(5, 'Socia Prueba 3', 'Socia.Prueba3@manos.cl', '$2y$10$wx0Oc/1f3QGEdGbYo5Ivhe/FZYQ0KzgkjWVQlKn0src64QQp6wXX.', 3, 1),
(6, 'Usuario prueba 4 test', 'usuario.prueba4@gmail.com', '$2y$10$uo7nzq/0uClSDB2GG02tquGB2g.JzRwAJImcFEg2ZjmVyyAmQr9T2', 3, 1),
(9, 'Usuario prueba 3 QA', 'usuario.QA.prueba@gmail.com', '$2y$10$IQCGYfgtIBoBHRtzIOe24OeqY3l5M6U.oyP6Y/WhtxKYpEYH0U5yy', 3, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `pedido`
--
ALTER TABLE `pedido`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `permiso`
--
ALTER TABLE `permiso`
  ADD PRIMARY KEY (`id_permiso`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `id_socia` (`id_socia`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD PRIMARY KEY (`id_rol`,`id_permiso`),
  ADD KEY `id_permiso` (`id_permiso`);

--
-- Indices de la tabla `socia`
--
ALTER TABLE `socia`
  ADD PRIMARY KEY (`id_socia`),
  ADD UNIQUE KEY `uq_socia_usuario` (`id_usuario`);

--
-- Indices de la tabla `solicitud_socia`
--
ALTER TABLE `solicitud_socia`
  ADD PRIMARY KEY (`id_solicitud`),
  ADD KEY `idx_solicitud_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `pedido`
--
ALTER TABLE `pedido`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `permiso`
--
ALTER TABLE `permiso`
  MODIFY `id_permiso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `socia`
--
ALTER TABLE `socia`
  MODIFY `id_socia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `solicitud_socia`
--
ALTER TABLE `solicitud_socia`
  MODIFY `id_solicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedido` (`id_pedido`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_pedido_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`);

--
-- Filtros para la tabla `pedido`
--
ALTER TABLE `pedido`
  ADD CONSTRAINT `pedido_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`),
  ADD CONSTRAINT `producto_ibfk_2` FOREIGN KEY (`id_socia`) REFERENCES `socia` (`id_socia`);

--
-- Filtros para la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD CONSTRAINT `rol_permiso_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`) ON DELETE CASCADE,
  ADD CONSTRAINT `rol_permiso_ibfk_2` FOREIGN KEY (`id_permiso`) REFERENCES `permiso` (`id_permiso`) ON DELETE CASCADE;

--
-- Filtros para la tabla `socia`
--
ALTER TABLE `socia`
  ADD CONSTRAINT `fk_socia_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE SET NULL;

--
-- Filtros para la tabla `solicitud_socia`
--
ALTER TABLE `solicitud_socia`
  ADD CONSTRAINT `fk_solicitud_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

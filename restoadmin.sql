-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-12-2025 a las 02:49:23
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `restoadmin`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mesas`
--

CREATE TABLE `mesas` (
  `id_mesa` int(11) NOT NULL,
  `numero_mesa` varchar(100) NOT NULL,
  `identificador` varchar(100) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `codigo_qr` varchar(255) DEFAULT NULL,
  `foto_mesa` varchar(255) DEFAULT NULL,
  `nav_link` varchar(100) NOT NULL,
  `visible` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mesas`
--

INSERT INTO `mesas` (`id_mesa`, `numero_mesa`, `identificador`, `fecha_creacion`, `codigo_qr`, `foto_mesa`, `nav_link`, `visible`) VALUES
(1, '1', '', '2025-10-15 18:20:18', 'uploads/qr_codes/mesa_1_1760552418.png', NULL, '', 0),
(2, '2', '', '2025-10-15 20:13:59', 'uploads/qr_codes/mesa_2_1760559239.png', NULL, '', 0),
(3, '18', 'Mesa VIP', '2025-10-15 22:26:02', 'uploads/qr_codes/mesa_18_1760567161.png', NULL, '', 0),
(4, '5', 'MESA DE PRUEBA', '2025-12-23 01:40:00', 'uploads/qr_codes/mesa_5_1766454000.png', NULL, '', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nav_info`
--

CREATE TABLE `nav_info` (
  `id_nav` int(11) NOT NULL,
  `seccion_nav` varchar(100) NOT NULL,
  `href_nav` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nav_info`
--

INSERT INTO `nav_info` (`id_nav`, `seccion_nav`, `href_nav`) VALUES
(1, 'Bebidas', '#Bebidas'),
(2, 'Armando Moros', '#Armando Moros');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_mesa` varchar(100) NOT NULL,
  `id_platillo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `nombre_cliente` varchar(100) DEFAULT NULL,
  `notas_pedido` text DEFAULT NULL,
  `estado_pedido` enum('pendiente','preparando','listo','entregado','cancelado') DEFAULT 'pendiente',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `impreso` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_mesa`, `id_platillo`, `cantidad`, `nombre_cliente`, `notas_pedido`, `estado_pedido`, `fecha_creacion`, `fecha_actualizacion`, `impreso`) VALUES
(1, '1', 113, 1, 'Yop', '', 'entregado', '2025-10-15 18:20:56', '2025-10-15 22:20:03', 1),
(2, '1', 113, 1, 'Yop', '', 'entregado', '2025-10-15 18:21:55', '2025-10-23 22:18:54', 1),
(3, '1', 113, 2, 'Hay la', '', 'pendiente', '2025-10-15 18:47:22', '2025-10-15 18:47:53', 1),
(4, '2', 113, 2, 'Jaja por', '', 'pendiente', '2025-10-15 20:14:42', '2025-10-15 20:14:48', 1),
(5, '2', 113, 2, 'M', 'Jsskkskskskskskdmsmsmsmdmdmmdmdn', 'pendiente', '2025-10-15 20:16:30', '2025-10-15 20:16:35', 1),
(6, '2', 113, 2, 'M', 'Jsskkskskskskskdmsmsmsmdmdmmdmdn', 'pendiente', '2025-10-15 20:17:09', '2025-10-15 20:17:13', 1),
(7, '2', 113, 2, 'Mksks', 'Jsskkskskskskskdmsmsmsmdmdmmdmdn', 'pendiente', '2025-10-15 20:17:28', '2025-10-15 20:17:31', 1),
(8, '18', 114, 2, 'Armando ', 'Son picante ', 'pendiente', '2025-10-15 22:30:04', '2025-10-15 22:30:04', 0),
(9, '1', 114, 1, 'Ghg', '', 'pendiente', '2025-10-23 20:58:43', '2025-10-23 20:58:43', 0),
(10, '3', 113, 2, 'OPrueba', '', 'entregado', '2025-10-23 22:14:40', '2025-12-23 01:08:06', 0),
(11, 'Desconocida', 113, 1, 'Prueba', 'Nada', 'entregado', '2025-12-23 01:37:26', '2025-12-23 01:40:34', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `platillos`
--

CREATE TABLE `platillos` (
  `id_platillo` int(11) NOT NULL,
  `id_seccion` int(11) NOT NULL,
  `name_platillo` varchar(150) NOT NULL,
  `descripcion_platillo` text DEFAULT NULL,
  `precio_platillo` decimal(10,2) NOT NULL,
  `img_platillo` varchar(255) DEFAULT NULL,
  `ingredientes_platillo` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ingredientes_platillo`)),
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `visible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `platillos`
--

INSERT INTO `platillos` (`id_platillo`, `id_seccion`, `name_platillo`, `descripcion_platillo`, `precio_platillo`, `img_platillo`, `ingredientes_platillo`, `fecha_creacion`, `visible`) VALUES
(113, 6, 'Coca Cola', '', 0.50, '', '[\"\"]', '2025-10-15 18:20:03', 1),
(114, 7, 'Hamburgesa', 'La meojr hamburguesa', 7.00, NULL, '[\"Tomate\",\"queso\"]', '2025-10-15 22:22:27', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `secciones`
--

CREATE TABLE `secciones` (
  `id_seccion` int(11) NOT NULL,
  `name_seccion` varchar(100) NOT NULL,
  `img_seccion` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `secciones`
--

INSERT INTO `secciones` (`id_seccion`, `name_seccion`, `img_seccion`, `visible`) VALUES
(6, 'Bebidas', NULL, 1),
(7, 'Armando Moros', NULL, 1);

--
-- Disparadores `secciones`
--
DELIMITER $$
CREATE TRIGGER `after_insert_seccion` AFTER INSERT ON `secciones` FOR EACH ROW BEGIN
    INSERT INTO nav_info (seccion_nav, href_nav)
    VALUES (NEW.name_seccion, CONCAT('#', (NEW.name_seccion)));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `email_usuario` varchar(100) NOT NULL,
  `password_usuario` varchar(255) NOT NULL,
  `rol_usuario` enum('usuario','admin','editor','moderador') DEFAULT 'usuario',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `visible` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_completo`, `email_usuario`, `password_usuario`, `rol_usuario`, `fecha_creacion`, `fecha_actualizacion`, `visible`) VALUES
(10, 'Admin', 'admin@gmail.com', '$2y$12$3ElwlQ7Y12OlnS38mtEMQeel6lYTMXEgZ/dym3mfbKGoYLC0VpeDa', 'usuario', '2025-10-27 18:59:08', '2025-12-23 00:53:22', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `mesas`
--
ALTER TABLE `mesas`
  ADD PRIMARY KEY (`id_mesa`),
  ADD UNIQUE KEY `numero_mesa` (`numero_mesa`);

--
-- Indices de la tabla `nav_info`
--
ALTER TABLE `nav_info`
  ADD PRIMARY KEY (`id_nav`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_mesa` (`id_mesa`),
  ADD KEY `id_platillo` (`id_platillo`);

--
-- Indices de la tabla `platillos`
--
ALTER TABLE `platillos`
  ADD PRIMARY KEY (`id_platillo`),
  ADD KEY `id_seccion` (`id_seccion`);

--
-- Indices de la tabla `secciones`
--
ALTER TABLE `secciones`
  ADD PRIMARY KEY (`id_seccion`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email_usuario` (`email_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id_mesa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `nav_info`
--
ALTER TABLE `nav_info`
  MODIFY `id_nav` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `platillos`
--
ALTER TABLE `platillos`
  MODIFY `id_platillo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT de la tabla `secciones`
--
ALTER TABLE `secciones`
  MODIFY `id_seccion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`id_platillo`) REFERENCES `platillos` (`id_platillo`);

--
-- Filtros para la tabla `platillos`
--
ALTER TABLE `platillos`
  ADD CONSTRAINT `platillos_ibfk_1` FOREIGN KEY (`id_seccion`) REFERENCES `secciones` (`id_seccion`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

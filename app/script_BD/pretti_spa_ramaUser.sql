-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-07-2025 a las 16:39:36
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `pretti_spa`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `agenda`
--

CREATE TABLE `agenda` (
  `id_agenda` int(11) NOT NULL,
  `start` datetime NOT NULL,
  `end` datetime NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cita`
--

CREATE TABLE `cita` (
  `id_cita` int(11) NOT NULL,
  `observacion` text NOT NULL,
  `title` varchar(50) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_estado_cita` int(11) NOT NULL,
  `start` datetime NOT NULL,
  `end` datetime NOT NULL,
  `color` varchar(15) NOT NULL,
  `id_salon` int(11) NOT NULL,
  `abono` int(11) NOT NULL,
  `id_medio_pago_abono` int(11) NOT NULL,
  `fecha_agendamiento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cita`
--

INSERT INTO `cita` (`id_cita`, `observacion`, `title`, `id_cliente`, `id_servicio`, `id_usuario`, `id_estado_cita`, `start`, `end`, `color`, `id_salon`, `abono`, `id_medio_pago_abono`, `fecha_agendamiento`) VALUES
(17, 'Corte y lavado', 'Cita #1', 1, 1, 1, 1, '2025-07-03 08:00:00', '2025-07-03 10:00:00', '#FF5733', 1, 20000, 1, '2025-07-03 00:00:00'),
(18, 'Peinado especial', 'Cita #2', 2, 2, 3, 1, '2025-07-05 14:00:00', '2025-07-05 16:00:00', '#33C3FF', 2, 30000, 2, '2025-07-05 00:00:00'),
(19, 'Tinte completo', 'Cita #3', 3, 4, 1, 1, '2025-07-06 10:00:00', '2025-07-06 12:00:00', '#9B59B6', 1, 50000, 1, '2025-07-06 00:00:00'),
(20, 'Cepillado', 'Cita #4', 4, 5, 3, 1, '2025-07-08 09:00:00', '2025-07-08 11:00:00', '#1ABC9C', 2, 15000, 2, '2025-07-08 00:00:00'),
(21, 'Depilación', 'Cita #5', 5, 6, 1, 1, '2025-07-10 13:00:00', '2025-07-10 15:00:00', '#F39C12', 1, 10000, 1, '2025-07-10 00:00:00'),
(22, 'Tinte parcial', 'Cita #6', 6, 1, 3, 1, '2025-07-11 16:00:00', '2025-07-11 18:00:00', '#2ECC71', 2, 25000, 1, '2025-07-11 00:00:00'),
(23, 'Alisado', 'Cita #7', 7, 2, 1, 1, '2025-07-12 11:00:00', '2025-07-12 13:00:00', '#E74C3C', 1, 45000, 2, '2025-07-12 00:00:00'),
(24, 'Uñas acrílicas', 'Cita #8', 8, 4, 3, 1, '2025-07-15 15:00:00', '2025-07-15 17:00:00', '#3498DB', 2, 35000, 1, '2025-07-15 00:00:00'),
(25, 'Peinado boda', 'Cita #9', 9, 5, 1, 1, '2025-07-17 08:00:00', '2025-07-17 10:00:00', '#8E44AD', 1, 60000, 2, '2025-07-17 00:00:00'),
(26, 'Depilación cejas', 'Cita #10', 10, 6, 3, 1, '2025-07-18 10:00:00', '2025-07-18 12:00:00', '#16A085', 2, 8000, 1, '2025-07-18 00:00:00'),
(27, 'Corte express', 'Cita #11', 1, 1, 1, 1, '2025-07-23 09:00:00', '2025-07-23 11:00:00', '#FF5733', 1, 12000, 2, '2025-07-22 00:00:00'),
(28, 'Peinado diario', 'Cita #12', 2, 2, 3, 1, '2025-07-24 10:00:00', '2025-07-24 12:00:00', '#33C3FF', 2, 18000, 1, '2025-07-22 00:00:00'),
(29, 'Tinte raíces', 'Cita #13', 3, 4, 1, 1, '2025-07-25 13:00:00', '2025-07-25 15:00:00', '#9B59B6', 1, 28000, 2, '2025-07-22 00:00:00'),
(30, 'Cepillado largo', 'Cita #14', 4, 5, 3, 1, '2025-07-26 11:00:00', '2025-07-26 13:00:00', '#1ABC9C', 2, 20000, 1, '2025-07-22 00:00:00'),
(31, 'Manicure', 'Cita #15', 5, 6, 1, 1, '2025-07-27 15:00:00', '2025-07-27 17:00:00', '#F39C12', 1, 10000, 2, '2025-07-22 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `nombre_1` varchar(25) NOT NULL,
  `nombre_2` varchar(25) DEFAULT NULL,
  `apellido_1` varchar(25) NOT NULL,
  `apellido_2` varchar(25) NOT NULL,
  `telefono` varchar(11) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `clave` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `id_estado_usuario` int(11) NOT NULL,
  `direccion` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `nombre_1`, `nombre_2`, `apellido_1`, `apellido_2`, `telefono`, `correo`, `clave`, `fecha_nacimiento`, `id_estado_usuario`, `direccion`) VALUES
(1, 'Carlos', 'Andrés', 'Pérez', 'Gómez', '3111234567', 'robinalzaedu@gmail.com', '12345678', '1990-05-15', 1, 'CRA 10 #20-01'),
(2, 'María', 'Fernanda', 'Rodriguez', 'López', '3117654321', 'maria@example.com', 'clave456', '1985-10-22', 1, 'CALLE 45 #12-34'),
(3, 'Juan', 'David', 'Martínez', 'Ríos', '3119876543', 'juan@example.com', 'clave789', '1992-03-09', 1, 'DIAG 23 #45-67'),
(4, 'Ana', 'Lucía', 'González', 'Moreno', '3132345678', 'ana@example.com', 'clave321', '1998-07-12', 2, 'TRANS 56 #78-90'),
(5, 'Luis', 'Alberto', 'Ramírez', 'Castro', '3148765432', 'luis@example.com', 'clave654', '1980-01-28', 2, 'CRA 77 #10-20'),
(6, 'Laura', 'Isabel', 'Cortés', 'Vargas', '3153456789', 'laura@example.com', 'clave987', '1995-11-05', 1, 'CALLE 12 #34-56'),
(7, 'Pedro', 'Javier', 'Mendoza', 'Ruiz', '3164567890', 'pedro@example.com', 'clave159', '1991-09-14', 1, 'DIAG 89 #12-34'),
(8, 'Sofía', 'Mariana', 'Herrera', 'Díaz', '3175678901', 'sofia@example.com', 'clave753', '1996-02-17', 2, 'TRANS 10 #90-21'),
(9, 'Andrés', 'Felipe', 'Ortiz', 'Salazar', '3186789012', 'andres@example.com', 'clave852', '1989-06-30', 1, 'CRA 99 #11-22'),
(10, 'Valentina', 'Camila', 'Torres', 'Mejía', '3197890123', 'valentina@example.com', 'clave951', '2000-12-25', 2, 'CALLE 100 #50-60'),
(19, 'dfgh', 'defrgth', 'sdfgh', 'sdfgh', '3114567890', 'sddsdsd@gmial.com', '1234567888', '2025-06-13', 1, 'CALLE 100 #50-00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_factura`
--

CREATE TABLE `detalle_factura` (
  `id_cita` int(11) NOT NULL,
  `id_factura` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_cita`
--

CREATE TABLE `estado_cita` (
  `id_estado_cita` int(11) NOT NULL,
  `estado_cita` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado_cita`
--

INSERT INTO `estado_cita` (`id_estado_cita`, `estado_cita`) VALUES
(1, 'pendiente'),
(2, 'realizada'),
(3, 'cancelada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_usuario`
--

CREATE TABLE `estado_usuario` (
  `id_estado_usuario` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado_usuario`
--

INSERT INTO `estado_usuario` (`id_estado_usuario`, `descripcion`) VALUES
(1, 'Activo'),
(2, 'Inactivo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factura`
--

CREATE TABLE `factura` (
  `id_factura` int(11) NOT NULL,
  `consecutivo` text NOT NULL,
  `valor_total` double NOT NULL,
  `id_medio_pago` int(11) NOT NULL,
  `fecha_factura` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medio_pago`
--

CREATE TABLE `medio_pago` (
  `id_medio_pago` int(11) NOT NULL,
  `descripcion` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `medio_pago`
--

INSERT INTO `medio_pago` (`id_medio_pago`, `descripcion`) VALUES
(1, 'Efectivo'),
(2, 'Nequi'),
(3, 'Daviplata');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil`
--

CREATE TABLE `perfil` (
  `id_perfil` int(11) NOT NULL,
  `perfil` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfil`
--

INSERT INTO `perfil` (`id_perfil`, `perfil`) VALUES
(1, 'Administrador'),
(2, 'Usuario'),
(3, 'Cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `progenitor`
--

CREATE TABLE `progenitor` (
  `progenitor` varchar(50) NOT NULL,
  `id_cliente` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salon`
--

CREATE TABLE `salon` (
  `id_salon` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `direccion` text NOT NULL,
  `telefono` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `salon`
--

INSERT INTO `salon` (`id_salon`, `nombre`, `direccion`, `telefono`) VALUES
(1, 'Pretti SPA', 'xxx xxx xxx', '3007897147'),
(2, 'Las margaritas', 'xxx xxx xxx', '3007897147');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio`
--

CREATE TABLE `servicio` (
  `descripcion` varchar(50) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `valor` double NOT NULL,
  `id_tiempo_servicio` int(11) NOT NULL,
  `id_tipo_servicio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicio`
--

INSERT INTO `servicio` (`descripcion`, `id_servicio`, `valor`, `id_tiempo_servicio`, `id_tipo_servicio`) VALUES
('Semi permanente', 1, 49000, 1, 1),
('Pelo a Pelo', 2, 100000, 2, 2),
('Premium', 4, 100000, 1, 2),
('asdsad', 5, 30000, 1, 1),
('Prueba 2', 6, 25000, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio_permiso`
--

CREATE TABLE `servicio_permiso` (
  `id_servicio` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicio_permiso`
--

INSERT INTO `servicio_permiso` (`id_servicio`, `id_usuario`) VALUES
(1, 1),
(2, 1),
(3, 1),
(2, 25),
(1, 26),
(1, 2),
(2, 1),
(1, 4),
(1, 1),
(2, 1),
(3, 1),
(2, 25),
(1, 26),
(1, 2),
(2, 1),
(1, 4),
(3, 3),
(1, 1),
(2, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiempo_servicio`
--

CREATE TABLE `tiempo_servicio` (
  `id_tiempo_servicio` int(11) NOT NULL,
  `descripcion` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tiempo_servicio`
--

INSERT INTO `tiempo_servicio` (`id_tiempo_servicio`, `descripcion`) VALUES
(1, 2),
(2, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_servicio`
--

CREATE TABLE `tipo_servicio` (
  `id_tipo_servicio` int(11) NOT NULL,
  `tipo_servicio` varchar(50) NOT NULL,
  `color` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_servicio`
--

INSERT INTO `tipo_servicio` (`id_tipo_servicio`, `tipo_servicio`, `color`) VALUES
(1, 'Manicure', ''),
(2, 'Pesta', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre_1` varchar(25) NOT NULL,
  `nombre_2` varchar(25) NOT NULL,
  `apellido_1` varchar(25) NOT NULL,
  `apellido_2` varchar(25) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `clave` varchar(25) NOT NULL,
  `id_perfil` int(11) NOT NULL,
  `id_estado_usuario` int(11) NOT NULL,
  `id_salon` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre_1`, `nombre_2`, `apellido_1`, `apellido_2`, `direccion`, `correo`, `clave`, `id_perfil`, `id_estado_usuario`, `id_salon`) VALUES
(1, 'Angel', 'Nicolas', 'Aguirre', 'Carpeta', 'xxx xxx xxx ', 'nicolas@gmail.com', '1234', 1, 1, 1),
(3, 'Robinson', 'DAvid', 'Alza', 'Lara', 'xx xx xx', 'robin@gmail.com', '1234', 1, 1, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `agenda`
--
ALTER TABLE `agenda`
  ADD PRIMARY KEY (`id_agenda`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `cita`
--
ALTER TABLE `cita`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_servicio` (`id_servicio`),
  ADD KEY `id_estado_cita` (`id_estado_cita`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_salon` (`id_salon`),
  ADD KEY `id_medio_pago_abono` (`id_medio_pago_abono`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`),
  ADD KEY `id_estado_usuario` (`id_estado_usuario`);

--
-- Indices de la tabla `detalle_factura`
--
ALTER TABLE `detalle_factura`
  ADD KEY `id_factura` (`id_factura`);

--
-- Indices de la tabla `estado_cita`
--
ALTER TABLE `estado_cita`
  ADD PRIMARY KEY (`id_estado_cita`);

--
-- Indices de la tabla `estado_usuario`
--
ALTER TABLE `estado_usuario`
  ADD PRIMARY KEY (`id_estado_usuario`);

--
-- Indices de la tabla `factura`
--
ALTER TABLE `factura`
  ADD PRIMARY KEY (`id_factura`),
  ADD KEY `id_medio_pago` (`id_medio_pago`);

--
-- Indices de la tabla `medio_pago`
--
ALTER TABLE `medio_pago`
  ADD PRIMARY KEY (`id_medio_pago`);

--
-- Indices de la tabla `perfil`
--
ALTER TABLE `perfil`
  ADD PRIMARY KEY (`id_perfil`);

--
-- Indices de la tabla `progenitor`
--
ALTER TABLE `progenitor`
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `salon`
--
ALTER TABLE `salon`
  ADD PRIMARY KEY (`id_salon`);

--
-- Indices de la tabla `servicio`
--
ALTER TABLE `servicio`
  ADD PRIMARY KEY (`id_servicio`),
  ADD KEY `id_tiempo_servicio` (`id_tiempo_servicio`),
  ADD KEY `id_tipo_servicio` (`id_tipo_servicio`);

--
-- Indices de la tabla `servicio_permiso`
--
ALTER TABLE `servicio_permiso`
  ADD KEY `id_servicio` (`id_servicio`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `tiempo_servicio`
--
ALTER TABLE `tiempo_servicio`
  ADD PRIMARY KEY (`id_tiempo_servicio`);

--
-- Indices de la tabla `tipo_servicio`
--
ALTER TABLE `tipo_servicio`
  ADD PRIMARY KEY (`id_tipo_servicio`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_estado_usuario` (`id_estado_usuario`),
  ADD KEY `id_perfil` (`id_perfil`),
  ADD KEY `id_salon` (`id_salon`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cita`
--
ALTER TABLE `cita`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `factura`
--
ALTER TABLE `factura`
  MODIFY `id_factura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `medio_pago`
--
ALTER TABLE `medio_pago`
  MODIFY `id_medio_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cita`
--
ALTER TABLE `cita`
  ADD CONSTRAINT `cita_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  ADD CONSTRAINT `cita_ibfk_2` FOREIGN KEY (`id_estado_cita`) REFERENCES `estado_cita` (`id_estado_cita`),
  ADD CONSTRAINT `cita_ibfk_3` FOREIGN KEY (`id_servicio`) REFERENCES `servicio` (`id_servicio`),
  ADD CONSTRAINT `cita_ibfk_4` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `cita_ibfk_5` FOREIGN KEY (`id_salon`) REFERENCES `salon` (`id_salon`),
  ADD CONSTRAINT `cita_ibfk_6` FOREIGN KEY (`id_medio_pago_abono`) REFERENCES `medio_pago` (`id_medio_pago`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_estado_usuario`) REFERENCES `estado_usuario` (`id_estado_usuario`),
  ADD CONSTRAINT `usuario_ibfk_2` FOREIGN KEY (`id_perfil`) REFERENCES `perfil` (`id_perfil`),
  ADD CONSTRAINT `usuario_ibfk_3` FOREIGN KEY (`id_salon`) REFERENCES `salon` (`id_salon`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-06-2025 a las 02:24:27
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
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cita`
--

CREATE TABLE `cita` (
  `id_cita` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `id_estado_cita` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `nombre_1` varchar(25) NOT NULL,
  `nombre_2` varchar(25) NOT NULL,
  `apellido_1` varchar(25) NOT NULL,
  `apellido_2` varchar(25) NOT NULL,
  `telefono` varchar(11) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `clave` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `valor_total` double NOT NULL,
  `id_medio_pago` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medio_pago`
--

CREATE TABLE `medio_pago` (
  `id_medio_pago` int(11) NOT NULL,
  `medio_pago` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
('Semi permanente', 1, 40000, 1, 1),
('Pelo a Pelo', 2, 100000, 2, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio_permiso`
--

CREATE TABLE `servicio_permiso` (
  `id_servicio` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `tipo_servicio` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_servicio`
--

INSERT INTO `tipo_servicio` (`id_tipo_servicio`, `tipo_servicio`) VALUES
(1, 'Manicure'),
(2, 'Pesta');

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
  `id_estado_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre_1`, `nombre_2`, `apellido_1`, `apellido_2`, `direccion`, `correo`, `clave`, `id_perfil`, `id_estado_usuario`) VALUES
(1, 'Angel', 'Nicolas', 'Aguirre', 'Carpeta', 'xxx xxx xxx', 'nicolas@gmail.com', '1234', 1, 1),
(22, 'Carlos', 'Andrés', 'Pérez', 'Gómez', 'Calle 1 #23-45', 'carlos1@example.com', 'clave123', 1, 1),
(23, 'Laura', 'María', 'Rodríguez', 'Ruiz', 'Carrera 2 #45-67', 'laura2@example.com', 'clave123', 1, 1),
(24, 'Miguel', 'Ángel', 'Ramírez', 'López', 'Calle 3 #12-34', 'miguel3@example.com', 'clave123', 2, 1),
(25, 'Sandra', 'Lucía', 'García', 'Martínez', 'Carrera 4 #56-78', 'sandra4@example.com', 'clave123', 2, 1),
(26, 'Paula', 'Andrea', 'Torres', 'Hernández', 'Calle 5 #90-12', 'paula5@example.com', 'clave123', 2, 1),
(27, 'Anuzca', 'Paola', 'Jiménez', 'Holas', 'Carrera 6 #11-22', 'ana6@example.com', 'wsewr', 3, 1),
(28, 'Diana', 'Carolina', 'Ortiz', 'Mejía', 'Carrera 8 #55-66', 'diana7@example.com', 'clave123', 3, 1),
(29, 'Marcela', 'Juliana', 'Reyes', 'Zapata', 'Carrera 10 #99-00', 'marcela8@example.com', 'clave123', 3, 1),
(30, 'Claudia', 'Patricia', 'Bermúdez', 'Peña', 'Carrera 12 #14-15', 'claudia9@example.com', 'clave123', 3, 1),
(31, 'Daniela', 'Sofía', 'Molina', 'Arias', 'Carrera 14 #18-19', 'daniela10@example.com', 'clave123', 3, 1),
(32, 'Camila', 'Fernanda', 'Vega', 'Acosta', 'Carrera 16 #22-23', 'camila11@example.com', 'clave123', 3, 1),
(33, 'Tatiana', 'Isabel', 'Padilla', 'Moreno', 'Carrera 18 #26-27', 'tatiana12@example.com', 'clave123', 3, 1),
(34, 'Natalia', 'Ximena', 'Cárdenas', 'Beltrán', 'Carrera 20 #30-31', 'natalia13@example.com', 'clave123', 3, 1),
(35, 'Juliana', 'Estefanía', 'Muñoz', 'Valencia', 'Calle 21 #32-33', 'juliana14@example.com', 'clave123', 3, 1),
(36, 'Melissa', 'Alejandra', 'Rojas', 'Gómez', 'Carrera 22 #34-35', 'melissa15@example.com', 'clave123', 3, 1),
(37, 'Valentina', 'Lucía', 'Moreno', 'Castaño', 'Calle 23 #36-37', 'valentina16@example.com', 'clave123', 3, 1),
(38, 'Sofía', 'Mariana', 'López', 'Téllez', 'Carrera 24 #38-39', 'sofia17@example.com', 'clave123', 3, 1),
(39, 'Isabela', 'Nicole', 'Ramírez', 'Uribe', 'Calle 25 #40-41', 'isabela18@example.com', 'clave123', 3, 1),
(40, 'Manuela', 'Antonia', 'Cruz', 'Delgado', 'Carrera 26 #42-43', 'manuela19@example.com', 'clave123', 3, 1),
(41, 'Luisa', 'Gabriela', 'Castillo', 'Martínez', 'Calle 27 #44-45', 'luisa20@example.com', 'clave123', 3, 1),
(43, 'z', 'z', 'z', 'z', 'nicolqas@gmail.com', 'qwdw', '1', 1, 1),
(44, 'qwe', 'qwe', 'qwe', 'qwe', 'nicolas11@gmail.com', 'qqqq', '', 1, 1),
(45, 'Oscar', 'Alirio', 'Perez', 'Carpeta', 'oscarg@gmail.com', '1234', '', 1, 1),
(51, 'qwe', 'qwe', 'wqewq', 'qweew', '', 'raul@dfs.com', '23423', 1, 1),
(52, 'ddsa', 'asdsad', 'asdsad', 'asdsada', 'sssss', '13232@asd.com', '123321', 1, 1),
(53, 'Edgar', 'gio', 'Castillo', 'Pene', 'asd asd asd', 'pene@gmail.com', '234e', 1, 1);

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
  ADD KEY `id_estado_cita` (`id_estado_cita`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`);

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
  ADD KEY `id_perfil` (`id_perfil`),
  ADD KEY `id_estado_usuario` (`id_estado_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `agenda`
--
ALTER TABLE `agenda`
  MODIFY `id_agenda` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cita`
--
ALTER TABLE `cita`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estado_cita`
--
ALTER TABLE `estado_cita`
  MODIFY `id_estado_cita` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estado_usuario`
--
ALTER TABLE `estado_usuario`
  MODIFY `id_estado_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `factura`
--
ALTER TABLE `factura`
  MODIFY `id_factura` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `medio_pago`
--
ALTER TABLE `medio_pago`
  MODIFY `id_medio_pago` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `perfil`
--
ALTER TABLE `perfil`
  MODIFY `id_perfil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `servicio`
--
ALTER TABLE `servicio`
  MODIFY `id_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tiempo_servicio`
--
ALTER TABLE `tiempo_servicio`
  MODIFY `id_tiempo_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipo_servicio`
--
ALTER TABLE `tipo_servicio`
  MODIFY `id_tipo_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `agenda`
--
ALTER TABLE `agenda`
  ADD CONSTRAINT `agenda_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `cita`
--
ALTER TABLE `cita`
  ADD CONSTRAINT `cita_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  ADD CONSTRAINT `cita_ibfk_2` FOREIGN KEY (`id_servicio`) REFERENCES `servicio` (`id_servicio`),
  ADD CONSTRAINT `cita_ibfk_3` FOREIGN KEY (`id_estado_cita`) REFERENCES `estado_cita` (`id_estado_cita`);

--
-- Filtros para la tabla `detalle_factura`
--
ALTER TABLE `detalle_factura`
  ADD CONSTRAINT `detalle_factura_ibfk_1` FOREIGN KEY (`id_factura`) REFERENCES `factura` (`id_factura`);

--
-- Filtros para la tabla `factura`
--
ALTER TABLE `factura`
  ADD CONSTRAINT `factura_ibfk_1` FOREIGN KEY (`id_medio_pago`) REFERENCES `medio_pago` (`id_medio_pago`);

--
-- Filtros para la tabla `progenitor`
--
ALTER TABLE `progenitor`
  ADD CONSTRAINT `progenitor_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`);

--
-- Filtros para la tabla `servicio`
--
ALTER TABLE `servicio`
  ADD CONSTRAINT `servicio_ibfk_1` FOREIGN KEY (`id_tiempo_servicio`) REFERENCES `tiempo_servicio` (`id_tiempo_servicio`),
  ADD CONSTRAINT `servicio_ibfk_2` FOREIGN KEY (`id_tipo_servicio`) REFERENCES `tipo_servicio` (`id_tipo_servicio`);

--
-- Filtros para la tabla `servicio_permiso`
--
ALTER TABLE `servicio_permiso`
  ADD CONSTRAINT `servicio_permiso_ibfk_1` FOREIGN KEY (`id_servicio`) REFERENCES `servicio` (`id_servicio`),
  ADD CONSTRAINT `servicio_permiso_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_perfil`) REFERENCES `perfil` (`id_perfil`),
  ADD CONSTRAINT `usuario_ibfk_2` FOREIGN KEY (`id_estado_usuario`) REFERENCES `estado_usuario` (`id_estado_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

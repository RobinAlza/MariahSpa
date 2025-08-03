-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-07-2025 a las 18:16:13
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
  `id_salon` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cita`
--

INSERT INTO `cita` (`id_cita`, `observacion`, `title`, `id_cliente`, `id_servicio`, `id_usuario`, `id_estado_cita`, `start`, `end`, `color`, `id_salon`) VALUES
(5, 'MAnos suaves', 'Semi Permanente', 1, 2, 1, 1, '2025-07-04 06:00:00', '2025-07-04 08:00:00', '#68fffa', 1),
(6, 'Puede que se demore un poquito', 'Sapa', 9, 4, 1, 1, '2025-07-05 10:00:00', '2025-07-05 12:00:00', '#68fffa', 1),
(7, 'dxgfchvjbknlm', 'PRUEBA', 2, 1, 1, 1, '2025-07-11 08:00:00', '2025-07-11 10:00:00', '#333333', 1),
(8, 'SDFGHNJ', 'PRUEBA', 1, 1, 2, 1, '2025-07-17 12:00:00', '2025-07-17 14:00:00', '#333333', 1),
(9, '22', 'PRUEBA', 1, 1, 1, 1, '2025-07-18 08:00:00', '2025-07-18 10:00:00', '#333333', 1),
(10, '22', 'PRUEBA', 1, 1, 2, 1, '2025-07-18 18:00:00', '2025-07-18 20:00:00', '#333333', 1),
(11, 'Prueba de confirmación por correo', 'PRUEBA', 1, 3, 1, 1, '2025-07-21 10:00:00', '2025-07-21 12:00:00', '#333333', 1),
(12, 'Prueba de confirmación por correo 2', 'PRUEBA', 1, 1, 1, 1, '2025-07-22 08:00:00', '2025-07-22 10:00:00', '#333333', 1),
(13, 'Prueba de confirmación por correo 2', 'PRUEBA', 1, 1, 1, 1, '2025-07-22 08:00:00', '2025-07-22 10:00:00', '#333333', 1),
(14, 'Prueba de confirmación por correo 3', 'PRUEBA', 1, 1, 1, 1, '2025-07-23 08:00:00', '2025-07-23 10:00:00', '#333333', 1),
(15, 'Prueba de confirmación por correo 5', 'PRUEBA', 1, 1, 1, 1, '2025-07-24 10:00:00', '2025-07-24 12:00:00', '#333333', 1),
(16, 'pruebaaa 16', 'PRUEBA', 1, 2, 1, 1, '2025-07-25 08:00:00', '2025-07-25 10:00:00', '#333333', 1),
(17, 'prueba 1001', 'PRUEBA', 1, 1, 1, 1, '2025-07-26 08:00:00', '2025-07-26 10:00:00', '#333333', 1),
(18, 'pruebaaaa 1002', 'PRUEBA', 1, 3, 1, 1, '2025-07-28 08:00:00', '2025-07-28 10:00:00', '#333333', 1),
(19, 'prueba de varias citas 2', 'PRUEBA', 1, 3, 1, 1, '2025-07-28 10:00:00', '2025-07-28 12:00:00', '#333333', 1),
(20, 'prueba de varias citas 2', 'PRUEBA', 1, 1, 2, 1, '2025-07-28 20:00:00', '2025-07-28 22:00:00', '#333333', 1),
(21, 'prueba mejorar 2', 'PRUEBA', 1, 1, 1, 1, '2025-07-30 08:00:00', '2025-07-30 10:00:00', '#333333', 1),
(22, 'prueba mejorar 2', 'PRUEBA', 1, 1, 4, 1, '2025-07-30 10:00:00', '2025-07-30 12:00:00', '#333333', 1),
(23, 'prtuba citas', 'PRUEBA', 1, 3, 1, 1, '2025-07-21 14:00:00', '2025-07-21 16:00:00', '#333333', 1);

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
(1, 'Carlos', 'Andrés', 'Pérez', 'Gómez', '3111234567', 'robinsonalzalara@gmail.com', '12345678', '1990-05-15', 1, 'CRA 10 #20-01'),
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
-- Estructura de tabla para la tabla `compra_producto`
--

CREATE TABLE `compra_producto` (
  `id_compra_producto` int(11) NOT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `valor_unitario` decimal(10,2) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `fecha_compra` datetime DEFAULT current_timestamp(),
  `observacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compra_producto`
--

INSERT INTO `compra_producto` (`id_compra_producto`, `id_producto`, `id_proveedor`, `valor_unitario`, `cantidad`, `total`, `fecha_compra`, `observacion`) VALUES
(1, 1, 1, 8500.00, 10, 85000.00, '2025-07-16 23:56:53', 'Compra inicial de shampoo'),
(2, 2, 1, 12000.00, 5, 60000.00, '2025-07-16 23:56:53', 'Mascarillas para tratamientos capilares'),
(3, 3, 1, 9500.00, 8, 76000.00, '2025-07-16 23:56:53', 'Reabastecimiento aceite barba'),
(4, 4, 1, 7000.00, 15, 105000.00, '2025-07-16 23:56:53', 'Gel fijador extra fuerte'),
(5, 5, 1, 11000.00, 6, 66000.00, '2025-07-16 23:56:53', 'Crema hidratante para rostro'),
(6, 6, 1, 9800.00, 12, 117600.00, '2025-07-16 23:56:53', 'Nuevo lote de tónicos capilares'),
(7, 7, 1, 25000.00, 4, 100000.00, '2025-07-16 23:56:53', 'Cepillos térmicos profesionales'),
(8, 8, 1, 7500.00, 9, 67500.00, '2025-07-16 23:56:53', 'Cera mate para peinados'),
(9, 9, 1, 38000.00, 3, 114000.00, '2025-07-16 23:56:53', 'Kit de tijeras de peluquería'),
(10, 10, 1, 8000.00, 20, 160000.00, '2025-07-16 23:56:53', 'Acondicionador con aroma natural'),
(13, 1, 1, 10.00, 10000, 100000.00, '2025-07-20 19:38:16', 'mascarilla capilar comprada en el centro'),
(14, 2, 2, 10.00, 10000, 100000.00, '2025-07-21 01:42:37', 'zczxczxc'),
(15, 2, 1, 20000.00, 1, 20000.00, '2025-07-21 03:02:03', 'AZXDAD'),
(16, 10, 1, 12000.00, 10, 120000.00, '2025-07-21 03:03:09', 'sdffd'),
(17, 6, 5, 10000.00, 5, 50000.00, '2025-07-21 03:20:20', 'asdcsc'),
(18, 2, 2, 2000.00, 10, 20000.00, '2025-07-21 03:20:20', 'qswdwd');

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
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id_producto`, `nombre`, `descripcion`) VALUES
(1, 'Shampoo Anticaspa', 'Shampoo especializado para eliminar la caspa'),
(2, 'Mascarilla Capilar', 'Mascarilla nutritiva con keratina'),
(3, 'Aceite para barba', 'Aceite hidratante para el cuidado de la barba'),
(4, 'Gel fijador', 'Gel extra fuerte para peinados duraderos'),
(5, 'Crema hidratante', 'Crema para hidratación profunda del rostro'),
(6, 'Tónico capilar', 'Tónico para fortalecer el crecimiento del cabello'),
(7, 'Cepillo térmico', 'Cepillo especial para peinado con calor'),
(8, 'Cera para peinar', 'Cera con acabado mate'),
(9, 'Kit de tijeras', 'Juego de tijeras para peluquería profesional'),
(10, 'Acondicionador', 'Acondicionador con extractos naturales');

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
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `id_proveedor` int(11) NOT NULL,
  `nombre_provedor` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id_proveedor`, `nombre_provedor`) VALUES
(1, 'Generico'),
(2, 'Suministros esteticos Andina'),
(3, 'BioLab Proveedores'),
(4, 'TecnoFarma SAS'),
(5, 'Distribuciones La Esperanza');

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
('Semi permanente', 1, 45000, 1, 1),
('Pelo a Pelo', 2, 100000, 2, 2),
('Picha a picha', 3, 30000, 1, 1),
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
(1, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stock_producto`
--

CREATE TABLE `stock_producto` (
  `id_producto` int(11) NOT NULL,
  `cantidad_actual` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `stock_producto`
--

INSERT INTO `stock_producto` (`id_producto`, `cantidad_actual`) VALUES
(1, 10),
(2, 5),
(3, 8),
(4, 15),
(5, 6),
(6, 12),
(7, 4),
(8, 9),
(9, 3),
(10, 20);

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
(2, 'Robinsito', '', 'Alza', 'Lara', 'Calle  104 # 14-63', 'robinalzaedu@gmail.com', '123456', 1, 1, 1),
(3, 'Laura', 'Marcela', 'Gómez', 'Rodríguez', 'Calle 12 #34-56', 'laura.gomez@pretti.com', 'clave123', 2, 1, 1),
(4, 'Carlos', 'Eduardo', 'Martínez', 'López', 'Cra 45 #23-11', 'carlos.martinez@pretti.com', 'clave123', 2, 1, 1),
(5, 'Diana', 'Lucía', 'Pérez', 'Jiménez', 'Transv 78 #21-15', 'diana.perez@pretti.com', 'clave123', 2, 1, 1),
(6, 'Javier', 'Andrés', 'Ramírez', 'Castro', 'Av. Caracas #20-80', 'javier.ramirez@pretti.com', 'clave123', 2, 1, 1),
(7, 'María', 'Isabel', 'Torres', 'Mejía', 'Calle 33 #11-90', 'maria.torres@pretti.com', 'clave123', 2, 1, 1),
(8, 'Camilo', 'José', 'García', 'Ortiz', 'Cra 10 #44-22', 'camilo.garcia@pretti.com', 'clave123', 2, 1, 1),
(9, 'Andrea', 'Paola', 'Morales', 'Vega', 'Calle 8 #20-20', 'andrea.morales@pretti.com', 'clave123', 2, 1, 1),
(10, 'Fernando', 'Alonso', 'Suárez', 'Guzmán', 'Cra 33 #13-77', 'fernando.suarez@pretti.com', 'clave123', 2, 1, 1),
(11, 'Catalina', 'Sofía', 'Herrera', 'Campos', 'Calle 19 #50-15', 'catalina.herrera@pretti.com', 'clave123', 2, 1, 1),
(12, 'Manuel', 'Esteban', 'Delgado', 'Rivas', 'Cra 27 #40-30', 'manuel.delgado@pretti.com', 'clave123', 2, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vale`
--

CREATE TABLE `vale` (
  `id_vale` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT current_timestamp(),
  `observacion` varchar(250) NOT NULL,
  `usuario_solicita` int(11) NOT NULL,
  `usuario_autoriza` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vale`
--

INSERT INTO `vale` (`id_vale`, `valor`, `fecha_hora`, `observacion`, `usuario_solicita`, `usuario_autoriza`) VALUES
(1, 50000.00, '2025-07-01 10:00:00', 'Compra de insumos para cabina 1', 2, 1),
(2, 30000.00, '2025-07-02 11:30:00', 'Reembolso de gastos de transporte', 2, 1),
(3, 120000.00, '2025-07-03 09:45:00', 'Compra de aceites esenciales', 2, 1),
(4, 80000.00, '2025-07-04 14:20:00', 'Reparación de camilla en salón 2', 2, 1),
(5, 25000.00, '2025-07-05 16:15:00', 'Papelería para recepción', 2, 1),
(6, 45000.00, '2025-07-06 12:00:00', 'Mantenimiento de equipos de depilación', 2, 1),
(7, 60000.00, '2025-07-07 13:30:00', 'Reposición de batas y toallas', 2, 1),
(8, 150000.00, '2025-07-08 10:10:00', 'Compra de productos faciales premium', 2, 1),
(9, 70000.00, '2025-07-09 09:00:00', 'Arreglo de sistema eléctrico en sala 3', 2, 1),
(10, 35000.00, '2025-07-10 15:45:00', 'Capacitación técnica de personal nuevo', 2, 1),
(11, 10000.00, '2025-07-15 15:50:28', 'prestamo', 4, 2),
(12, 400000.00, '2025-07-16 00:10:54', 'swexdcrtfvgybhjn', 6, 2),
(13, 10000.00, '2025-07-20 17:30:53', 'adelanto mes de julio', 3, 2);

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
  ADD KEY `id_salon` (`id_salon`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`),
  ADD KEY `id_estado_usuario` (`id_estado_usuario`);

--
-- Indices de la tabla `compra_producto`
--
ALTER TABLE `compra_producto`
  ADD PRIMARY KEY (`id_compra_producto`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `fk_proveedor` (`id_proveedor`);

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
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `progenitor`
--
ALTER TABLE `progenitor`
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id_proveedor`);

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
-- Indices de la tabla `stock_producto`
--
ALTER TABLE `stock_producto`
  ADD PRIMARY KEY (`id_producto`);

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
-- Indices de la tabla `vale`
--
ALTER TABLE `vale`
  ADD PRIMARY KEY (`id_vale`),
  ADD KEY `fk_vale_usuario_solicita` (`usuario_solicita`),
  ADD KEY `fk_vale_usuario_autoriza` (`usuario_autoriza`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cita`
--
ALTER TABLE `cita`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `compra_producto`
--
ALTER TABLE `compra_producto`
  MODIFY `id_compra_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `vale`
--
ALTER TABLE `vale`
  MODIFY `id_vale` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
  ADD CONSTRAINT `cita_ibfk_5` FOREIGN KEY (`id_salon`) REFERENCES `salon` (`id_salon`);

--
-- Filtros para la tabla `compra_producto`
--
ALTER TABLE `compra_producto`
  ADD CONSTRAINT `compra_producto_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedor` (`id_proveedor`);

--
-- Filtros para la tabla `stock_producto`
--
ALTER TABLE `stock_producto`
  ADD CONSTRAINT `stock_producto_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_estado_usuario`) REFERENCES `estado_usuario` (`id_estado_usuario`),
  ADD CONSTRAINT `usuario_ibfk_2` FOREIGN KEY (`id_perfil`) REFERENCES `perfil` (`id_perfil`),
  ADD CONSTRAINT `usuario_ibfk_3` FOREIGN KEY (`id_salon`) REFERENCES `salon` (`id_salon`);

--
-- Filtros para la tabla `vale`
--
ALTER TABLE `vale`
  ADD CONSTRAINT `fk_vale_usuario_autoriza` FOREIGN KEY (`usuario_autoriza`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_vale_usuario_solicita` FOREIGN KEY (`usuario_solicita`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

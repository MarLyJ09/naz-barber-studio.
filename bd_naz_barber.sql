-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2026 a las 04:42:05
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
-- Base de datos: `bd_naz_barber`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_citas`
--

CREATE TABLE `tb_citas` (
  `id` int(11) NOT NULL,
  `cliente_nombre` varchar(100) NOT NULL,
  `cliente_telefono` varchar(20) NOT NULL,
  `servicio` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `estado` varchar(20) DEFAULT 'Pendiente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `aviso_cliente` varchar(255) DEFAULT 'Cita registrada correctamente. En espera de confirmación.',
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `solicitud_cliente` varchar(255) DEFAULT NULL,
  `tipo_solicitud` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_citas`
--

INSERT INTO `tb_citas` (`id`, `cliente_nombre`, `cliente_telefono`, `servicio`, `fecha`, `hora`, `estado`, `fecha_registro`, `aviso_cliente`, `fecha_actualizacion`, `solicitud_cliente`, `tipo_solicitud`) VALUES
(2, 'noemi', '4278569568', 'Corte de Cabello', '2026-11-18', '12:45:00', 'Pendiente', '2026-11-10 15:17:03', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(3, 'alan daniel cervantes', '4272442390', 'Barba', '2026-11-20', '17:30:00', 'Pendiente', '2026-11-19 01:36:52', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(4, 'trejo', '4271855766', 'Corte de Cabello', '2026-11-20', '12:30:00', 'Pendiente', '2026-11-19 01:46:50', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(5, 'Carlos Hernández', '4271000001', 'Corte clásico', '2026-11-24', '09:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(6, 'Luis Martínez', '4271000002', 'Degradado', '2026-11-24', '10:00:00', 'Confirmada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(7, 'José Ramírez', '4271000003', 'Corte y barba', '2026-11-24', '11:00:00', 'Completada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(8, 'Miguel Torres', '4271000004', 'Arreglo de barba', '2026-11-24', '12:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(9, 'Daniel López', '4271000005', 'Corte clásico', '2026-11-24', '13:00:00', 'Cancelada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(10, 'Fernando García', '4271000006', 'Degradado', '2026-11-25', '09:00:00', 'Confirmada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(11, 'Alejandro Sánchez', '4271000007', 'Corte y barba', '2026-11-25', '10:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(12, 'Ricardo Flores', '4271000008', 'Arreglo de barba', '2026-11-25', '11:00:00', 'Completada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(13, 'Jorge Ramírez', '4271000009', 'Corte clásico', '2026-11-25', '12:00:00', 'Confirmada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(14, 'Emiliano Cruz', '4271000010', 'Degradado', '2026-11-25', '13:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(15, 'Andrés Morales', '4271000011', 'Corte clásico', '2026-11-26', '09:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(16, 'Diego Navarro', '4271000012', 'Corte y barba', '2026-11-26', '10:00:00', 'Confirmada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(17, 'Roberto Castillo', '4271000013', 'Arreglo de barba', '2026-11-26', '11:00:00', 'Cancelada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(18, 'Eduardo Reyes', '4271000014', 'Degradado', '2026-11-26', '12:00:00', 'Completada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(19, 'Iván Mendoza', '4271000015', 'Corte clásico', '2026-11-26', '13:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(20, 'Sergio Vargas', '4271000016', 'Corte y barba', '2026-11-27', '09:00:00', 'Confirmada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(21, 'Arturo Jiménez', '4271000017', 'Degradado', '2026-11-27', '10:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(22, 'Óscar Aguilar', '4271000018', 'Corte clásico', '2026-11-27', '11:00:00', 'Completada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(23, 'Héctor Romero', '4271000019', 'Arreglo de barba', '2026-11-27', '12:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(24, 'Raúl Ortega', '4271000020', 'Corte y barba', '2026-11-27', '13:00:00', 'Cancelada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(25, 'Gabriel Rojas', '4271000021', 'Degradado', '2026-11-28', '09:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(26, 'Manuel Díaz', '4271000022', 'Corte clásico', '2026-11-28', '10:00:00', 'Confirmada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(27, 'Pablo Herrera', '4271000023', 'Arreglo de barba', '2026-11-28', '11:00:00', 'Completada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(28, 'Adrián Silva', '4271000024', 'Corte y barba', '2026-11-28', '12:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(29, 'Alberto Medina', '4271000025', 'Degradado', '2026-11-28', '13:00:00', 'Confirmada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(30, 'Esteban Luna', '4271000026', 'Corte clásico', '2026-11-30', '09:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(31, 'Mauricio Vega', '4271000027', 'Corte y barba', '2026-12-01', '10:00:00', 'Confirmada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(32, 'Francisco León', '4271000028', 'Degradado', '2026-12-02', '11:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(33, 'Cristian Soto', '4271000029', 'Arreglo de barba', '2026-12-03', '12:00:00', 'Completada', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(34, 'David Campos', '4271000030', 'Corte clásico', '2026-12-04', '13:00:00', 'Pendiente', '2026-11-23 16:55:46', 'Cita registrada correctamente. En espera de confirmación.', '2026-11-29 04:11:30', NULL, NULL),
(35, 'Johan Jimenez Hernández', '4271645609', 'Corte de Cabello', '2026-12-10', '13:00:00', 'Confirmada', '2026-11-29 04:22:56', '✅ ¡Tu cita fue CONFIRMADA! Te esperamos el 2026-12-10 a las 13:00 hrs para Corte de Cabello.', '2026-12-01 03:36:12', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_dias_bloqueados`
--

CREATE TABLE `tb_dias_bloqueados` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `motivo` varchar(150) DEFAULT 'Día no laboral'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_solicitudes`
--

CREATE TABLE `tb_solicitudes` (
  `id` int(11) NOT NULL,
  `cita_id` int(11) NOT NULL,
  `cliente_nombre` varchar(100) NOT NULL,
  `cliente_telefono` varchar(20) NOT NULL,
  `cita_actual` varchar(150) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `mensaje` text NOT NULL,
  `atendida` tinyint(1) DEFAULT 0,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_solicitudes`
--

INSERT INTO `tb_solicitudes` (`id`, `cita_id`, `cliente_nombre`, `cliente_telefono`, `cita_actual`, `tipo`, `mensaje`, `atendida`, `fecha_envio`) VALUES
(1, 35, 'Johan Jimenez Hernández', '4271645609', 'Corte de Cabello - 2026-12-04 15:30 hrs', 'Cambio de fecha u horario', 'quiero cambiar mi cita para el 5 de diciembre', 1, '2026-12-01 03:34:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_usuarios`
--

CREATE TABLE `tb_usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tb_usuarios`
--

INSERT INTO `tb_usuarios` (`id`, `usuario`, `password`) VALUES
(1, 'Naz Ruiz', '291025');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tb_citas`
--
ALTER TABLE `tb_citas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tb_dias_bloqueados`
--
ALTER TABLE `tb_dias_bloqueados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fecha` (`fecha`);

--
-- Indices de la tabla `tb_solicitudes`
--
ALTER TABLE `tb_solicitudes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tb_citas`
--
ALTER TABLE `tb_citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `tb_dias_bloqueados`
--
ALTER TABLE `tb_dias_bloqueados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tb_solicitudes`
--
ALTER TABLE `tb_solicitudes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

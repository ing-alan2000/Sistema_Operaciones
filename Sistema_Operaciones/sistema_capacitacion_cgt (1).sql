-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-11-2025 a las 07:08:18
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
-- Base de datos: `sistema_capacitacion_cgt`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `capacitaciones`
--

CREATE TABLE `capacitaciones` (
  `id` int(11) NOT NULL,
  `id_policia` int(11) NOT NULL,
  `compania` varchar(100) NOT NULL,
  `plantel` varchar(50) NOT NULL,
  `nombre_capacitacion` varchar(200) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `horario` time NOT NULL,
  `duracion` int(11) NOT NULL,
  `estatus` varchar(50) DEFAULT NULL,
  `nombre_capturador` varchar(100) DEFAULT NULL,
  `fecha_captura` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `capacitaciones`
--

INSERT INTO `capacitaciones` (`id`, `id_policia`, `compania`, `plantel`, `nombre_capacitacion`, `fecha_inicio`, `fecha_fin`, `horario`, `duracion`, `estatus`, `nombre_capturador`, `fecha_captura`) VALUES
(1, 2, 'Tango 1', 'toluca', 'curso formacion inicial', '2025-11-18', '2025-11-19', '22:31:00', 1, 'presente', 'juana arias', '2025-11-18 22:32:59'),
(2, 5, 'Coca 7', 'Toluca', 'curso formacion inicial', '2025-11-18', '2025-11-18', '23:08:00', 3, 'loc', 'Alberto Ramirez', '2025-11-18 23:36:15'),
(3, 4, 'Tango 4', 'Toluca', 'curso formacion inicial', '2025-11-18', '2025-11-18', '23:57:00', 2, NULL, NULL, NULL),
(4, 2, 'Tango 1', 'tlanepantla', 'curso formacion inicial', '2025-11-18', '2025-11-18', '23:57:00', 2, 'loc', 'Alberto Ramirez', '2025-11-18 23:58:33'),
(5, 6, 'Tango 1', 'Toluca', 'curso formacion inicial', '2025-11-19', '2025-11-19', '00:03:00', 1, 'presente', 'Alberto Ramirez', '2025-11-19 00:04:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `policias`
--

CREATE TABLE `policias` (
  `id` int(11) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `policias`
--

INSERT INTO `policias` (`id`, `nombre_completo`) VALUES
(1, 'Juan Pérez Hernández'),
(2, 'María García López'),
(3, 'Carlos Rodríguez Martínez'),
(4, 'Ana González Silva'),
(5, 'Miguel Ángel Torres Reyes'),
(6, 'Laura Mendoza Cruz'),
(7, 'José Luis Vargas Ortega'),
(8, 'Patricia Ramírez Flores'),
(9, 'Roberto Sánchez Castro'),
(10, 'Diana Morales Ríos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `jerarquia` enum('admin','usuario') NOT NULL,
  `compania` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`, `jerarquia`, `compania`) VALUES
(1, 'alan', 'Grupoimi22', 'admin', 'Direccion de Operaciones'),
(2, 'usuario1', 'Grupoimi11', 'usuario', 'Tango 1');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `capacitaciones`
--
ALTER TABLE `capacitaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_policia` (`id_policia`);

--
-- Indices de la tabla `policias`
--
ALTER TABLE `policias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `capacitaciones`
--
ALTER TABLE `capacitaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `policias`
--
ALTER TABLE `policias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `capacitaciones`
--
ALTER TABLE `capacitaciones`
  ADD CONSTRAINT `capacitaciones_ibfk_1` FOREIGN KEY (`id_policia`) REFERENCES `policias` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

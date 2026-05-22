-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql211.infinityfree.com
-- Tiempo de generación: 21-05-2026 a las 19:18:54
-- Versión del servidor: 11.4.10-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `if0_41987551_db_seguros`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `datos_clientes`
--

CREATE TABLE `datos_clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `telefono` varchar(10) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `estado` enum('pendiente','en progreso','finalizado :(','finalizado :)') DEFAULT 'pendiente'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `datos_clientes`
--

INSERT INTO `datos_clientes` (`id`, `nombre`, `telefono`, `correo`, `estado`) VALUES
(1, 'Juan Perez', '3001234567', 'juan@email.com', 'pendiente'),
(2, 'Maria Gomez', '3012345678', 'maria@email.com', 'en progreso'),
(3, 'Carlos Ruiz', '3023456789', 'carlos@email.com', 'finalizado :)'),
(4, 'Ana Torres', '3034567890', 'ana@email.com', 'finalizado :('),
(5, 'Luis Castro', '3045678901', 'luis@email.com', 'pendiente'),
(6, 'Camila Rojas', '3056789012', 'camila@email.com', 'en progreso'),
(7, 'Andres Morales', '3067890123', 'andres@email.com', 'finalizado :)'),
(8, 'Laura Diaz', '3078901234', 'laura@email.com', 'pendiente'),
(9, 'Sebastian Lopez', '3089012345', 'sebastian@email.com', 'finalizado :('),
(10, 'Valentina Herrera', '3090123456', 'valentina@email.com', 'en progreso'),
(11, 'Kevin Castro', '3101234567', 'kevin@cualquiercosa.edu.co', 'pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `descripcion_seguros`
--

CREATE TABLE `descripcion_seguros` (
  `id` int(11) NOT NULL,
  `nombreimg` varchar(200) DEFAULT NULL,
  `rutaimg` varchar(255) DEFAULT NULL,
  `titulo` varchar(100) DEFAULT NULL,
  `descripcion` varchar(10000) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguros_card`
--

CREATE TABLE `seguros_card` (
  `titulo` varchar(100) NOT NULL,
  `descripcion` varchar(10000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `seguros_card`
--

INSERT INTO `seguros_card` (`titulo`, `descripcion`) VALUES
('Seguro de Vida', 'Protección financiera para tu familia con coberturas adaptadas\r\na distintas etapas de la vida'),
('Seguro de Salud', 'Accede a opciones de respaldo médico y atención cuando lo necesites.'),
('Seguro Vehicular', 'Cobertura frente a accidentes, daños y diferentes situaciones\r\ndel día a día.'),
('Seguro Hogar', 'Protección para tu vivienda y tranquilidad para tu familia.\r\n');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `datos_clientes`
--
ALTER TABLE `datos_clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `descripcion_seguros`
--
ALTER TABLE `descripcion_seguros`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `datos_clientes`
--
ALTER TABLE `datos_clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `descripcion_seguros`
--
ALTER TABLE `descripcion_seguros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

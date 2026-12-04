-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-12-2026 a las 16:22:52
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
-- Base de datos: `stock_equipos`
--
DROP DATABASE IF EXISTS `stock_equipos`;
CREATE DATABASE `stock_equipos` CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE `stock_equipos`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ambientes`
--

CREATE TABLE `ambientes` (
  `id_ambiente` int(11) NOT NULL,
  `nombre_ambiente` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `ambientes`
--

INSERT INTO `ambientes` (`id_ambiente`, `nombre_ambiente`) VALUES
(1, 'Sala 1'),
(2, 'Sala 2'),
(3, 'Sala 3');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE `equipos` (
  `serial_pc` varchar(30) NOT NULL,
  `id_tipo_pc` int(11) NOT NULL,
  `marca_pc` varchar(50) NOT NULL,
  `estado_pc` enum('Disponible','Prestado','Mantenimiento') NOT NULL DEFAULT 'Disponible',
  `model_pc` varchar(50) NOT NULL,
  `id_ambiente` int(11) NOT NULL,
  `disponible_desde` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `equipos`
--

INSERT INTO `equipos` (`serial_pc`, `id_tipo_pc`, `marca_pc`, `estado_pc`, `model_pc`, `id_ambiente`, `disponible_desde`) VALUES
('5CD1234XYZ', 1, 'HP', 'Prestado', 'ProBook 440 G8', 1, '2026-12-02 11:34:33'),
('5CD1234XZA', 1, 'HP', 'Disponible', 'ProBook 440 G8', 2, '2026-12-02 11:34:33'),
('L9N0CV12345', 1, 'Asus', 'Disponible', 'VivoBook 15', 3, '2026-12-02 11:34:33'),
('NXA1B2C3D4', 1, 'Acer', 'Disponible', 'Aspire 5', 2, '2026-12-02 11:34:33'),
('PDA1234567', 2, 'BenQ', 'Disponible', 'MS560', 1, '2026-12-03 11:19:18'),
('PF3A1B2C', 1, 'Lenovo', 'Disponible', 'ThinkPad E14', 1, '2026-12-02 11:34:33'),
('PF3A1B2D', 1, 'Lenovo', 'Disponible', 'ThinkPad E14', 1, '2026-12-02 11:34:33'),
('R58N12ABCDE', 3, 'Samsung', 'Disponible', 'Galaxy Tab A8', 3, '2026-12-02 11:34:33'),
('X5JK123456', 2, 'Epson', 'Disponible', 'PowerLite X49', 2, '2026-12-02 11:34:33'),
('X5JK123457', 2, 'Epson', 'Disponible', 'PowerLite X49', 3, '2026-12-02 11:34:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formacion`
--

CREATE TABLE `formacion` (
  `ficha_forma` varchar(20) NOT NULL,
  `nom_forma` varchar(100) NOT NULL,
  `id_nivel_forma` int(11) NOT NULL,
  `jornada_forma` enum('Diurna','Nocturna','Mixta','Fin de semana') NOT NULL,
  `id_ambiente` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `formacion`
--

INSERT INTO `formacion` (`ficha_forma`, `nom_forma`, `id_nivel_forma`, `jornada_forma`, `id_ambiente`) VALUES
('2560012', 'Análisis y Desarrollo de Software', 1, 'Diurna', 1),
('2589900', 'Gestión Empresarial', 1, 'Nocturna', 2),
('2671234', 'Contabilidad y Finanzas', 2, 'Mixta', 1),
('2702345', 'Programación de Software', 2, 'Diurna', 3),
('2713456', 'Asistencia Administrativa', 2, 'Nocturna', 2),
('2724567', 'Gestión de Redes de Datos', 1, 'Diurna', 3),
('2735678', 'Diseño e Integración de Multimedia', 2, 'Fin de semana', 1),
('2746789', 'Mantenimiento de Equipos de Cómputo', 2, 'Mixta', 3),
('2757890', 'Gestión Logística', 1, 'Nocturna', 2),
('2768901', 'Servicios Comerciales y Financieros', 3, 'Fin de semana', 1),
('3311947', 'Análisis y Desarrollo de Software', 1, 'Diurna', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `multas`
--

CREATE TABLE `multas` (
  `id_multa` int(11) NOT NULL,
  `id_prestamo` int(11) NOT NULL,
  `horas_normales` int(11) NOT NULL DEFAULT 0,
  `horas_fin_semana` int(11) NOT NULL DEFAULT 0,
  `valor_hora` decimal(10,2) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `estado_multa` enum('Pendiente','Pagada') NOT NULL DEFAULT 'Pendiente',
  `fecha_pago` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `niveles_formacion`
--

CREATE TABLE `niveles_formacion` (
  `id_nivel_forma` int(11) NOT NULL,
  `nombre_nivel` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `niveles_formacion`
--

INSERT INTO `niveles_formacion` (`id_nivel_forma`, `nombre_nivel`) VALUES
(3, 'Auxiliar'),
(2, 'Técnico'),
(1, 'Tecnólogo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id_prestamo` int(11) NOT NULL,
  `documento` varchar(20) NOT NULL,
  `id_tipo_pc` int(11) NOT NULL,
  `serial_pc` varchar(30) DEFAULT NULL,
  `fecha_solicitud` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_limite` datetime DEFAULT NULL,
  `fecha_devolucion` datetime DEFAULT NULL,
  `estado_prestamo` enum('Aprobado','Negado','Devuelto') NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `observaciones` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id_prestamo`, `documento`, `id_tipo_pc`, `serial_pc`, `fecha_solicitud`, `fecha_limite`, `fecha_devolucion`, `estado_prestamo`, `motivo`, `observaciones`) VALUES
(1, '1065581109', 1, '5CD1234XYZ', '2026-12-03 10:56:51', '2026-12-03 18:00:00', NULL, 'Aprobado', NULL, NULL),
(2, '1005465437', 2, 'PDA1234567', '2026-12-03 11:09:51', '2026-12-03 18:00:00', '2026-12-03 11:19:18', 'Devuelto', NULL, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'Aprendiz');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_pc`
--

CREATE TABLE `tipos_pc` (
  `id_tipo_pc` int(11) NOT NULL,
  `nombre_tipo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `tipos_pc`
--

INSERT INTO `tipos_pc` (`id_tipo_pc`, `nombre_tipo`) VALUES
(1, 'Portátil'),
(2, 'Proyector'),
(3, 'Tablet');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `documento` varchar(20) NOT NULL,
  `nombres_aprendiz` varchar(100) NOT NULL,
  `correo_apre` varchar(100) NOT NULL,
  `tel_apre` varchar(15) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `estado_apre` enum('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
  `ficha` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`documento`, `nombres_aprendiz`, `correo_apre`, `tel_apre`, `contrasena`, `id_rol`, `estado_apre`, `ficha`) VALUES
('1005465437', 'Paula Ruiz', 'ruizpaula505@gmail.com', '3003666345', '$2y$10$tdaq9zOeMt5jOK.Wxz2A0e3b8AKcYYsuRQcy5lvejhd9REZIxlRxe', 1, 'Activo', '2560012'),
('1065581109', 'Jose Edgar Lopez Pava', 'jose@gmail.com', '3000000000', '$2y$10$1/obn75u5PIlFLQ1SiCCzeXz0QWHteQx3fjUI/Y2Z8iiNL5tZq2Uq', 1, 'Activo', '3311947'),
('1105678901', 'Paula Ruiz', 'paula.ruiz@gmail.com', '3104567890', '$2y$10$8wiyP1LkeRevvt5ii.zylO7kfU90uCfkwZExL6ClGTQu2lzRew3oC', 1, 'Activo', '2560012'),
('1106789012', 'Juan Avila', 'juan.avila@gmail.com', '3129876543', '$2y$10$n0vFOr2rBSmvUhstNcMuf.oa9SWNeaGnAJuljFBCR0VokznjHHjqq', 1, 'Activo', '2589900'),
('1107890123', 'Fernanda Bermudez', 'fernanda.bermudez@gmail.com', '3156789012', '$2y$10$TipA.3hAUao7urmYMP6J9OIhri3CtwRjkscAwgmfCezqSF.yOlsDu', 1, 'Activo', '2560012'),
('1108901234', 'Felipe Patarroyo', 'felipe.patarroyo@gmail.com', '3001234567', '$2y$10$0TVdMUn15a7jnLHF8ZM0NOwyvbJYe9agv.4EE44Bluvw1cWVrug5O', 1, 'Activo', '2671234'),
('1109012345', 'Angela Martinez', 'angela.martinez@gmail.com', '3012345678', '$2y$10$7BPqsBx1Zf3gDh2OMkX1fOYlJ0ahb8aIedfO.QAAITlduRZsiTXFS', 1, 'Activo', '2671234'),
('1110123456', 'Julian Meñaca', 'julian.menaca@gmail.com', '3023456789', '$2y$10$iR0BP1GFAdq6fZVvKzkPReF/ag90QeI//SJgREaElVO9BsNmMMypK', 1, 'Activo', '2702345'),
('1111234567', 'Kevin Muñoz', 'kevin.munoz@gmail.com', '3034567890', '$2y$10$WwdDRoFF1xS7CI3r5BGoLusiGsKyHljlhtZ9lYLkSeMHYkIhIwtKu', 1, 'Activo', '2713456'),
('1112345678', 'Alejandro Garcia', 'alejandro.garcia@gmail.com', '3045678901', '$2y$10$kRsTZF3SSG5QNaEquAmK5ufXk8pmvfrlOk.U28r5quQbXC6rPHdrm', 1, 'Activo', '2724567'),
('1113456789', 'Sofia Adarmen', 'sofia.adarmen@gmail.com', '3056789012', '$2y$10$JA8wxpw7fO4pUwS5o5vGl.ZlHx8ySVS5Ad3g/x955MEbhE1LqLZSi', 1, 'Activo', '2735678'),
('1114567890', 'Juanita Ramirez', 'juanita.ramirez@gmail.com', '3067890123', '$2y$10$Ve1te.mgC5YTnL1wH8ppXODzYKIhUx2rDeHJ5Dwm4u78GqqEF4kym', 1, 'Activo', '2746789');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ambientes`
--
ALTER TABLE `ambientes`
  ADD PRIMARY KEY (`id_ambiente`),
  ADD UNIQUE KEY `nombre_ambiente` (`nombre_ambiente`);

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD PRIMARY KEY (`serial_pc`),
  ADD KEY `id_tipo_pc` (`id_tipo_pc`),
  ADD KEY `id_ambiente` (`id_ambiente`);

--
-- Indices de la tabla `formacion`
--
ALTER TABLE `formacion`
  ADD PRIMARY KEY (`ficha_forma`),
  ADD KEY `id_nivel_forma` (`id_nivel_forma`),
  ADD KEY `id_ambiente` (`id_ambiente`);

--
-- Indices de la tabla `multas`
--
ALTER TABLE `multas`
  ADD PRIMARY KEY (`id_multa`),
  ADD UNIQUE KEY `id_prestamo` (`id_prestamo`);

--
-- Indices de la tabla `niveles_formacion`
--
ALTER TABLE `niveles_formacion`
  ADD PRIMARY KEY (`id_nivel_forma`),
  ADD UNIQUE KEY `nombre_nivel` (`nombre_nivel`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id_prestamo`),
  ADD KEY `documento` (`documento`),
  ADD KEY `id_tipo_pc` (`id_tipo_pc`),
  ADD KEY `serial_pc` (`serial_pc`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `tipos_pc`
--
ALTER TABLE `tipos_pc`
  ADD PRIMARY KEY (`id_tipo_pc`),
  ADD UNIQUE KEY `nombre_tipo` (`nombre_tipo`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`documento`),
  ADD UNIQUE KEY `correo_apre` (`correo_apre`),
  ADD KEY `id_rol` (`id_rol`),
  ADD KEY `ficha` (`ficha`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ambientes`
--
ALTER TABLE `ambientes`
  MODIFY `id_ambiente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `multas`
--
ALTER TABLE `multas`
  MODIFY `id_multa` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `niveles_formacion`
--
ALTER TABLE `niveles_formacion`
  MODIFY `id_nivel_forma` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id_prestamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tipos_pc`
--
ALTER TABLE `tipos_pc`
  MODIFY `id_tipo_pc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD CONSTRAINT `equipos_ibfk_1` FOREIGN KEY (`id_tipo_pc`) REFERENCES `tipos_pc` (`id_tipo_pc`),
  ADD CONSTRAINT `equipos_ibfk_2` FOREIGN KEY (`id_ambiente`) REFERENCES `ambientes` (`id_ambiente`);

--
-- Filtros para la tabla `formacion`
--
ALTER TABLE `formacion`
  ADD CONSTRAINT `formacion_ibfk_1` FOREIGN KEY (`id_nivel_forma`) REFERENCES `niveles_formacion` (`id_nivel_forma`),
  ADD CONSTRAINT `formacion_ibfk_2` FOREIGN KEY (`id_ambiente`) REFERENCES `ambientes` (`id_ambiente`);

--
-- Filtros para la tabla `multas`
--
ALTER TABLE `multas`
  ADD CONSTRAINT `multas_ibfk_1` FOREIGN KEY (`id_prestamo`) REFERENCES `prestamos` (`id_prestamo`);

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`documento`) REFERENCES `usuario` (`documento`),
  ADD CONSTRAINT `prestamos_ibfk_2` FOREIGN KEY (`id_tipo_pc`) REFERENCES `tipos_pc` (`id_tipo_pc`),
  ADD CONSTRAINT `prestamos_ibfk_3` FOREIGN KEY (`serial_pc`) REFERENCES `equipos` (`serial_pc`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`),
  ADD CONSTRAINT `usuario_ibfk_2` FOREIGN KEY (`ficha`) REFERENCES `formacion` (`ficha_forma`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

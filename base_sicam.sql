-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-06-2024 a las 16:33:21
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `base_sicam`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aceptados`
--

CREATE TABLE `aceptados` (
  `ID_Justificante` int(11) DEFAULT NULL,
  `ID_Administra` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administrador`
--

CREATE TABLE `administrador` (
  `Numero_Cuenta` int(11) NOT NULL,
  `Nombre_usuario` varchar(50) DEFAULT NULL,
  `Contrasena` varchar(50) DEFAULT NULL,
  `Correo` varchar(50) DEFAULT NULL,
  `Nombre_Completo` varchar(100) DEFAULT NULL,
  `Telefono` varchar(15) DEFAULT NULL,
  `Fecha_nacimiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administrador`
--

INSERT INTO `administrador` (`Numero_Cuenta`, `Nombre_usuario`, `Contrasena`, `Correo`, `Nombre_Completo`, `Telefono`, `Fecha_nacimiento`) VALUES
(3, 'admin_uno', 'LYudb2H2m5', 'admin_uno@gmail.com', 'Admin Uno', '3128429213', '1992-02-02'),
(4, 'admin_dos', 'Pass485923', 'admin_dos@gmail.com', 'Admin Dos', '3128429214', '1999-03-03'),
(5, 'admin_tres', 'Pass092158', 'admin_tres@gmail.com', 'Admin Tres', '3128429215', '1988-04-04'),
(117, 'TECHMARINE', 'omnissiah', 'MECHANICUS@gmail.com', 'BROTER CORBULO\r\n', '101010101010', '2024-06-02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumno`
--

CREATE TABLE `alumno` (
  `Numero_Cuenta` int(10) NOT NULL,
  `Nombre_usuario` varchar(50) DEFAULT NULL,
  `Nombre_Completo` varchar(100) DEFAULT NULL,
  `Telefono` varchar(15) DEFAULT NULL,
  `Fecha_nacimiento` date DEFAULT NULL,
  `Correo` varchar(50) DEFAULT NULL,
  `Contrasena` varchar(50) DEFAULT NULL,
  `Id_Grupo` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumno`
--

INSERT INTO `alumno` (`Numero_Cuenta`, `Nombre_usuario`, `Nombre_Completo`, `Telefono`, `Fecha_nacimiento`, `Correo`, `Contrasena`, `Id_Grupo`) VALUES
(1, 'CarAgil', 'Carlos Agilar', '2355324324', '2019-12-11', 'CarAgil@ucol.mx', 'ssZUVhIg9C', 14),
(2, 'juan_perez', 'Juan Pérez', '3124442211', '2000-01-01', 'juan_perez@example.com', 'Pass123456', 1),
(3, 'maria_gomez', 'Maria Gómez', '3123233311', '2000-02-02', 'maria_gomez@example.com', 'Pass123456', 2),
(4, 'carlos_rodriguez', 'Carlos Rodríguez', '3122299967', '2000-03-03', 'carlos_rodriguez@example.com', 'Pass123456', 3),
(5, 'laura_martinez', 'Laura Martínez', '3124430987', '2000-04-04', 'laura_martinez@example.com', 'Pass123456', 4),
(6, 'pedro_sanchez', 'Pedro Sánchez', '3124442211', '2000-05-05', 'pedro_sanchez@example.com', 'Pass123456', 5),
(7, 'ana_lopez', 'Ana López', '3123233311', '2000-06-06', 'ana_lopez@example.com', 'Pass123456', 1),
(8, 'javier_fernandez', 'Javier Fernández', '3122299967', '2000-07-07', 'javier_fernandez@example.com', 'Pass123456', 2),
(9, 'lucia_garcia', 'Lucía García', '3124430987', '2000-08-08', 'lucia_garcia@example.com', 'Pass123456', 3),
(10, 'sergio_perez', 'Sergio Pérez', '3124442211', '2000-09-09', 'sergio_perez@example.com', 'Pass123456', 4),
(11, 'carmen_gonzalez', 'Carmen González', '3123233311', '2000-10-10', 'carmen_gonzalez@example.com', 'Pass123456', 5),
(12, 'diego_ruiz', 'Diego Ruiz', '3122299969', '2000-11-11', 'diego_ruiz@example.com', 'Pass123456', 1),
(13, 'sofia_diaz', 'Sofía Díaz', '3124430988', '2000-12-12', 'sofia_diaz@example.com', 'Pass123456', 2),
(14, 'manuel_sanchez', 'Manuel Sánchez', '3124542211', '2001-01-01', 'manuel_sanchez@example.com', 'Pass123456', 3),
(15, 'luis_martin', 'Luis Martín', '3123236411', '2001-02-02', 'luis_martin@example.com', 'Pass123456', 4),
(16, 'natalia_gomez', 'Natalia Gómez', '3122299988', '2001-03-03', 'natalia_gomez@example.com', 'Pass123456', 5),
(17, 'martin_lopez', 'Martín López', '3124448761', '2001-04-04', 'martin_lopez@example.com', 'Pass123456', 1),
(18, 'alejandra_perez', 'Alejandra Pérez', '3123463761', '2001-05-05', 'alejandra_perez@example.com', 'Pass123456', 2),
(19, 'adrian_sanchez', 'Adrián Sánchez', '3124102211', '2001-06-06', 'adrian_sanchez@example.com', 'Pass123456', 3),
(21, 'oscar_gonzalez', 'Oscar González', '3124442689', '2001-08-08', 'oscar_gonzalez@example.com', 'Pass123456', 5),
(22, 'claudia_gomez', 'Claudia Gómez', '3129812211', '2001-09-09', 'claudia_gomez@example.com', 'Pass123456', 1),
(23, 'alberto_rodriguez', 'Alberto Rodríguez', '3124549271', '2001-10-10', 'alberto_rodriguez@example.com', 'Pass123456', 2),
(24, 'lucia_martinez', 'Lucía Martínez', '3123234511', '2001-11-11', 'lucia_martinez@example.com', 'Pass123456', 3),
(25, 'daniel_diaz', 'Daniel Díaz', '3122272667', '2001-12-12', 'daniel_diaz@example.com', 'Pass123456', 4),
(26, 'valeria_perez', 'Valeria Pérez', '3124451211', '2002-01-01', 'valeria_perez@example.com', 'Pass123456', 5),
(27, 'juan_ruiz', 'Juan Ruiz', '3124417211', '2002-02-02', 'juan_ruiz@example.com', 'Pass123456', 1),
(28, 'pablo_lopez', 'Pablo López', '3124443512', '2002-03-03', 'pablo_lopez@example.com', 'Pass123456', 2),
(29, 'andrea_sanchez', 'Andrea Sánchez', '3124182211', '2002-04-04', 'andrea_sanchez@example.com', 'Pass123456', 3),
(30, 'jose_martin', 'José Martín', '3124442976', '2002-05-05', 'jose_martin@example.com', 'Pass123456', 4),
(31, 'marina_gomez', 'Marina Gómez', '3124442806', '2002-06-06', 'marina_gomez@example.com', 'Pass123456', 5),
(501, 'Rex501', 'jack rex Williams Brown', '5013264375', '2019-10-22', 'rex501@hotmail.com', 'Y7oo5pyQxW', 14),
(1176, 'pedro', 'dummy', '5623632434', '2019-12-24', 'dummy@gmail.com', 's8yt154skI', 14),
(1177, 'albert38', 'albert enstein', '1414221412', '2019-12-20', 'albet89@hotmail.com', 'R5AHCfSCQ8', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignados`
--

CREATE TABLE `asignados` (
  `Id_Alumno` int(11) DEFAULT NULL,
  `Id_Asignatura` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignados`
--

INSERT INTO `asignados` (`Id_Alumno`, `Id_Asignatura`) VALUES
(1, 2),
(2, 2),
(7, 2),
(12, 2),
(17, 2),
(22, 2),
(27, 2),
(1, 3),
(2, 3),
(7, 3),
(12, 3),
(17, 3),
(22, 3),
(27, 3),
(2, 4),
(3, 4),
(8, 4),
(13, 4),
(18, 4),
(23, 4),
(28, 4),
(1, 5),
(3, 5),
(8, 5),
(13, 5),
(18, 5),
(23, 5),
(28, 5),
(2, 1),
(3, 2),
(1, 2),
(501, 2),
(1176, 2),
(14, 11),
(1, 11),
(501, 11),
(1176, 11),
(12, 28),
(1, 28),
(1, 28),
(501, 28),
(1176, 28);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignatura`
--

CREATE TABLE `asignatura` (
  `Id_Asignatura` int(11) NOT NULL,
  `Nombre` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignatura`
--

INSERT INTO `asignatura` (`Id_Asignatura`, `Nombre`) VALUES
(1, 'Matemáticas'),
(2, 'Ciencias'),
(3, 'Historia'),
(4, 'Literatura'),
(5, 'Arte2'),
(11, 'Arte'),
(12, 'Matemáticas2'),
(17, 'Ciencias2'),
(22, 'Historia2'),
(24, 'Literatura2'),
(25, 'Filosofia'),
(26, 'Filosofia2'),
(27, 'Fisica1'),
(28, 'Fisica2');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
--

CREATE TABLE `asistencias` (
  `Id_Asistencia` int(11) NOT NULL,
  `Id_Alumno` int(11) DEFAULT NULL,
  `Id_Asignatura` int(11) DEFAULT NULL,
  `Fecha` date DEFAULT NULL,
  `Hora` time DEFAULT NULL,
  `Asistencia` tinyint(1) DEFAULT NULL,
  `Justificado` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencias`
--

INSERT INTO `asistencias` (`Id_Asistencia`, `Id_Alumno`, `Id_Asignatura`, `Fecha`, `Hora`, `Asistencia`, `Justificado`) VALUES
(2, 2, 3, '2015-05-14', '17:33:19', 0, 1),
(3, 11, 2, '2024-05-29', '09:37:14', 0, 0),
(5, 2, 2, '2024-05-02', '00:00:02', 0, 1),
(6, 1, 2, '2024-05-15', '00:00:01', 0, 1),
(7, 1, 2, '2024-05-08', '05:51:55', 0, 1),
(9, 1, 1, '2024-06-11', '11:39:09', 0, 0),
(10, 11, 1, '2024-06-04', '04:39:09', 0, 1),
(11, 2, 3, '0000-00-00', '06:45:25', 0, 0),
(12, 12, 3, '2024-06-27', '06:45:25', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluaciones`
--

CREATE TABLE `evaluaciones` (
  `ID_Evaluacion` int(11) NOT NULL,
  `Id_Alumno` int(11) DEFAULT NULL,
  `Id_Asignatura` int(11) DEFAULT NULL,
  `Parcial1` float DEFAULT NULL,
  `Parcial2` float DEFAULT NULL,
  `Parcial3` float DEFAULT NULL,
  `Calificacion_final` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `evaluaciones`
--

INSERT INTO `evaluaciones` (`ID_Evaluacion`, `Id_Alumno`, `Id_Asignatura`, `Parcial1`, `Parcial2`, `Parcial3`, `Calificacion_final`) VALUES
(1, 2, 2, 8, 8, 8, 8),
(2, 1, 1, 5, 7, 5, 5.66667),
(5, 1, 5, 6, 6, 6, 6),
(6, 501, 2, 9, 7.6, 6, 7.53333),
(11, 27, 2, 6, 7, 8, 7),
(12, 12, 2, 5, 6.8, 0, 3.93333);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
--

CREATE TABLE `grupos` (
  `Id_Grupos` int(10) NOT NULL,
  `Grado` varchar(10) DEFAULT NULL,
  `Grupo` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grupos`
--

INSERT INTO `grupos` (`Id_Grupos`, `Grado`, `Grupo`) VALUES
(1, '6', 'A'),
(2, '6', 'B'),
(3, '6', 'C'),
(4, '6', 'D'),
(5, '6', 'E'),
(6, '6', 'F'),
(7, '2', 'a'),
(8, '3', 'b'),
(9, '4', 'c'),
(11, '6', 'e'),
(12, '3', 'D'),
(14, '117', 'Z'),
(16, '1', 'A');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `Id_Horarios` int(11) NOT NULL,
  `Id_Grupos` int(11) DEFAULT NULL,
  `Id_Profesor` int(11) DEFAULT NULL,
  `Id_Asignatura` int(11) DEFAULT NULL,
  `Dia` varchar(10) DEFAULT NULL,
  `Hora_inicio` time DEFAULT NULL,
  `Hora_Finalización` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`Id_Horarios`, `Id_Grupos`, `Id_Profesor`, `Id_Asignatura`, `Dia`, `Hora_inicio`, `Hora_Finalización`) VALUES
(8, 14, 3, 11, 'lunes', '02:42:00', '22:42:00'),
(9, 14, 3, 11, 'miercoles', '14:14:00', '22:15:00'),
(10, 14, 3, 3, 'miercoles', '06:45:25', '08:09:33'),
(11, 1, 1, 1, 'miercoles', '04:40:59', '17:40:59'),
(12, 14, 2, 2, 'miercoles', '70:45:25', '77:09:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imparten`
--

CREATE TABLE `imparten` (
  `Id_Asignatura` int(11) DEFAULT NULL,
  `Id_Profesor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `imparten`
--

INSERT INTO `imparten` (`Id_Asignatura`, `Id_Profesor`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(11, 3),
(28, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `justificantes`
--

CREATE TABLE `justificantes` (
  `ID_Justificante` int(11) NOT NULL,
  `ID_Asistencia` int(11) DEFAULT NULL,
  `ID_Alumno` int(11) DEFAULT NULL,
  `Fecha` date DEFAULT NULL,
  `Hora` time DEFAULT NULL,
  `Justificado` tinyint(1) DEFAULT NULL,
  `Motivo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor`
--

CREATE TABLE `profesor` (
  `Numero_Cuenta` int(11) NOT NULL,
  `Nombre_usuario` varchar(50) DEFAULT NULL,
  `Nombre_Completo` varchar(100) DEFAULT NULL,
  `Contrasena` varchar(50) DEFAULT NULL,
  `Correo` varchar(50) DEFAULT NULL,
  `Telefono` varchar(15) DEFAULT NULL,
  `Fecha_nacimiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesor`
--

INSERT INTO `profesor` (`Numero_Cuenta`, `Nombre_usuario`, `Nombre_Completo`, `Contrasena`, `Correo`, `Telefono`, `Fecha_nacimiento`) VALUES
(1, 'profesor basilier', 'basilier', 'bs1eWArHC7', 'docbasil@gmail.com', '5551234567', '1990-01-01'),
(2, 'profe miguel', 'miguel angel gutierres', '475PtñrGs0', 'profe_dummy@example.com', '5551234567', '1990-06-06'),
(3, 'profe zorento', 'manuel zorento lopez', 'taCfqAhDwE', 'zorlop@gmail.com', '5551234568', '1990-07-07'),
(4, 'profe solis', 'maria luiza solis jimenes', 'V3qñhZkÑ1E', 'marsolis@gmail.com', '5551234569', '1990-08-08'),
(5, 'profe manuel', 'manuel lopez aguilar', 'whOjkLñ4ik', 'lopeza@gmail.com', '5551234570', '1990-09-09'),
(6, 'profesor toro', 'san luis carlos de la santa maria del monte de toro', '86SÑiVWAgu', 'toro@hotmail.mx', '3244342342', '2019-11-13');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `aceptados`
--
ALTER TABLE `aceptados`
  ADD KEY `ID_Justificante` (`ID_Justificante`),
  ADD KEY `ID_Administra` (`ID_Administra`);

--
-- Indices de la tabla `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`Numero_Cuenta`);

--
-- Indices de la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD PRIMARY KEY (`Numero_Cuenta`),
  ADD KEY `Id_Grupo` (`Id_Grupo`);

--
-- Indices de la tabla `asignados`
--
ALTER TABLE `asignados`
  ADD KEY `Id_Alumno` (`Id_Alumno`),
  ADD KEY `Id_Asignatura` (`Id_Asignatura`);

--
-- Indices de la tabla `asignatura`
--
ALTER TABLE `asignatura`
  ADD PRIMARY KEY (`Id_Asignatura`);

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`Id_Asistencia`),
  ADD KEY `Id_Alumno` (`Id_Alumno`),
  ADD KEY `Id_Asignatura` (`Id_Asignatura`);

--
-- Indices de la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD PRIMARY KEY (`ID_Evaluacion`),
  ADD KEY `Id_Alumno` (`Id_Alumno`),
  ADD KEY `Id_Asignatura` (`Id_Asignatura`);

--
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`Id_Grupos`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`Id_Horarios`),
  ADD KEY `Id_Grupos` (`Id_Grupos`),
  ADD KEY `Id_Profesor` (`Id_Profesor`),
  ADD KEY `Id_Asignatura` (`Id_Asignatura`);

--
-- Indices de la tabla `imparten`
--
ALTER TABLE `imparten`
  ADD KEY `Id_Asignatura` (`Id_Asignatura`),
  ADD KEY `Id_Profesor` (`Id_Profesor`);

--
-- Indices de la tabla `justificantes`
--
ALTER TABLE `justificantes`
  ADD PRIMARY KEY (`ID_Justificante`),
  ADD KEY `ID_Asistencia` (`ID_Asistencia`),
  ADD KEY `ID_Alumno` (`ID_Alumno`);

--
-- Indices de la tabla `profesor`
--
ALTER TABLE `profesor`
  ADD PRIMARY KEY (`Numero_Cuenta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administrador`
--
ALTER TABLE `administrador`
  MODIFY `Numero_Cuenta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1176;

--
-- AUTO_INCREMENT de la tabla `alumno`
--
ALTER TABLE `alumno`
  MODIFY `Numero_Cuenta` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1178;

--
-- AUTO_INCREMENT de la tabla `asignatura`
--
ALTER TABLE `asignatura`
  MODIFY `Id_Asignatura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  MODIFY `Id_Asistencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  MODIFY `ID_Evaluacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `grupos`
--
ALTER TABLE `grupos`
  MODIFY `Id_Grupos` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `Id_Horarios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `justificantes`
--
ALTER TABLE `justificantes`
  MODIFY `ID_Justificante` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `profesor`
--
ALTER TABLE `profesor`
  MODIFY `Numero_Cuenta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1176;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `aceptados`
--
ALTER TABLE `aceptados`
  ADD CONSTRAINT `aceptados_ibfk_1` FOREIGN KEY (`ID_Justificante`) REFERENCES `justificantes` (`ID_Justificante`),
  ADD CONSTRAINT `aceptados_ibfk_2` FOREIGN KEY (`ID_Administra`) REFERENCES `administrador` (`Numero_Cuenta`);

--
-- Filtros para la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD CONSTRAINT `alumno_ibfk_1` FOREIGN KEY (`Id_Grupo`) REFERENCES `grupos` (`Id_Grupos`);

--
-- Filtros para la tabla `asignados`
--
ALTER TABLE `asignados`
  ADD CONSTRAINT `asignados_ibfk_1` FOREIGN KEY (`Id_Alumno`) REFERENCES `alumno` (`Numero_Cuenta`),
  ADD CONSTRAINT `asignados_ibfk_2` FOREIGN KEY (`Id_Asignatura`) REFERENCES `asignatura` (`Id_Asignatura`);

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `asistencias_ibfk_1` FOREIGN KEY (`Id_Alumno`) REFERENCES `alumno` (`Numero_Cuenta`),
  ADD CONSTRAINT `asistencias_ibfk_2` FOREIGN KEY (`Id_Asignatura`) REFERENCES `asignatura` (`Id_Asignatura`);

--
-- Filtros para la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD CONSTRAINT `evaluaciones_ibfk_1` FOREIGN KEY (`Id_Alumno`) REFERENCES `alumno` (`Numero_Cuenta`),
  ADD CONSTRAINT `evaluaciones_ibfk_2` FOREIGN KEY (`Id_Asignatura`) REFERENCES `asignatura` (`Id_Asignatura`);

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`Id_Grupos`) REFERENCES `grupos` (`Id_Grupos`),
  ADD CONSTRAINT `horarios_ibfk_2` FOREIGN KEY (`Id_Profesor`) REFERENCES `profesor` (`Numero_Cuenta`),
  ADD CONSTRAINT `horarios_ibfk_3` FOREIGN KEY (`Id_Asignatura`) REFERENCES `asignatura` (`Id_Asignatura`);

--
-- Filtros para la tabla `imparten`
--
ALTER TABLE `imparten`
  ADD CONSTRAINT `imparten_ibfk_1` FOREIGN KEY (`Id_Asignatura`) REFERENCES `asignatura` (`Id_Asignatura`),
  ADD CONSTRAINT `imparten_ibfk_2` FOREIGN KEY (`Id_Profesor`) REFERENCES `profesor` (`Numero_Cuenta`);

--
-- Filtros para la tabla `justificantes`
--
ALTER TABLE `justificantes`
  ADD CONSTRAINT `justificantes_ibfk_1` FOREIGN KEY (`ID_Asistencia`) REFERENCES `asistencias` (`Id_Asistencia`),
  ADD CONSTRAINT `justificantes_ibfk_2` FOREIGN KEY (`ID_Alumno`) REFERENCES `alumno` (`Numero_Cuenta`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

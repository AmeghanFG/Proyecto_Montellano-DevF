-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-06-2024 a las 20:20:03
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
(3, 'Abefigueroa', 'LYudb2H2m5', 'figueroa57@ucol.mx', 'ABRIL MEGHAN PALOMINO FIGUEROA', '3122416475', '1992-02-02'),
(4, 'andlopez', 'dsfcdfvfdv', 'amarquez21@ucol.mx', 'ANDRES MARQUEZ LOPEZ', '5563438607', '1999-03-03'),
(5, 'carul', 'xvdf09wf58', 'cgomez50@ucol.mx', 'CARLOS URIEL GOMEZ BAUTISTA', '3121409487', '1988-04-04'),
(117, 'TECHMARINE', 'omnissiah', 'aguzman49@ucol.mx', 'ALBERTO ALEXANDER GUZMAN RAMIREZ\r\n', '3129430854', '2024-06-02');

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
(1, 'CarAgil', 'Carlos Agilar', '2355324324', '2019-12-11', 'CarAgil@ucol.mx', 'ee94537f', 14),
(2, 'juan_perez', 'Juan Pérez', '3124442211', '2000-01-01', 'juan_perez@example.com', '01a1cd4a', 1),
(3, 'maria_gomez', 'Maria Gómez', '3123233311', '2000-02-02', 'maria_gomez@example.com', '937e8f20', 2),
(4, 'carlos_rodriguez', 'Carlos Rodríguez', '3122299967', '2000-03-03', 'carlos_rodriguez@example.com', 'f216687c', 3),
(5, 'laura_martinez', 'Laura Martínez', '3124430987', '2000-04-04', 'laura_martinez@example.com', 'e5393eb4', 4),
(6, 'pedro_sanchez', 'Pedro Sánchez', '3124442211', '2000-05-05', 'pedro_sanchez@example.com', '04e4f4fd', 5),
(7, 'ana_lopez', 'Ana López', '3123233311', '2000-06-06', 'ana_lopez@example.com', '46ed5df9', 1),
(8, 'javier_fernandez', 'Javier Fernández', '3122299967', '2000-07-07', 'javier_fernandez@example.com', 'c50cd1e5', 2),
(9, 'lucia_garcia', 'Lucía García', '3124430987', '2000-08-08', 'lucia_garcia@example.com', '2b36606b', 3),
(10, 'sergio_perez', 'Sergio Pérez', '3124442211', '2000-09-09', 'sergio_perez@example.com', '882d8a4b', 4),
(11, 'carmen_gonzalez', 'Carmen González', '3123233311', '2000-10-10', 'carmen_gonzalez@example.com', '1eb6b9f6', 5),
(12, 'diego_ruiz', 'Diego Ruiz', '3122299969', '2000-11-11', 'diego_ruiz@example.com', '59e3105a', 1),
(13, 'sofia_diaz', 'Sofía Díaz', '3124430988', '2000-12-12', 'sofia_diaz@example.com', 'a935d8f3', 2),
(14, 'manuel_sanchez', 'Manuel Sánchez', '3124542211', '2001-01-01', 'manuel_sanchez@example.com', '58faae16', 3),
(15, 'luis_martin', 'Luis Martín', '3123236411', '2001-02-02', 'luis_martin@example.com', 'd95d18be', 4),
(16, 'natalia_gomez', 'Natalia Gómez', '3122299988', '2001-03-03', 'natalia_gomez@example.com', '2b297c2a', 5),
(17, 'martin_lopez', 'Martín López', '3124448761', '2001-04-04', 'martin_lopez@example.com', 'bc014199', 1),
(18, 'alejandra_perez', 'Alejandra Pérez', '3123463761', '2001-05-05', 'alejandra_perez@example.com', '237a9db4', 2),
(19, 'adrian_sanchez', 'Adrián Sánchez', '3124102211', '2001-06-06', 'adrian_sanchez@example.com', 'cc4710f8', 3),
(21, 'oscar_gonzalez', 'Oscar González', '3124442689', '2001-08-08', 'oscar_gonzalez@example.com', '835e494f', 5),
(22, 'claudia_gomez', 'Claudia Gómez', '3129812211', '2001-09-09', 'claudia_gomez@example.com', '31557df2', 1),
(23, 'alberto_rodriguez', 'Alberto Rodríguez', '3124549271', '2001-10-10', 'alberto_rodriguez@example.com', '6413600a', 2),
(24, 'lucia_martinez', 'Lucía Martínez', '3123234511', '2001-11-11', 'lucia_martinez@example.com', 'b925c67f', 3),
(25, 'daniel_diaz', 'Daniel Díaz', '3122272667', '2001-12-12', 'daniel_diaz@example.com', 'f0464237', 4),
(26, 'valeria_perez', 'Valeria Pérez', '3124451211', '2002-01-01', 'valeria_perez@example.com', 'a457d5d7', 5),
(27, 'juan_ruiz', 'Juan Ruiz', '3124417211', '2002-02-02', 'juan_ruiz@example.com', '78c45642', 1),
(28, 'pablo_lopez', 'Pablo López', '3124443512', '2002-03-03', 'pablo_lopez@example.com', '4170d3f1', 2),
(29, 'andrea_sanchez', 'Andrea Sánchez', '3124182211', '2002-04-04', 'andrea_sanchez@example.com', 'bc57ba67', 3),
(30, 'jose_martin', 'José Martín', '3124442976', '2002-05-05', 'jose_martin@example.com', 'be73c451', 4),
(31, 'marina_gomez', 'Marina Gómez', '3124442806', '2002-06-06', 'marina_gomez@example.com', 'c90ef27d', 5),
(501, 'Rex501', 'jack rex Williams Brown', '5013264375', '2019-10-22', 'rex501@hotmail.com', '68bb1ea5', 14),
(1176, 'pedro', 'dummy', '5623632434', '2019-12-24', 'dummy@gmail.com', '60b26a53', 14),
(1177, 'albert38', 'albert enstein', '1414221412', '2019-12-20', 'albet89@hotmail.com', 'e4deba6d', 1);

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
(1176, 28),
(4, 1),
(9, 1),
(14, 1),
(19, 1),
(24, 1),
(29, 1),
(1, 12),
(4, 12),
(9, 12),
(14, 12),
(19, 12),
(24, 12),
(29, 12),
(1, 22),
(6, 22),
(11, 22),
(16, 22),
(21, 22),
(26, 22),
(31, 22),
(1, 24),
(2, 24),
(7, 24),
(12, 24),
(17, 24),
(22, 24),
(27, 24),
(1177, 24),
(1, 24),
(6, 24),
(11, 24),
(16, 24),
(21, 24),
(26, 24),
(31, 24),
(5, 25),
(10, 25),
(15, 25),
(25, 25),
(30, 25),
(5, 27),
(10, 27),
(15, 27),
(25, 27),
(30, 27),
(1, 17),
(5, 17),
(10, 17),
(15, 17),
(25, 17),
(30, 17),
(1, 26),
(1, 26),
(501, 26),
(1176, 26);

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
(12, 12, 3, '2024-06-27', '06:45:25', 0, 0),
(14, 1, 1, '2024-06-06', '08:00:00', 1, 0),
(15, 2, 2, '2024-06-06', '09:00:00', 1, 0),
(16, 3, 3, '2024-06-06', '10:00:00', 1, 0),
(17, 4, 4, '2024-06-06', '11:00:00', 1, 0),
(18, 5, 5, '2024-06-06', '12:00:00', 1, 0),
(19, 6, 1, '2024-06-06', '13:00:00', 1, 0),
(20, 7, 2, '2024-06-06', '14:00:00', 1, 0),
(21, 8, 3, '2024-06-06', '15:00:00', 1, 0),
(22, 9, 4, '2024-06-06', '16:00:00', 1, 0),
(23, 10, 5, '2024-06-06', '17:00:00', 1, 0),
(24, 11, 1, '2024-06-06', '18:00:00', 1, 0),
(25, 12, 2, '2024-06-06', '19:00:00', 1, 0),
(26, 13, 3, '2024-06-06', '20:00:00', 1, 0),
(27, 14, 4, '2024-06-06', '21:00:00', 1, 0),
(28, 15, 5, '2024-06-06', '22:00:00', 1, 0),
(38, 3, 2, '2024-06-06', '08:00:00', 0, 0),
(39, 4, 3, '2024-06-06', '09:00:00', 0, 0),
(40, 5, 4, '2024-06-06', '10:00:00', 0, 0),
(41, 6, 5, '2024-06-06', '11:00:00', 0, 0),
(42, 7, 1, '2024-06-06', '12:00:00', 0, 0);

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
(12, 12, 2, 5, 6.8, 0, 3.93333),
(13, 15, 27, 9.03, 5.09, 8.35, 7.49),
(14, 13, 3, 3.48, 7.13, 5.21, 5.27333),
(15, 4, 3, 1.38, 6.6, 8.86, 5.61333),
(16, 22, 24, 2.76, 3.47, 9.09, 5.10667),
(17, 18, 2, 7.89, 9.01, 1.37, 6.09),
(18, 13, 28, 7.32, 6.11, 8.61, 7.34667),
(19, 26, 27, 8.82, 3.55, 1.29, 4.55333),
(20, 501, 1, 2.14, 0.14, 4.25, 2.17667),
(21, 5, 26, 9.35, 6.1, 2.46, 5.97),
(22, 21, 24, 5.51, 6.9, 7.97, 6.79333),
(23, 5, 2, 2.85, 3.58, 9.38, 5.27),
(24, 1176, 28, 7.54, 7.02, 2.51, 5.69),
(25, 1177, 3, 9.61, 7.35, 7.92, 8.29333),
(26, 24, 22, 9.33, 5.89, 1.43, 5.55),
(27, 30, 24, 7.97, 8.93, 0.76, 5.88667),
(28, 23, 28, 0.36, 0.75, 2.66, 1.25667),
(29, 19, 24, 1.91, 8.43, 6.4, 5.58),
(30, 4, 2, 4.79, 2.82, 9.71, 5.77333),
(31, 12, 26, 8.96, 3.62, 1.21, 4.59667),
(32, 31, 2, 9.03, 3.98, 2.78, 5.26333),
(33, 18, 5, 1.69, 7.14, 0.63, 3.15333),
(34, 7, 4, 1.82, 7.79, 3.51, 4.37333),
(35, 26, 17, 1.1, 4.2, 7.67, 4.32333),
(36, 29, 1, 8.07, 9, 0.82, 5.96333),
(37, 28, 26, 0.4, 0.63, 1.93, 0.986667);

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
(14, '1', 'Z');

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
(12, 14, 2, 2, 'miercoles', '70:45:25', '77:09:33'),
(13, 1, 1, 1, 'lunes', '08:00:00', '10:00:00'),
(14, 2, 2, 2, 'martes', '10:00:00', '12:00:00'),
(15, 3, 3, 3, 'miércoles', '14:00:00', '16:00:00'),
(16, 4, 4, 4, 'jueves', '16:00:00', '18:00:00'),
(17, 5, 5, 5, 'viernes', '18:00:00', '20:00:00'),
(18, 1, 6, 11, 'lunes', '10:00:00', '12:00:00'),
(19, 2, 7, 12, 'martes', '12:00:00', '14:00:00'),
(20, 3, 8, 17, 'miércoles', '16:00:00', '18:00:00'),
(21, 4, 1, 22, 'jueves', '18:00:00', '20:00:00'),
(22, 5, 2, 24, 'viernes', '08:00:00', '10:00:00'),
(23, 1, 3, 25, 'lunes', '14:00:00', '16:00:00'),
(24, 2, 4, 26, 'martes', '16:00:00', '18:00:00'),
(25, 3, 5, 27, 'miércoles', '12:00:00', '14:00:00'),
(26, 4, 6, 28, 'jueves', '10:00:00', '12:00:00'),
(27, 5, 7, 1, 'viernes', '14:00:00', '16:00:00'),
(28, 1, 8, 2, 'lunes', '16:00:00', '18:00:00'),
(29, 2, 1, 3, 'martes', '18:00:00', '20:00:00'),
(30, 3, 2, 4, 'miércoles', '08:00:00', '10:00:00'),
(31, 4, 3, 5, 'jueves', '12:00:00', '14:00:00'),
(32, 5, 4, 11, 'viernes', '06:00:00', '08:00:00'),
(33, 1, 5, 12, 'lunes', '18:00:00', '20:00:00'),
(34, 2, 6, 17, 'martes', '14:00:00', '16:00:00'),
(35, 3, 7, 22, 'miércoles', '10:00:00', '12:00:00'),
(36, 4, 8, 24, 'jueves', '16:00:00', '18:00:00'),
(37, 5, 1, 25, 'viernes', '12:00:00', '14:00:00');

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
(28, 3),
(12, 2),
(17, 1),
(22, 2),
(17, 5),
(22, 8),
(24, 7),
(25, 7),
(26, 8),
(27, 5),
(28, 6);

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
(6, 'profesor toro', 'san luis carlos de la santa maria del monte de toro', '86SÑiVWAgu', 'toro@hotmail.mx', '3244342342', '2019-11-13'),
(7, 'profe_garcia', 'Ana García', '8jdsf78aD9', 'ana.garcia@example.com', '5552345671', '1991-10-10'),
(8, 'profe_mendez', 'Juan Méndez', '93jsd02uD4', 'juan.mendez@example.com', '5553456782', '1992-11-11');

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
  MODIFY `Id_Asistencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  MODIFY `ID_Evaluacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de la tabla `grupos`
--
ALTER TABLE `grupos`
  MODIFY `Id_Grupos` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `Id_Horarios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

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

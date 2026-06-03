-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 29-05-2026 a las 20:19:04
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
-- Base de datos: `consultorio`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `crear_usuario` (IN `p_nombre` VARCHAR(150), IN `p_correo` VARCHAR(100), IN `p_contrasena` VARCHAR(255), IN `p_fecha` DATE, IN `p_telefono1` VARCHAR(20), IN `p_telefono2` VARCHAR(20), IN `p_sexo` ENUM('Masculino','Femenino','Otro'), IN `p_tipo` ENUM('doctor','enfermera','paciente'), IN `p_consultorio` VARCHAR(50))   BEGIN

    INSERT INTO usuarios(

        nombre_completo,
        correo,
        contrasena,
        fecha_nacimiento,
        telefono1,
        telefono2,
        sexo,
        tipo_usuario,
        consultorio_asignado

    )

    VALUES(

        p_nombre,
        p_correo,
        p_contrasena,
        p_fecha,
        p_telefono1,
        p_telefono2,
        p_sexo,
        p_tipo,
        p_consultorio

    );

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `login_usuario` (IN `p_correo` VARCHAR(100), IN `p_contrasena` VARCHAR(255))   BEGIN

    SELECT
        id_usuario,
        nombre_completo,
        correo,
        tipo_usuario
    FROM usuarios
    WHERE correo = p_correo
    AND contrasena = p_contrasena
    LIMIT 1;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_asignar_doctor` (IN `p_paciente` INT, IN `p_doctor` INT)   BEGIN

    UPDATE pacientes
    SET id_doctor = p_doctor
    WHERE id_usuario = p_paciente;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_citas_doctor` (IN `p_id_doctor` INT)   BEGIN

    SELECT
        u.nombre_completo AS paciente,
        u.telefono1,
        c.fecha,
        c.hora

    FROM citas c

    INNER JOIN usuarios u
        ON c.id_paciente = u.id_usuario

    INNER JOIN pacientes p
        ON p.id_paciente = u.id_usuario

    WHERE p.id_doctor = p_id_doctor

    ORDER BY c.fecha ASC, c.hora ASC;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_crear_cita` (IN `p_paciente` INT, IN `p_creador` INT, IN `p_fecha` DATE, IN `p_hora` TIME, IN `p_descripcion` TEXT)   BEGIN

INSERT INTO citas(
    id_paciente,
    id_creador,
    fecha,
    hora,
    descripcion
)
VALUES(
    p_paciente,
    p_creador,
    p_fecha,
    p_hora,
    p_descripcion
);

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_obtener_doctores` ()   BEGIN
    SELECT id_usuario, nombre_completo
    FROM usuarios
    WHERE tipo_usuario = 'doctor';
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_obtener_pacientes` (IN `p_buscar` VARCHAR(100), IN `p_consultorio` VARCHAR(100))   BEGIN

SELECT

p.id_paciente,
p.id_doctor,

u.nombre_completo AS paciente,
u.consultorio_asignado,

d.nombre_completo AS doctor_nombre

FROM pacientes p

INNER JOIN usuarios u
ON p.id_paciente = u.id_usuario

LEFT JOIN usuarios d
ON p.id_doctor = d.id_usuario

WHERE

(
    u.nombre_completo LIKE CONCAT('%', p_buscar, '%')
)

AND
(
    p_consultorio = ''
    OR u.consultorio_asignado = p_consultorio
);

END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `id_creador` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `id_paciente`, `id_creador`, `fecha`, `hora`, `descripcion`) VALUES
(62, 26, 20, '2026-06-22', '10:00:00', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id_paciente` int(11) NOT NULL,
  `id_doctor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id_paciente`, `id_doctor`) VALUES
(26, 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `telefono1` varchar(20) NOT NULL,
  `telefono2` varchar(20) DEFAULT NULL,
  `sexo` enum('Masculino','Femenino','Otro') NOT NULL,
  `tipo_usuario` enum('doctor','enfermera','paciente') NOT NULL,
  `consultorio_asignado` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_completo`, `correo`, `contrasena`, `fecha_nacimiento`, `telefono1`, `telefono2`, `sexo`, `tipo_usuario`, `consultorio_asignado`) VALUES
(20, 'diego peralta', 'peralta123@gmail.com', '12345', '2025-05-12', '666666', '', 'Masculino', 'doctor', 'Tijuana'),
(26, 'Juan Pablo Manzo Gonzalez', 'juan.manzo99@uabc.edu.mx', '123456', '2003-11-23', '6647177273', '6647177273', 'Masculino', 'paciente', 'Tijuana'),
(27, 'anyeli valeria leyva ', 'anyeli123@gmail.com', '123456', '2003-11-25', '666666', '666666', 'Femenino', 'enfermera', 'sinaloa');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `fk_cita_paciente` (`id_paciente`),
  ADD KEY `fk_cita_doctor` (`id_creador`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id_paciente`),
  ADD KEY `fk_paciente_doctor` (`id_doctor`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`id_creador`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cita_doctor` FOREIGN KEY (`id_creador`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cita_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD CONSTRAINT `fk_paciente_doctor` FOREIGN KEY (`id_doctor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_paciente_usuario` FOREIGN KEY (`id_paciente`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `pacientes_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `pacientes_ibfk_2` FOREIGN KEY (`id_doctor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

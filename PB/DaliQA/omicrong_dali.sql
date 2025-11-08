-- phpMyAdmin SQL Dump
-- version 4.6.6
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 15-08-2017 a las 22:48:22
-- Versión del servidor: 10.1.25-MariaDB
-- Versión de PHP: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `omicrong_dali`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `TClientes`
--

CREATE TABLE `TClientes` (
  `Id_Cliente` int(11) NOT NULL,
  `Razon_Social` varchar(20) NOT NULL,
  `Direccion` varchar(50) DEFAULT NULL,
  `Ciudad` varchar(30) DEFAULT NULL,
  `Rut` varchar(11) DEFAULT NULL,
  `Telefono` varchar(20) DEFAULT NULL,
  `E_Mail` varchar(30) DEFAULT NULL,
  `Compra_Dia` varchar(20) DEFAULT NULL,
  `Item1` varchar(20) DEFAULT NULL,
  `Item2` varchar(20) DEFAULT NULL,
  `Item3` varchar(20) DEFAULT NULL,
  `Item4` varchar(20) DEFAULT NULL,
  `Item5` varchar(20) DEFAULT NULL,
  `Grupo` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `TNiveles`
--

CREATE TABLE `TNiveles` (
  `Nivel` varchar(20) NOT NULL,
  `Texto_Niveles` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `TNiveles`
--

INSERT INTO `TNiveles` (`Nivel`, `Texto_Niveles`) VALUES
('1', 'Administrador'),
('2', 'Usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `TUsuarios`
--

CREATE TABLE `TUsuarios` (
  `Id_Usuario` int(10) NOT NULL,
  `Usuario` varchar(30) NOT NULL,
  `Contrasena` varchar(30) NOT NULL,
  `Nivel` varchar(30) NOT NULL,
  `Nombre` varchar(30) NOT NULL,
  `Apellido` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `TUsuarios`
--

INSERT INTO `TUsuarios` (`Id_Usuario`, `Usuario`, `Contrasena`, `Nivel`, `Nombre`, `Apellido`) VALUES
(1, 'aosorio', '1234', '1', 'Alfredo', 'Osorio'),
(12, 'nvega', '1234', '2', 'Norma', 'Vega');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `TClientes`
--
ALTER TABLE `TClientes`
  ADD PRIMARY KEY (`Id_Cliente`);

--
-- Indices de la tabla `TUsuarios`
--
ALTER TABLE `TUsuarios`
  ADD PRIMARY KEY (`Id_Usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `TClientes`
--
ALTER TABLE `TClientes`
  MODIFY `Id_Cliente` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `TUsuarios`
--
ALTER TABLE `TUsuarios`
  MODIFY `Id_Usuario` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

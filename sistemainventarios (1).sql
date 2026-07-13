-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-07-2026 a las 12:44:34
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
-- Base de datos: `sistemainventarios`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `box`
--

CREATE TABLE `box` (
  `id` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `box`
--

INSERT INTO `box` (`id`, `created_at`) VALUES
(1, '2026-06-23 07:43:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `branch`
--

CREATE TABLE `branch` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `branch`
--

INSERT INTO `branch` (`id`, `name`, `address`, `phone`, `is_active`, `created_at`) VALUES
(1, 'Entre Parques', 'Lote 2 P202', '0999999999', 1, '2026-06-22 20:16:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `category`
--

INSERT INTO `category` (`id`, `image`, `name`, `description`, `created_at`) VALUES
(1, NULL, 'BOLOS', NULL, '2026-07-12 20:52:03'),
(2, NULL, 'HELADOS', NULL, '2026-07-12 20:52:09'),
(3, NULL, 'AGUAS', NULL, '2026-07-12 20:52:14'),
(4, NULL, 'COLAS', NULL, '2026-07-12 20:52:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuration`
--

CREATE TABLE `configuration` (
  `id` int(11) NOT NULL,
  `short` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `kind` int(11) DEFAULT NULL,
  `val` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `operation`
--

CREATE TABLE `operation` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `q` float DEFAULT NULL,
  `operation_type_id` int(11) DEFAULT NULL,
  `sell_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `operation`
--

INSERT INTO `operation` (`id`, `product_id`, `q`, `operation_type_id`, `sell_id`, `created_at`, `branch_id`) VALUES
(1, 1, 30, 1, 1, '2026-07-03 08:32:23', 1),
(7, 7, 10, 1, 1, '2026-07-03 08:32:23', 1),
(8, 8, 10, 1, 1, '2026-07-03 08:32:23', 1),
(2, 2, 15, 1, 1, '2026-07-12 22:07:45', 1),
(3, 3, 10, 1, 1, '2026-07-12 22:07:45', 1),
(4, 4, 10, 1, 1, '2026-07-03 08:32:23', 1),
(5, 5, 10, 1, 1, '2026-07-03 08:32:23', 1),
(6, 6, 10, 1, 1, '2026-07-03 08:32:23', 1),
(9, 9, 2, 1, 1, '2026-07-12 22:19:39', 1),
(10, 10, 3, 1, 1, '2026-07-12 22:21:40', 1),
(11, 11, 3, 1, 1, '2026-07-12 22:24:41', 1),
(12, 12, 2, 1, 1, '2026-07-12 22:24:41', 1),
(13, 13, 5, 1, 1, '2026-07-12 22:24:41', 1),
(14, 14, 0, 1, 1, '2026-07-12 22:24:41', 1),
(15, 15, 3, 1, 1, '2026-07-12 23:02:48', 1),
(16, 16, 2, 1, 1, '2026-07-12 23:02:48', 1),
(17, 17, 1, 1, 1, '2026-07-12 23:02:48', 1),
(18, 18, 0, 1, 1, '2026-07-12 23:02:48', 1),
(19, 19, 0, 1, 1, '2026-07-12 23:02:48', 1),
(20, 20, 0, 1, 1, '2026-07-12 23:02:48', 1),
(28, 28, 2, 1, 1, '2026-07-12 23:02:48', 1),
(27, 27, 2, 1, 1, '2026-07-12 23:02:48', 1),
(26, 26, 2, 1, 1, '2026-07-12 23:02:48', 1),
(25, 25, 0, 1, 1, '2026-07-12 23:02:48', 1),
(24, 24, 7, 1, 1, '2026-07-12 23:02:48', 1),
(23, 23, 8, 1, 1, '2026-07-12 23:02:48', 1),
(22, 22, 8, 1, 1, '2026-07-12 23:02:48', 1),
(21, 21, 0, 1, 1, '2026-07-12 23:02:48', 1),
(47, 7, 2, 2, 2, '2026-07-13 03:06:30', NULL),
(46, 3, 2, 2, 2, '2026-07-13 03:06:30', NULL),
(45, 1, 2, 2, 2, '2026-07-13 03:06:30', NULL),
(44, 27, 1, 2, 2, '2026-07-13 03:06:30', NULL),
(43, 24, 2, 2, 2, '2026-07-13 03:06:30', NULL),
(42, 13, 1, 2, 2, '2026-07-13 03:06:30', NULL),
(41, 10, 2, 2, 2, '2026-07-13 03:06:30', NULL),
(40, 15, 2, 2, 2, '2026-07-13 03:06:30', NULL),
(39, 26, 1, 2, 2, '2026-07-13 03:06:30', NULL),
(48, 8, 2, 2, 2, '2026-07-13 03:06:30', NULL),
(54, 1, 2, 2, 4, '2026-07-13 03:18:07', NULL),
(53, 28, 1, 2, 4, '2026-07-13 03:18:07', NULL),
(52, 13, 1, 2, 4, '2026-07-13 03:18:07', NULL),
(84, 12, 2, 2, 21, '2026-07-13 03:49:37', NULL),
(83, 17, 1, 2, 21, '2026-07-13 03:49:37', NULL),
(82, 10, 1, 2, 21, '2026-07-13 03:49:37', NULL),
(81, 11, 1, 2, 21, '2026-07-13 03:49:37', NULL),
(80, 28, 1, 2, 21, '2026-07-13 03:49:37', NULL),
(79, 2, 10, 2, 21, '2026-07-13 03:49:37', NULL),
(66, 24, 3, 1, 8, '2026-07-13 03:38:39', 1),
(67, 26, 3, 1, 9, '2026-07-13 03:39:27', 1),
(68, 11, 2, 1, 10, '2026-07-13 03:39:57', 1),
(69, 16, 2, 1, 11, '2026-07-13 03:40:32', 1),
(70, 9, 2, 1, 12, '2026-07-13 03:41:15', 1),
(71, 27, 5, 1, 13, '2026-07-13 03:42:06', 1),
(72, 13, 3, 1, 14, '2026-07-13 03:42:50', 1),
(73, 10, 5, 1, 15, '2026-07-13 03:43:41', 1),
(74, 22, 1, 1, 16, '2026-07-13 03:44:31', 1),
(75, 23, 1, 1, 17, '2026-07-13 03:45:24', 1),
(76, 28, 4, 1, 18, '2026-07-13 03:46:10', 1),
(77, 15, 9, 1, 19, '2026-07-13 03:46:51', 1),
(78, 12, 6, 1, 20, '2026-07-13 03:47:33', 1),
(85, 15, 2, 2, 21, '2026-07-13 03:49:37', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `operation_type`
--

CREATE TABLE `operation_type` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `operation_type`
--

INSERT INTO `operation_type` (`id`, `name`) VALUES
(1, 'entrada'),
(2, 'salida'),
(3, 'cotizacion');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `person`
--

CREATE TABLE `person` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `dni` varchar(25) DEFAULT NULL,
  `ruc` varchar(25) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `address1` varchar(255) DEFAULT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `phone1` varchar(50) DEFAULT NULL,
  `phone2` varchar(50) DEFAULT NULL,
  `email1` varchar(100) DEFAULT NULL,
  `email2` varchar(100) DEFAULT NULL,
  `kind` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `person`
--

INSERT INTO `person` (`id`, `image`, `name`, `lastname`, `dni`, `ruc`, `company`, `address1`, `address2`, `phone1`, `phone2`, `email1`, `email2`, `kind`, `created_at`) VALUES
(1, NULL, 'BOLORICOS', 'BOLOS', NULL, '1755122866', 'BOLORICOS', 'ECUATORIANA', NULL, '0999192294', NULL, 'bolos@gmail.com', NULL, 2, '2026-07-12 21:00:39'),
(2, NULL, 'HELATITOS', 'HELATITOS', NULL, '1755122866', 'HELATITOS', 'Santo Tomas 1 - Canchas - Quebrada ', NULL, '0999192294', NULL, 'HELATITOS@gmail.com', NULL, 2, '2026-07-12 21:01:28'),
(3, NULL, 'Pápas Erick', 'Alicia, Santiago', '1755122866', NULL, NULL, 'Santo tomas 1', NULL, '0999192294', NULL, 'santychv@gmail.com', NULL, 1, '2026-07-13 02:04:44'),
(4, NULL, 'Jhoel ', 'Chinchin', '1755122866', NULL, NULL, 'Santo Tomas 1', NULL, '0999192294', NULL, 'Jhoel@gmail.com', NULL, 1, '2026-07-13 02:05:10'),
(5, NULL, 'Dayana', 'Chinchin', '1755122866', NULL, NULL, 'Santo tomas 1 ', NULL, '0999192294', NULL, 'Dayana@gmail.com', NULL, 1, '2026-07-13 02:05:36'),
(6, NULL, 'Josselyn ', 'Cajamarca', '1755122866', NULL, NULL, 'El Conde ', NULL, '0999192294', NULL, 'Josselyn@gmail.com', NULL, 1, '2026-07-13 02:06:10'),
(7, NULL, 'Patricia ', 'Andrango', '1755122866', NULL, NULL, 'Bloque P 302', NULL, '0999192294', NULL, 'Paty@gmail.com', NULL, 1, '2026-07-13 02:07:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `inventary_min` int(11) DEFAULT 10,
  `price_in` float DEFAULT NULL,
  `price_out` float DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `presentation` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `product`
--

INSERT INTO `product` (`id`, `image`, `barcode`, `name`, `description`, `inventary_min`, `price_in`, `price_out`, `unit`, `presentation`, `user_id`, `category_id`, `created_at`, `is_active`) VALUES
(1, NULL, '001', 'B MARACUYA SAL', 'Bolo de maracuyá con sal ', 5, 0.2, 0.35, '30', 'Funda de plastico', 1, 1, '2026-07-12 21:03:31', 1),
(2, NULL, '002', 'B GUANABANA', 'Bolo de guanababa ', 5, 0.2, 0.35, '15', 'Funda de plastico', 1, 1, '2026-07-12 21:03:31', 1),
(3, NULL, '003', 'B MORA', 'Bolo de mora ', 5, 0.2, 0.35, '10', 'Funda de plastico', 1, 1, '2026-07-12 21:03:31', 1),
(4, NULL, '004', 'B CHOCOLATE', 'Bolo de chocolate ', 5, 0.2, 0.35, '10', 'Funda de plastico', 1, 1, '2026-07-12 21:03:31', 1),
(5, NULL, '005', 'B CHICLE', 'Bolo de chicle ', 5, 0.2, 0.35, '10', 'Funda de plastico', 1, 1, '2026-07-12 21:03:31', 1),
(6, NULL, '006', 'B COCO', 'Bolo de coco ', 5, 0.2, 0.35, '10', 'Funda de plastico', 1, 1, '2026-07-12 21:03:31', 1),
(7, NULL, '007', 'B TAMARINDO', 'Bolo de chocolate ', 5, 0.2, 0.35, '10', 'Funda de plastico', 1, 1, '2026-07-12 21:03:31', 1),
(8, NULL, '008', 'B MARACUYA DULCE', 'Bolo de chocolate ', 5, 0.2, 0.35, '10', 'Funda de plastico', 1, 1, '2026-07-12 21:03:31', 1),
(9, NULL, '009', 'H CHOCOLATE', 'Helados Helatitos Chocolate', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(10, NULL, '010', 'H MORA', 'Helados Helatitos MORA', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(11, NULL, '011', 'H COCO', 'Helados Helatitos COCO', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(12, NULL, '012', 'H CAFÉ', 'Helados Helatitos CAFÉ', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(13, NULL, '013', 'H OREO', 'Helados Helatitos OREO', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(14, NULL, '014', 'H VAINILLA', 'Helados Helatitos VAINILLA', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(15, NULL, '015', 'H MARACUYA', 'Helados Helatitos MARACUYA', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(16, NULL, '016', 'H CHICLE', 'Helados Helatitos CHICLE', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(17, NULL, '017', 'H RON PASAS', 'Helados Helatitos RON PASAS', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(18, NULL, '018', 'H SALSEDO TRADICIONAL', 'Helados Helatitos SALSEDO TRADICIONAL', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(19, NULL, '019', 'H COME Y BEBE', 'Helados Helatitos COME Y BEBE', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(20, NULL, '020', 'H CONO VAINILLA', 'Helados Helatitos CONO VAINILLA', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(21, NULL, '021', 'H CONO CHOCOLATE', 'Helados Helatitos CHOCOLATE', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(22, NULL, '022', 'H MORA QUESO', 'Helados Helatitos MORA QUESO', 5, 0.4, 1, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(23, NULL, '023', 'H PIÑA QUESO', 'Helados Helatitos PIÑA QUESO', 5, 0.4, 1, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(24, NULL, '024', 'H MICHELADA', 'Helados Helatitos MICHELADA', 5, 0.6, 1, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(25, NULL, '025', 'H CHICLE GALLETA', 'Helados Helatitos CHICLE GALLETA', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(26, NULL, '026', 'H TRICOLOR', 'Helados Helatitos TRICOLOR', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(27, NULL, '027', 'H TAXO', 'Helados Helatitos TAXO', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1),
(28, NULL, '028', 'H GUANABANA', 'Helados Helatitos GUANABANA', 5, 0.4, 0.75, '2', '120g Helatitos Artesanales  ', 1, 2, '2026-07-12 23:02:48', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sell`
--

CREATE TABLE `sell` (
  `id` int(11) NOT NULL,
  `person_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `operation_type_id` int(11) DEFAULT 2,
  `box_id` int(11) DEFAULT NULL,
  `total` double DEFAULT NULL,
  `cash` double DEFAULT NULL,
  `discount` double DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `is_cotization` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `sell`
--

INSERT INTO `sell` (`id`, `person_id`, `user_id`, `operation_type_id`, `box_id`, `total`, `cash`, `discount`, `created_at`, `branch_id`, `is_cotization`) VALUES
(2, 4, 1, 2, NULL, 10.05, NULL, 0, '2026-07-13 03:06:30', NULL, 0),
(4, NULL, 1, 2, NULL, 2.2, NULL, 0, '2026-07-13 03:18:07', NULL, 0),
(8, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:38:39', 1, 0),
(21, 3, 1, 2, NULL, 9.5, NULL, 0, '2026-07-13 03:49:37', NULL, 0),
(9, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:39:27', 1, 0),
(10, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:39:57', 1, 0),
(11, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:40:32', 1, 0),
(12, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:41:15', 1, 0),
(13, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:42:06', 1, 0),
(14, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:42:50', 1, 0),
(15, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:43:41', 1, 0),
(16, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:44:31', 1, 0),
(17, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:45:24', 1, 0),
(18, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:46:10', 1, 0),
(19, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:46:51', 1, 0),
(20, 2, 1, 1, NULL, NULL, NULL, NULL, '2026-07-13 03:47:33', 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(60) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `kind` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `user`
--

INSERT INTO `user` (`id`, `name`, `lastname`, `username`, `email`, `password`, `image`, `is_active`, `is_admin`, `kind`, `created_at`, `branch_id`) VALUES
(1, 'Administrador', '', NULL, 'admin', '90b9aa7e25f80cf4f64e990b78a9fc5ebd6cecad', NULL, 1, 1, 0, '2026-06-22 20:16:41', 1),
(2, 'ventas1', 'ventas1', 'ventas1', 'ventas@ventas.com', '10470c3b4b1fed12c3baac014be15fac67c6e815', NULL, 1, 0, 1, NULL, 2),
(3, 'ETHAN', 'SALAZAR', 'ETHAN', 'ethan@gmail.com', '10470c3b4b1fed12c3baac014be15fac67c6e815', NULL, 1, 0, 1, '2026-07-13 03:50:32', 1),
(4, 'ALISSON', 'CAJAMARCA', 'ALISSON', 'alisson@gmail.com', '10470c3b4b1fed12c3baac014be15fac67c6e815', NULL, 1, 0, 1, '2026-07-13 03:51:28', 1),
(5, 'ERICK', 'CHINCHIN', 'ERICK', 'erick@gmail.com', '10470c3b4b1fed12c3baac014be15fac67c6e815', NULL, 1, 1, 0, '2026-07-13 03:52:02', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `box`
--
ALTER TABLE `box`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `branch`
--
ALTER TABLE `branch`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `configuration`
--
ALTER TABLE `configuration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `short` (`short`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indices de la tabla `operation`
--
ALTER TABLE `operation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `operation_type_id` (`operation_type_id`),
  ADD KEY `sell_id` (`sell_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indices de la tabla `operation_type`
--
ALTER TABLE `operation_type`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `person`
--
ALTER TABLE `person`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `sell`
--
ALTER TABLE `sell`
  ADD PRIMARY KEY (`id`),
  ADD KEY `box_id` (`box_id`),
  ADD KEY `operation_type_id` (`operation_type_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `person_id` (`person_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indices de la tabla `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `box`
--
ALTER TABLE `box`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `branch`
--
ALTER TABLE `branch`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `configuration`
--
ALTER TABLE `configuration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `operation`
--
ALTER TABLE `operation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT de la tabla `operation_type`
--
ALTER TABLE `operation_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `person`
--
ALTER TABLE `person`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `sell`
--
ALTER TABLE `sell`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-09-2025 a las 13:59:58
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
-- Base de datos: `guada`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `confirmations`
--

CREATE TABLE `confirmations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `guests` int(11) NOT NULL,
  `celiac` tinyint(1) DEFAULT 0,
  `diabetic` tinyint(1) DEFAULT 0,
  `intolerance` varchar(255) DEFAULT NULL,
  `is_child` tinyint(1) DEFAULT 0,
  `family_group` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `table_number` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `attendees_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attendees_json`))
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `event_settings`
--

CREATE TABLE `event_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `total_invited` int(11) NOT NULL DEFAULT 250
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `event_settings`
--

INSERT INTO `event_settings` (`id`, `total_invited`) VALUES
(1, 250);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rsvps`
--

CREATE TABLE `rsvps` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `guests` int(11) NOT NULL CHECK (`guests` >= 1 and `guests` <= 4),
  `details` text DEFAULT NULL,
  `table_number` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rsvp_attendees`
--

CREATE TABLE `rsvp_attendees` (
  `id` int(11) NOT NULL,
  `rsvp_id` int(11) NOT NULL,
  `person_index` int(11) NOT NULL,
  `attendee_name` varchar(160) DEFAULT NULL,
  `dietary_type` enum('ninguno','celiaco','diabetico','alergias') NOT NULL DEFAULT 'ninguno',
  `allergy_text` varchar(255) DEFAULT NULL,
  `is_kid` tinyint(1) NOT NULL DEFAULT 0,
  `table_number` int(11) DEFAULT NULL,
  `is_confirmed` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `confirmations`
--
ALTER TABLE `confirmations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `event_settings`
--
ALTER TABLE `event_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rsvps`
--
ALTER TABLE `rsvps`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rsvp_attendees`
--
ALTER TABLE `rsvp_attendees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rsvp_id` (`rsvp_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `confirmations`
--
ALTER TABLE `confirmations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `rsvps`
--
ALTER TABLE `rsvps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rsvp_attendees`
--
ALTER TABLE `rsvp_attendees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `rsvp_attendees`
--
ALTER TABLE `rsvp_attendees`
  ADD CONSTRAINT `rsvp_attendees_ibfk_1` FOREIGN KEY (`rsvp_id`) REFERENCES `rsvps` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

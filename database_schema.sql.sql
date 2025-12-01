-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:8889
-- Tiempo de generación: 01-12-2025 a las 00:14:49
-- Versión del servidor: 8.0.40
-- Versión de PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ci4_users`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `images`
--

CREATE TABLE `images` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_type` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `images`
--

INSERT INTO `images` (`id`, `user_id`, `file_name`, `file_type`, `created_at`) VALUES
(1, 6, '1763573015_02cb7495080ca79e7d02.jpg', 'image/jpeg', '2025-11-19 11:23:35'),
(2, 6, '1763573025_885ddc1c07cde6b07ed1.jpg', 'image/jpeg', '2025-11-19 11:23:45'),
(3, 6, '1763573033_d228dfd26080ddff5bc7.jpg', 'image/jpeg', '2025-11-19 11:23:53'),
(4, 8, '1763576820_cf0f33fadae8d55b3043.jpeg', 'image/jpeg', '2025-11-19 12:27:00'),
(5, 8, '1763576838_4c7e8e270a7e48f147f9.jpg', 'image/jpeg', '2025-11-19 12:27:18'),
(6, 8, '1763576850_efb6821f0730f8f9c590.jpg', 'image/jpeg', '2025-11-19 12:27:30'),
(7, 9, '1764539415_5fb14d2d807c5f9378e1.jpg', 'image/jpeg', '2025-11-30 15:50:15'),
(8, 9, '1764539421_ea80ce99ee811b85901d.jpg', 'image/jpeg', '2025-11-30 15:50:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publication`
--

CREATE TABLE `publication` (
  `id` int NOT NULL,
  `user` int DEFAULT NULL,
  `content` text,
  `posted_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `publication`
--

INSERT INTO `publication` (`id`, `user`, `content`, `posted_time`) VALUES
(1, 6, 'pruebaa\r\n', '2025-11-11 04:30:10'),
(2, 6, 'prueba mil', '2025-11-11 04:30:20'),
(3, 6, 'sssssssss', '2025-11-11 04:37:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `role`, `password`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Mildrid Odeth', 'Delgadillo Vergara', 'mildrid@mail.com', 'admin', '$2a$12$Sow1lvsJqManTUxmAQd7l.GdgUQbZTU4sBZHKzb9X7Ke17DExyTxi', NULL, NULL, NULL),
(9, 'jacob', 'camalichi', 'jacob@mail.com', 'user', '$2y$10$wr68YRIUiGXLpIaA.zrSnuuH/WHut3axfKTnAq3oFllmMbbyCfcPi', NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `publication`
--
ALTER TABLE `publication`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `images`
--
ALTER TABLE `images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `publication`
--
ALTER TABLE `publication`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

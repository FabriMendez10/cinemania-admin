-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 02:17 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cine_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `consumos`
--

CREATE TABLE `consumos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `consumos`
--

INSERT INTO `consumos` (`id`, `nombre`, `descripcion`, `precio`, `imagen`, `created_at`) VALUES
(1, 'Combo balde', 'Balde de pochoclos + 2 gaseosas', 15000.00, 'src/img/1.jpg', '2025-10-13 00:36:26'),
(2, 'Combo Cinemania', '2 baldes de pochoclos + 4 gaseosas', 20000.00, 'C:xampphtdocspruebasrcimg2.jpg', '2025-10-13 00:36:26'),
(3, 'Gaseosa', 'Gaseosa 500ml', 3000.00, 'C:xampphtdocspruebasrcimgebida.png', '2025-10-13 00:36:26'),
(4, 'Combo Junior', 'Pochoclo + gaseosa', 8000.00, 'C:xampphtdocspruebasrcimg3.jpg', '2025-10-13 00:36:26');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `poster`, `duration`, `created_at`) VALUES
(1, 'Homo Argentum', 'Conformado por una colección de 16 historias satíricas, encarnadas por Guillermo Francella. Cada uno de sus personajes expone una tensión: el oportunismo elegante, la doble moral de clase media, la idolatría futbolera, la aspiración consumista, el sentido del humor ante el caos, la corrección política sobreactuada, la cultura del canuto, la mafia de la amistad o el arte de hacerse el boludo. No hay redención ni moraleja: hay humor e incomodidad, pero también ternura y una ironía tan afilada como inevitable. Lejos de querer definir lo argentino, la película se sumerge en ese imaginario que todos reconocemos —aunque preferiríamos negar—. Francella se transforma en cada escena como un camaleón social argentino: encarna lo que vemos todos los días y preferimos no mirar dos veces. Con cada cambio de piel, aparece un personaje reconocible, ambiguo, entrañable o miserable, pero siempre posible.', 'https://apiv2.gaf.adro.studio/uploads/54/poster/689bb4974080b.jpg', 98, '2025-09-01 04:59:10'),
(2, 'El Conjuro 4', 'Nuevo y último caso con los célebres investigadores paranormales de la vida real, Ed y Lorraine Warren.', 'https://apiv2.gaf.adro.studio/uploads/54/poster/68bf158da20f3.jpg', 136, '2025-09-18 14:27:30'),
(3, 'Avatar 2', 'Más de una década después de los acontecimientos de \'Avatar\', los Na\'vi Jake Sully, Neytiri y sus hijos viven en paz en los bosques de Pandora hasta que regresan los hombres del cielo. Entonces comienzan los problemas que persiguen sin descanso a la familia Sully, que decide hacer un gran sacrificio para mantener a su pueblo a salvo y seguir ellos con vida.', 'https://www.themoviedb.org/t/p/w600_and_h900_bestv2/ckeTumMS4G31UQ9NNkmtW2QhfMF.jpg', 192, '2025-10-09 01:45:01'),
(4, 'Superman', 'En un mundo que ha perdido la fe en la bondad, Superman lucha por reconciliar su herencia kryptoniana con los valores humanos que moldearon su carácter. Criado en la Tierra, representa la verdad, la justicia y el estilo americano, pero debe enfrentarse a un mundo cínico que cuestiona sus ideales. Entre el deber de proteger a la humanidad y la búsqueda de su identidad, Superman demuestra que la esperanza y la bondad nunca pasan de moda, incluso en los tiempos más oscuros, inspirando a otros a creer en un futuro mejor.', 'https://www.themoviedb.org/t/p/w600_and_h900_bestv2/fvUJb08yatV2b3NUSwuYdQKYoFd.jpg', 129, '2025-10-09 01:47:24'),
(5, 'Toy Story', 'Los juguetes de Andy, un niño de seis años, temen que haya llegado su hora y que un nuevo regalo de cumpleaños les sustituya en el corazón de su dueño. Woody, un vaquero que ha sido hasta ahora el juguete favorito de Andy, trata de tranquilizarlos hasta que aparece Buzz Lightyear, un héroe espacial dotado de todo tipo de avances tecnológicos. Woody es relegado a un segundo plano, pero su constante rivalidad se transformará en una gran amistad cuando ambos se pierden en la ciudad sin saber cómo volver a casa.', 'https://www.themoviedb.org/t/p/w600_and_h900_bestv2/y59d8PjuFSgJJN4VRS7jDoRgSM9.jpg', 77, '2025-10-09 01:49:40'),
(6, 'Demon Slayer: Castillo Infinito', 'El Cuerpo de Cazadores de Demonios se enfrenta a los Doce Kizuki restantes antes de enfrentarse a Muzan en el Castillo del Infinito para derrotarlo de una vez por todas.', 'https://www.themoviedb.org/t/p/w600_and_h900_bestv2/jl7e0hLYwIDsMlEQ28Gh30DoJRy.jpg', 135, '2025-10-09 01:54:10'),
(7, 'Tron', 'La historia de Ares, un programa muy sofisticado que se envía desde el mundo digital al mundo real en una misión peligrosa y que va a representar el primer encuentro de la humanidad con seres creados por la IA.', 'https://www.themoviedb.org/t/p/w600_and_h900_bestv2/qShQABLVRMZKnv5mWOPXWniBeB3.jpg', 120, '2025-10-09 15:12:40');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `show_id` int(11) NOT NULL,
  `sucursal_id` int(11) NOT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `pago_estado` enum('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
  `usado_en` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `token_code` varchar(6) DEFAULT NULL,
  `token_expiration` datetime DEFAULT NULL,
  `asientos` varchar(255) DEFAULT NULL,
  `combos` text DEFAULT NULL,
  `promos` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `show_id`, `sucursal_id`, `user_email`, `cantidad`, `total`, `pago_estado`, `usado_en`, `created_at`, `token_code`, `token_expiration`, `asientos`, `combos`, `promos`) VALUES
(42, 6, 0, 'fabrimendez04@gmail.com', 2, 2000.00, 'pendiente', NULL, '2025-09-18 13:41:27', '369957', '2025-10-20 21:08:00', NULL, NULL, NULL),
(43, 6, 0, 'cdelarosa595@gmail.com', 8, 8000.00, 'pendiente', NULL, '2025-09-18 13:42:45', '820097', '2025-10-20 21:08:00', NULL, NULL, NULL),
(44, 6, 0, 'fabrimendez04@gmail.com', 3, 3000.00, 'pendiente', NULL, '2025-09-18 14:04:31', '066342', '2025-10-20 21:08:00', NULL, NULL, NULL),
(45, 6, 0, 'fabrimendez04@gmail.com', 3, 3000.00, 'pendiente', NULL, '2025-09-18 15:01:31', '867473', '2025-10-20 21:08:00', NULL, NULL, NULL),
(46, 6, 0, 'fabrimendez04@gmail.com', 5, 5000.00, 'pendiente', NULL, '2025-09-18 15:02:10', '377342', '2025-10-20 21:08:00', NULL, NULL, NULL),
(47, 6, 0, 'fabrimendez04@gmail.com', 5, 5000.00, 'pendiente', NULL, '2025-10-01 13:32:15', '192950', '2025-10-20 21:08:00', NULL, NULL, NULL),
(48, 6, 0, 'fabrimendez04@gmail.com', 3, 3000.00, 'pendiente', NULL, '2025-10-01 13:33:49', '579135', '2025-10-20 21:08:00', NULL, NULL, NULL),
(49, 6, 0, 'fabrimendez04@gmail.com', 3, 3000.00, 'aprobado', NULL, '2025-10-01 13:33:49', '214420', '2025-10-20 21:08:00', NULL, NULL, NULL),
(50, 6, 0, 'cdelarosa595@gmail.com', 2, 2000.00, 'aprobado', NULL, '2025-10-01 14:05:12', '828342', '2025-10-20 21:08:00', NULL, NULL, NULL),
(51, 6, 0, 'cdelarosa595@gmail.com', 3, 3000.00, 'aprobado', NULL, '2025-10-01 14:12:02', '702672', '2025-10-20 21:08:00', NULL, NULL, NULL),
(52, 6, 1, 'fabrimendez04@gmail.com', 6, 6000.00, 'aprobado', NULL, '2025-10-01 14:25:14', '806850', '2025-10-20 21:08:00', NULL, NULL, NULL),
(53, 6, 2, 'cdelarosa595@gmail.com', 2, 2000.00, 'aprobado', NULL, '2025-10-01 14:36:02', '462659', '2025-10-20 21:08:00', NULL, NULL, NULL),
(54, 7, 1, 'fabrimendez581@gmail.com', 10, 20000.00, 'aprobado', NULL, '2025-10-01 16:19:06', '072289', '2025-10-08 22:31:00', NULL, NULL, NULL),
(55, 8, 1, 'fabrimendez04@gmail.com', 3, 6000.00, 'pendiente', NULL, '2025-10-09 02:38:52', '178852', '2025-10-09 17:20:00', '82,83,84', NULL, NULL),
(56, 8, 1, 'fabrimendez04@gmail.com', 2, 4000.00, 'aprobado', NULL, '2025-10-09 02:44:37', '208370', '2025-10-09 16:58:00', NULL, NULL, NULL),
(57, 8, 1, 'fabrimendez04@gmail.com', 3, 6000.00, '', NULL, '2025-10-09 02:49:17', '889538', '2025-10-09 16:58:00', '81,82,117', NULL, NULL),
(58, 8, 1, 'fabrimendez04@gmail.com', 4, 8000.00, 'pendiente', NULL, '2025-10-09 02:59:27', '039897', '2025-10-09 17:20:00', '83,84,85,86', NULL, NULL),
(59, 8, 1, 'fabrimendez04@gmail.com', 2, 4000.00, 'pendiente', NULL, '2025-10-09 12:51:15', '641885', '2025-10-09 17:20:00', '81,82', NULL, NULL),
(60, 8, 1, 'EMILIACUELLO@GMAIL.COM', 1, 2000.00, '', NULL, '2025-10-09 15:03:15', '339598', '2025-10-09 16:58:00', '107', NULL, NULL),
(61, 9, 1, 'fabrimendez04@gmail.com', 3, 9000.00, 'pendiente', NULL, '2025-10-09 15:15:46', '857504', '2025-10-10 22:15:00', '110,109,108', NULL, NULL),
(62, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'pendiente', NULL, '2025-10-13 01:23:27', '534406', '2025-10-28 20:50:00', '3,4', NULL, NULL),
(63, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'pendiente', NULL, '2025-10-13 01:27:34', '573778', '2025-10-28 20:50:00', '6,7', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', NULL),
(64, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'pendiente', NULL, '2025-10-13 01:28:30', '395822', '2025-10-28 20:50:00', '5,8', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', NULL),
(65, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'pendiente', NULL, '2025-10-13 01:42:44', '158164', NULL, '16,17', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(66, 10, 1, 'fabrimendez581@gmail.com', 2, 5000.00, 'pendiente', NULL, '2025-10-13 02:37:36', '299655', '2025-10-28 20:50:00', '15,14', '[{\"name\":\"Combo Junior\",\"price\":8000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(67, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'pendiente', NULL, '2025-10-13 02:40:24', '851407', NULL, '25,26', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(68, 10, 1, 'fabrimendez581@gmail.com', 2, 10000.00, 'pendiente', NULL, '2025-10-13 02:47:09', '088775', NULL, '27,28', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(69, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'pendiente', NULL, '2025-10-13 02:49:56', '123084', '2025-10-28 20:50:00', '24,23', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(70, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'pendiente', NULL, '2025-10-13 02:53:02', '491716', '2025-10-28 20:50:00', '13,12', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(71, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'pendiente', NULL, '2025-10-13 02:57:05', '694723', '2025-10-28 20:50:00', '22,21', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(72, 10, 1, 'fabrimendez581@gmail.com', 2, 20000.00, 'pendiente', NULL, '2025-10-13 03:03:28', '068071', '2025-10-28 20:50:00', '18,19', '[{\"name\":\"Combo balde\",\"price\":15000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(73, 10, 1, 'fabrimendez581@gmail.com', 2, 20000.00, 'pendiente', NULL, '2025-10-13 03:05:51', '064058', '2025-10-28 20:50:00', '2,1', '[{\"name\":\"Combo balde\",\"price\":15000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(74, 10, 1, 'fabrimendez581@gmail.com', 2, 10000.00, 'pendiente', NULL, '2025-10-13 03:09:31', '481970', '2025-10-28 20:50:00', '10,9', '[{\"name\":\"Combo Junior\",\"price\":8000},{\"name\":\"Combo Junior\",\"price\":8000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(75, 10, 1, 'fabrimendez581@gmail.com', 2, 25000.00, 'aprobado', NULL, '2025-10-13 03:12:50', '128047', '2025-10-28 20:50:00', '20,30', '[{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(76, 10, 1, 'fabrimendez581@gmail.com', 2, 31000.00, 'pendiente', NULL, '2025-10-13 13:01:43', '174474', NULL, '29,36', '[{\"name\":\"Gaseosa\",\"price\":3000},{\"name\":\"Gaseosa\",\"price\":3000},{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(77, 10, 1, 'fabrimendez581@gmail.com', 2, 31000.00, 'pendiente', NULL, '2025-10-13 13:02:13', '496779', NULL, '29,36', '[{\"name\":\"Gaseosa\",\"price\":3000},{\"name\":\"Gaseosa\",\"price\":3000},{\"name\":\"Combo Cinemania\",\"price\":20000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(78, 10, 1, 'fabrimendez581@gmail.com', 2, 5000.00, 'pendiente', NULL, '2025-10-15 12:32:04', '450880', NULL, '33,35', '[]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]'),
(79, 10, 1, 'fabrimendez581@gmail.com', 2, 20000.00, 'pendiente', NULL, '2025-10-16 13:03:19', '115819', NULL, '66,87', '[{\"name\":\"Combo balde\",\"price\":15000}]', '[{\"name\":\"2x1\",\"value\":2,\"precioMultiplier\":0.5}]');

-- --------------------------------------------------------

--
-- Table structure for table `shows`
--

CREATE TABLE `shows` (
  `id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `sucursal_id` int(11) DEFAULT NULL,
  `sala` varchar(50) NOT NULL,
  `formato` enum('2D','3D') NOT NULL DEFAULT '2D',
  `show_datetime` datetime DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `asientos` int(11) DEFAULT 50
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shows`
--

INSERT INTO `shows` (`id`, `movie_id`, `sucursal_id`, `sala`, `formato`, `show_datetime`, `precio`, `created_at`, `asientos`) VALUES
(6, 1, NULL, 'SALA 3', '2D', '2025-10-20 19:30:00', 1000.00, '2025-09-17 16:08:30', 50),
(7, 2, 2, 'SALA 4', '3D', '2025-10-08 20:15:00', 2000.00, '2025-10-01 16:17:19', 178),
(8, 1, 1, 'SALA 4', '3D', '2025-10-09 15:20:00', 2000.00, '2025-10-01 16:17:57', 158),
(9, 7, 1, 'SALA 4', '3D', '2025-10-10 20:15:00', 3000.00, '2025-10-09 15:13:57', 157),
(10, 7, 1, 'SALA 3', '2D', '2025-10-28 18:50:00', 5000.00, '2025-10-12 19:48:09', 93);

-- --------------------------------------------------------

--
-- Table structure for table `stats_diarias`
--

CREATE TABLE `stats_diarias` (
  `id` int(11) NOT NULL,
  `sucursal_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `entradas` int(11) DEFAULT 0,
  `recaudacion` decimal(10,2) DEFAULT 0.00,
  `funciones` int(11) DEFAULT 0,
  `pelicula_mas_vista` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stats_diarias`
--

INSERT INTO `stats_diarias` (`id`, `sucursal_id`, `fecha`, `entradas`, `recaudacion`, `funciones`, `pelicula_mas_vista`, `created_at`) VALUES
(1, 1, '2025-09-18', 0, 0.00, 0, '', '2025-09-19 16:20:10'),
(2, 2, '2025-09-18', 0, 0.00, 0, '', '2025-09-19 16:20:10'),
(3, 1, '2025-09-19', 0, 0.00, 0, '', '2025-09-20 01:21:38'),
(4, 2, '2025-09-19', 0, 0.00, 0, '', '2025-09-20 01:21:39'),
(5, 1, '2025-09-21', 0, 0.00, 0, '', '2025-09-22 11:58:58'),
(6, 2, '2025-09-21', 0, 0.00, 0, '', '2025-09-22 11:58:58'),
(7, 1, '2025-09-24', 0, 0.00, 0, '', '2025-09-25 12:53:06'),
(8, 2, '2025-09-24', 0, 0.00, 0, '', '2025-09-25 12:53:06'),
(9, 1, '2025-09-30', 0, 0.00, 0, '', '2025-10-01 13:37:33'),
(10, 2, '2025-09-30', 0, 0.00, 0, '', '2025-10-01 13:37:33'),
(11, 1, '2025-10-05', 0, 0.00, 0, '', '2025-10-06 13:00:05'),
(12, 2, '2025-10-05', 0, 0.00, 0, '', '2025-10-06 13:00:05'),
(13, 1, '2025-10-07', 0, 0.00, 0, '', '2025-10-08 14:16:55'),
(14, 2, '2025-10-07', 0, 0.00, 0, '', '2025-10-08 14:16:55'),
(15, 1, '2025-10-08', 0, 0.00, 0, '', '2025-10-09 00:54:04'),
(16, 2, '2025-10-08', 0, 0.00, 1, '', '2025-10-09 00:54:04'),
(17, 1, '2025-10-11', 0, 0.00, 0, '', '2025-10-12 19:47:06'),
(18, 2, '2025-10-11', 0, 0.00, 0, '', '2025-10-12 19:47:06'),
(19, 1, '2025-10-12', 20, 215000.00, 0, 'Tron', '2025-10-13 03:14:21'),
(20, 2, '2025-10-12', 0, 0.00, 0, '', '2025-10-13 03:14:21'),
(21, 1, '2025-10-14', 0, 0.00, 0, '', '2025-10-15 13:12:35'),
(22, 2, '2025-10-14', 0, 0.00, 0, '', '2025-10-15 13:12:35'),
(23, 1, '2025-10-15', 2, 5000.00, 0, 'Tron', '2025-10-16 12:29:55'),
(24, 2, '2025-10-15', 0, 0.00, 0, '', '2025-10-16 12:29:55');

-- --------------------------------------------------------

--
-- Table structure for table `sucursales`
--

CREATE TABLE `sucursales` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sucursales`
--

INSERT INTO `sucursales` (`id`, `nombre`, `ciudad`, `created_at`) VALUES
(1, 'Cine Tucumán', 'Tucumán', '2025-09-19 15:29:04'),
(2, 'Cine Buenos Aires', 'Buenos Aires', '2025-09-19 15:29:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','empleado','totem') DEFAULT 'empleado',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(6, 'admin1', '$2y$10$LCuEKZz2KAD9Be6wNkByz.ZzOp8q8/41aUl5p6gD6nLCPgQO6kACy', 'admin', '2025-09-17 16:32:12'),
(7, 'empleado', '$2y$10$7rxfBh0Ax9FAydoHEyDCBunUoNBQFt2r9pH.MEW6HgVAW8JLCASrS', 'empleado', '2025-09-17 16:32:12'),
(9, 'carlos', '$2y$10$vWUBrgBoeeukkYzw/Fxd3eB8f2SjTjFIplv5HDRw2OWAFO/bt2xSi', 'admin', '2025-09-17 16:58:47'),
(10, 'luis', '$2y$10$3gVQg8Y.ektsbn5OQYLAIeWYjIenzLSefQa1F8P.4v/rYMTsUDM56', 'empleado', '2025-09-17 17:01:54'),
(11, 'admin', '$2y$10$/fdnaBfxXV1ViZ2alCVvgOtCFiqpTklTd9NVqUXnw2JQbepjzvZlm', 'admin', '2025-10-08 14:15:57'),
(12, 'totem01', '$2y$10$XsP0iuqbRxEK/TiMcZLO3.MWwj3.8teN01vFkv/PMwwn8bp/LwseW', 'totem', '2025-10-13 13:36:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `consumos`
--
ALTER TABLE `consumos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `show_id` (`show_id`);

--
-- Indexes for table `shows`
--
ALTER TABLE `shows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Indexes for table `stats_diarias`
--
ALTER TABLE `stats_diarias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_fecha_sucursal` (`sucursal_id`,`fecha`);

--
-- Indexes for table `sucursales`
--
ALTER TABLE `sucursales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `consumos`
--
ALTER TABLE `consumos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `shows`
--
ALTER TABLE `shows`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `stats_diarias`
--
ALTER TABLE `stats_diarias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `sucursales`
--
ALTER TABLE `sucursales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`show_id`) REFERENCES `shows` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shows`
--
ALTER TABLE `shows`
  ADD CONSTRAINT `shows_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stats_diarias`
--
ALTER TABLE `stats_diarias`
  ADD CONSTRAINT `stats_diarias_ibfk_1` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

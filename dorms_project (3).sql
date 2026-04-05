-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 22 2024 г., 00:32
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `dorms_project`
--

-- --------------------------------------------------------

--
-- Структура таблицы `dormitories`
--

CREATE TABLE `dormitories` (
  `dorm_id` int(11) NOT NULL,
  `dorm_name` varchar(255) NOT NULL,
  `dorm_address` varchar(255) NOT NULL,
  `dorm_phone` varchar(255) NOT NULL,
  `dorm_picture` varchar(500) NOT NULL,
  `dorm_rooms` int(11) NOT NULL,
  `dorm_manager` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `dormitories`
--

INSERT INTO `dormitories` (`dorm_id`, `dorm_name`, `dorm_address`, `dorm_phone`, `dorm_picture`, `dorm_rooms`, `dorm_manager`) VALUES
(1, 'Alfam Vista', 'in fron of the big Ekor', '+903888801679', 'uploads/alfam.jpeg', 4, 'andru_pod'),
(2, 'Nural Dorm', 'next to Pop Art', '+903268347117', 'uploads/nural.jpeg', 4, 'rigi'),
(4, 'Astra Dormitory', 'the same building with Ekor', '+903622128554', 'uploads/astra.jpeg', 4, 'Madi Sekssembayev'),
(5, 'Pop Art', 'in front of the Nural Dormitory', '+904520382508', 'uploads/popart.jpeg', 4, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `reservation_username` varchar(255) DEFAULT NULL,
  `reservation_dormName` varchar(255) DEFAULT NULL,
  `reservation_roomNumber` int(50) DEFAULT NULL,
  `reservation_start` date DEFAULT NULL,
  `reservation_end` date DEFAULT NULL,
  `reservation_price` int(50) DEFAULT NULL,
  `reservation_status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `reservation_username`, `reservation_dormName`, `reservation_roomNumber`, `reservation_start`, `reservation_end`, `reservation_price`, `reservation_status`) VALUES
(1, 'tair', 'Nural Dorm', 230, '2024-12-20', '2025-06-20', 7200, 'Canceled reservation'),
(2, 'assan', 'Nural Dorm', 111, '2024-12-20', '2025-06-20', 6000, 'Canceled reservation'),
(3, 'madi', 'Alfam Vista', 321, '2024-12-20', '2025-06-20', 12000, 'Canceled reservation'),
(4, 'assan', 'Nural Dorm', 301, '2024-12-20', '2025-06-20', 6000, 'Canceled reservation'),
(5, 'tair', 'Nural Dorm', 439, '2024-12-20', '2025-12-20', 16800, 'Canceled reservation'),
(6, 'kachan', 'Alfam Vista', 306, '2024-12-20', '2025-06-20', 6000, 'Canceled reservation'),
(7, 'kachan', 'Nural Dorm', 230, '2024-12-20', '2025-06-20', 7200, 'Canceled reservation'),
(8, 'alish', 'Astra Dormitory', 456, '2024-12-21', '2025-12-21', 8400, 'Canceled reservation'),
(9, 'alish', 'Astra Dormitory', 456, '2024-12-21', '2025-12-21', 8400, 'Canceled reservation');

-- --------------------------------------------------------

--
-- Структура таблицы `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_number` int(11) NOT NULL,
  `room_type` varchar(255) NOT NULL,
  `room_desc` varchar(255) NOT NULL,
  `room_picture` varchar(500) NOT NULL,
  `room_dormName` varchar(255) DEFAULT NULL,
  `room_price` int(11) NOT NULL,
  `room_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_number`, `room_type`, `room_desc`, `room_picture`, `room_dormName`, `room_price`, `room_status`) VALUES
(1, 439, 'King', 'three people can fit there', 'uploads/nural.jpeg', 'Nural Dorm', 1400, 'Available'),
(2, 230, 'Triple', 'smaller, than the King Size room, but still is purposed for three people', 'uploads/nural.jpeg', 'Nural Dorm', 1200, 'Available'),
(3, 111, 'Double', 'perfect for two', 'uploads/nural.jpeg', 'Nural Dorm', 1000, 'Available'),
(5, 306, 'Single', 'single room', 'uploads/alfam.jpeg', 'Alfam Vista', 1000, 'Available'),
(6, 321, 'King', 'king size room', 'uploads/alfam.jpeg', 'Alfam Vista', 2000, 'Available'),
(7, 333, 'Double', 'double room\r\n', 'uploads/alfam.jpeg', 'Alfam Vista', 1600, 'Available'),
(10, 204, 'Triple', 'triple room', 'uploads/alfam.jpeg', 'Alfam Vista', 1100, 'Available'),
(11, 301, 'Single', 'single room', 'uploads/nural.jpeg', 'Nural Dorm', 1000, 'Available'),
(12, 456, 'King size', 'astra king room', 'uploads/astra.jpeg', 'Astra Dormitory', 700, 'Available');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_num` varchar(100) DEFAULT NULL,
  `dorm` varchar(100) DEFAULT NULL,
  `role` varchar(255) NOT NULL,
  `user_roomNumber` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `email`, `phone_num`, `dorm`, `role`, `user_roomNumber`) VALUES
(2, 'Rustam Sarmanov', 'rusik', '$2y$10$Tf84gPJmewVFPhIGOMJesOz6WL2R03UafVjhN3n1iXjTeFuDikPZ6', 'rus_sar_05@mail.ru', NULL, NULL, 'Admin', NULL),
(10, 'Regina Ismailova', 'rigi', '$2y$10$kBVqE5N4HrjWejMlYnIteO0WPYvJpzJMvurwK9CgQgfaJoDomHUsG', 'rigi@mail.ru', '+9022818284456', 'Nural Dorm', 'Manager', NULL),
(19, 'tair', 'tair', '$2y$10$ljEMQkUSPotlHdqhSpzBV.SRgygXsWfVrl4vndUbi6aUngPJ7huke', 'tair@mail.ru', NULL, NULL, 'Student', NULL),
(20, 'assan', 'assan', '$2y$10$/6lalDLLSxIFnmg/AqLqve9V7L.o6yyE90bZjEK064Tk9V3zaTr/e', 'assan@mail.ru', NULL, NULL, 'Student', NULL),
(21, 'Madi Seksembayev', 'madi', '$2y$10$s5fLhDY1lf5wkCA9Ru/sLOqPgIIPeP4Q6ma6FxoJespdN1oQSRLhm', 'madi@mail.ru', NULL, NULL, 'Student', NULL),
(22, 'Stepa ', 'kachan', '$2y$10$pcKrQ0275hD4HGNOtSZxHOjx4gzodkv92zvkVGrIKcfHA5wtzlo86', 'stepa@mail.ru', NULL, NULL, 'Student', NULL),
(23, 'madi', 'Madi Sekssembayev', '$2y$10$/AVn454tVxnT4wv/3MFUnOP4EEaAF3zen33no0NVkKzoLnTPGZcrG', 'madi@mail.ru', '+902281828345', 'Astra Dormitory', 'Manager', NULL);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `dormitories`
--
ALTER TABLE `dormitories`
  ADD PRIMARY KEY (`dorm_id`);

--
-- Индексы таблицы `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`);

--
-- Индексы таблицы `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `dormitories`
--
ALTER TABLE `dormitories`
  MODIFY `dorm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

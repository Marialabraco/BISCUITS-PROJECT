-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: 127.0.0.1
-- Χρόνος δημιουργίας: 30 Μάη 2026 στις 22:59:11
-- Έκδοση διακομιστή: 10.4.32-MariaDB
-- Έκδοση PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `bisquit_production`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `bisquit production`
--

CREATE TABLE `bisquit production` (
  `id` int(11) NOT NULL,
  `production date` date NOT NULL,
  `shift` varchar(20) NOT NULL,
  `flour bags` int(11) NOT NULL,
  `bisquits_produced` int(11) NOT NULL,
  `defective_produced` int(11) NOT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `production`
--

CREATE TABLE `production` (
  `id` int(11) NOT NULL,
  `production_date` date NOT NULL,
  `shift` varchar(20) NOT NULL,
  `flour_bags` int(11) NOT NULL,
  `biscuits_produced` int(11) NOT NULL,
  `defective_produced` int(11) NOT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `production`
--

INSERT INTO `production` (`id`, `production_date`, `shift`, `flour_bags`, `biscuits_produced`, `defective_produced`, `log_time`) VALUES
(1, '2026-05-30', 'Πρωινή', 250, 5000, 45, '2026-05-30 18:34:12'),
(2, '2026-05-30', 'Πρωινή', 250, 5000, 45, '2026-05-30 18:34:26'),
(3, '2026-05-30', 'Πρωινή', 250, 5000, 45, '2026-05-30 18:34:32'),
(4, '2026-05-30', 'Πρωινή', 250, 5000, 45, '2026-05-30 18:34:49'),
(5, '2026-05-30', 'Πρωινή', 250, 5000, 45, '2026-05-30 18:36:42'),
(6, '2026-05-30', 'Πρωινή', 200, 5000, 45, '2026-05-30 18:47:23'),
(7, '2026-05-30', 'Πρωινή', 55, 55, 55, '2026-05-30 18:47:33'),
(8, '2026-05-07', 'Πρωινή', 3, 3, 3, '2026-05-30 19:08:29'),
(9, '2026-05-30', 'Πρωινή', 20, 400, 6, '2026-05-30 19:09:14'),
(10, '2026-05-30', 'Πρωινή', 200, 6000, 56, '2026-05-30 19:52:42'),
(11, '2026-05-30', 'Πρωινή', 200, 2000, 50, '2026-05-30 19:57:59'),
(12, '2026-05-30', 'Μεσαία', 150, 3500, 54, '2026-05-30 20:40:05'),
(13, '2026-05-30', 'Μεσαία', 150, 3500, 54, '2026-05-30 20:40:43');

--
-- Ευρετήρια για άχρηστους πίνακες
--

--
-- Ευρετήρια για πίνακα `bisquit production`
--
ALTER TABLE `bisquit production`
  ADD PRIMARY KEY (`id`);

--
-- Ευρετήρια για πίνακα `production`
--
ALTER TABLE `production`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT για άχρηστους πίνακες
--

--
-- AUTO_INCREMENT για πίνακα `bisquit production`
--
ALTER TABLE `bisquit production`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT για πίνακα `production`
--
ALTER TABLE `production`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

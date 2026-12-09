-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 09, 2026 at 03:10 PM
-- Server version: 8.0.46
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tru_gaming`
--
CREATE DATABASE IF NOT EXISTS `tru_gaming` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tru_gaming`;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `event_id` int UNSIGNED NOT NULL,
  `event_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `game_title` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_date` datetime NOT NULL,
  `location` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `max_players` smallint UNSIGNED NOT NULL
) ;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `event_name`, `game_title`, `event_date`, `location`, `max_players`) VALUES
(1, 'Valorant Winter Tournament', 'Valorant', '2027-01-16 09:00:00', 'TRU Gaming Lab', 12),
(2, 'Rocket League Cup', 'Rocket League', '2027-02-06 08:00:00', 'TRU Student Lounge', 20),
(3, 'Mario Kart Challenge', 'Mario Kart', '2027-05-22 10:00:00', 'TRU Student Lounge', 8),
(4, 'Minecraft Build Battle', 'Minecraft', '2027-04-24 15:00:00', 'Online (Club Server)', 15),
(5, 'Valorant Finals', 'Valorant', '2027-03-13 06:00:00', 'TRU Gaming Lab', 5);

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
  `member_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `real_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gamertag` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `program` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `favorite_game` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gaming_platform` enum('PC','PlayStation','Xbox','Nintendo Switch','Mobile','Other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PC',
  `join_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `user_id`, `real_name`, `gamertag`, `email`, `program`, `favorite_game`, `gaming_platform`, `join_date`) VALUES
(1, 1, 'Club Administrator', 'GameMaster', 'gaming@tru.example', 'Student Life', 'Valorant', 'PlayStation', '2026-09-01'),
(2, 2, 'Alex Morgan', 'PixelAlex', 'alex@tru.example', 'Computing Science', 'Valorant', 'PC', '2026-09-10'),
(3, 3, 'Priya Sharma', 'TurboPri', 'priya@tru.example', 'Nursing', 'Rocket League', 'PlayStation', '2026-09-12'),
(4, 4, 'Jordan Lee', 'KartJordan', 'jordan@tru.example', 'Business', 'Mario Kart', 'Nintendo Switch', '2026-10-03'),
(5, 5, 'Mei Tanaka', 'CraftMei', 'mei@tru.example', 'Natural Resource Sci', 'Minecraft', 'Nintendo Switch', '2026-10-15');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

DROP TABLE IF EXISTS `registrations`;
CREATE TABLE `registrations` (
  `registration_id` int UNSIGNED NOT NULL,
  `member_id` int UNSIGNED NOT NULL,
  `event_id` int UNSIGNED NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`registration_id`, `member_id`, `event_id`, `registered_at`) VALUES
(1, 2, 1, '2026-12-09 00:50:32'),
(2, 3, 1, '2026-12-09 00:50:32'),
(3, 4, 1, '2026-12-09 00:50:32'),
(4, 2, 2, '2026-12-09 00:50:32'),
(5, 3, 2, '2026-12-09 00:50:32'),
(6, 5, 4, '2026-12-09 00:50:32'),
(7, 2, 5, '2026-12-09 00:50:32'),
(8, 3, 5, '2026-12-09 00:50:32'),
(9, 4, 5, '2026-12-09 00:50:32'),
(10, 5, 5, '2026-12-09 00:50:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int UNSIGNED NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','member') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-12-09 00:50:32'),
(2, 'alex', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', '2026-12-09 00:50:32'),
(3, 'priya', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', '2026-12-09 00:50:32'),
(4, 'jordan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', '2026-12-09 00:50:32'),
(5, 'mei', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', '2026-12-09 00:50:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `idx_events_date` (`event_date`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `uq_members_user` (`user_id`),
  ADD UNIQUE KEY `uq_members_email` (`email`),
  ADD KEY `idx_members_name` (`real_name`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD UNIQUE KEY `uq_member_event` (`member_id`,`event_id`),
  ADD KEY `fk_reg_event` (`event_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `registration_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `fk_members_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `fk_reg_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reg_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;
SET FOREIGN_KEY_CHECKS = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

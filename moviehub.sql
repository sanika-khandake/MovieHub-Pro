-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Aug 19, 2026 at 07:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `moviehub`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'MovieHub Admin', 'admin@moviehub.com', '$2y$10$VOnue84Ysb.y3Ge9lpb8ie6Qp/7CZC3H0CZ2yCMk151MSzMETErSC', '2026-08-10 14:17:27');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movie_name` varchar(255) NOT NULL,
  `theatre_name` varchar(255) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` varchar(50) NOT NULL,
  `seats` varchar(255) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `booking_status` varchar(50) DEFAULT 'Confirmed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `movie_name`, `theatre_name`, `booking_date`, `booking_time`, `seats`, `total_amount`, `booking_status`, `created_at`) VALUES
(1, 2, 'War 2', 'Rajlaxmi Cinemas', '2026-08-18', '10:00 AM', 'C6,C7', 500.00, 'Confirmed', '2026-08-16 19:37:57'),
(2, 6, 'War 2', 'Cinepolis', '2026-08-19', '10:00 AM', 'G5', 150.00, 'Confirmed', '2026-08-16 19:44:10'),
(3, 4, 'cocktail 2', 'rajesh', '2026-08-26', '10:00 AM', 'D3,D2', 500.00, 'Cancelled', '2026-08-17 05:39:33'),
(4, 4, 'Sunny Sanskari Ki Tulsi Kumari', 'INOX', '2026-08-18', '10:00 AM', 'G7', 150.00, 'Cancelled', '2026-08-17 10:22:38'),
(5, 4, 'Salaar', 'Rajlaxmi Cinemas', '2026-08-27', '10:00 AM', 'B2,B7,B1,A6,A1', 1750.00, 'Confirmed', '2026-08-17 11:27:18'),
(6, 4, 'Sunny Sanskari Ki Tulsi Kumari', 'PVR Cinemas', '2026-08-19', '10:00 AM', 'D4,D9', 500.00, 'Confirmed', '2026-08-17 11:29:09'),
(7, 6, 'Awarapan 2', 'AMC Theatres', '2026-08-18', '10:00 AM', 'H5,H6', 300.00, 'Confirmed', '2026-08-17 11:33:50'),
(8, 6, 'Awarapan 2', 'INOX', '2026-08-18', '10:00 AM', 'H5', 150.00, 'Cancelled', '2026-08-17 11:37:34'),
(9, 6, 'cocktail 2', 'rajesh', '2026-08-19', '01:00 PM', 'D6,D5', 500.00, 'Confirmed', '2026-08-17 11:42:04'),
(10, 6, 'Animal', 'Cinemark', '2026-08-20', '07:00 PM', 'A5,A6,A7,F6,F7', 1350.00, 'Confirmed', '2026-08-17 11:43:31'),
(11, 6, 'Pathaan', 'Gravity Cinema', '2026-08-26', '10:00 PM', 'D5,D3,D4,D6,F1,F2,F3', 1450.00, 'Confirmed', '2026-08-17 11:45:00'),
(12, 5, 'Stree 2', 'AMC Theatres', '2026-08-19', '07:00 PM', 'A5,A6,A7', 1050.00, 'Confirmed', '2026-08-17 11:46:27'),
(13, 5, 'Avengers Endgame', 'PVR Cinemas', '2026-08-18', '10:00 AM', 'B4,B3,H4,G6,H7', 1150.00, 'Confirmed', '2026-08-17 11:48:42'),
(14, 8, 'Pathaan', 'INOX', '2026-08-18', '10:00 AM', 'D6,D5', 500.00, 'Confirmed', '2026-08-17 11:54:55'),
(15, 9, 'KGF Chapter 2', 'Gravity Cinema', '2026-08-18', '10:00 AM', 'C7,C6', 500.00, 'Confirmed', '2026-08-17 12:06:31'),
(16, 9, 'Awarapan 2', 'Cinepolis', '2026-08-18', '10:00 AM', 'C5,C6', 500.00, 'Confirmed', '2026-08-17 12:16:55'),
(17, 10, 'Animal', 'Theatre', '2026-08-20', '07:00 PM', 'A5,A6', 700.00, 'Confirmed', '2026-08-19 06:34:55'),
(18, 10, 'War 2', 'Cinemark', '2026-08-26', '04:00 PM', 'H7', 150.00, 'Confirmed', '2026-08-19 08:14:44'),
(19, 11, 'Pathaan', 'Natraj Cinemas', '2026-08-20', '04:00 PM', 'A2,A1,A6', 1050.00, 'Confirmed', '2026-08-19 08:28:19'),
(22, 12, 'Kalki 2898 AD', 'Natraj Cinemas', '2026-08-21', '04:00 PM', 'A5,A7', 700.00, 'Cancelled', '2026-08-19 11:19:56'),
(23, 12, 'Leo', 'Theatre', '2026-08-20', '10:00 AM', 'F7', 150.00, 'Confirmed', '2026-08-19 11:27:03'),
(24, 2, 'Awarapan 2', 'INOX', '2026-08-20', '10:00 AM', 'D6', 250.00, 'Confirmed', '2026-08-19 17:27:30');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `rating` int(1) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `subject`, `rating`, `message`, `created_at`) VALUES
(1, 'sanika', 'khandakesanika@gmail.com', 'movie experience', 4, 'Very nice experience', '2026-08-13 14:24:22'),
(2, 'sakshi', 'sakshi@gmail.com', 'movie experience', 5, 'good experience', '2026-08-13 14:25:30'),
(3, 'Sanika Khandake', 'khandakesanika@gmail.com', 'movie tickect booking', 3, 'it was nice', '2026-08-16 19:47:44'),
(4, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'best experience', '2026-08-19 06:40:17'),
(5, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 07:52:17'),
(6, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:00:25'),
(7, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:00:28'),
(8, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:02:06'),
(9, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:02:17'),
(10, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:02:24'),
(11, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:02:35'),
(12, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:02:46'),
(13, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:02:46'),
(14, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:03:08'),
(15, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:03:36'),
(16, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:03:38'),
(17, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:03:47'),
(18, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:04:06'),
(19, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:04:59'),
(20, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:05:02'),
(21, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:05:47'),
(22, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:07:22'),
(23, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:07:37'),
(24, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:07:52'),
(25, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:07:53'),
(26, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:08:33'),
(27, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:08:42'),
(28, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:08:54'),
(29, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:08:55'),
(30, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:08:56'),
(31, 'renuka', 'renuka@gmail.com', 'ticket booking', 5, 'nice experience', '2026-08-19 08:09:06'),
(32, 'Sayali koli', 'sayali@gmail.com', 'ticket booking', 5, 'it was very nice experience', '2026-08-19 08:34:20'),
(33, 'athrav khandake', 'athrav@gmail.com', 'movie experience', 4, 'movie experience is very good', '2026-08-19 11:22:17');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `rating` decimal(3,1) DEFAULT 0.0,
  `duration` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `trailer` varchar(255) DEFAULT NULL,
  `status` enum('Now Showing','Upcoming') DEFAULT 'Now Showing',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `genre`, `rating`, `duration`, `price`, `description`, `poster`, `trailer`, `status`, `created_at`) VALUES
(2, 'Leo', 'Action, Thriller', 8.5, '2h 44m', 300.00, 'Leo is an intense action thriller about a quiet man with a mysterious past whose peaceful life is shattered when dangerous enemies come looking for him. Forced to confront his hidden identity, he fights to protect his family while facing a violent world from his past.', 'images/leo.png', 'https://www.youtube.com/watch?v=Po3jStA673E', 'Upcoming', '2026-08-11 07:48:42'),
(3, 'Kalki 2898 AD', 'Sci-Fi, Action', 8.9, '3h 01m', 400.00, 'A futuristic science fiction movie inspired by mythology.', 'images/kalki.png', 'https://www.youtube.com/watch?v=kQDd1AhGIHk', 'Now Showing', '2026-08-11 07:48:42'),
(4, 'Pushpa 2', 'Action', 9.0, '3h 20m', 320.00, 'Pushpa returns with bigger action and revenge.', 'images/pushpa2.png', 'https://youtu.be/1kVK0MZlbI4?si=775tLCyGnnS1DKz3', 'Now Showing', '2026-08-11 07:48:42'),
(5, 'Avengers Endgame', 'Action Sci-Fi', 9.5, '3h 02m', 350.00, 'The Avengers unite for one final battle against Thanos.', 'images/avengers.png', 'https://www.youtube.com/watch?v=TcMBFSGVi1c', 'Now Showing', '2026-08-11 07:48:42'),
(6, 'Jawan', 'Action', 8.8, '2h 49m', 330.00, 'A high-octane action entertainer.', 'images/jawan.png', 'https://www.youtube.com/watch?v=COv52Qyctws', 'Now Showing', '2026-08-11 07:48:42'),
(7, 'Stree 2', 'Horror Comedy', 8.7, '2h 25m', 300.00, 'A horror comedy full of suspense and laughter.', 'images/stree2.png', 'https://www.youtube.com/watch?v=KVnheXywIbY', 'Now Showing', '2026-08-11 07:48:42'),
(8, 'KGF Chapter 2', 'Action', 9.3, '2h 48m', 380.00, 'Rocky returns to rule KGF.', 'images/kgf2.png', 'https://www.youtube.com/watch?v=JKa05nyUmuQ', 'Now Showing', '2026-08-11 07:48:42'),
(9, 'Salaar', 'Action', 9.1, '2h 55m', 390.00, 'A powerful action drama.', 'images/salaar.png', 'https://www.youtube.com/watch?v=4GPvYMKtrtI', 'Now Showing', '2026-08-11 07:48:42'),
(10, 'Animal', 'Crime Action', 8.8, '3h 21m', 360.00, 'An emotional father-son action drama.', 'images/animal.png', 'https://www.youtube.com/watch?v=Dydmpfo68DA', 'Now Showing', '2026-08-11 07:48:42'),
(11, 'Pathaan', 'Spy Action', 8.6, '2h 26m', 340.00, 'An Indian spy saves the nation.', 'images/pathan.png', 'https://www.youtube.com/watch?v=nDHsX4xqV7A', 'Now Showing', '2026-08-11 07:48:42'),
(12, 'Tiger 3', 'Action', 8.5, '2h 36m', 340.00, 'Tiger returns for another dangerous mission.', 'images/tiger 3.png', 'https://www.youtube.com/watch?v=vEjTUDjjU6A', 'Now Showing', '2026-08-11 07:48:42'),
(13, 'War 2', 'Action Thriller', 9.0, '2h 50m', 420.00, 'A massive action thriller.', 'images/war2.png', 'https://www.youtube.com/watch?v=2jTQ2R4dWq4', 'Now Showing', '2026-08-11 07:48:42'),
(15, 'cocktail 2', 'romantic', 7.5, '2.25', 300.00, 'Cocktail 2 is a romantic comedy filled with friendship, love, fun and unexpected twists. As relationships become complicated, three lives are once again caught between love, emotions and difficult choices.', 'images/cocktail2.png', 'https://youtu.be/XXxUqLHq1xg?si=a0xVDMlaUPTgfxeO', 'Now Showing', '2026-08-11 14:38:42'),
(16, 'Awarapan 2', 'Action, Drama, Romance', 8.5, '2h 15m', 250.00, 'Awarapan 2 is an emotional romantic action drama filled with love, sacrifice, heartbreak and redemption. The story follows a troubled man caught between his painful past and a dangerous present, as he fights to protect the person he loves while facing powerful enemies and difficult choices.', 'images/1786951457_image_2026-08-17_125412912.png', 'https://youtu.be/IQ7HkZ-Gun8?si=3EmFa0LRIUgB3DKY', 'Now Showing', '2026-08-17 07:24:17'),
(17, 'Sunny Sanskari Ki Tulsi Kumari', 'Romantic Comedy', 8.0, '2h 13m', 250.00, 'Sunny Sanskari Ki Tulsi Kumari is a romantic comedy filled with love, laughter and family drama.', 'images/1786952116_sunny.png', 'https://youtu.be/9FUd-D4FWjw?si=MwmwF3IFXta4DIO3', 'Now Showing', '2026-08-17 07:35:16');

-- --------------------------------------------------------

--
-- Table structure for table `theatres`
--

CREATE TABLE `theatres` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `screens` int(11) DEFAULT 1,
  `seats` int(11) DEFAULT 100,
  `status` varchar(50) DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theatres`
--

INSERT INTO `theatres` (`id`, `name`, `location`, `screens`, `seats`, `status`, `created_at`) VALUES
(1, 'PVR Cinemas', 'Pune', 3, 150, 'Active', '2026-08-11 14:08:22'),
(2, 'INOX', 'Mumbai', 4, 200, 'Active', '2026-08-11 14:08:22'),
(3, 'Cinepolis', 'Pune', 3, 150, 'Active', '2026-08-11 14:08:22'),
(4, 'Gravity Cinema', 'Pune', 2, 120, 'Active', '2026-08-11 14:08:22'),
(5, 'Natraj Cinemas', 'Karad', 2, 100, 'Active', '2026-08-11 14:08:22'),
(6, 'Rajlaxmi Cinemas', 'Pune', 3, 150, 'Active', '2026-08-11 14:08:22'),
(7, 'rajesh', 'satara', 3, 479, 'Active', '2026-08-16 20:13:42'),
(9, 'Movie Time', 'patan', 2, 120, 'Inactive', '2026-08-17 07:50:14'),
(11, 'Movie Max', 'kolhapur', 5, 200, 'Inactive', '2026-08-17 07:51:43'),
(12, 'AMC Theatres', 'pune', 1, 100, 'Active', '2026-08-17 07:52:07'),
(13, 'Cinemark', 'mumbai', 1, 100, 'Active', '2026-08-17 07:52:37'),
(15, 'AARC CinePro', 'sangli', 1, 100, 'Inactive', '2026-08-17 07:54:29'),
(16, 'indian', 'mumbai', 3, 103, 'Active', '2026-08-19 06:46:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `created_at`, `role`) VALUES
(2, 'sanika k', 'khandakesanika@gmail.com', '$2y$10$0ZOQYdeTuAtbUGum4ALBWOe6CHppl/.xiPqNpdzR/xyodkRwOLvGe', '7410567391', '2026-08-10 15:47:25', 'user'),
(4, 'rahul koli', 'rahulkoli@gmail.com', '$2y$10$dsX6Z5.s0v2Wr7uWaZvSD.yTALqBK0EOhgmOtPehufraJgvFqJwuG', NULL, '2026-08-11 11:33:38', 'user'),
(5, 'vighnesh khandake', 'vighneshkhandake21@gmail.com', '$2y$10$H4Rcc64Z0sHLeWqcg7RqDeEN/dAKLW6CuvLI3GVYxnT2b7H.VrBbO', NULL, '2026-08-11 12:18:37', 'user'),
(8, 'vaishnavi', 'vaishnavikhandake593@gmail.com', '$2y$10$ksSD5eg/L9fJNkcjc0Ab.O24X9IvDNa4fdsLNmJlB.bWrAdgYmPWu', NULL, '2026-08-12 10:25:07', 'user'),
(9, 'Priya', 'priya12@gmail.com', '$2y$10$GRNjmo4NoVNHApYHTjzIA..0B7LfjLeOM0/WydNSO8Khc5LoyTr3S', NULL, '2026-08-17 12:04:26', 'user'),
(10, 'renuka', 'renuka@gmail.com', '$2y$10$phthmoMAigLDBoOVGp8RS.3vXPD2VOekLBJ7IKJz9zSa6bJp3r8u6', '9604682249', '2026-08-19 06:24:06', 'user'),
(11, 'Sayali koli', 'sayali@gmail.com', '$2y$10$IGD1osMApvp4Xq0hPO0gc.Ckgs9rxpvNjXDTk1b1AJHtsOGwOuIH.', '9955324562', '2026-08-19 08:19:05', 'user'),
(12, 'athrav khandake', 'athrav@gmail.com', '$2y$10$Zzdm0hOgRTpgd6nNlHHWyec3hph4PfQIEgtAfRWq0ICx3ShoXrL2O', '9876542334', '2026-08-19 11:12:50', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movie_key` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `movie_key`, `created_at`) VALUES
(7, 2, '5', '2026-08-12 10:19:56'),
(8, 2, '13', '2026-08-12 10:22:08'),
(9, 2, '12', '2026-08-12 10:22:12'),
(10, 8, '12', '2026-08-12 10:25:39'),
(11, 8, '4', '2026-08-12 10:25:44'),
(12, 8, '3', '2026-08-12 10:25:48'),
(14, 4, '9', '2026-08-17 05:40:07'),
(15, 4, '7', '2026-08-17 05:40:11'),
(16, 4, '8', '2026-08-17 05:40:16'),
(17, 4, '5', '2026-08-17 05:40:21'),
(18, 5, '16', '2026-08-17 11:46:54'),
(19, 5, '17', '2026-08-17 11:46:58'),
(20, 9, '10', '2026-08-17 12:06:46'),
(21, 9, '12', '2026-08-17 12:06:49'),
(22, 10, '11', '2026-08-19 06:26:42'),
(23, 10, '12', '2026-08-19 06:26:46'),
(25, 10, '17', '2026-08-19 06:27:35'),
(28, 11, '4', '2026-08-19 08:26:00'),
(29, 11, '6', '2026-08-19 08:29:37'),
(30, 12, '17', '2026-08-19 11:15:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theatres`
--
ALTER TABLE `theatres`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_movie` (`user_id`,`movie_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `theatres`
--
ALTER TABLE `theatres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2025 at 04:34 AM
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
-- Database: `project1_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `service` int(11) NOT NULL,
  `client_name` varchar(150) NOT NULL,
  `client_email` varchar(150) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `lawyer_id`, `service`, `client_name`, `client_email`, `appointment_date`, `appointment_time`, `notes`, `status`, `created_at`) VALUES
(1, 4, 5, 4, '', 'stooba196@gmail.com', '2025-03-09', '10:56:00', 'handle my case plxzz', 'pending', '2025-09-06 11:51:46'),
(6, 5, 6, 5, '', 'yousif@gamil.com', '2025-10-13', '14:13:00', 'i hire you for my case winning', 'approved', '2025-09-06 12:34:02'),
(7, 5, 5, 4, '', 'yousif@gamil.com', '0000-00-00', '12:44:00', 'jhnkjhkjh', 'completed', '2025-09-06 12:37:45');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(40) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `subject`, `message`) VALUES
(1, 'yousif', 'yousif@gmail.com', 'efrgr', 'rgrg'),
(2, 'Tooba', 'stooba196@gmail.com', 'computer science', 'im student at Aptech metro star gate'),
(3, 'horain', 'horain@gmail.com', 'English', 'heyyyyyyyyyyy'),
(4, 'Anumta shaikh', 'anumta@gmail.com', 'computer science', 'heyyyyyyiiiiiiiio');

-- --------------------------------------------------------

--
-- Table structure for table `cusregistration`
--

CREATE TABLE `cusregistration` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `email` varchar(40) NOT NULL,
  `Password` text NOT NULL,
  `Dob` date NOT NULL,
  `Image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cusregistration`
--

INSERT INTO `cusregistration` (`id`, `fname`, `lname`, `email`, `Password`, `Dob`, `Image`) VALUES
(4, 'Tooba shaikh', 'Shaikh', 'stooba196@gmail.com', '123456', '2006-12-05', 'person_6.jpg'),
(5, 'Yousif', 'Shaikh', 'yousifshykh@gmail.com', '909090', '2007-02-11', 'person_1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `lawyers`
--

CREATE TABLE `lawyers` (
  `lid` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `Experienced_years` int(11) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `description` text NOT NULL,
  `services_id` int(11) NOT NULL,
  `services_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lawyers`
--

INSERT INTO `lawyers` (`lid`, `name`, `location`, `Experienced_years`, `image`, `description`, `services_id`, `services_name`) VALUES
(5, 'Tooba', 'karachi', 5, 'testimonial-4.jpg', 'She is a criminal lawyer', 4, ''),
(6, 'Tayyaba', 'Islamabad', 8, 'testimonial-2.jpg', 'She is a Divorce lawyer', 5, ''),
(7, 'Ali khan', 'karachi', 3, 'testimonial-1.jpg', 'This is a lawyer that help in civil casses', 7, ''),
(8, 'M:Ahmed', 'Quetta', 2, 'person_3.jpg', 'This is a lawyer that help in Family casses', 9, ''),
(9, 'John Smith', 'Rawalpindi', 6, 'person_8.jpg', 'This is a lawyer of affidavit', 8, '');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `sname` varchar(40) NOT NULL,
  `sdesc` text NOT NULL,
  `simage` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `sname`, `sdesc`, `simage`) VALUES
(4, 'Criminal Law', 'A small river named Duden flows by their place and supplies it with the necessary regelialia', '1.jpg'),
(5, 'Divorce Law', 'A small river named Duden flows by their place and supplies it with the necessary regelialia', '5.jfif'),
(7, 'Civil law', 'A small river named Duden flows by their place and supplies it with the necessary regelialia.', '2.webp'),
(8, 'Affidavit', 'its a law', '4.webp'),
(9, 'Family Law', 'family lawyer helps you to manage family problems', '3.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`),
  ADD KEY `fk_lawyer` (`lawyer_id`),
  ADD KEY `fk_service` (`service`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cusregistration`
--
ALTER TABLE `cusregistration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`,`Password`) USING HASH;

--
-- Indexes for table `lawyers`
--
ALTER TABLE `lawyers`
  ADD PRIMARY KEY (`lid`),
  ADD KEY `fk_service_lawyer` (`services_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cusregistration`
--
ALTER TABLE `cusregistration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lawyers`
--
ALTER TABLE `lawyers`
  MODIFY `lid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_lawyer` FOREIGN KEY (`lawyer_id`) REFERENCES `lawyers` (`lid`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_service` FOREIGN KEY (`service`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `cusregistration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lawyers`
--
ALTER TABLE `lawyers`
  ADD CONSTRAINT `fk_service_lawyer` FOREIGN KEY (`services_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

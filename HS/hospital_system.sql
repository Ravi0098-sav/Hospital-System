-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2025 at 09:45 PM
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
-- Database: `hospital_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`) VALUES
(3, 'Admin12', 'admin12@gmail.com', 'admin12');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `doctor` varchar(255) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `doctor`, `appointment_date`, `appointment_time`, `notes`, `created_at`, `status`) VALUES
(1, 30, 'Dr. John', '2025-08-28', '01:25:00', 'vjbnfdsd;nsl/', '2025-08-27 18:06:44', 'Pending'),
(2, 30, 'Dr. Smith', '2025-08-29', '01:26:00', 'vknlgfo;fkjjg;\'', '2025-08-27 18:27:53', 'Approved'),
(3, 30, 'Dr. Priya', '2025-08-29', '04:02:00', 'cbhdfghgf', '2025-08-27 18:28:54', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `speciality` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `speciality`, `phone`, `email`, `created_at`) VALUES
(2, 'Dr. Amit Patel', 'Cardiologist', '9876543210', 'amit.patel@example.com', '2025-08-27 19:05:37'),
(3, 'Dr. Sneha Shah', 'Dermatologist', '9876543211', 'sneha.shah@example.com', '2025-08-27 19:05:37'),
(4, 'Dr. Rahul Verma', 'General Physician', '9876543212', 'rahul.verma@example.com', '2025-08-27 19:05:37');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `gender` enum('Male','Female','Other') DEFAULT 'Male',
  `dob` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `dosage` varchar(50) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `prescribed_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `user_id`, `doctor_id`, `medicine_name`, `dosage`, `instructions`, `prescribed_date`, `created_at`) VALUES
(1, 1, 1, 'Atorvastatin', '10mg', 'Take one tablet daily after dinner', '2025-08-20', '2025-08-27 19:08:30'),
(2, 1, 2, 'Paracetamol', '500mg', 'Take one tablet every 6 hours if fever persists', '2025-08-25', '2025-08-27 19:08:30'),
(3, 2, 3, 'Cetirizine', '10mg', 'Take one tablet at night for 5 days', '2025-08-26', '2025-08-27 19:08:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','reception') DEFAULT 'reception',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `phone`) VALUES
(1, 'Admin', 'admin@example.com', '$2y$10$VbX1Uu8dld9aFz4Cq3BqKeB5lV0kRbtrr7wQOCl7k6pVt0zU8k1rG', 'doctor', '2025-08-25 16:16:33', NULL),
(25, 'test', 'test@gmail.com', '$2y$10$RRhqP3KgLti3EHc5uvsGCOX4XxQtmlysdKq.AQvpTrFs1gP9zOUPG', '', '2025-08-26 14:16:57', NULL),
(26, 'vishal', 'V@gmail.com', '$2y$10$sM3VG5G3R8MpdiAnENsVYe48AtqIzYCPKf21Xi31C.WEzNO50o20u', 'reception', '2025-08-26 18:48:32', NULL),
(27, 'Akshay', 'a@gmail.com', '$2y$10$HKZbXvf77OiyPddjS.z.B.iTm4zmxJ3vsPpHt8POrQVccLIw7zNQm', 'reception', '2025-08-26 19:13:22', NULL),
(28, 'jenish', 'jenish@gmail.com', '$2y$10$aR7fGtEU31zQVZUX5CaZ9.gRpH0xmU./WDRTZ1DNNZeLX/BOUSK8.', 'reception', '2025-08-27 05:18:20', NULL),
(29, 'Manav', 'Manav@gmail.com', '$2y$10$XSuXEvBo4OJr7ltwbLQ7VO6U91PnmSCuzY3KgsL0.OwyXzj5ECnQa', 'reception', '2025-08-27 16:49:53', NULL),
(30, 'Divyesh', 'Divyesh11@gmail.com', '$2y$10$LrlFpvpl1Eu01kd1z8FQ0uNidfJQbe8vuNQVUGa7ZQisUBMo.3TO2', 'reception', '2025-08-27 17:04:06', '1234567891');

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
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

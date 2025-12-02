-- admin login details
-- user name 'admin'
-- password 'admin123'


-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2025 at 10:34 AM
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
-- Database: `scholarship_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `plain_password` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `plain_password`, `created_at`) VALUES
(2, 'admin', 'admin123', NULL, '2025-08-19 20:07:44');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `scholarship_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `Aadhar_Number` int(12) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `marks` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `student_id`, `scholarship_id`, `full_name`, `email`, `Aadhar_Number`, `dob`, `address`, `marks`, `status`, `applied_at`) VALUES
(1, 2, 1, 'madhu', 'madhu@gmail.com', 2147483647, '2003-08-15', 'mandya', '90', 'Approved', '2025-08-19 20:32:16'),
(3, 4, 5, 'shreyas', 'guna@gmail.com', 2147483647, '2003-07-15', 'mysore', '89', 'Rejected', '2025-08-20 09:52:43'),
(4, 5, 1, 'manu gowda', 'manu@gmail.com', 0, NULL, '', '', 'Approved', '2025-08-20 17:06:52'),
(8, 14, 8, 'sagara', 'aa@gmail.com', 2147483647, '2025-08-14', 'mandya', '90', 'Approved', '2025-08-31 15:09:01'),
(9, 11, 5, 'NISHU', 'nisu@gmail.com', 2147483647, '2005-09-20', '', '', 'Approved', '2025-09-01 14:23:20'),
(10, 17, 9, 'sudhee', 'sudhee1@gmail.com', 2147483647, '2003-08-12', 'mandya', '90', 'Approved', '2025-09-02 04:54:33'),
(11, 11, 10, 'nishu', 'nishu@gmail.com', 2147483647, '2005-08-15', 'mandya', '89', 'Rejected', '2025-09-02 09:47:47'),
(12, 19, 5, 'manu', 'manu@gmail.com', NULL, '2025-09-20', 'lih', '21', 'Rejected', '2025-09-17 06:41:23'),
(13, 19, 5, 'sagara', 'sagara@gmail.com', NULL, '2025-09-11', 'mandya', '90', 'Approved', '2025-09-17 06:43:15'),
(14, 20, 1, 'mahan', 'mahangpwda15@gmail.com', NULL, NULL, '', '', 'Approved', '2025-09-17 07:09:55'),
(15, 21, 11, 'prajwa', 'praju@12gmail.com', NULL, '2025-09-16', 'k m doddi', '90', 'Rejected', '2025-09-17 07:17:50'),
(16, 22, 10, 'manasa', 'sagaracp2003@gmail.com', NULL, '2025-09-17', 'rtyh', '90', 'Approved', '2025-09-17 07:26:33'),
(17, 22, 5, 'uhh', 'iii@gmail.com', NULL, '2025-09-26', 'uui', '65', 'Rejected', '2025-09-17 07:34:09'),
(18, 23, 8, 'sagatra', 'manu@gmail.com', NULL, '2025-10-24', 'mandya', '70', 'Approved', '2025-10-08 14:27:21'),
(19, 24, 3, 'sudhee', 'sagara@gmail.com', NULL, '2025-10-31', 'kjggy', '25', 'Rejected', '2025-11-22 09:29:35');

-- --------------------------------------------------------

--
-- Table structure for table `scholarships`
--

CREATE TABLE `scholarships` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `scholarships`
--

INSERT INTO `scholarships` (`id`, `title`, `description`, `deadline`, `status`, `created_at`) VALUES
(1, 'Merit Excellence', 'Top performer scholarship', '2025-09-19', 'Active', '2025-08-19 19:53:17'),
(3, 'only girls', 'studying masters', '2026-12-20', 'Active', '2025-08-19 20:25:23'),
(5, 'seva sindu', 'for students', '0203-12-31', 'Active', '2025-08-20 09:51:10'),
(8, 'ssp', 'for all pg students', '2025-08-21', 'Active', '2025-08-31 15:06:01'),
(9, 'ssp2', 'for pg students', '2025-09-11', 'Active', '2025-09-02 04:52:35'),
(10, 'sevasindhu 2', 'for PG', '2025-09-18', 'Active', '2025-09-02 09:46:36'),
(11, 'mit', 'for all', '2025-09-25', 'Active', '2025-09-17 06:44:26'),
(12, 'college', 'forall', '2025-09-20', 'Active', '2025-09-17 07:34:59');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `plain_password` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `email`, `password_hash`, `plain_password`, `created_at`, `phone`) VALUES
(1, 'Demo Student', 'student@example.com', '$2y$10$K1W8yYd9mV6s1g7H8j9K.e8bq1Hc2Z0qFQwO6Z8YQhU4q9Vb1cA6', 'student123', '2025-08-19 19:53:17', NULL),
(2, 'madhu', 'madhu@gmail.com', '$2y$10$Q1nOE4p.Rh/B11XzHBcon.94KfAT3UE4OwS27iE3.npBhi/SjoFf2', '123', '2025-08-19 20:26:40', NULL),
(3, 'ranjith', 'guna@gmail.com', '$2y$10$GgATR2yggkP6ueoZFxc56OCVgK2IrO5iGvlRKNwKfdgE3kmYSFnwy', '1234', '2025-08-20 03:20:38', NULL),
(4, 'shreyas', 'admin@gmail.com', '$2y$10$dCbO7gQ.fXV5ptUTP/QqFep0cj77P8BEFy/1gd1t/uQHagLVdFr8C', '123', '2025-08-20 09:51:50', NULL),
(5, 'manu', 'sa@gmail.com', '$2y$10$zNpHJzhtCfzgiBitEGNcPOvFjGQeuJ.BVsZoTTHV/IkZfOTs98zzm', '11', '2025-08-20 17:05:56', NULL),
(8, 'ranjith', 's1a@gmail.com', '$2y$10$1ut7utGeLegfRGubAfFJrug6WPBHwR8q8m2aHD7u82eQr5Vg8LoIC', NULL, '2025-08-20 17:18:28', NULL),
(9, 'Sagara cp', 'aa@gmail.com', '$2y$10$A3H9Cl3UiPnzwJpCIYswNuusl7AcAozHZrDL/9t6Z9umkiXtdJ1ty', NULL, '2025-08-20 17:54:32', NULL),
(10, 'sudhee', 'sudhee@gmail.com', '$2y$10$y1kdPWTS681JNwuZ8Ns1HOk/dyIYocNwunB//hiGv75dQM0GFaCbu', NULL, '2025-08-21 05:44:21', NULL),
(11, 'nisu', 'nisu@gmail.com', '$2y$10$JfzSjN1VqbbuFdIiFM0VQuM4Rgw16UaBX4/b9w21rUyluAnJevR8q', NULL, '2025-08-25 14:13:44', NULL),
(12, 'theju', 'theju@gmail.com', '$2y$10$8qp/Idflw5GiJsJ33n9PDuSDlfguZVlBeYCpuO/AgvhdKbB19xKnK', NULL, '2025-08-28 14:44:53', NULL),
(14, 'Sagara cp', 'sa2@gmail.com', '$2y$10$tPS7dnr0FMgtEILtSIOSWOVlKkAs2eBYY6rtG2oBf1583rZ14InCK', NULL, '2025-08-31 15:07:45', NULL),
(15, 'sagara', 'sagaeacp2003@gmail.com', '$2y$10$H2ohra5w3dMGiDRXiwwfwuuiiwCbs9L2wZSJKG0kBMjS20RCB7HSa', NULL, '2025-09-01 14:07:55', NULL),
(17, 'sudhee', 'sudhee1@gmail.com', '$2y$10$QJW/ljHBzNoVwfBrq.UK4eiNvnNsiR.zyXyxnIQ4YgWS3QdYpSsMO', NULL, '2025-09-02 04:53:52', NULL),
(18, 'manu', 'manu@gmail.com', '$2y$10$Rar76M3EDglSiR9KHt6UUesJhW./igIo3/0GmPgxRH5SeyGwKL0VC', NULL, '2025-09-17 06:21:47', NULL),
(19, 'ranjith', 'ranjith@gmail.com', '$2y$10$ppJS/2X7IKwdBQveiQiIXeBzIRWBb0oAlkRmvW/lijycpJjqdUOq.', NULL, '2025-09-17 06:37:55', NULL),
(20, 'mahan', 'mahangowda15@gmail.com', '$2y$10$TWsDmcZynOunBBJhOpW2A.cPs50K1pKjV81ZU0EWF.f8ygBNoshTG', NULL, '2025-09-17 07:09:23', NULL),
(21, 'prajwal', 'sagara@gmail.com', '$2y$10$0Hed2COjEAbVOggQ6Z.Ukuzf3.K6p53FsBBBYZkTMRtMS/v/3phR.', NULL, '2025-09-17 07:16:47', NULL),
(22, 'manasa', 'sagaracp2003@gmail.com', '$2y$10$Eqby71XJaGTqUkRXEMSXvumztOj8oS0cvJPEVlRbBk.ot9Ine1P.6', NULL, '2025-09-17 07:25:38', NULL),
(23, 'sagara', 's@gmail.com', '$2y$10$a04kHjgAnQyfGg7SUcuQEOY6k/Nfkk6Q45RgIEUHUPud9h3SyROSG', NULL, '2025-10-08 14:26:20', NULL),
(24, 'sagara', 's12@gmail.com', '$2y$10$I.qqXq1AR0s.rxZRjNWZ1e5FshYtFH7093gfPOCJi8lGJle6O7rh.', NULL, '2025-11-22 09:28:57', '7411138398');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `scholarship_id` (`scholarship_id`);

--
-- Indexes for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `scholarships`
--
ALTER TABLE `scholarships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2025 at 05:39 AM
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
-- Database: `periti_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) NOT NULL COMMENT 'e.g., image/jpeg, video/mp4',
  `title` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `file_name`, `file_path`, `file_type`, `title`, `uploaded_at`) VALUES
(2, '68cc343d3b0d8-Gemini_Generated_Image_asfpfgasfpfgasfp.png', 'uploads/gallery/68cc343d3b0d8-Gemini_Generated_Image_asfpfgasfpfgasfp.png', 'image/png', 'Test1', '2025-09-18 16:33:01'),
(6, '68cd8fc59d7e5-image.jpg', 'uploads/gallery/68cd8fc59d7e5-image.jpg', 'image/jpeg', 'new try', '2025-09-19 17:15:49');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`, `category`, `image_url`) VALUES
(4, 'Azure', 'The Microsoft Azure Portal offers a unified console for building, managing, and monitoring cloud applications, providing personalized experiences through customizable dashboards and fine-grained access control. It allows users to combine various services, including open-source applications, frameworks, and virtual machine images, to create powerful solutions while offering visibility into costs and integrated support for troubleshooting and guidance.\r\n', 'Azure Iaas', 'uploads/projects/68cc3972461ff-Gemini_Generated_Image_asfpfgasfpfgasfp.png'),
(5, 'AWS IAAS', 'Amazon Web Services (AWS) offers a wide range of cloud computing services, including generative AI, compute power, and database storage, designed to enable the development of sophisticated applications with enhanced flexibility, scalability, and reliability. AWS spans 120 Availability Zones within 38 Geographic Regions, with plans for further expansion. AWS provides resources like training and certifications.', 'AWS', 'uploads/projects/68cc3c70845db-burning-lamp-hangs-dark-blurred-background-space-text.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `features` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `icon`, `title`, `description`, `features`) VALUES
(1, '📐', 'AutoCAD Drawing Preparation', 'Precise and detailed 2D/3D drawings tailored to project specifications.', '[\"Automated template generation\", \"Parametric design systems\", \"Standardized component libraries\"]'),
(2, '🧾', 'BOQ Preparation', 'Accurate and comprehensive Bill of Quantities for cost estimation and planning.', '[\"Automated data extraction\", \"Real-time cost database integration\", \"Validation checks\"]'),
(3, '⚙️', 'Process Automation', 'End-to-end automation of industrial processes to improve efficiency.', '[\"PLC and SCADA integration\", \"Automated workflow management\", \"Real-time dashboards\"]'),
(6, '⚡', 'DG installation and commissioning', 'we are comissoing and installing the complete Dg set', '[\"we are comissoing and installing the complete Dg set\",\"fresh1\",\"Feature 3\"]');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar_url` varchar(255) DEFAULT 'uploads/avatars/default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `avatar_url`) VALUES
(1, 'admin', '$2y$10$GV9zZlIFxk7V0uDX0bUeQOU2k3Ti/x3XWVFUw5fftugtt5MaOvTsG', '/uploads/avatars/admin_1758204581.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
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
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

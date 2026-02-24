-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 09, 2025 at 10:41 AM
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
-- Database: `jogoprova`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `phone`) VALUES
(1, 'abc@xyz.com', 'abcxyz');

-- --------------------------------------------------------

--
-- Table structure for table `booktb`
--

CREATE TABLE `booktb` (
  `id` int(11) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `book_category` varchar(100) DEFAULT 'General',
  `price` decimal(10,2) NOT NULL,
  `photoname` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booktb`
--

INSERT INTO `booktb` (`id`, `book_name`, `author_name`, `book_category`, `price`, `photoname`, `description`, `stock`, `created_at`) VALUES
(12, 'Baul Tantric', 'Papia Ghoshal', 'Fiction', 500.00, '1759745161baul.jpg', 'new arrival', 50, '2025-10-06 10:06:01'),
(13, 'Ghore Phera', 'Smt. Chaitali Khan', 'Non-Fiction', 100.00, '1759745248ghore.jpg', 'new arrival', 50, '2025-10-06 10:07:28'),
(14, 'Love Offering', 'Sri Ritish Ranjan Chakraborty', 'Non-Fiction', 250.00, '1759745562love.jpg', 'new arrival', 50, '2025-10-06 10:12:42'),
(15, 'Natok 9', 'Kinkar Narayan Dutta', 'Academic & Reference', 160.00, '1759745644natok.jpg', 'new arrival', 50, '2025-10-06 10:14:04'),
(16, 'Amar Kobita Amar Gan', 'Utpal Barkakati', 'Non-Fiction', 100.00, '1759746088amar.jpg', 'new arrival', 50, '2025-10-06 10:21:28'),
(17, 'Bodh Dyotona', 'Kamal Chakraborty', 'Academic & Reference', 130.00, '1759746344bodh.jpg', 'new arrival', 50, '2025-10-06 10:25:44'),
(18, 'Bhalobasar Basa', 'Dhirendra Nath Sarkar', 'Comics & Graphic Novels', 225.00, '1759746559bhalobasa.jpg', 'new arrival', 50, '2025-10-06 10:29:19'),
(19, 'Rahasya Udghatone Kromosho Bhuchku', 'Mukti Guha Das', 'Child', 150.00, '1759746920rahasya.jpg', 'new arrival', 50, '2025-10-06 10:35:20'),
(20, 'Chetanaya Nazrul', 'Subrata Sarkar', 'Biographies', 200.00, '1759747115chetonae.jpg', 'new arrival', 50, '2025-10-06 10:38:35'),
(21, 'Smritir Pothe Robi', 'Indira Deb', 'Biographies', 60.00, '1759747295smriti.jpg', 'new arrival', 50, '2025-10-06 10:41:35'),
(22, 'Shilpi Timir Baran', 'Ritish Ranjan Chakraborty', 'Biographies', 150.00, '1759747494shilpi.jpg', 'new arrival', 50, '2025-10-06 10:44:54'),
(23, 'Chitra Nandan', 'Ritish Ranjan Chakraborty', 'Comics & Graphic Novels', 130.00, '1759748914chitronandan.jpg', 'new arrival', 50, '2025-10-06 11:08:34'),
(24, 'Ghum Bhangani', 'Dhirendra Nath Sarkar', 'Child', 130.00, '1759748976ghumbhanani.jpg', 'new arrival', 50, '2025-10-06 11:09:36'),
(25, 'Dyotanar deyal', 'Sri Ritish Ranjan Chakraborty', 'Fiction', 80.00, '1759749090dyotanar.jpg', 'new arrival', 50, '2025-10-06 11:11:30'),
(26, 'Natoke Nazrul Ra Patrika', 'Sri Ritish Ranjan Chakraborty', 'Biographies', 70.00, '1759749161najrul.jpg', 'new arrival', 50, '2025-10-06 11:12:41'),
(27, 'Rabindrik Kanika', 'Sri Ritish Ranjan Chakraborty', 'Academic & Reference', 150.00, '1759749217konika.jpg', 'new arrival', 50, '2025-10-06 11:13:37'),
(28, 'Alor Jatri', 'Debanjan Mukhopadhay', 'Fiction', 100.00, '1759749270alo.jpg', 'new arrival', 46, '2025-10-06 11:14:30'),
(29, 'Surmoy Ananta Jeevan', 'Gouri Mondol', 'Academic & Reference', 180.00, '1759749455surmoy.jpg', 'new arrival', 50, '2025-10-06 11:17:35'),
(30, 'Mrityuke Abalupta Karo', 'Sadhan Mondol', 'Comics & Graphic Novels', 110.00, '1759749616mrituke.jpg', 'new arrival', 50, '2025-10-06 11:20:16'),
(31, 'Refulgent Luminaries', 'Sri Ritish Ranjan Chakraborty', 'Child', 400.00, '1759749889luminaries.jpg', 'new arrival', 50, '2025-10-06 11:24:49'),
(32, 'Madan Manjari', 'Sri Ritish Ranjan Chakraborty', 'Fiction', 100.00, '1759749971modon.jpg', 'new arrival', 50, '2025-10-06 11:26:11');

-- --------------------------------------------------------

--
-- Table structure for table `journaltb`
--

CREATE TABLE `journaltb` (
  `id` int(11) NOT NULL,
  `pdf_name` varchar(255) NOT NULL,
  `pdf_description` varchar(255) NOT NULL,
  `uploaded_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `journaltb`
--

INSERT INTO `journaltb` (`id`, `pdf_name`, `pdf_description`, `uploaded_on`) VALUES
(3, '1759995619_SURNANDAN.pdf', 'OCT-NOV-DEC 2025', '2025-10-09 07:40:19');

-- --------------------------------------------------------

--
-- Table structure for table `patrikatb`
--

CREATE TABLE `patrikatb` (
  `id` int(11) NOT NULL,
  `pdf_name` varchar(255) DEFAULT NULL,
  `pdf_description` varchar(255) DEFAULT NULL,
  `uploaded_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patrikatb`
--

INSERT INTO `patrikatb` (`id`, `pdf_name`, `pdf_description`, `uploaded_on`) VALUES
(2, '1759996180_Ra.pdf', 'JUL-AUG-SEP 2025', '2025-10-09 07:49:40');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `razorpay_payment_id` varchar(100) NOT NULL,
  `razorpay_order_id` varchar(100) NOT NULL,
  `razorpay_signature` varchar(255) NOT NULL,
  `book_id` int(11) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `quantity` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('success','failed') DEFAULT 'success',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `razorpay_payment_id`, `razorpay_order_id`, `razorpay_signature`, `book_id`, `book_name`, `username`, `email`, `phone`, `address`, `quantity`, `amount`, `status`, `created_at`) VALUES
(1, 'pay_RQAdMMFXx8p88L', '', '', 28, '', 'sumit bhowmick', 'comjoytest@gmail.com', '08902072138', '280 b.b gamguly street', 4, 400.00, 'success', '2025-10-06 11:27:25');

-- --------------------------------------------------------

--
-- Table structure for table `scrolltb`
--

CREATE TABLE `scrolltb` (
  `id` int(11) NOT NULL,
  `photoname` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scrolltb`
--

INSERT INTO `scrolltb` (`id`, `photoname`, `created_at`) VALUES
(4, '1759915428_IMG_0586.JPG', '2025-10-08 09:23:48'),
(5, '1759915436_IMG_0601.JPG', '2025-10-08 09:23:56'),
(6, '1759915443_IMG_0783.JPG', '2025-10-08 09:24:03'),
(7, '1759915450_IMG_2537.jpg', '2025-10-08 09:24:10'),
(8, '1759915457_IMG_2693.jpg', '2025-10-08 09:24:17'),
(9, '1759915465_IMG_2728.jpg', '2025-10-08 09:24:25'),
(10, '1759915472_IMG_2811.jpg', '2025-10-08 09:24:32'),
(11, '1759915479_IMG_3248.JPG', '2025-10-08 09:24:39'),
(12, '1759915487_IMG_3331.JPG', '2025-10-08 09:24:47'),
(13, '1759915494_IMG_3363.JPG', '2025-10-08 09:24:54'),
(14, '1759915500_IMG_3550.JPG', '2025-10-08 09:25:00'),
(15, '1759915507_WhatsApp Image 2025-01-12 at 11.12.44 (2).jpeg', '2025-10-08 09:25:07');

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
-- Indexes for table `booktb`
--
ALTER TABLE `booktb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journaltb`
--
ALTER TABLE `journaltb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patrikatb`
--
ALTER TABLE `patrikatb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scrolltb`
--
ALTER TABLE `scrolltb`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booktb`
--
ALTER TABLE `booktb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `journaltb`
--
ALTER TABLE `journaltb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `patrikatb`
--
ALTER TABLE `patrikatb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `scrolltb`
--
ALTER TABLE `scrolltb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

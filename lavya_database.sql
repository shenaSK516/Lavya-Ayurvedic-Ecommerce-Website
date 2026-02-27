-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 27, 2026 at 08:22 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lavya_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text,
  `phone` varchar(20) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `address`, `phone`, `payment_method`, `total_price`, `status`, `order_date`) VALUES
(44, 'Sherod Dinuka', 'sheroD@email.com', 'No.42/21,Flowe Road ,Colombo', '0712206489', 'COD', 1050.00, 'confirmed', '2025-02-09 09:00:13'),
(47, 'Sewmini Bhagya', 'sewmini@email.com', 'No.51,Dharshanapura,Kundasale,Kandy', '0771108762', 'COD', 4800.00, 'confirmed', '2025-02-10 02:20:33'),
(42, 'Tharun Sandamira', 'tharun@email.com', 'No.12, Temple Road,Dehiwala', '0716366489', 'COD', 1550.00, 'confirmed', '2025-02-08 05:44:36'),
(43, 'Amaya Perera', 'amaya@emali.com', 'No.30,4th lane ,Temple Road, Kandy', '0718149200', 'COD', 10700.00, 'confirmed', '2025-02-08 09:01:51'),
(46, 'Alice Smith', 'alice@email.com', 'No.42/21, 5th lane, Nagoda', '0716366489', 'Credit Card', 7250.00, 'confirmed', '2025-02-09 23:19:13'),
(45, 'Sherod Dinuka', 'sheroD@email.com', 'N0.42/21,Flower Road,Colombo', '0712206489', 'COD', 1050.00, 'confirmed', '2025-02-09 22:32:56'),
(37, 'Tharun Sandamira', 'tharun@email.com', 'No.12 , Temple Road, Dehiwala', '0775200241', 'Credit Card', 1050.00, 'confirmed', '2025-02-07 12:31:28'),
(38, 'Alice Smith', 'alice@email.com', 'No. 42/23,5th lane ,Nagoda', '0716366489', 'COD', 2500.00, 'confirmed', '2025-02-08 00:56:16'),
(39, 'Alice Smith', 'alice@email.com', 'ytdruyv  vuygu ogyg', '0716366489', 'COD', 2300.00, 'confirmed', '2025-02-08 01:12:01'),
(40, 'Sherod Dinuka', 'sheroD@email.com', 'No. 42/21,Flower Road,Colombo', '0712206489', 'COD', 2250.00, 'confirmed', '2025-02-08 01:51:15'),
(41, 'Tharun Sandamira', 'tharun@email.com', 'No.12,Temple Road,Dehiwala', '0775200241', 'COD', 3500.00, 'confirmed', '2025-02-08 04:46:20'),
(48, 'Alice Smith', 'alice@email.com', 'No.23/cscs fdft  hvfvu shbdc', '0715263489', 'COD', 6150.00, 'confirmed', '2026-02-25 06:39:56'),
(49, 'Alice Smith', 'alice@email.com', 'no.stfs ajgsagsy ugiag ', '0715263489', 'COD', 4900.00, 'confirmed', '2026-02-25 07:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=MyISAM AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `quantity`, `price`) VALUES
(1, 1, 'Lotus & Rambutan - Vitamin B12  Day & Night Treatment 50ml', 1, 4900.00),
(2, 1, 'White Rice - Nourhing All-Day Protector 50g', 1, 2250.00),
(3, 2, 'Lotus & Rambutan - Vitamin B12  Day & Night Treatment 50ml', 1, 4900.00),
(4, 3, 'Island Rose - Wonder Hair Oil - 100ml', 1, 3550.00),
(5, 3, 'Kesharaja - Gentle Hair Cleanser - 250ml', 1, 3250.00),
(6, 4, 'Island Rose - Body Spray 200ml', 1, 3300.00),
(7, 5, 'Skin Balance - Moringa Herb Treatment Serum 50ml', 1, 1250.00),
(8, 6, 'Lotus & Rambutan - Vitamin B12  Day & Night Treatment 50ml', 1, 4900.00),
(9, 7, 'Lotus & Rambutan - Vitamin B12  Day & Night Treatment 50ml', 1, 4900.00),
(10, 8, 'Lotus & Rambutan - Vitamin B12  Day & Night Treatment 50ml', 1, 4900.00),
(11, 9, 'Lotus & Rambutan - Vitamin B12  Day & Night Treatment 50ml', 1, 4900.00),
(12, 10, 'White Rice - Nourhing All-Day Protector 50g', 1, 2250.00),
(13, 10, 'Water Lily - Moisturing Baim - 200g', 1, 5500.00),
(14, 11, 'White Rice - Nourhing All-Day Protector 50g', 1, 2250.00),
(15, 11, 'Water Lily - Moisturing Baim - 200g', 1, 5500.00),
(16, 12, 'White Rice - Nourhing All-Day Protector 50g', 1, 2250.00),
(17, 12, 'Water Lily - Moisturing Baim - 200g', 1, 5500.00),
(18, 13, 'White Rice - Nourhing All-Day Protector 50g', 1, 2250.00),
(19, 13, 'Water Lily - Moisturing Baim - 200g', 1, 5500.00),
(20, 14, 'Intensive Under Eye Traetment balm -White Rice 20ml', 1, 1550.00),
(21, 15, 'Intensive Under Eye Traetment balm -White Rice 20ml', 1, 1550.00),
(22, 16, 'Intensive Under Eye Traetment balm -White Rice 20ml', 1, 1550.00),
(23, 17, 'Intensive Under Eye Traetment balm -White Rice 20ml', 1, 1550.00),
(24, 18, 'Intensive Under Eye Traetment balm -White Rice 20ml', 1, 1550.00),
(25, 19, 'Intensive Under Eye Traetment balm -White Rice 20ml', 1, 1550.00),
(26, 20, 'True Turmeric - Vitamin C Glow - Facial Cleansing 150ml', 1, 4800.00),
(27, 21, 'True Turmeric - Vitamin C Glow - Facial Cleansing 150ml', 1, 4800.00),
(28, 22, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(29, 23, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(30, 24, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(31, 25, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(32, 26, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(33, 27, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(34, 28, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(35, 29, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(36, 30, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(37, 30, 'Frankincense - Face Wash For Men 150ml', 1, 4550.00),
(38, 31, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(39, 31, 'Frankincense - Face Wash For Men 150ml', 1, 4550.00),
(40, 32, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(41, 32, 'Frankincense - Face Wash For Men 150ml', 1, 4550.00),
(42, 33, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(43, 33, 'Frankincense - Face Wash For Men 150ml', 1, 4550.00),
(44, 34, 'White Jasmine - Facial Cleansing Foam 150ml', 1, 5550.00),
(45, 34, 'Frankincense - Face Wash For Men 150ml', 1, 4550.00),
(46, 35, 'Pink Lotus Almond Soap - 100g', 1, 1050.00),
(47, 35, 'Sanalwood Spice -  soap 100g', 1, 1050.00),
(48, 36, 'Frankincense - Face Wash For Men 150ml', 1, 4550.00),
(49, 37, 'Frankincense Kay Lime Luxury Soap 100g', 1, 1050.00),
(50, 38, 'Royal Lotus - - Hand & Body Lotion 160ml', 2, 1250.00),
(51, 39, 'Almond Tinted Lip Balm - 20g', 1, 1250.00),
(52, 39, 'Sanalwood Spice -  soap 100g', 1, 1050.00),
(53, 40, 'White Rice - Nourhing All-Day Protector 50g', 1, 2250.00),
(54, 41, 'Margosa Mint - Medicted Hair Conditioner - 250ml', 1, 3500.00),
(55, 42, 'Intensive Under Eye Traetment balm -White Rice 20ml', 1, 1550.00),
(56, 43, 'White Rose - Body Spray - 200ml', 2, 3000.00),
(57, 43, 'Forest Tribe Ceylon Perfume 200ml', 1, 3500.00),
(58, 43, 'Rose Ceylon Deodorant - 60ml', 1, 1200.00),
(59, 44, 'Pink Lotus Almond Soap - 100g', 1, 1050.00),
(60, 45, 'Frankincense Kay Lime Luxury Soap 100g', 1, 1050.00),
(61, 46, 'True Turmeric - Vitamin C Glow - Facial Cleansing 150ml', 1, 4800.00),
(62, 46, 'True Turmeric - gold Facial Masque', 1, 1200.00),
(63, 46, 'Almond Tinted Lip Balm - 20g', 1, 1250.00),
(64, 47, 'True Turmeric - Vitamin C Glow - Facial Cleansing 150ml', 1, 4800.00),
(65, 48, 'Lotus & Rambutan Vitamin B12  Day & Night Treatment 50ml', 1, 4900.00),
(66, 48, 'Skin Balance - Moringa Herb Treatment Serum 50ml', 1, 1250.00),
(67, 49, 'Lotus & Rambutan Vitamin B12  Day & Night Treatment 50ml', 1, 4900.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `serial_number` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `image_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial_number` (`serial_number`)
) ENGINE=MyISAM AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `serial_number`, `price`, `stock`, `image_url`) VALUES
(1, 'White Rice - Nourhing All-Day Protector 50g', 'Skin wellness', '00031', 2230.00, 60, 'LAVYA Website products pics/Skincare and wellness/skin1.jpg'),
(2, 'Water Lily—Moisturizing Baim Body & Butter—200g', 'Skin wellness', '00032', 5500.00, 50, 'LAVYA Website products pics/Skincare and wellness/skin2.jpg'),
(3, 'Lotus & Rambutan Vitamin B12  Day & Night Treatment 50ml', 'Skin wellness', '00033', 4900.00, 50, 'LAVYA Website products pics/Skincare and wellness/skin3.jpg'),
(4, 'Skin Balance - Moringa Herb Treatment Serum 50ml', 'Skin wellness', '00034', 1250.00, 50, 'LAVYA Website products pics/Skincare and wellness/skin4.jpg'),
(5, 'White Jasmine - Facial Cleansing Foam 150ml', 'Skin wellness', '00035', 5550.00, 40, 'LAVYA Website products pics/Skincare and wellness/skin5.jpg'),
(6, 'True Turmeric - Vitamin C Glow - Facial Cleansing 150ml', 'Skin wellness', '00036', 4800.00, 45, 'LAVYA Website products pics/Skincare and wellness/skin6.jpg'),
(7, 'Intensive Under Eye Traetment balm -White Rice 20ml', 'Skin wellness', '00037', 1550.00, 50, 'LAVYA Website products pics/Skincare and wellness/skin7.jpg'),
(8, 'Frankincense - Face Wash For Men 150ml', 'Skin wellness', '00038', 4550.00, 49, 'LAVYA Website products pics/Skincare and wellness/skin8.jpg'),
(9, 'True Turmeric - gold Facial Masque', 'Skin wellness', '00039', 1200.00, 40, 'LAVYA Website products pics/Skincare and wellness/skin9.jpg'),
(10, 'Royal Lotus - - Hand & Body Lotion 160ml', 'Skin wellness', '00040', 1250.00, 50, 'LAVYA Website products pics/Skincare and wellness/skin10.jpg'),
(11, 'LAVYA Pink Lotus Almond Soap  - 100g  ', 'Skin wellness', '00041', 1050.00, 50, 'LAVYA Website products pics/Skincare and wellness/skin11.jpg'),
(12, 'Frankincense Kay Lime Luxury Soap 100g', 'Skin wellness', '00042', 1080.00, 50, 'LAVYA Website products pics/Skincare and wellness/skin12.jpg'),
(13, 'LAVYA Sanalwood Spice  soap -      100g', 'Skin wellness', '00043', 1050.00, 40, 'LAVYA Website products pics/Skincare and wellness/skin13.jpg'),
(14, 'LAVYA Almond Tinted Lip Balm      20g', 'Skin wellness', '00044', 1250.00, 50, 'LAVYA Website products pics/Skincare and wellness/skin14.jpg'),
(15, 'LAVYA  Almond Tinted Lip Balm      20g', 'Skin wellness', '00045', 1250.00, 60, 'LAVYA Website products pics/Skincare and wellness/skin15.jpg'),
(16, 'Neem & Tea Tree Thick Hair Gel - 50g', 'Hair wellness', '00046', 1250.00, 60, 'LAVYA Website products pics/hairwellness/hair10.jpg'),
(17, 'Virgin Coconut - Nourishing Hair Conditioned 250ml', 'Hair wellness', '00047', 3200.00, 60, 'LAVYA Website products pics/hairwellness/hair1.jpg'),
(18, 'Island Rose - Wonder Hair Oil - 100ml', 'Hair wellness', '00048', 3550.00, 50, 'LAVYA Website products pics/hairwellness/hair4.jpg'),
(19, 'Kesharaja - Hair Treatment Masque 150ml', 'Hair wellness', '00049', 5100.00, 50, 'LAVYA Website products pics/hairwellness/hair8.jpg'),
(20, 'Kesharaja - Gentle Hair Cleanser - 250ml', 'Hair wellness', '00050', 3250.00, 40, 'LAVYA Website products pics/hairwellness/hair2.jpg'),
(21, 'Margosa Mint - Medicted Hair Conditioner - 250ml', 'Hair wellness', '00051', 3500.00, 48, 'LAVYA Website products pics/hairwellness/hair7.jpg'),
(22, 'Aloe Vera Watergrass - Gentle Hair Cleanser - 250ml', 'Hair wellness', '00052', 1750.00, 60, 'LAVYA Website products pics/hairwellness/hair9.jpg'),
(23, 'Blueberry Neelyadi - Hair Treatment Oil 100ml', 'Hair wellness', '00053', 1800.00, 40, 'LAVYA Website products pics/hairwellness/hair3.jpg'),
(24, 'Neroli Jasmine - Hair Nourishing Oil 100ml', 'Hair wellness', '00054', 2600.00, 50, 'LAVYA Website products pics/hairwellness/hair6.jpg'),
(25, 'LAVYA Island Rose - Body Spray  200ml', 'Fragrances', '00055', 3300.00, 60, 'LAVYA Website products pics/fragrences/Fragrence1.jpg'),
(26, 'Blue Waterlily- Body Spray 200ml', 'Fragrances', '00056', 3300.00, 65, 'LAVYA Website products pics/fragrences/fragrence4.jpg'),
(27, 'Night Jasmine- Body Spray 200ml', 'Fragrances', '00057', 3300.00, 50, 'LAVYA Website products pics/fragrences/fragrence3.jpg'),
(28, 'Royal Lotus - Body Spray - 200ml', 'Fragrances', '00058', 3300.00, 50, 'LAVYA Website products pics/fragrences/fragrence2.jpg'),
(29, 'Tuberose Eau De Perfeume Roll-On 20ml', 'Fragrances', '00059', 2750.00, 50, 'LAVYA Website products pics/fragrences/fragrence6.jpg'),
(30, 'White Rose - Body Spray - 200ml', 'Fragrances', '00060', 3000.00, 60, 'LAVYA Website products pics/fragrences/fragrance5.jpg'),
(31, 'LAVYA Nilaveli Body Spray  - 200ml', 'Fragrances', '00061', 3350.00, 50, 'LAVYA Website products pics/fragrences/fragrence7.jpg'),
(32, 'Elephant Forest Body Spray - 200ml', 'Fragrances', '00062', 3500.00, 45, 'LAVYA Website products pics/fragrences/fragrance9.jpg'),
(33, 'Forest Tribe Ceylon Perfume 200ml', 'Fragrances', '00063', 3500.00, 45, 'LAVYA Website products pics/fragrences/fragrence8.jpg'),
(34, 'LAVYA Rose Ceylon Deodorant -  60ml', 'Fragrances', '00064', 1200.00, 50, 'LAVYA Website products pics/fragrences/fragrence10.jpg'),
(35, 'Green grapes Ceylon Deodorant - 50g', 'Fragrances', '00065', 1250.00, 50, 'uploads/1772175824_fragrance11.jfif'),
(45, 'LAVYA Ayurveda Baby Moisturizing Cream 100ml', 'Skin wellness', '00067', 3100.00, 0, 'uploads/1772176047_babycream.jfif'),
(46, 'LAVYA Ayurveda Baby Caring Oil 100ml', 'Skin wellness', '00068', 3500.00, 0, 'uploads/1772176134_babyoil.jfif'),
(47, 'LAVYA Ayurveda Baby Soap - 100g', 'Skin wellness', '00069', 3000.00, 0, 'uploads/1772177251_babysoap.jfif'),
(48, 'LAVYA Ayurveda Baby Caring Oil 100ml', 'Hair wellness', '00070', 3500.00, 0, 'uploads/1772177288_babyoil.jfif');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`) VALUES
(1, 'Alice Smith', 'alice@email.com', '$2y$10$Ej0zDL7S8xgkWDRlCDu/2umCDaxlIedvhuUlISjiv2u8v/Zeg2EQy', 'user'),
(2, 'Shenali Kumarasinghe', 'admin@email.com', '$2y$10$bR/WEtf6ZLctZw669.DFoeUxJqnRgkZCNCpNK5irCgAeSousuZ7Se', 'admin'),
(3, 'Sherod Dinuka', 'sheroD@email.com', '$2y$10$9DzrMCc9iXmmwSHbDTaOduO1VUaGxt6kZvG2U9A8DIG.gSlYvcCUS', 'user'),
(4, 'Tharun Sandamira ', 'tharun@email.com', '$2y$10$vXTwFQbOmmxFSR98YFP3iuEF1YkTBM5zTTAUPLoWWukGIV09vF0/i', 'user'),
(5, 'Amaya Perera', 'amaya@emali.com', '$2y$10$AOY6Xx3CuKgX18MGR4efUePqgGYOvs4M4lUYQAldSO4Ubk4d1cEoS', 'user'),
(6, 'Sewmini Bhagya', 'sewmini@email.com', '$2y$10$zH8oa69dtf85yuxEk/wAGucLstSmjFXaSy2m.DNmvEeNwdEyJF4C.', 'user');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

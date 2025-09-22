-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 04, 2025 at 02:49 PM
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
-- Database: `shopingcart`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `parent_id`) VALUES
(1, 'Men', NULL),
(2, 'Women', NULL),
(3, 'Accessories', NULL),
(4, 'Electronics', NULL),
(5, 'Gifts', 1),
(6, 'Sports', 1),
(7, 'Home', 2);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'nasir ahmed', 'nasir11@gmail.com', 'feedback', 'feedback 123', '2025-08-04 12:38:21');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `address2` text DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip` varchar(20) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `order_total` decimal(10,2) NOT NULL,
  `order_status` varchar(50) NOT NULL DEFAULT 'processing',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `first_name`, `last_name`, `email`, `address`, `address2`, `city`, `state`, `zip`, `payment_method`, `order_total`, `order_status`, `created_at`, `updated_at`) VALUES
(2, 3, 'muneeb', 'arshad', 'arshad@gamil.com', 'karachi', 'karachi', 'karachi', 'sindh', '123', 'paypal', 369.00, 'confirmed', '2025-08-03 23:01:28', '2025-08-04 09:16:38'),
(9, 3, 'muneeb', 'arshad', 'muneeb@gmail.com', 'karachi', 'karachi', 'karachi', 'sindh', '123', 'paypal', 246.00, '', '2025-08-04 06:02:42', '2025-08-04 09:08:35'),
(14, 3, 'arshad', 'muhammad', 'muneeb@gmail.com', 'karachi', 'karachi', 'karachi', 'sindh', '123', 'cheque', 128.99, '', '2025-08-04 06:29:46', '2025-08-04 08:44:42'),
(15, 2, 'nasir', 'ahmed', 'nasir@gmail.com', 'karachi', 'karachi', 'karachi', 'sindh', '123', 'paypal', 128.99, 'confirmed', '2025-08-04 09:19:52', '2025-08-04 09:20:25'),
(16, 5, 'nasir', 'ahmed', 'nasir11@gmail.com', 'street', 'house', 'karachi', 'sindh', '1111', 'paypal', 125.99, 'processing', '2025-08-04 12:17:05', '2025-08-04 12:17:05'),
(17, 3, 'nasir', 'ahmed', 'nasir11@gmail.com', 'street', 'house', 'karachi', 'sindh', '1111', 'paypal', 145.99, 'confirmed', '2025-08-04 12:34:46', '2025-08-04 12:41:39'),
(18, 3, 'nasir', 'ahmed', 'nasir11@gmail.com', 'street', 'house', 'karachi', 'sindh', '1111', 'paypal', 370.00, 'confirmed', '2025-08-04 12:35:26', '2025-08-04 12:40:44');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `user_id`, `order_id`, `product_id`, `product_name`, `quantity`, `size`, `color`, `unit_price`) VALUES
(14, 0, 16, 7, 'Women Dress', 1, '', '', 120.00),
(15, 0, 17, 8, 'jeens', 1, '', '', 140.00),
(16, 0, 18, 44, 'Hockey Stick', 1, '', '', 130.00),
(17, 0, 18, 33, 'Kids', 1, '', '', 120.00),
(18, 0, 18, 7, 'Women Dress', 1, '', '', 120.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `stock`, `category`, `created_at`) VALUES
(7, 'Women Dress', 'Buttons tweed blazer', 120.00, 'images/product-1.jpg', 10, 'Women', '2025-08-04 06:58:13'),
(8, 'jeens', 'Tropical Kimono', 140.00, 'images/product-6.jpg', 22, 'Women', '2025-08-04 06:59:47'),
(9, 'Froks', 'Cotton T-Shirt', 159.00, 'images/product-3.jpg', 12, 'Women', '2025-08-04 07:00:54'),
(10, 'Maxi', 'Women Maxi', 200.00, 'images/rp-3.jpg', 12, 'Women', '2025-08-04 07:23:59'),
(11, 'Clothes', 'Best Desigin Clothes', 140.00, 'images/rp-1.jpg', 12, 'Women', '2025-08-04 07:24:55'),
(12, 'Shirts', 'Best full sleap Shirts', 123.00, 'images/rp-4.jpg', 11, 'Men', '2025-08-04 07:27:45'),
(13, 'Pnats/Shirts', 'Flowy striped skirt', 200.00, 'images/product-2.jpg', 12, 'Men', '2025-08-04 07:29:06'),
(14, 'Shirts', 'Slim striped pocket shirt', 60.00, 'images/product-4.jpg', 15, 'Men', '2025-08-04 07:30:36'),
(15, 'Styling Shirts', 'Fit micro corduroy shirt', 100.00, 'images/product-5.jpg', 10, 'Men', '2025-08-04 07:32:03'),
(16, 'Picnics', 'Water resistant backpack', 90.00, 'images/product-8.jpg', 9, 'Men', '2025-08-04 07:37:10'),
(17, 'Shoes', 'Jorder Shoes', 250.00, 'images/m-sh5.jpg', 12, 'Accessories', '2025-08-04 07:43:07'),
(18, 'Shoes', 'Office Shoes', 300.00, 'images/m-sh1.jpg', 13, 'Accessories', '2025-08-04 07:43:49'),
(19, 'Jewelry', 'Pure 18 karit Gold', 500.00, 'images/w-j7.jpeg', 10, 'Accessories', '2025-08-04 07:45:56'),
(20, 'Dress', 'Simple Home Dress', 123.00, 'images/w-dress1.jpg', 23, 'Women', '2025-08-04 07:49:45'),
(21, 'Kids Gifts', ' kids Gift ', 20.00, 'images/kid_c1.jpg', 11, 'Toys/Gifts', '2025-08-04 07:52:38'),
(22, 'Jeens', 'Best Quality Jeens', 50.00, 'images/m-p1.jpg', 23, 'Men', '2025-08-04 07:56:16'),
(23, 'Shoes', 'Black Shoes\\r\\n\\r\\n', 300.00, 'images/m-sh2.jpg', 20, 'Accessories', '2025-08-04 07:57:50'),
(24, 'Hp Laptop', 'Laptop hp SSD, Graphic Card', 500.00, 'images/E_l3.png', 10, 'Electronics', '2025-08-04 08:02:06'),
(25, 'Dell Laptop', 'Dell Hsd/SSd , Grapich Cards', 560.00, 'images/E-l1.png', 14, 'Electronics', '2025-08-04 08:03:26'),
(26, 'Laptops', 'Multiple Type laptops', 450.00, 'images/E-l2.png', 50, 'Electronics', '2025-08-04 08:04:24'),
(27, 'Ipad Mini', 'Ipade Mini pro', 250.00, 'images/E-i4.jpeg', 34, 'Electronics', '2025-08-04 08:07:00'),
(28, 'Ipad Pro', 'Ipad Pro 1 TB', 400.00, 'images/E-i5.png', 23, 'Electronics', '2025-08-04 08:07:44'),
(29, 'Galaxy', 'Sumsung Galaxy', 300.00, 'images/E-m6.png', 20, 'Electronics', '2025-08-04 08:08:56'),
(30, 'Vivo', 'Vivo Y90', 300.00, 'images/E-m7.png', 23, 'Electronics', '2025-08-04 08:09:39'),
(31, 'One Plus', 'One Plus 6/128', 300.00, 'images/E-m8.png', 30, 'Electronics', '2025-08-04 08:11:41'),
(32, 'Toys', 'Baby Toys', 150.00, 'images/Toys1.png', 10, 'Toys/Gifts', '2025-08-04 08:14:23'),
(33, 'Kids', 'Kids Toys ', 120.00, 'images/Toys2.png', 11, 'Toys/Gifts', '2025-08-04 08:15:06'),
(34, 'Toys House', 'Kids House Toys', 130.00, 'images/Toys3.png', 14, 'Toys/Gifts', '2025-08-04 08:15:59'),
(35, 'Piano', 'Toys Piano', 140.00, 'images/Toys4.png', 13, 'Toys/Gifts', '2025-08-04 08:17:01'),
(36, 'Gifts Baskits', 'Gifts', 30.00, 'images/gifts1.png', 13, 'Toys/Gifts', '2025-08-04 08:18:47'),
(37, 'BirthdayGift', 'Kids Birthday gift', 100.00, 'images/gifts2.png', 10, 'Toys/Gifts', '2025-08-04 08:19:45'),
(38, 'Gifts Baskits', 'Gifts', 100.00, 'images/gifts3.png', 12, 'Toys/Gifts', '2025-08-04 08:20:24'),
(39, 'Men Accessories', 'Glasses, Walets , Rings etc', 300.00, 'images/as1.png', 10, 'Accessories', '2025-08-04 08:23:03'),
(40, 'Accessories', 'Hats Shoes etc', 200.00, 'images/as2.jpeg', 20, 'Accessories', '2025-08-04 08:23:45'),
(41, 'Women Accessories', 'Glasses , Necluse etc', 300.00, 'images/as3.png', 20, 'Accessories', '2025-08-04 08:25:02'),
(42, 'Perfiumes', 'perfiums etc', 390.00, 'images/as4.png', 12, 'Accessories', '2025-08-04 08:25:47'),
(43, 'CA Bats', 'Bats Sports ', 130.00, 'images/b1.png', 23, 'Sports', '2025-08-04 08:33:37'),
(44, 'Hockey Stick', 'Hockey Sticks', 130.00, 'images/b7.png', 22, 'Sports', '2025-08-04 08:34:25'),
(45, 'DSC Bats', 'Bats Hard BAll Bata', 230.00, 'images/b2.png', 54, 'Sports', '2025-08-04 08:35:13'),
(46, 'Red Ball', 'Hard ball Play in Test Circket', 120.00, 'images/b3.jpeg', 12, 'Sports', '2025-08-04 08:36:15'),
(47, 'Tanees', 'Taness', 230.00, 'images/b5.png', 24, 'Sports', '2025-08-04 08:36:56'),
(48, 'Tanees Ball', 'Balls', 23.00, 'images/b6.png', 23, 'Sports', '2025-08-04 08:37:43'),
(49, 'Hockey Stick ', 'Hockey Red Sticks', 230.00, 'images/b8.png', 24, 'Sports', '2025-08-04 08:38:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','customer') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `profile_image`, `password`, `role`, `created_at`) VALUES
(1, 'nasiradmin@gmail.com', NULL, 'admin123', 'admin', '2025-08-03 21:03:52'),
(2, 'nasir@gmail.com', NULL, 'nasir123', 'customer', '2025-08-03 21:03:52'),
(3, 'muneeb@gmail.com', 'uploads/profile_images/user_1754255121.jpg', 'muneeb123', 'customer', '2025-08-03 21:03:52'),
(4, 'ausaf@gmail.com', 'uploads/profile_images/user_1754262364.png', 'ausaf123', 'customer', '2025-08-03 23:05:03'),
(5, 'nasir11@gmail.com', 'uploads/profile_images/user_1754309775.PNG', '$2y$10$3kAoA7L15ps8KBYPl7FJMuCT8Ol3.Rz6s7NmFbYjqvsM0Jv5vMR3G', 'customer', '2025-08-04 12:12:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `order_details_ibfk_2` (`product_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql112.infinityfree.com
-- Generation Time: Mar 20, 2026 at 11:38 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41236737_kantokart`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `quantity`, `added_at`) VALUES
(3, 6, 1, 1, '2026-02-25 04:08:06'),
(4, 6, 2, 2, '2026-02-25 04:18:50');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`, `image_url`, `created_at`) VALUES
(1, 'Vegetables', 'Fresh vegetables and greens', 'https://baguio.ph/wp-content/uploads/2020/10/Baguio-Palengke-Vegetable-Market.jpg', '2026-02-20 13:53:02'),
(2, 'Fruits', 'Fresh and seasonal fruits', 'https://cdn.shopify.com/s/files/1/0423/3674/7669/files/marikina_public_market_480x480.jpg?v=1697526795', '2026-02-20 13:53:02'),
(3, 'Fishes', 'Fresh Fish', 'https://cdn.shopify.com/s/files/1/0423/3674/7669/files/2_bb44ad12-14ac-495b-a84c-fa3f4dd3c15e_1024x1024.png?v=1658395969', '2026-02-20 13:53:02'),
(4, 'Dairy & Eggs', 'Milk, cheese, eggs, and dairy products', 'https://img.bomboradyo.com/newscenter/2022/10/egg2.jpg', '2026-02-20 13:53:02'),
(5, 'Grains & Rice', 'Rice, wheat, and other grains', 'https://safc.com.ph/wp-content/uploads/2025/09/image-9.png', '2026-02-20 13:53:02'),
(6, 'Bread and Pastries', 'Bread, pastries, and baked goods', 'https://kritikongkiko.wordpress.com/wp-content/uploads/2011/03/tinapay.jpg', '2026-02-20 13:53:02'),
(7, 'Proccessed Foods', 'Proccessed Foods', 'https://businessmirror.com.ph/wp-content/uploads/2020/01/broader01b-013020.jpg', '2026-02-20 13:53:02'),
(8, 'Meat and Poultry', 'Fresh meats and Poultry', 'https://image2url.com/r2/default/images/1771649357175-52dc18c2-a87f-45cd-84be-ab6a2afc668c.png', '2026-02-20 13:53:02');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Preparing','Delivered','Cancelled') DEFAULT 'Pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `delivery_address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `total_amount`, `status`, `payment_method`, `delivery_address`, `notes`, `order_date`, `updated_at`) VALUES
(1, 6, '1800.00', 'Delivered', 'GCash', 'Clark', 'thanku seller', '2026-02-21 03:54:15', '2026-02-21 03:54:46'),
(2, 6, '500.00', 'Pending', 'Bank Transfer', 'Clark', 'thanks', '2026-02-25 04:07:45', '2026-02-25 04:07:45');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `vendor_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 1, 5, 7, '250.00', '1750.00'),
(2, 2, 2, 10, 3, '150.00', '450.00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `vendor_id`, `name`, `description`, `price`, `stock`, `category_id`, `photo`, `status`, `date_added`, `updated_at`) VALUES
(1, 5, 'Fresh Bangus', 'Fresh Bangus galing dagat', '250.00', 44, 3, 'https://1cms-img.imgix.net/bangus-bun.jpg?auto=compress', 'active', '2026-02-21 03:50:42', '2026-03-12 07:46:22'),
(2, 10, 'Isang Kilong Patatas', 'Bagong harvest galing sa bakuran ni Prads', '150.00', 29, 1, 'https://image2url.com/r2/default/images/1771985060579-9006cecd-fd76-4008-87b7-6ba06eed308f.jpeg', 'active', '2026-02-25 02:05:27', '2026-03-20 15:13:49'),
(4, 5, 'Rob', 'Robert', '9000000.00', 3, 7, 'https://image2url.com/r2/default/images/1772275787727-23614d25-81c6-4fe3-b725-13015943032f.jpeg', 'inactive', '2026-02-28 10:49:55', '2026-03-20 15:17:22'),
(5, 5, 'Longganisa', 'Skinless Longganisa', '65.00', 42, 7, 'https://upload.wikimedia.org/wikipedia/commons/4/44/07711jfPampanga_Market_Juan_Luna_Street_Gagalangin_Tondo%2C_Manilafvf_02.jpg', 'active', '2026-03-12 07:16:19', '2026-03-12 07:56:22'),
(6, 10, 'Sariwang Baboy', 'Bagong Katay', '150.00', 23, 8, 'https://saksipinas.com/wp-content/uploads/2024/05/baboy.png', 'active', '2026-03-20 15:15:40', '2026-03-20 15:15:40'),
(7, 10, 'Kamatis', 'Bagong Ani Kagabi', '5.00', 180, 1, 'https://media.philstar.com/photos/2024/07/17/l_2024-07-17_22-31-34104_thumbnail.jpg', 'active', '2026-03-20 15:16:49', '2026-03-20 15:16:49'),
(8, 5, 'Ulo ng Baboy', 'ulo ng baboy', '1500.00', 1, 8, 'https://www.palengkeboy.com/public/img/products/879/879-1-500x500.jpg', 'active', '2026-03-20 15:22:35', '2026-03-20 15:22:35'),
(9, 10, 'Organic Egg', '1 tray of organic egg', '138.00', 17, 4, 'https://image2url.com/r2/default/images/1774020375327-c4614152-9efc-4ad1-b639-68a85afe86c1.jpg', 'active', '2026-03-20 15:25:18', '2026-03-20 15:26:50'),
(10, 10, 'Jasmine Rice', 'Jasmine Rice', '1500.00', 107, 5, 'https://sa.kapamilya.com/absnews/abscbnnews/media/2018/sports/07/26/20180726-bigas.jpg?ext=.jpg', 'active', '2026-03-20 15:30:28', '2026-03-20 15:30:28');

-- --------------------------------------------------------

--
-- Table structure for table `sales_summary`
--

CREATE TABLE `sales_summary` (
  `vendor_id` int(11) DEFAULT NULL,
  `vendor_name` varchar(255) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `total_sold` decimal(32,0) DEFAULT NULL,
  `total_revenue` decimal(32,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','vendor','customer') NOT NULL,
  `email` varchar(255) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `email`, `full_name`, `phone`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2a$13$8x3bl6xq/GFiclPuEWEYPuesgWpYcIvUq7mcHX3LxJl6f.FpT6LkK', 'admin', 'admin@kantokart.com', 'System Administrator', NULL, NULL, 'active', '2026-02-20 13:53:03', '2026-02-21 05:00:47'),
(5, 'vendorgarms', '$2y$10$7Z3wVbkwrHhzvdg1/Yc6le5.EAQWofrqiWuhzgu8EjoZrjtWMZ1cy', 'vendor', 'meraghaisi04@gmail.com', 'Garem Miranda', '09974051291', 'HAU', 'active', '2026-02-21 03:46:52', '2026-02-21 03:55:47'),
(6, 'customergarms', '$2y$10$tBh1Qq2rO.cgp5BDGB.W0ub6IJD/wqb1hmux5qHtVah7FnT2JElai', 'customer', 'garemrem@gmail.com', 'Garem Isiah Miranda', '09978232802', 'Clark', 'active', '2026-02-21 03:52:51', '2026-02-21 03:52:51'),
(8, 'garms1', '$2y$10$a4KvP/VBdTGN3qjsNjxq0efwogQ5mrdxWGmGpP4jEiW.pzsO522qa', 'customer', 'meraghaisi4@gmail.com', 'Garem Miranda', '09974051299', 'HAU', 'active', '2026-02-25 01:43:13', '2026-02-25 01:43:13'),
(9, 'garms91', '$2y$10$8hAQ548bi2xH2y3RpfNlTeDDSoFGlJAIk3qWXrpIfp6WZeCErK9Ba', 'customer', 'meraghaisi014@gmail.com', 'Garem Miranda', '09987671918', 'HAU', 'active', '2026-02-25 01:45:52', '2026-02-25 01:45:52'),
(10, 'Prads', '$2y$10$oFR9pAqKkQMpXZBBOFKa2eOZ4X7WWd6KK7S49UKe3SCRhZoy/eK5y', 'vendor', 'prads@gmail.com', 'Prads Vendor', '09974059718', 'SPCF', 'active', '2026-02-25 01:56:37', '2026-02-25 01:57:19'),
(11, 'qw', '$2y$10$kkwK4E1A.9hygCjOyI/7XeFsinkT7LXlzKWONZcL228hwV.GU8XNW', 'customer', 'uyn@fgvuy.jin', 'uyn', '0987634323', 'Ayway Blk0 Lot0', 'active', '2026-03-01 11:00:06', '2026-03-01 11:00:06'),
(12, 'customerPra', '$2y$10$/kkC3KwV3LlsToHq2v1MLOEpqXYAiyeIZBGHK0dneLTs/JlGSCivy', 'vendor', 'dawda@awdda.awd', 'wqda', '09324232452', 'awd sdf', 'inactive', '2026-03-01 11:04:55', '2026-03-01 11:38:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `idx_customer` (`customer_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_date` (`order_date`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `idx_order` (`order_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `idx_vendor` (`vendor_id`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

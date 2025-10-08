-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 08, 2025 at 04:59 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u569411482_mbtorres`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action_type` varchar(50) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`log_id`, `user_id`, `action_type`, `table_name`, `record_id`, `old_values`, `new_values`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 2, 'product_update', '2', NULL, NULL, NULL, 'Updated product: concrete nail1 (ID: 9)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 14:33:13'),
(2, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 14:35:15'),
(3, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 20:53:11'),
(4, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 20:55:11'),
(5, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 20:57:11'),
(6, 2, 'price_change', 'price_history', NULL, '{\"price\":\"55.00\"}', '{\"price\":5}', 'Product ID: 9, Type: selling, Old: 55.00, New: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 20:57:39'),
(7, 2, 'product_update', '2', NULL, NULL, NULL, 'Updated product: concrete nail1 (ID: 9)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 20:57:39'),
(8, 2, 'delete', 'categories', 3, '{\"category_name\":\"Hardware\",\"description\":\"Nuts, bolts, screws and fasteners\"}', NULL, 'Deleted category: Hardware', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 20:58:12'),
(9, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-06 20:58:22'),
(10, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 18:46:01'),
(11, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 19:26:14'),
(12, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (admin@mbtorres.com): Low Stock: 1, Out of Stock: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:24:58'),
(13, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:34:13'),
(14, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":\"1\"}', '{\"new_stock\":0}', 'Sale #SALE-2025-6684 - john carl (1 units sold)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:35:05'),
(15, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Immediate stock notification sent for product: john carl - Item went out of stock', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:35:08'),
(16, 1, 'sale_completed', 'sales', 12, NULL, '{\"sale_number\":\"SALE-2025-6684\",\"total_amount\":2,\"final_amount\":2,\"items_count\":1}', 'Sale completed: SALE-2025-6684 - Total: â‚±2.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:35:08'),
(17, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (mbtorres15sys@gmail.com): Low Stock: 0, Out of Stock: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:35:19'),
(18, 1, 'create', 'users', 4, NULL, '{\"username\":\"sasds\",\"full_name\":\"sdasd\",\"role\":\"staff\"}', 'Added new user: sdasd (Username: sasds, Role: staff)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:02:11'),
(19, 1, 'delete', 'products', 10, '{\"product_id\":\"10\",\"product_code\":\"PRD-2025-2708\",\"product_name\":\"john carl\",\"description\":\"bossing\",\"category_id\":\"1\",\"supplier_id\":\"1\",\"cost_price\":\"1.00\",\"selling_price\":\"2.00\",\"min_stock_level\":\"5\",\"current_stock\":\"0\",\"unit\":\"pcs\",\"status\":\"active\",\"created_at\":\"2025-09-04 12:49:19\"}', NULL, 'Product marked as inactive: john carl (has sales history)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:04:19'),
(20, 1, 'create', 'products', 11, NULL, '{\"product_code\":\"PRD-2025-9202\",\"product_name\":\"john carl\",\"cost_price\":11,\"selling_price\":11,\"current_stock\":11}', 'Added new product: john carl (Code: PRD-2025-9202)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:05:41'),
(21, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":11,\"reason\":\"Initial Stock\"}', 'Initial stock for product: john carl', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:05:41'),
(22, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:42:33'),
(23, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:44:04'),
(24, 1, 'update', 'users', 3, '{\"user_id\":\"3\",\"username\":\"staff1\",\"password\":\"de9bf5643eabf80f4a56fda3bbb84483\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":null,\"status\":\"active\",\"created_at\":\"2025-08-12 20:04:21\"}', '{\"username\":\"staff12\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"active\"}', 'Updated user: Sales Staff (Username: staff12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:44:32'),
(25, 1, 'update', 'users', 3, '{\"user_id\":\"3\",\"username\":\"staff12\",\"password\":\"de9bf5643eabf80f4a56fda3bbb84483\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"active\",\"created_at\":\"2025-08-12 20:04:21\"}', '{\"username\":\"staff1\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"active\"}', 'Updated user: Sales Staff (Username: staff1)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:44:48'),
(26, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:45:11'),
(27, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 23:48:03'),
(28, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":\"0\"}', '{\"new_stock\":4}', 'Stock in for dd: 4 units - asdasdassdas', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 00:00:32'),
(29, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (mbtorres15sys@gmail.com): Low Stock: 1, Out of Stock: 0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 00:00:40'),
(30, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 00:01:47'),
(31, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:23:50'),
(32, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (mbtorres15sys@gmail.com): Low Stock: 1, Out of Stock: 0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:23:53'),
(33, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:35:11'),
(34, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 11:15:23'),
(35, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":4}', '{\"new_stock\":2}', 'Sale #SALE-2025-8917 - dd (2 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 11:15:51'),
(36, 1, 'sale_completed', 'sales', 13, NULL, '{\"sale_number\":\"SALE-2025-8917\",\"total_amount\":44,\"final_amount\":44,\"items_count\":1}', 'Sale completed: SALE-2025-8917 - Total: ₱44.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 11:15:51'),
(37, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":49}', '{\"new_stock\":48}', 'Sale #SALE-2025-4281 - concrete nail1 (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 11:17:06'),
(38, 1, 'sale_completed', 'sales', 14, NULL, '{\"sale_number\":\"SALE-2025-4281\",\"total_amount\":5,\"final_amount\":5,\"items_count\":1}', 'Sale completed: SALE-2025-4281 - Total: ₱5.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 11:17:06'),
(39, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:357e:db99:997e:6550', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', '2025-09-20 11:18:20'),
(40, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":48}', '{\"new_stock\":47}', 'Sale #SALE-2025-0085 - concrete nail1 (1 units sold)', '2001:4451:84be:7700:357e:db99:997e:6550', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', '2025-09-20 11:19:09'),
(41, 1, 'sale_completed', 'sales', 15, NULL, '{\"sale_number\":\"SALE-2025-0085\",\"total_amount\":5,\"final_amount\":5,\"items_count\":1}', 'Sale completed: SALE-2025-0085 - Total: ₱5.00', '2001:4451:84be:7700:357e:db99:997e:6550', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', '2025-09-20 11:19:09'),
(42, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 11:22:07'),
(43, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 11:22:20'),
(44, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:357e:db99:997e:6550', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', '2025-09-20 11:23:21'),
(45, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:357e:db99:997e:6550', 'Mozilla/5.0 (Linux; Android 14; RMX3521 Build/UKQ1.230924.001; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/140.0.7339.51 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/520.1.0.70.109;]', '2025-09-20 11:42:39'),
(46, 1, 'settings_update', 'settings', NULL, NULL, '{\"store_name\":\"MB Torres Hardware\",\"store_address\":\"123 Main Street, sas\",\"store_phone\":\"(123) 456-7890\",\"store_email\":\"mbtorres15sys@gmail.com\",\"admin_email\":\"mbtorres15sys@gmail.com\",\"low_stock_threshold\":10,\"tax_rate\":12}', 'System settings updated', '2001:4451:84be:7700:357e:db99:997e:6550', 'Mozilla/5.0 (Linux; Android 14; RMX3521 Build/UKQ1.230924.001; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/140.0.7339.51 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/520.1.0.70.109;]', '2025-09-20 11:46:47'),
(47, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '161.49.195.164', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_6_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Mobile/15E148 Safari/604.1', '2025-09-20 12:03:25'),
(48, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:357e:db99:997e:6550', 'Mozilla/5.0 (Linux; Android 14; RMX3521 Build/UKQ1.230924.001; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/140.0.7339.51 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/520.1.0.70.109;]', '2025-09-20 12:08:41'),
(49, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '120.29.111.172', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_6_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Mobile/15E148 Safari/604.1', '2025-09-20 12:12:36'),
(50, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":2}', '{\"new_stock\":1}', 'Sale #SALE-2025-3438 - dd (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:26:17'),
(51, 1, 'sale_completed', 'sales', 16, NULL, '{\"sale_number\":\"SALE-2025-3438\",\"total_amount\":22,\"final_amount\":22,\"items_count\":1}', 'Sale completed: SALE-2025-3438 - Total: ₱22.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:26:17'),
(52, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '161.49.195.164', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_6_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Mobile/15E148 Safari/604.1', '2025-09-20 12:26:29'),
(53, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":11}', '{\"new_stock\":4}', 'Sale #SALE-2025-8953 - john carl (7 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:27:23'),
(54, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Immediate stock notification sent for product: john carl - Item reached low stock level', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:27:26'),
(55, 1, 'sale_completed', 'sales', 17, NULL, '{\"sale_number\":\"SALE-2025-8953\",\"total_amount\":77,\"final_amount\":77,\"items_count\":1}', 'Sale completed: SALE-2025-8953 - Total: ₱77.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:27:26'),
(56, 1, 'settings_update', 'settings', NULL, NULL, '{\"store_name\":\"MB Torres Hardware\",\"store_address\":\"123 Main Street, sas\",\"store_phone\":\"(123) 456-7890\",\"store_email\":\"mbtorres15sys@gmail.com\",\"admin_email\":\"nolaninvincible1@gmail.com\",\"low_stock_threshold\":10,\"tax_rate\":12}', 'System settings updated', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:28:02'),
(57, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 0', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:28:11'),
(58, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":4}', '{\"new_stock\":3}', 'Sale #SALE-2025-7549 - john carl (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:28:19'),
(59, 1, 'sale_completed', 'sales', 18, NULL, '{\"sale_number\":\"SALE-2025-7549\",\"total_amount\":11,\"final_amount\":11,\"items_count\":1}', 'Sale completed: SALE-2025-7549 - Total: ₱11.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:28:19'),
(60, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 0', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:28:48'),
(61, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 0', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:28:58'),
(62, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":1}', '{\"new_stock\":0}', 'Sale #SALE-2025-5284 - dd (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:29:04'),
(63, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Immediate stock notification sent for product: dd - Item went out of stock', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:29:07'),
(64, 1, 'sale_completed', 'sales', 19, NULL, '{\"sale_number\":\"SALE-2025-5284\",\"total_amount\":22,\"final_amount\":22,\"items_count\":1}', 'Sale completed: SALE-2025-5284 - Total: ₱22.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:29:07'),
(65, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 1, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:29:59'),
(66, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 1, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:30:29'),
(67, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":13}', '{\"new_stock\":3}', 'Sale #SALE-2025-0301 - Screwdriver Set Phillips (10 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:30:47'),
(68, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Immediate stock notification sent for product: Screwdriver Set Phillips - Item reached low stock level', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:30:49'),
(69, 1, 'sale_completed', 'sales', 20, NULL, '{\"sale_number\":\"SALE-2025-0301\",\"total_amount\":2800,\"final_amount\":2800,\"items_count\":1}', 'Sale completed: SALE-2025-0301 - Total: ₱2,800.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:30:49'),
(70, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:31:07'),
(71, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:32:03'),
(72, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:32:14'),
(73, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:36:11'),
(74, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:41:17'),
(75, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:46:21'),
(76, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:51:25'),
(77, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:56:29'),
(78, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:58:55'),
(79, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 2, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:59:14'),
(80, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":12}', '{\"new_stock\":3}', 'Sale #SALE-2025-1917 - Extension Cord 10m (9 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:59:23'),
(81, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Immediate stock notification sent for product: Extension Cord 10m - Item reached low stock level', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:59:27'),
(82, 1, 'sale_completed', 'sales', 21, NULL, '{\"sale_number\":\"SALE-2025-1917\",\"total_amount\":4680,\"final_amount\":4680,\"items_count\":1}', 'Sale completed: SALE-2025-1917 - Total: ₱4,680.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:59:27'),
(83, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 3, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 12:59:58'),
(84, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":3}', '{\"new_stock\":2}', 'Sale #SALE-2025-7552 - Extension Cord 10m (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:00:03'),
(85, 1, 'sale_completed', 'sales', 22, NULL, '{\"sale_number\":\"SALE-2025-7552\",\"total_amount\":520,\"final_amount\":520,\"items_count\":1}', 'Sale completed: SALE-2025-7552 - Total: ₱520.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:00:03'),
(86, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 3, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:00:43'),
(87, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":2}', '{\"new_stock\":1}', 'Sale #SALE-2025-2014 - Extension Cord 10m (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:00:50'),
(88, 1, 'sale_completed', 'sales', 23, NULL, '{\"sale_number\":\"SALE-2025-2014\",\"total_amount\":520,\"final_amount\":520,\"items_count\":1}', 'Sale completed: SALE-2025-2014 - Total: ₱520.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:00:50'),
(89, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 3, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:01:46'),
(90, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":22}', '{\"new_stock\":21}', 'Sale #SALE-2025-1183 - Hammer 16oz Claw (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:01:52'),
(91, 1, 'sale_completed', 'sales', 24, NULL, '{\"sale_number\":\"SALE-2025-1183\",\"total_amount\":350,\"final_amount\":350,\"items_count\":1}', 'Sale completed: SALE-2025-1183 - Total: ₱350.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:01:52'),
(92, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 3, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:02:15'),
(93, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 3, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:03:01'),
(94, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 3, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:04:33'),
(95, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 3, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:04:49'),
(96, 1, 'email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent to admin (nolaninvincible1@gmail.com): Low Stock: 3, Out of Stock: 1', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:09:55'),
(97, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":3}', '{\"new_stock\":2}', 'Sale #SALE-2025-9105 - Screwdriver Set Phillips (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:28:55'),
(98, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Screwdriver Set Phillips - Stock decreased further while already at low stock level', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:28:58'),
(99, 1, 'sale_completed', 'sales', 25, NULL, '{\"sale_number\":\"SALE-2025-9105\",\"total_amount\":280,\"final_amount\":280,\"items_count\":1}', 'Sale completed: SALE-2025-9105 - Total: ₱280.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:28:58'),
(100, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":21}', '{\"new_stock\":20}', 'Sale #SALE-2025-4331 - Hammer 16oz Claw (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:29:34'),
(101, 1, 'sale_completed', 'sales', 26, NULL, '{\"sale_number\":\"SALE-2025-4331\",\"total_amount\":350,\"final_amount\":350,\"items_count\":1}', 'Sale completed: SALE-2025-4331 - Total: ₱350.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:29:34'),
(102, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":2}', '{\"new_stock\":0}', 'Sale #SALE-2025-0224 - Screwdriver Set Phillips (2 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:29:52'),
(103, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Screwdriver Set Phillips - Item went out of stock', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:29:55'),
(104, 1, 'sale_completed', 'sales', 27, NULL, '{\"sale_number\":\"SALE-2025-0224\",\"total_amount\":560,\"final_amount\":560,\"items_count\":1}', 'Sale completed: SALE-2025-0224 - Total: ₱560.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:29:55'),
(105, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":3}', '{\"new_stock\":2}', 'Sale #SALE-2025-6303 - john carl (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:30:34'),
(106, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: john carl - Stock decreased further while already at low stock level', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:30:37'),
(107, 1, 'sale_completed', 'sales', 28, NULL, '{\"sale_number\":\"SALE-2025-6303\",\"total_amount\":11,\"final_amount\":11,\"items_count\":1}', 'Sale completed: SALE-2025-6303 - Total: ₱11.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:30:37'),
(108, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":47}', '{\"new_stock\":15}', 'Sale #SALE-2025-2216 - concrete nail1 (32 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:31:10'),
(109, 1, 'sale_completed', 'sales', 29, NULL, '{\"sale_number\":\"SALE-2025-2216\",\"total_amount\":160,\"final_amount\":160,\"items_count\":1}', 'Sale completed: SALE-2025-2216 - Total: ₱160.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:31:10'),
(110, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:31:54'),
(111, 3, 'sale', 'stock_movements', NULL, '{\"old_stock\":2}', '{\"new_stock\":1}', 'Sale #SALE-2025-8358 - john carl (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:32:28'),
(112, 3, 'sale_completed', 'sales', 30, NULL, '{\"sale_number\":\"SALE-2025-8358\",\"total_amount\":11,\"final_amount\":11,\"items_count\":1}', 'Sale completed: SALE-2025-8358 - Total: ₱11.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:32:28'),
(113, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:33:35'),
(114, 3, 'sale', 'stock_movements', NULL, '{\"old_stock\":1}', '{\"new_stock\":0}', 'Sale #SALE-2025-6537 - Extension Cord 10m (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:33:44'),
(115, 3, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Extension Cord 10m - Item went out of stock', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:33:47'),
(116, 3, 'sale_completed', 'sales', 31, NULL, '{\"sale_number\":\"SALE-2025-6537\",\"total_amount\":520,\"final_amount\":520,\"items_count\":1}', 'Sale completed: SALE-2025-6537 - Total: ₱520.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:33:47'),
(117, 3, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":0}', '{\"new_stock\":5}', 'Stock in for Extension Cord 10m: 5 units - wqqq', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:35:30'),
(118, 3, 'sale', 'stock_movements', NULL, '{\"old_stock\":5}', '{\"new_stock\":2}', 'Sale #SALE-2025-4172 - Extension Cord 10m (3 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:35:52'),
(119, 3, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Extension Cord 10m - Item reached low stock level', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:35:54'),
(120, 3, 'sale_completed', 'sales', 32, NULL, '{\"sale_number\":\"SALE-2025-4172\",\"total_amount\":1560,\"final_amount\":1560,\"items_count\":1}', 'Sale completed: SALE-2025-4172 - Total: ₱1,560.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:35:54'),
(121, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:37:00'),
(122, 1, 'create', 'categories', 9, NULL, '{\"category_name\":\"ZxZxzx\",\"description\":\"xZXZX\"}', 'Added new category: ZxZxzx', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:37:13'),
(123, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":20}', '{\"new_stock\":19}', 'Sale #SALE-2025-8831 - Hammer 16oz Claw (1 units sold)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:49:40'),
(124, 1, 'sale_completed', 'sales', 33, NULL, '{\"sale_number\":\"SALE-2025-8831\",\"total_amount\":350,\"final_amount\":350,\"items_count\":1}', 'Sale completed: SALE-2025-8831 - Total: ₱350.00', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:49:40'),
(125, 1, 'price_change', 'price_history', NULL, '{\"price\":\"5.00\"}', '{\"price\":6}', 'Product ID: 9, Type: selling, Old: 5.00, New: 6', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:51:01'),
(126, 1, 'product_update', '1', NULL, NULL, NULL, 'Updated product: concrete nail1 (ID: 9)', '2001:4451:84be:7700:9128:13b:dd99:3155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 13:51:01'),
(127, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:25:01'),
(128, 1, 'create', 'products', 12, NULL, '{\"product_code\":\"PRD-2025-6704\",\"product_name\":\"Screw\",\"cost_price\":10,\"selling_price\":12,\"current_stock\":50}', 'Added new product: Screw (Code: PRD-2025-6704)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:27:35'),
(129, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: Screw', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:27:35'),
(130, 1, 'settings_update', 'settings', NULL, NULL, '{\"store_name\":\"MB Torres Hardware\",\"store_address\":\"Zone 6 Dila-Dila Santa Rita Pampanga\",\"store_phone\":\"(123) 456-7890\",\"store_email\":\"mbtorres15sys@gmail.com\",\"admin_email\":\"jrmercado397@gmail.com\",\"low_stock_threshold\":10,\"tax_rate\":12}', 'System settings updated', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:30:44'),
(131, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:31:32'),
(132, 2, 'sale', 'stock_movements', NULL, '{\"old_stock\":50}', '{\"new_stock\":23}', 'Sale #SALE-2025-8640 - Screw (27 units sold)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:33:04'),
(133, 2, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Screw - Item reached low stock level', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:33:09'),
(134, 2, 'sale_completed', 'sales', 34, NULL, '{\"sale_number\":\"SALE-2025-8640\",\"total_amount\":324,\"final_amount\":323.9,\"items_count\":1}', 'Sale completed: SALE-2025-8640 - Total: ₱323.90', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:33:09'),
(135, 2, 'delete', 'products', 7, '{\"product_id\":7,\"product_code\":\"PRD-2025-6068\",\"product_name\":\"dd\",\"description\":\"ddd\",\"category_id\":2,\"supplier_id\":2,\"cost_price\":\"22.00\",\"selling_price\":\"22.00\",\"min_stock_level\":5,\"current_stock\":0,\"unit\":\"pcs\",\"status\":\"active\",\"created_at\":\"2025-08-16 22:10:18\"}', NULL, 'Product marked as inactive: dd (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:35:16'),
(136, 2, 'delete', 'products', 11, '{\"product_id\":11,\"product_code\":\"PRD-2025-9202\",\"product_name\":\"john carl\",\"description\":\"sds\",\"category_id\":5,\"supplier_id\":1,\"cost_price\":\"11.00\",\"selling_price\":\"11.00\",\"min_stock_level\":5,\"current_stock\":1,\"unit\":\"pcs\",\"status\":\"active\",\"created_at\":\"2025-09-20 07:05:41\"}', NULL, 'Product marked as inactive: john carl (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:35:44'),
(137, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:36:31'),
(138, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":23}', '{\"new_stock\":93}', 'Stock in for Screw: 70 units - restock', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:39:24'),
(139, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:39:50'),
(140, 3, 'sale', 'stock_movements', NULL, '{\"old_stock\":93}', '{\"new_stock\":13}', 'Sale #SALE-2025-5838 - Screw (80 units sold)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:40:47'),
(141, 3, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Screw - Item reached low stock level', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:40:50'),
(142, 3, 'sale_completed', 'sales', 35, NULL, '{\"sale_number\":\"SALE-2025-5838\",\"total_amount\":960,\"final_amount\":948,\"items_count\":1}', 'Sale completed: SALE-2025-5838 - Total: ₱948.00', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:40:50'),
(143, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:41:31'),
(144, 3, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":13}', '{\"new_stock\":93}', 'Stock in for Screw: 80 units - stock out', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:42:18'),
(145, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 16:42:38'),
(146, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:24:10'),
(147, 1, 'create', 'products', 13, NULL, '{\"product_code\":\"PRD-2025-3931\",\"product_name\":\"host\",\"cost_price\":55,\"selling_price\":60,\"current_stock\":50}', 'Added new product: host (Code: PRD-2025-3931)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:29:46'),
(148, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: host', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:29:46'),
(149, 1, 'delete', 'products', 13, '{\"product_id\":13,\"product_code\":\"PRD-2025-3931\",\"product_name\":\"host\",\"description\":\"lulwal danum masikan malwat mabusbus\",\"category_id\":6,\"supplier_id\":1,\"cost_price\":\"55.00\",\"selling_price\":\"60.00\",\"min_stock_level\":20,\"current_stock\":50,\"unit\":\"meters\",\"status\":\"active\",\"created_at\":\"2025-09-24 21:29:46\"}', NULL, 'Permanently deleted product: host', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:31:15'),
(150, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:41:51'),
(151, 1, 'create', 'products', 14, NULL, '{\"product_code\":\"PRD-2025-2535\",\"product_name\":\"Drill bit\",\"cost_price\":30,\"selling_price\":50,\"current_stock\":50}', 'Added new product: Drill bit (Code: PRD-2025-2535)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:47:41'),
(152, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: Drill bit', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:47:41'),
(153, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":50}', '{\"new_stock\":23}', 'Sale #SALE-2025-0432 - Drill bit (27 units sold)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:48:17'),
(154, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Drill bit - Item reached low stock level', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:48:21');
INSERT INTO `activity_logs` (`log_id`, `user_id`, `action_type`, `table_name`, `record_id`, `old_values`, `new_values`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(155, 1, 'sale_completed', 'sales', 36, NULL, '{\"sale_number\":\"SALE-2025-0432\",\"total_amount\":1350,\"final_amount\":1350,\"items_count\":1}', 'Sale completed: SALE-2025-0432 - Total: ₱1,350.00', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 13:48:21'),
(156, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:01:54'),
(157, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:02:53'),
(158, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:04:04'),
(159, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:06:03'),
(160, 2, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":23}', '{\"new_stock\":20}', 'Stock out for Drill bit: 3 units - sira ang item', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:09:08'),
(161, 2, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Drill bit - Stock decreased further while already at low stock level', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:09:14'),
(162, 2, 'sale', 'stock_movements', NULL, '{\"old_stock\":2}', '{\"new_stock\":1}', 'Sale #SALE-2025-2314 - Extension Cord 10m (1 units sold)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:18:47'),
(163, 2, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Extension Cord 10m - Stock decreased further while already at low stock level', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:18:50'),
(164, 2, 'sale_completed', 'sales', 37, NULL, '{\"sale_number\":\"SALE-2025-2314\",\"total_amount\":520,\"final_amount\":520,\"items_count\":1}', 'Sale completed: SALE-2025-2314 - Total: ₱520.00', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 15:18:50'),
(165, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:36:33'),
(166, 1, 'create', 'products', 15, NULL, '{\"product_code\":\"PRD-2025-4798\",\"product_name\":\"nail\",\"cost_price\":5,\"selling_price\":10,\"current_stock\":20}', 'Added new product: nail (Code: PRD-2025-4798)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:38:43'),
(167, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":20,\"reason\":\"Initial Stock\"}', 'Initial stock for product: nail', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:38:43'),
(168, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":1}', '{\"new_stock\":11}', 'Stock in for Extension Cord 10m: 10 units - stock in', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:40:22'),
(169, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":11}', '{\"new_stock\":9}', 'Stock out for Extension Cord 10m: 2 units - nasira', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:41:11'),
(170, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":20}', '{\"new_stock\":15}', 'Sale #SALE-2025-4909 - Drill bit (5 units sold)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:43:17'),
(171, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: Drill bit - Stock decreased further while already at low stock level', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:43:20'),
(172, 1, 'sale_completed', 'sales', 38, NULL, '{\"sale_number\":\"SALE-2025-4909\",\"total_amount\":250,\"final_amount\":250,\"items_count\":1}', 'Sale completed: SALE-2025-4909 - Total: ₱250.00', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:43:20'),
(173, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:49:59'),
(174, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:50:36'),
(175, 1, 'update', 'users', 3, '{\"user_id\":3,\"username\":\"staff1\",\"password\":\"de9bf5643eabf80f4a56fda3bbb84483\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"active\",\"created_at\":\"2025-08-13 04:04:21\"}', '{\"username\":\"staff1\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"inactive\"}', 'Updated user: Sales Staff (Username: staff1)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:50:59'),
(176, 1, 'update', 'users', 4, '{\"user_id\":4,\"username\":\"sasds\",\"password\":\"2d02e669731cbade6a64b58d602cf2a4\",\"full_name\":\"sdasd\",\"role\":\"staff\",\"email\":\"manager@mbtorres.com\",\"phone\":\"adfw4545345\",\"status\":\"active\",\"created_at\":\"2025-09-20 07:02:11\"}', '{\"username\":\"sasds\",\"full_name\":\"sdasd\",\"role\":\"staff\",\"email\":\"manager@mbtorres.com\",\"phone\":\"adfw4545345\",\"status\":\"inactive\"}', 'Updated user: sdasd (Username: sasds)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:51:23'),
(177, 1, 'update', 'users', 3, '{\"user_id\":3,\"username\":\"staff1\",\"password\":\"de9bf5643eabf80f4a56fda3bbb84483\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"inactive\",\"created_at\":\"2025-08-13 04:04:21\"}', '{\"username\":\"staff1\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"active\"}', 'Updated user: Sales Staff (Username: staff1)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 16:51:38'),
(178, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:08:00'),
(179, 1, 'update', 'users', 3, '{\"user_id\":3,\"username\":\"staff1\",\"password\":\"de9bf5643eabf80f4a56fda3bbb84483\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"active\",\"created_at\":\"2025-08-13 04:04:21\"}', '{\"username\":\"staff12\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"active\"}', 'Updated user: Sales Staff (Username: staff12)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:20:49'),
(180, 1, 'delete', 'users', 4, '{\"user_id\":4,\"username\":\"sasds\",\"password\":\"2d02e669731cbade6a64b58d602cf2a4\",\"full_name\":\"sdasd\",\"role\":\"staff\",\"email\":\"manager@mbtorres.com\",\"phone\":\"adfw4545345\",\"status\":\"inactive\",\"created_at\":\"2025-09-20 07:02:11\"}', NULL, 'Permanently deleted user: sdasd (Username: sasds)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:24:57'),
(181, 1, 'create', 'users', 5, NULL, '{\"username\":\"staff1111\",\"full_name\":\"Sales Staff\",\"role\":\"staff\"}', 'Added new user: Sales Staff (Username: staff1111, Role: staff)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:25:29'),
(182, 1, 'delete', 'users', 5, '{\"user_id\":5,\"username\":\"staff1111\",\"password\":\"fcea920f7412b5da7be0cf42b8c93759\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"24234343\",\"status\":\"active\",\"created_at\":\"2025-09-25 01:25:29\"}', NULL, 'Permanently deleted user: Sales Staff (Username: staff1111)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:25:38'),
(183, 1, 'price_change', 'price_history', NULL, '{\"price\":\"6.00\"}', '{\"price\":4}', 'Product ID: 9, Type: selling, Old: 6.00, New: 4', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:27:26'),
(184, 1, 'product_update', '1', NULL, NULL, NULL, 'Updated product: concrete nail1 (ID: 9)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:27:26'),
(185, 1, 'price_change', 'price_history', NULL, '{\"price\":\"12.00\"}', '{\"price\":20}', 'Product ID: 12, Type: selling, Old: 12.00, New: 20', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:28:02'),
(186, 1, 'product_update', '1', NULL, NULL, NULL, 'Updated product: Screw (ID: 12)', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:28:02'),
(187, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:28:48'),
(188, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:29:56'),
(189, 1, 'settings_update', 'settings', NULL, NULL, '{\"store_name\":\"MB Torres Hardware\",\"store_address\":\"Zone 6 Dila-Dila Santa Rita Pampanga\",\"store_phone\":\"(123) 456-7890\",\"store_email\":\"mbtorres15sys@gmail.com\",\"admin_email\":\"jrmercado397@gmail.com\",\"low_stock_threshold\":10,\"tax_rate\":5}', 'System settings updated', '2001:4451:8422:8800:b0f9:321c:cc9a:8e88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-24 17:30:17'),
(190, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:19:45'),
(191, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:20:08'),
(192, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:21:54'),
(193, 1, 'delete', 'products', 9, '{\"product_id\":9,\"product_code\":\"PRD-2025-3980\",\"product_name\":\"concrete nail1\",\"description\":\"pang sementu\",\"category_id\":8,\"supplier_id\":2,\"cost_price\":\"2.00\",\"selling_price\":\"4.00\",\"min_stock_level\":5,\"current_stock\":15,\"unit\":\"pcs\",\"status\":\"active\",\"created_at\":\"2025-08-28 01:25:42\"}', NULL, 'Product marked as inactive: concrete nail1 (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:25:08'),
(194, 1, 'delete', 'products', 14, '{\"product_id\":14,\"product_code\":\"PRD-2025-2535\",\"product_name\":\"Drill bit\",\"description\":\"1.5mm bala ng barena\",\"category_id\":2,\"supplier_id\":2,\"cost_price\":\"30.00\",\"selling_price\":\"50.00\",\"min_stock_level\":35,\"current_stock\":15,\"unit\":\"pcs\",\"status\":\"active\",\"created_at\":\"2025-09-24 21:47:41\"}', NULL, 'Product marked as inactive: Drill bit (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:25:16'),
(195, 1, 'delete', 'products', 5, '{\"product_id\":5,\"product_code\":\"PS001\",\"product_name\":\"White Paint 1 Gallon\",\"description\":\"Interior latex white paint\",\"category_id\":4,\"supplier_id\":1,\"cost_price\":\"800.00\",\"selling_price\":\"1200.00\",\"min_stock_level\":5,\"current_stock\":19,\"unit\":\"gal\",\"status\":\"active\",\"created_at\":\"2025-08-13 04:04:21\"}', NULL, 'Product marked as inactive: White Paint 1 Gallon (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:25:27'),
(196, 1, 'delete', 'products', 2, '{\"product_id\":2,\"product_code\":\"HT002\",\"product_name\":\"Screwdriver Set Phillips\",\"description\":\"Set of 6 Phillips head screwdrivers\",\"category_id\":1,\"supplier_id\":1,\"cost_price\":\"180.00\",\"selling_price\":\"280.00\",\"min_stock_level\":3,\"current_stock\":0,\"unit\":\"set\",\"status\":\"active\",\"created_at\":\"2025-08-13 04:04:21\"}', NULL, 'Product marked as inactive: Screwdriver Set Phillips (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:25:37'),
(197, 1, 'delete', 'products', 6, '{\"product_id\":6,\"product_code\":\"EL001\",\"product_name\":\"Extension Cord 10m\",\"description\":\"Heavy duty extension cord 10 meters\",\"category_id\":5,\"supplier_id\":2,\"cost_price\":\"350.00\",\"selling_price\":\"520.00\",\"min_stock_level\":3,\"current_stock\":9,\"unit\":\"pcs\",\"status\":\"active\",\"created_at\":\"2025-08-13 04:04:21\"}', NULL, 'Product marked as inactive: Extension Cord 10m (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:25:48'),
(198, 1, 'delete', 'products', 1, '{\"product_id\":1,\"product_code\":\"HT001\",\"product_name\":\"Hammer 16oz Claw\",\"description\":\"Professional claw hammer with wooden handle\",\"category_id\":1,\"supplier_id\":1,\"cost_price\":\"250.00\",\"selling_price\":\"350.00\",\"min_stock_level\":5,\"current_stock\":19,\"unit\":\"pcs\",\"status\":\"active\",\"created_at\":\"2025-08-13 04:04:21\"}', NULL, 'Product marked as inactive: Hammer 16oz Claw (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:25:56'),
(199, 1, 'delete', 'products', 15, '{\"product_id\":15,\"product_code\":\"PRD-2025-4798\",\"product_name\":\"nail\",\"description\":\"pako na size ay 1\\/2\",\"category_id\":8,\"supplier_id\":1,\"cost_price\":\"5.00\",\"selling_price\":\"10.00\",\"min_stock_level\":10,\"current_stock\":20,\"unit\":\"kg\",\"status\":\"active\",\"created_at\":\"2025-09-25 00:38:43\"}', NULL, 'Permanently deleted product: nail', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:26:03'),
(200, 1, 'delete', 'products', 12, '{\"product_id\":12,\"product_code\":\"PRD-2025-6704\",\"product_name\":\"Screw\",\"description\":\"Tornilyo 1\\/2\",\"category_id\":8,\"supplier_id\":1,\"cost_price\":\"10.00\",\"selling_price\":\"20.00\",\"min_stock_level\":25,\"current_stock\":93,\"unit\":\"pcs\",\"status\":\"active\",\"created_at\":\"2025-09-22 00:27:35\"}', NULL, 'Product marked as inactive: Screw (has sales history)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:26:11'),
(201, 1, 'settings_update', 'settings', NULL, NULL, '{\"store_name\":\"MB Torres Hardware\",\"store_address\":\"Zone 6 Dila-Dila Santa Rita Pampanga\",\"store_phone\":\"(123) 456-7890\",\"store_email\":\"mbtorres15sys@gmail.com\",\"admin_email\":\"jrmercado397@gmail.com\",\"low_stock_threshold\":10,\"tax_rate\":12}', 'System settings updated', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:32:41'),
(202, 1, 'create', 'products', 16, NULL, '{\"product_code\":\"PRD-2025-4538\",\"product_name\":\"nail 1\\/2\",\"cost_price\":5,\"selling_price\":10,\"current_stock\":50}', 'Added new product: nail 1/2 (Code: PRD-2025-4538)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:33:28'),
(203, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: nail 1/2', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:33:28'),
(204, 1, 'create', 'products', 17, NULL, '{\"product_code\":\"PRD-2025-4492\",\"product_name\":\"boysen 1 galoon\",\"cost_price\":80,\"selling_price\":120,\"current_stock\":50}', 'Added new product: boysen 1 galoon (Code: PRD-2025-4492)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:34:27'),
(205, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: boysen 1 galoon', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:34:27'),
(206, 1, 'create', 'products', 18, NULL, '{\"product_code\":\"PRD-2025-6695\",\"product_name\":\"concrete nail 2\",\"cost_price\":5,\"selling_price\":15,\"current_stock\":60}', 'Added new product: concrete nail 2 (Code: PRD-2025-6695)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:36:03'),
(207, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":60,\"reason\":\"Initial Stock\"}', 'Initial stock for product: concrete nail 2', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:36:03'),
(208, 1, 'settings_update', 'settings', NULL, NULL, '{\"store_name\":\"MB Torres Hardware\",\"store_address\":\"Zone 6 Dila-Dila Santa Rita Pampanga\",\"store_phone\":\"(123) 456-7890\",\"store_email\":\"mbtorres15sys@gmail.com\",\"admin_email\":\"jrmercado397@gmail.com\",\"low_stock_threshold\":10,\"tax_rate\":5}', 'System settings updated', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:36:28'),
(209, 1, 'price_change', 'price_history', NULL, '{\"price\":\"15.00\"}', '{\"price\":10}', 'Product ID: 18, Type: selling, Old: 15.00, New: 10', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:37:16'),
(210, 1, 'product_update', '1', NULL, NULL, NULL, 'Updated product: concrete nail 2 (ID: 18)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 05:37:16'),
(211, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '58.69.107.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-25 07:00:01'),
(212, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '58.69.107.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-25 07:02:24'),
(213, 3, 'create', 'products', 19, NULL, '{\"product_code\":\"PRD-2025-5051\",\"product_name\":\"pakung swekus\",\"cost_price\":100,\"selling_price\":120,\"current_stock\":10}', 'Added new product: pakung swekus (Code: PRD-2025-5051)', '58.69.107.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-25 07:07:19'),
(214, 3, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":10,\"reason\":\"Initial Stock\"}', 'Initial stock for product: pakung swekus', '58.69.107.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-25 07:07:19'),
(215, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '119.94.66.194', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_6_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Mobile/15E148 Safari/604.1', '2025-09-25 07:51:38'),
(216, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:48:28'),
(217, 1, 'create', 'products', 20, NULL, '{\"product_code\":\"PRD-2025-6782\",\"product_name\":\"hose\",\"cost_price\":75,\"selling_price\":150,\"current_stock\":50}', 'Added new product: hose (Code: PRD-2025-6782)', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:55:59'),
(218, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: hose', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:55:59'),
(219, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:56:50'),
(220, 3, 'create', 'products', 21, NULL, '{\"product_code\":\"PRD-2025-3696\",\"product_name\":\"screw\",\"cost_price\":20,\"selling_price\":30,\"current_stock\":50}', 'Added new product: screw (Code: PRD-2025-3696)', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:57:58'),
(221, 3, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: screw', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:57:58'),
(222, 3, 'sale', 'stock_movements', NULL, '{\"old_stock\":50}', '{\"new_stock\":20}', 'Sale #SALE-2025-2297 - screw (30 units sold)', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:58:39'),
(223, 3, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: screw - Item reached low stock level', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:58:42'),
(224, 3, 'sale_completed', 'sales', 39, NULL, '{\"sale_number\":\"SALE-2025-2297\",\"total_amount\":900,\"final_amount\":900,\"items_count\":1}', 'Sale completed: SALE-2025-2297 - Total: ₱900.00', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 08:58:42'),
(225, 3, 'sale', 'stock_movements', NULL, '{\"old_stock\":20}', '{\"new_stock\":10}', 'Sale #SALE-2025-1860 - screw (10 units sold)', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:02:04'),
(226, 3, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: screw - Stock decreased further while already at low stock level', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:02:07'),
(227, 3, 'sale_completed', 'sales', 40, NULL, '{\"sale_number\":\"SALE-2025-1860\",\"total_amount\":300,\"final_amount\":300,\"items_count\":1}', 'Sale completed: SALE-2025-1860 - Total: ₱300.00', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:02:07'),
(228, 3, 'sale', 'stock_movements', NULL, '{\"old_stock\":10}', '{\"new_stock\":0}', 'Sale #SALE-2025-6685 - screw (10 units sold)', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:02:53'),
(229, 3, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: screw - Item went out of stock', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:02:56'),
(230, 3, 'sale_completed', 'sales', 41, NULL, '{\"sale_number\":\"SALE-2025-6685\",\"total_amount\":300,\"final_amount\":300,\"items_count\":1}', 'Sale completed: SALE-2025-6685 - Total: ₱300.00', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:02:56'),
(231, 3, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":0}', '{\"new_stock\":50}', 'Stock in for screw: 50 units - restock', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:04:15'),
(232, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:fd8:2a81:e80d:f1c5:47d8:ca02:fcb0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:06:23'),
(233, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:8422:8800:dc3c:5b84:8572:3e2e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 09:55:03'),
(234, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:15:18'),
(235, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:20:38'),
(236, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:21:23'),
(237, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:23:41'),
(238, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":50}', '{\"new_stock\":48}', 'Sale #SALE-2025-3695 - boysen 1 galoon (2 units sold)', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:27:46'),
(239, 1, 'sale_completed', 'sales', 42, NULL, '{\"sale_number\":\"SALE-2025-3695\",\"total_amount\":240,\"final_amount\":240,\"items_count\":1}', 'Sale completed: SALE-2025-3695 - Total: ₱240.00', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:27:46'),
(240, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:30:28'),
(241, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:31:41'),
(242, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:37:57'),
(243, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:fd8:2a91:e0c6:90e6:1224:c9a2:9fe6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-25 13:38:30'),
(244, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:8422:a700:49c6:b51f:16c3:8c49', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Mobile Safari/537.36', '2025-09-25 14:20:51'),
(245, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 12:59:33'),
(246, 1, 'create', 'categories', 10, NULL, '{\"category_name\":\"Construction steel\",\"description\":\"Mga Bakal, bubong, etc\"}', 'Added new category: Construction steel', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:04:21'),
(247, 1, 'create', 'products', 22, NULL, '{\"product_code\":\"PRD-2025-8808\",\"product_name\":\"bakal 8mm\",\"cost_price\":12,\"selling_price\":24,\"current_stock\":100}', 'Added new product: bakal 8mm (Code: PRD-2025-8808)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:05:19'),
(248, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":100,\"reason\":\"Initial Stock\"}', 'Initial stock for product: bakal 8mm', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:05:19'),
(249, 1, 'create', 'products', 23, NULL, '{\"product_code\":\"PRD-2025-4836\",\"product_name\":\"lubid\",\"cost_price\":10,\"selling_price\":20,\"current_stock\":50}', 'Added new product: lubid (Code: PRD-2025-4836)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:07:09'),
(250, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: lubid', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:07:09'),
(251, 1, 'create', 'products', 24, NULL, '{\"product_code\":\"PRD-2025-8858\",\"product_name\":\"yeru na 12 ft\",\"cost_price\":120,\"selling_price\":180,\"current_stock\":50}', 'Added new product: yeru na 12 ft (Code: PRD-2025-8858)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:11:34'),
(252, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":50,\"reason\":\"Initial Stock\"}', 'Initial stock for product: yeru na 12 ft', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:11:34'),
(253, 1, 'create', 'products', 25, NULL, '{\"product_code\":\"PRD-2025-5926\",\"product_name\":\"drill bit 1.5 mm\",\"cost_price\":30,\"selling_price\":50,\"current_stock\":100}', 'Added new product: drill bit 1.5 mm (Code: PRD-2025-5926)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:13:10'),
(254, 1, 'stock_in', 'stock_movements', NULL, NULL, '{\"quantity\":100,\"reason\":\"Initial Stock\"}', 'Initial stock for product: drill bit 1.5 mm', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:13:10'),
(255, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":100}', '{\"new_stock\":70}', 'Sale #SALE-2025-9129 - drill bit 1.5 mm (30 units sold)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:14:04'),
(256, 1, 'sale_completed', 'sales', 43, NULL, '{\"sale_number\":\"SALE-2025-9129\",\"total_amount\":1500,\"final_amount\":1500,\"items_count\":1}', 'Sale completed: SALE-2025-9129 - Total: ₱1,500.00', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:14:04'),
(257, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":70}', '{\"new_stock\":45}', 'Sale #SALE-2025-6528 - drill bit 1.5 mm (25 units sold)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:16:54'),
(258, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: drill bit 1.5 mm - Item reached low stock level', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:16:57'),
(259, 1, 'sale_completed', 'sales', 44, NULL, '{\"sale_number\":\"SALE-2025-6528\",\"total_amount\":1250,\"final_amount\":1250,\"items_count\":1}', 'Sale completed: SALE-2025-6528 - Total: ₱1,250.00', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:16:57'),
(260, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":100}', '{\"new_stock\":25}', 'Sale #SALE-2025-9583 - bakal 8mm (75 units sold)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:18:12'),
(261, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: bakal 8mm - Item reached low stock level', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:18:15'),
(262, 1, 'sale_completed', 'sales', 45, NULL, '{\"sale_number\":\"SALE-2025-9583\",\"total_amount\":1800,\"final_amount\":1800,\"items_count\":1}', 'Sale completed: SALE-2025-9583 - Total: ₱1,800.00', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 13:18:15'),
(263, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 16:22:28'),
(264, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:38:23'),
(265, 1, 'create', 'products', 26, NULL, '{\"product_code\":\"PRD-2025-4003\",\"product_name\":\"concrete nail\",\"specifications_count\":2}', 'Added new product with specifications: concrete nail (Code: PRD-2025-4003)', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:43:40'),
(266, 1, 'product_update', '1', NULL, NULL, NULL, 'Updated product with specifications: concrete nail (ID: 26)', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:43:57'),
(267, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":10}', '{\"new_stock\":3}', 'Sale #SALE-2025-7553 - concrete nail (medium) - 7 units sold', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:44:29'),
(268, 1, 'sale_completed', 'sales', 46, NULL, '{\"sale_number\":\"SALE-2025-7553\",\"total_amount\":119,\"final_amount\":119,\"items_count\":1}', 'Sale completed: SALE-2025-7553 - Total: ₱119.00', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:44:29'),
(269, 1, 'settings_update', 'settings', NULL, NULL, '{\"store_name\":\"MB Torres Hardware\",\"store_address\":\"Zone 6 Dila-Dila Santa Rita Pampanga\",\"store_phone\":\"(123) 456-7890\",\"store_email\":\"mbtorres15sys@gmail.com\",\"admin_email\":\"richmondsafico42@gmail.com\",\"low_stock_threshold\":10,\"tax_rate\":5}', 'System settings updated', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:45:09'),
(270, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":3}', '{\"new_stock\":2}', 'Sale #SALE-2025-5851 - concrete nail (medium) - 1 units sold', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:45:21'),
(271, 1, 'sale_completed', 'sales', 47, NULL, '{\"sale_number\":\"SALE-2025-5851\",\"total_amount\":17,\"final_amount\":17,\"items_count\":1}', 'Sale completed: SALE-2025-5851 - Total: ₱17.00', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:45:21'),
(272, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":17}', '{\"new_stock\":3}', 'Sale #SALE-2025-7588 - concrete nail (small1) - 14 units sold', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:46:24'),
(273, 1, 'sale_completed', 'sales', 48, NULL, '{\"sale_number\":\"SALE-2025-7588\",\"total_amount\":210,\"final_amount\":210,\"items_count\":1}', 'Sale completed: SALE-2025-7588 - Total: ₱210.00', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:46:24'),
(274, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":3}', '{\"new_stock\":2}', 'Sale #SALE-2025-0695 - concrete nail (small1) - 1 units sold', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:50:43'),
(275, 1, 'sale_completed', 'sales', 49, NULL, '{\"sale_number\":\"SALE-2025-0695\",\"total_amount\":15,\"final_amount\":15,\"items_count\":1}', 'Sale completed: SALE-2025-0695 - Total: ₱15.00', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 17:50:43'),
(276, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":2}', '{\"new_stock\":1}', 'Stock out for concrete nail - medium: 1 units - zxz', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:01:19'),
(277, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: concrete nail (medium) - Stock decreased further while already at low stock level', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:01:22'),
(278, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":2}', '{\"new_stock\":1}', 'Stock out for concrete nail - small1: 1 units - asdas', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:02:04'),
(279, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: concrete nail (small1) - Stock decreased further while already at low stock level', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:02:07'),
(280, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":1}', '{\"new_stock\":0}', 'Sale #SALE-2025-0159 - concrete nail (small1) - 1 units sold', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:04:24'),
(281, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: concrete nail (small1) - Specification went out of stock', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:04:27'),
(282, 1, 'sale_completed', 'sales', 50, NULL, '{\"sale_number\":\"SALE-2025-0159\",\"total_amount\":15,\"final_amount\":15,\"items_count\":1}', 'Sale completed: SALE-2025-0159 - Total: ₱15.00', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:04:27'),
(283, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":1}', '{\"new_stock\":0}', 'Stock out for concrete nail - medium: 1 units - sadassdsa', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:05:26'),
(284, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: concrete nail (medium) - Specification went out of stock', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:05:30'),
(285, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":0}', '{\"new_stock\":12}', 'Stock in for concrete nail - medium: 12 units - dsad', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:06:19'),
(286, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":12}', '{\"new_stock\":4}', 'Sale #SALE-2025-7773 - concrete nail (medium) - 8 units sold', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:06:30'),
(287, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: concrete nail (medium) - Specification reached low stock level', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:06:33'),
(288, 1, 'sale_completed', 'sales', 51, NULL, '{\"sale_number\":\"SALE-2025-7773\",\"total_amount\":136,\"final_amount\":136,\"items_count\":1}', 'Sale completed: SALE-2025-7773 - Total: ₱136.00', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:06:33'),
(289, 1, 'settings_update', 'settings', NULL, NULL, '{\"store_name\":\"MB Torres Hardware\",\"store_address\":\"Zone 6 Dila-Dila Santa Rita Pampanga\",\"store_phone\":\"(123) 456-7890\",\"store_email\":\"mbtorres15sys@gmail.com\",\"admin_email\":\"jrmercado397@gmail.com\",\"low_stock_threshold\":10,\"tax_rate\":5}', 'System settings updated', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:07:24'),
(290, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:08:27'),
(291, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:09:42'),
(292, 3, 'sale', 'stock_movements', NULL, '{\"old_stock\":4}', '{\"new_stock\":3}', 'Sale #SALE-2025-7750 - concrete nail (medium) - 1 units sold', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:10:24'),
(293, 3, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: concrete nail (medium) - Stock decreased further while already at low stock level', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:10:27'),
(294, 3, 'sale_completed', 'sales', 52, NULL, '{\"sale_number\":\"SALE-2025-7750\",\"total_amount\":17,\"final_amount\":17,\"items_count\":1}', 'Sale completed: SALE-2025-7750 - Total: ₱17.00', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:10:27'),
(295, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:844f:5900:5182:384d:16c:f0e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-26 18:10:47'),
(296, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 22:46:51');
INSERT INTO `activity_logs` (`log_id`, `user_id`, `action_type`, `table_name`, `record_id`, `old_values`, `new_values`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(297, 3, 'create', 'products', 27, NULL, '{\"product_code\":\"PRD-2025-6807\",\"product_name\":\"paku\",\"specifications_count\":1}', 'Added new product with specifications: paku (Code: PRD-2025-6807)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 22:49:10'),
(298, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 22:51:26'),
(299, 1, 'create', 'products', 28, NULL, '{\"product_code\":\"PRD-2025-6667\",\"product_name\":\"drill bit\",\"specifications_count\":1}', 'Added new product with specifications: drill bit (Code: PRD-2025-6667)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 22:53:49'),
(300, 1, 'create', 'products', 29, NULL, '{\"product_code\":\"PRD-2025-3471\",\"product_name\":\"yeru\",\"specifications_count\":1}', 'Added new product with specifications: yeru (Code: PRD-2025-3471)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 22:55:44'),
(301, 1, 'create', 'products', 30, NULL, '{\"product_code\":\"PRD-2025-8379\",\"product_name\":\"screw\",\"specifications_count\":3}', 'Added new product with specifications: screw (Code: PRD-2025-8379)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 23:02:34'),
(302, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":0}', '{\"new_stock\":7}', 'Stock in for concrete nail - small1: 7 units - restock', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 23:04:31'),
(303, 1, 'product_update', '1', NULL, NULL, NULL, 'Updated product with specifications: yeru (ID: 29)', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 23:05:48'),
(304, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":0}', '{\"new_stock\":10}', 'Stock in for yeru - small: 10 units - restock', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 23:06:24'),
(305, 1, 'stock_movement', 'stock_movements', NULL, '{\"old_stock\":0}', '{\"new_stock\":10}', 'Stock in for yeru - medium: 10 units - restock', '120.29.111.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-26 23:06:47'),
(306, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '216.247.95.220', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Mobile Safari/537.36', '2025-09-27 00:51:42'),
(307, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '216.247.95.220', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Mobile Safari/537.36', '2025-09-27 00:52:37'),
(308, 3, 'login', 'users', 3, NULL, NULL, 'User logged in successfully', '2001:fd8:26c4:96b9:75bd:de59:ee82:b0c4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 01:07:34'),
(309, 3, 'create', 'products', 31, NULL, '{\"product_code\":\"PRD-2025-0620\",\"product_name\":\"hose\",\"specifications_count\":1}', 'Added new product with specifications: hose (Code: PRD-2025-0620)', '2001:fd8:26c4:96b9:75bd:de59:ee82:b0c4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 01:11:21'),
(310, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:fd8:26c4:96b9:75bd:de59:ee82:b0c4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 02:41:18'),
(311, 1, 'create', 'products', 32, NULL, '{\"product_code\":\"PRD-2025-9688\",\"product_name\":\"hammer\",\"specifications_count\":1}', 'Added new product with specifications: hammer (Code: PRD-2025-9688)', '2001:fd8:26c4:96b9:75bd:de59:ee82:b0c4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 02:43:19'),
(312, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":50}', '{\"new_stock\":17}', 'Sale #SALE-2025-6208 - hammer (medium) - 33 units sold', '2001:fd8:26c4:96b9:75bd:de59:ee82:b0c4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 02:45:08'),
(313, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: hammer (medium) - Specification reached low stock level', '2001:fd8:26c4:96b9:75bd:de59:ee82:b0c4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 02:45:11'),
(314, 1, 'sale_completed', 'sales', 53, NULL, '{\"sale_number\":\"SALE-2025-6208\",\"total_amount\":4950,\"final_amount\":4950,\"items_count\":1}', 'Sale completed: SALE-2025-6208 - Total: ₱4,950.00', '2001:fd8:26c4:96b9:75bd:de59:ee82:b0c4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 02:45:11'),
(315, 2, 'login', 'users', 2, NULL, NULL, 'User logged in successfully', '2001:fd8:26c4:96b9:75bd:de59:ee82:b0c4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 02:46:49'),
(316, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:fd8:26c4:96b9:4876:3d49:ca76:56c3', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 03:20:57'),
(317, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:fd8:26c6:12c2:d4bf:fc4f:ed1f:7b6a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 04:40:16'),
(318, 1, 'sale', 'stock_movements', NULL, '{\"old_stock\":25}', '{\"new_stock\":15}', 'Sale #SALE-2025-3363 - drill bit (1.5 mm ) - 10 units sold', '2001:fd8:26c6:12c2:d4bf:fc4f:ed1f:7b6a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 05:41:22'),
(319, 1, 'immediate_email_notification', NULL, NULL, NULL, NULL, 'Stock notification sent for product: drill bit (1.5 mm ) - Specification reached low stock level', '2001:fd8:26c6:12c2:d4bf:fc4f:ed1f:7b6a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 05:41:26'),
(320, 1, 'sale_completed', 'sales', 54, NULL, '{\"sale_number\":\"SALE-2025-3363\",\"total_amount\":300,\"final_amount\":300,\"items_count\":1}', 'Sale completed: SALE-2025-3363 - Total: ₱300.00', '2001:fd8:26c6:12c2:d4bf:fc4f:ed1f:7b6a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 05:41:26'),
(321, 1, 'update', 'users', 3, '{\"user_id\":3,\"username\":\"staff1\",\"password\":\"de9bf5643eabf80f4a56fda3bbb84483\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"active\",\"created_at\":\"2025-08-13 04:04:21\"}', '{\"username\":\"staff1\",\"full_name\":\"Sales Staff\",\"role\":\"staff\",\"email\":\"staff@mbtorres.com\",\"phone\":\"\",\"status\":\"inactive\"}', 'Updated user: Sales Staff (Username: staff1)', '216.247.90.185', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-27 05:52:53'),
(322, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '58.69.107.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-02 01:45:14'),
(323, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84a3:4600:b42a:1246:7b6c:57e2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-10-08 02:09:41'),
(324, 1, 'login', 'users', 1, NULL, NULL, 'User logged in successfully', '2001:4451:84fe:3e00:38cb:ab78:6372:aeba', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-10-08 04:38:41');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`, `status`, `created_at`) VALUES
(1, 'Hand Tools', 'Manual tools for construction and repair', 'active', '2025-08-12 20:04:21'),
(2, 'Power Tools', 'Electric and battery-powered tools', 'active', '2025-08-12 20:04:21'),
(3, 'Hardware', 'Nuts, bolts, screws and fasteners', 'inactive', '2025-08-12 20:04:21'),
(4, 'Paint & Supplies', 'Paints, brushes, and painting supplies', 'active', '2025-08-12 20:04:21'),
(5, 'Electrical1', 'Electrical components and supplies', 'active', '2025-08-12 20:04:21'),
(6, 'Plumbing', 'Pipes, fittings, and plumbing supplies', 'active', '2025-08-12 20:04:21'),
(8, 'nails', 'paku', 'active', '2025-08-27 17:24:18'),
(9, 'ZxZxzx', 'xZXZX', 'active', '2025-09-20 13:37:13'),
(10, 'Construction steel', 'Mga Bakal, bubong, etc', 'active', '2025-09-26 13:04:21');

-- --------------------------------------------------------

--
-- Table structure for table `email_notifications`
--

CREATE TABLE `email_notifications` (
  `id` int(11) NOT NULL,
  `low_stock_count` int(11) NOT NULL DEFAULT 0,
  `out_of_stock_count` int(11) NOT NULL DEFAULT 0,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `email_notifications`
--

INSERT INTO `email_notifications` (`id`, `low_stock_count`, `out_of_stock_count`, `sent_at`) VALUES
(1, 1, 1, '2025-09-19 22:24:58'),
(2, 0, 2, '2025-09-19 22:35:19'),
(3, 1, 0, '2025-09-20 00:00:40'),
(4, 1, 0, '2025-09-20 17:23:53'),
(5, 2, 0, '2025-09-20 12:28:11'),
(6, 2, 0, '2025-09-20 12:28:48'),
(7, 2, 0, '2025-09-20 12:28:58'),
(8, 1, 1, '2025-09-20 12:29:59'),
(9, 1, 1, '2025-09-20 12:30:29'),
(10, 2, 1, '2025-09-20 12:31:07'),
(11, 2, 1, '2025-09-20 12:32:03'),
(12, 2, 1, '2025-09-20 12:32:14'),
(13, 2, 1, '2025-09-20 12:36:11'),
(14, 2, 1, '2025-09-20 12:41:17'),
(15, 2, 1, '2025-09-20 12:46:21'),
(16, 2, 1, '2025-09-20 12:51:25'),
(17, 2, 1, '2025-09-20 12:56:29'),
(18, 2, 1, '2025-09-20 12:58:55'),
(19, 2, 1, '2025-09-20 12:59:14'),
(20, 3, 1, '2025-09-20 12:59:58'),
(21, 3, 1, '2025-09-20 13:00:43'),
(22, 3, 1, '2025-09-20 13:01:46'),
(23, 3, 1, '2025-09-20 13:02:15'),
(24, 3, 1, '2025-09-20 13:03:01'),
(25, 3, 1, '2025-09-20 13:04:33'),
(26, 3, 1, '2025-09-20 13:04:49'),
(27, 3, 1, '2025-09-20 13:09:55');

-- --------------------------------------------------------

--
-- Table structure for table `price_history`
--

CREATE TABLE `price_history` (
  `history_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `new_price` decimal(10,2) NOT NULL,
  `price_type` enum('cost','selling') NOT NULL,
  `reason` varchar(200) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `price_history`
--

INSERT INTO `price_history` (`history_id`, `product_id`, `old_price`, `new_price`, `price_type`, `reason`, `user_id`, `changed_at`) VALUES
(1, 3, 2100.00, 2200.00, 'selling', 'Product Update', 1, '2025-08-27 14:42:00'),
(2, 9, 2.00, 5.00, 'selling', 'Product Update', 1, '2025-08-27 17:26:32'),
(3, 9, 5.00, 55.00, 'selling', 'Product Update', 2, '2025-09-06 14:07:51'),
(4, 9, 55.00, 5.00, 'selling', 'Product Update', 2, '2025-09-06 20:57:39'),
(5, 9, 5.00, 6.00, 'selling', 'Product Update', 1, '2025-09-20 13:51:01'),
(6, 9, 6.00, 4.00, 'selling', 'Product Update', 1, '2025-09-24 17:27:26'),
(7, 12, 12.00, 20.00, 'selling', 'Product Update', 1, '2025-09-24 17:28:02'),
(8, 18, 15.00, 10.00, 'selling', 'Product Update', 1, '2025-09-25 05:37:16');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_code` varchar(50) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `min_stock_level` int(11) DEFAULT NULL,
  `current_stock` int(11) DEFAULT NULL,
  `unit` varchar(20) DEFAULT 'pcs',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_code`, `product_name`, `description`, `category_id`, `supplier_id`, `cost_price`, `selling_price`, `min_stock_level`, `current_stock`, `unit`, `status`, `created_at`) VALUES
(26, 'PRD-2025-4003', 'concrete nail', 'none', 8, 2, NULL, NULL, NULL, NULL, 'pcs', 'active', '2025-09-26 17:43:40'),
(27, 'PRD-2025-6807', 'paku', '', 8, 1, NULL, NULL, NULL, NULL, 'kg', 'active', '2025-09-26 22:49:10'),
(28, 'PRD-2025-6667', 'drill bit', 'balas barena', 2, 1, NULL, NULL, NULL, NULL, 'pcs', 'active', '2025-09-26 22:53:49'),
(29, 'PRD-2025-3471', 'yeru', '', 10, 1, NULL, NULL, NULL, NULL, 'pcs', 'active', '2025-09-26 22:55:44'),
(30, 'PRD-2025-8379', 'screw', '', 8, 1, NULL, NULL, NULL, NULL, 'pcs', 'active', '2025-09-26 23:02:34'),
(31, 'PRD-2025-0620', 'hose', '', 6, 1, NULL, NULL, NULL, NULL, 'meter', 'active', '2025-09-27 01:11:21'),
(32, 'PRD-2025-9688', 'hammer', 'martilyu', 2, 1, NULL, NULL, NULL, NULL, 'pcs', 'active', '2025-09-27 02:43:19');

-- --------------------------------------------------------

--
-- Table structure for table `product_notifications`
--

CREATE TABLE `product_notifications` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `notification_type` enum('low_stock','out_of_stock') NOT NULL,
  `stock_level` int(11) NOT NULL,
  `sent_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_notifications`
--

INSERT INTO `product_notifications` (`id`, `product_id`, `notification_type`, `stock_level`, `sent_at`) VALUES
(1, 6, 'low_stock', 3, '2025-09-20 12:59:27'),
(2, 2, 'low_stock', 2, '2025-09-20 13:28:58'),
(3, 2, 'out_of_stock', 0, '2025-09-20 13:29:55'),
(4, 11, 'low_stock', 2, '2025-09-20 13:30:37'),
(5, 6, 'out_of_stock', 0, '2025-09-20 13:33:47'),
(6, 6, 'low_stock', 2, '2025-09-20 13:35:54'),
(7, 12, 'low_stock', 23, '2025-09-21 16:33:09'),
(8, 12, 'low_stock', 13, '2025-09-21 16:40:50'),
(9, 14, 'low_stock', 23, '2025-09-24 13:48:21'),
(10, 14, 'low_stock', 20, '2025-09-24 15:09:14'),
(11, 6, 'low_stock', 1, '2025-09-24 15:18:50'),
(12, 14, 'low_stock', 15, '2025-09-24 16:43:20'),
(13, 21, 'low_stock', 20, '2025-09-25 08:58:42'),
(14, 21, 'low_stock', 10, '2025-09-25 09:02:07'),
(15, 21, 'out_of_stock', 0, '2025-09-25 09:02:56'),
(16, 25, 'low_stock', 45, '2025-09-26 13:16:57'),
(17, 22, 'low_stock', 25, '2025-09-26 13:18:15');

-- --------------------------------------------------------

--
-- Table structure for table `product_specifications`
--

CREATE TABLE `product_specifications` (
  `spec_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `specification_name` varchar(100) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `current_stock` int(11) DEFAULT 0,
  `min_stock_level` int(11) DEFAULT 10,
  `unit` varchar(20) DEFAULT 'pcs',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `product_specifications`
--

INSERT INTO `product_specifications` (`spec_id`, `product_id`, `specification_name`, `cost_price`, `selling_price`, `current_stock`, `min_stock_level`, `unit`, `status`, `created_at`) VALUES
(1, 26, 'small1', 13.00, 15.00, 7, 5, 'pcs', 'active', '2025-09-26 17:43:40'),
(2, 26, 'medium', 15.00, 17.00, 3, 5, 'pcs', 'active', '2025-09-26 17:43:40'),
(3, 27, 'small kg', 5.00, 10.00, 50, 25, 'kg', 'active', '2025-09-26 22:49:10'),
(4, 28, '1.5 mm ', 15.00, 30.00, 15, 15, 'pcs', 'active', '2025-09-26 22:53:49'),
(5, 29, 'large', 700.00, 1200.00, 15, 10, 'pcs', 'active', '2025-09-26 22:55:44'),
(6, 30, 'Small', 10.00, 20.00, 20, 10, 'pcs', 'active', '2025-09-26 23:02:34'),
(7, 30, 'medium', 15.00, 25.00, 20, 10, 'pcs', 'active', '2025-09-26 23:02:34'),
(8, 30, 'large', 20.00, 30.00, 20, 10, 'pcs', 'active', '2025-09-26 23:02:34'),
(9, 29, 'medium', 500.00, 1000.00, 10, 10, 'pcs', 'active', '2025-09-26 23:05:48'),
(10, 29, 'small', 300.00, 600.00, 10, 10, 'pcs', 'active', '2025-09-26 23:05:48'),
(11, 31, '50 meter', 50.00, 75.00, 25, 15, 'meter', 'active', '2025-09-27 01:11:21'),
(12, 32, 'medium', 75.00, 150.00, 17, 30, 'pcs', 'active', '2025-09-27 02:43:19');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int(11) NOT NULL,
  `sale_number` varchar(100) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `final_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('cash','credit','debit') DEFAULT 'cash',
  `user_id` int(11) NOT NULL,
  `sale_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sale_id`, `sale_number`, `customer_name`, `total_amount`, `discount_amount`, `final_amount`, `payment_method`, `user_id`, `sale_date`) VALUES
(1, 'SALE-2025-9078', '', 2200.00, 0.00, 2200.00, 'cash', 1, '2025-08-12 20:31:41'),
(2, 'SALE-2025-6398', '', 350.00, 0.00, 350.00, 'cash', 1, '2025-08-12 21:03:32'),
(3, 'SALE-2025-4592', '', 1660.00, 0.00, 1660.00, 'cash', 1, '2025-08-12 21:03:54'),
(4, 'SALE-2025-0198', '', 8800.00, 0.00, 8800.00, 'cash', 1, '2025-08-12 21:04:20'),
(5, 'SALE-2025-3456', '', 350.00, 0.00, 350.00, 'cash', 1, '2025-08-16 13:28:56'),
(6, 'SALE-2025-4540', '', 350.00, 0.00, 350.00, 'cash', 1, '2025-08-16 13:28:56'),
(7, 'SALE-2025-5311', '', 180.00, 0.00, 180.00, 'cash', 1, '2025-08-16 13:47:03'),
(8, 'SALE-2025-0628', '', 2200.00, 0.00, 2200.00, 'cash', 1, '2025-08-26 18:54:44'),
(9, 'SALE-2025-8924', '', 280.00, 0.00, 280.00, 'cash', 1, '2025-08-26 19:10:27'),
(10, 'SALE-2025-1582', '', 39.00, 0.00, 39.00, 'cash', 1, '2025-08-27 17:20:38'),
(11, 'SALE-2025-2776', '', 2.00, 1.00, 1.00, 'cash', 2, '2025-09-04 12:50:58'),
(12, 'SALE-2025-6684', '', 2.00, 0.00, 2.00, 'cash', 1, '2025-09-19 22:35:05'),
(13, 'SALE-2025-8917', '', 44.00, 0.00, 44.00, 'cash', 1, '2025-09-20 11:15:51'),
(14, 'SALE-2025-4281', '', 5.00, 0.00, 5.00, 'cash', 1, '2025-09-20 11:17:06'),
(15, 'SALE-2025-0085', 'Dd', 5.00, 0.00, 5.00, 'cash', 1, '2025-09-20 11:19:09'),
(16, 'SALE-2025-3438', '', 22.00, 0.00, 22.00, 'cash', 1, '2025-09-20 12:26:17'),
(17, 'SALE-2025-8953', '', 77.00, 0.00, 77.00, 'cash', 1, '2025-09-20 12:27:23'),
(18, 'SALE-2025-7549', '', 11.00, 0.00, 11.00, 'cash', 1, '2025-09-20 12:28:19'),
(19, 'SALE-2025-5284', '', 22.00, 0.00, 22.00, 'cash', 1, '2025-09-20 12:29:04'),
(20, 'SALE-2025-0301', '', 2800.00, 0.00, 2800.00, 'cash', 1, '2025-09-20 12:30:47'),
(21, 'SALE-2025-1917', '', 4680.00, 0.00, 4680.00, 'cash', 1, '2025-09-20 12:59:23'),
(22, 'SALE-2025-7552', '', 520.00, 0.00, 520.00, 'cash', 1, '2025-09-20 13:00:03'),
(23, 'SALE-2025-2014', '', 520.00, 0.00, 520.00, 'cash', 1, '2025-09-20 13:00:50'),
(24, 'SALE-2025-1183', '', 350.00, 0.00, 350.00, 'cash', 1, '2025-09-20 13:01:52'),
(25, 'SALE-2025-9105', '', 280.00, 0.00, 280.00, 'cash', 1, '2025-09-20 13:28:55'),
(26, 'SALE-2025-4331', '', 350.00, 0.00, 350.00, 'cash', 1, '2025-09-20 13:29:34'),
(27, 'SALE-2025-0224', '', 560.00, 0.00, 560.00, 'cash', 1, '2025-09-20 13:29:52'),
(28, 'SALE-2025-6303', '', 11.00, 0.00, 11.00, 'cash', 1, '2025-09-20 13:30:34'),
(29, 'SALE-2025-2216', '', 160.00, 0.00, 160.00, 'cash', 1, '2025-09-20 13:31:10'),
(30, 'SALE-2025-8358', '', 11.00, 0.00, 11.00, 'cash', 3, '2025-09-20 13:32:28'),
(31, 'SALE-2025-6537', '', 520.00, 0.00, 520.00, 'cash', 3, '2025-09-20 13:33:44'),
(32, 'SALE-2025-4172', '', 1560.00, 0.00, 1560.00, 'cash', 3, '2025-09-20 13:35:52'),
(33, 'SALE-2025-8831', '', 350.00, 0.00, 350.00, 'cash', 1, '2025-09-20 13:49:40'),
(34, 'SALE-2025-8640', '', 324.00, 0.10, 323.90, 'cash', 2, '2025-09-21 16:33:04'),
(35, 'SALE-2025-5838', '', 960.00, 12.00, 948.00, 'cash', 3, '2025-09-21 16:40:47'),
(36, 'SALE-2025-0432', '', 1350.00, 0.00, 1350.00, 'cash', 1, '2025-09-24 13:48:17'),
(37, 'SALE-2025-2314', '', 520.00, 0.00, 520.00, 'cash', 2, '2025-09-24 15:18:47'),
(38, 'SALE-2025-4909', '', 250.00, 0.00, 250.00, 'cash', 1, '2025-09-24 16:43:17'),
(39, 'SALE-2025-2297', '', 900.00, 0.00, 900.00, 'cash', 3, '2025-09-25 08:58:39'),
(40, 'SALE-2025-1860', '', 300.00, 0.00, 300.00, 'cash', 3, '2025-09-25 09:02:04'),
(41, 'SALE-2025-6685', '', 300.00, 0.00, 300.00, 'cash', 3, '2025-09-25 09:02:53'),
(42, 'SALE-2025-3695', '', 240.00, 0.00, 240.00, 'cash', 1, '2025-09-25 13:27:46'),
(43, 'SALE-2025-9129', '', 1500.00, 0.00, 1500.00, 'cash', 1, '2025-09-26 13:14:04'),
(44, 'SALE-2025-6528', '', 1250.00, 0.00, 1250.00, 'cash', 1, '2025-09-26 13:16:54'),
(45, 'SALE-2025-9583', '', 1800.00, 0.00, 1800.00, 'cash', 1, '2025-09-26 13:18:12'),
(46, 'SALE-2025-7553', '', 119.00, 0.00, 119.00, 'cash', 1, '2025-09-26 17:44:29'),
(47, 'SALE-2025-5851', '', 17.00, 0.00, 17.00, 'cash', 1, '2025-09-26 17:45:21'),
(48, 'SALE-2025-7588', '', 210.00, 0.00, 210.00, 'cash', 1, '2025-09-26 17:46:24'),
(49, 'SALE-2025-0695', '', 15.00, 0.00, 15.00, 'cash', 1, '2025-09-26 17:50:43'),
(50, 'SALE-2025-0159', '', 15.00, 0.00, 15.00, 'cash', 1, '2025-09-26 18:04:24'),
(51, 'SALE-2025-7773', '', 136.00, 0.00, 136.00, 'cash', 1, '2025-09-26 18:06:30'),
(52, 'SALE-2025-7750', '', 17.00, 0.00, 17.00, 'cash', 3, '2025-09-26 18:10:24'),
(53, 'SALE-2025-6208', '', 4950.00, 0.00, 4950.00, 'cash', 1, '2025-09-27 02:45:08'),
(54, 'SALE-2025-3363', '', 300.00, 0.00, 300.00, 'cash', 1, '2025-09-27 05:41:22');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `item_id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `spec_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`item_id`, `sale_id`, `product_id`, `spec_id`, `quantity`, `unit_price`, `total_price`) VALUES
(1, 1, 3, NULL, 1, 2200.00, 2200.00),
(2, 2, 1, NULL, 1, 350.00, 350.00),
(3, 3, 4, NULL, 1, 180.00, 180.00),
(4, 3, 5, NULL, 1, 1200.00, 1200.00),
(5, 3, 2, NULL, 1, 280.00, 280.00),
(6, 4, 3, NULL, 4, 2200.00, 8800.00),
(7, 5, 1, NULL, 1, 350.00, 350.00),
(8, 6, 1, NULL, 1, 350.00, 350.00),
(9, 7, 4, NULL, 1, 180.00, 180.00),
(10, 8, 3, NULL, 1, 2200.00, 2200.00),
(11, 9, 2, NULL, 1, 280.00, 280.00),
(12, 10, 8, NULL, 3, 13.00, 39.00),
(13, 11, 10, NULL, 1, 2.00, 2.00),
(14, 12, 10, NULL, 1, 2.00, 2.00),
(15, 13, 7, NULL, 2, 22.00, 44.00),
(16, 14, 9, NULL, 1, 5.00, 5.00),
(17, 15, 9, NULL, 1, 5.00, 5.00),
(18, 16, 7, NULL, 1, 22.00, 22.00),
(19, 17, 11, NULL, 7, 11.00, 77.00),
(20, 18, 11, NULL, 1, 11.00, 11.00),
(21, 19, 7, NULL, 1, 22.00, 22.00),
(22, 20, 2, NULL, 10, 280.00, 2800.00),
(23, 21, 6, NULL, 9, 520.00, 4680.00),
(24, 22, 6, NULL, 1, 520.00, 520.00),
(25, 23, 6, NULL, 1, 520.00, 520.00),
(26, 24, 1, NULL, 1, 350.00, 350.00),
(27, 25, 2, NULL, 1, 280.00, 280.00),
(28, 26, 1, NULL, 1, 350.00, 350.00),
(29, 27, 2, NULL, 2, 280.00, 560.00),
(30, 28, 11, NULL, 1, 11.00, 11.00),
(31, 29, 9, NULL, 32, 5.00, 160.00),
(32, 30, 11, NULL, 1, 11.00, 11.00),
(33, 31, 6, NULL, 1, 520.00, 520.00),
(34, 32, 6, NULL, 3, 520.00, 1560.00),
(35, 33, 1, NULL, 1, 350.00, 350.00),
(36, 34, 12, NULL, 27, 12.00, 324.00),
(37, 35, 12, NULL, 80, 12.00, 960.00),
(38, 36, 14, NULL, 27, 50.00, 1350.00),
(39, 37, 6, NULL, 1, 520.00, 520.00),
(40, 38, 14, NULL, 5, 50.00, 250.00),
(41, 39, 21, NULL, 30, 30.00, 900.00),
(42, 40, 21, NULL, 10, 30.00, 300.00),
(43, 41, 21, NULL, 10, 30.00, 300.00),
(44, 42, 17, NULL, 2, 120.00, 240.00),
(45, 43, 25, NULL, 30, 50.00, 1500.00),
(46, 44, 25, NULL, 25, 50.00, 1250.00),
(47, 45, 22, NULL, 75, 24.00, 1800.00),
(48, 46, 26, 2, 7, 17.00, 119.00),
(49, 47, 26, 2, 1, 17.00, 17.00),
(50, 48, 26, 1, 14, 15.00, 210.00),
(51, 49, 26, 1, 1, 15.00, 15.00),
(52, 50, 26, 1, 1, 15.00, 15.00),
(53, 51, 26, 2, 8, 17.00, 136.00),
(54, 52, 26, 2, 1, 17.00, 17.00),
(55, 53, 32, 12, 33, 150.00, 4950.00),
(56, 54, 28, 4, 10, 30.00, 300.00);

-- --------------------------------------------------------

--
-- Table structure for table `specification_notifications`
--

CREATE TABLE `specification_notifications` (
  `id` int(11) NOT NULL,
  `spec_id` int(11) NOT NULL,
  `notification_type` enum('low_stock','out_of_stock') NOT NULL,
  `stock_level` int(11) NOT NULL,
  `sent_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `specification_notifications`
--

INSERT INTO `specification_notifications` (`id`, `spec_id`, `notification_type`, `stock_level`, `sent_at`) VALUES
(1, 2, 'low_stock', 1, '2025-09-26 18:01:22'),
(2, 1, 'low_stock', 1, '2025-09-26 18:02:07'),
(3, 1, 'out_of_stock', 0, '2025-09-26 18:04:27'),
(4, 2, 'out_of_stock', 0, '2025-09-26 18:05:30'),
(5, 2, 'low_stock', 4, '2025-09-26 18:06:33'),
(6, 2, 'low_stock', 3, '2025-09-26 18:10:27'),
(7, 12, 'low_stock', 17, '2025-09-27 02:45:11'),
(8, 4, 'low_stock', 15, '2025-09-27 05:41:26');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `movement_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `spec_id` int(11) DEFAULT NULL,
  `movement_type` enum('in','out','adjustment') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `reason` varchar(200) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `movement_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`movement_id`, `product_id`, `spec_id`, `movement_type`, `quantity`, `reference_number`, `reason`, `user_id`, `movement_date`) VALUES
(1, 1, NULL, 'in', 25, NULL, 'Initial Stock', 1, '2025-08-12 20:04:21'),
(2, 2, NULL, 'in', 15, NULL, 'Initial Stock', 1, '2025-08-12 20:04:21'),
(3, 3, NULL, 'in', 8, NULL, 'Initial Stock', 1, '2025-08-12 20:04:21'),
(4, 4, NULL, 'in', 50, NULL, 'Initial Stock', 1, '2025-08-12 20:04:21'),
(5, 5, NULL, 'in', 20, NULL, 'Initial Stock', 1, '2025-08-12 20:04:21'),
(6, 6, NULL, 'in', 12, NULL, 'Initial Stock', 1, '2025-08-12 20:04:21'),
(7, 3, NULL, 'out', 1, NULL, 'Sale #SALE-2025-9078', 1, '2025-08-12 20:31:41'),
(8, 3, NULL, 'adjustment', 1, '', 'x', 1, '2025-08-12 21:01:17'),
(9, 1, NULL, 'out', 1, NULL, 'Sale #SALE-2025-6398', 1, '2025-08-12 21:03:32'),
(10, 4, NULL, 'out', 1, NULL, 'Sale #SALE-2025-4592', 1, '2025-08-12 21:03:54'),
(11, 5, NULL, 'out', 1, NULL, 'Sale #SALE-2025-4592', 1, '2025-08-12 21:03:54'),
(12, 2, NULL, 'out', 1, NULL, 'Sale #SALE-2025-4592', 1, '2025-08-12 21:03:54'),
(13, 3, NULL, 'out', 4, NULL, 'Sale #SALE-2025-0198', 1, '2025-08-12 21:04:20'),
(14, 1, NULL, 'out', 1, NULL, 'Sale #SALE-2025-3456', 1, '2025-08-16 13:28:56'),
(15, 1, NULL, 'out', 1, NULL, 'Sale #SALE-2025-4540', 1, '2025-08-16 13:28:56'),
(16, 4, NULL, 'out', 1, NULL, 'Sale #SALE-2025-5311', 1, '2025-08-16 13:47:03'),
(17, 3, NULL, 'in', 1, 'd', 'Stock Adjustment: d', 2, '2025-08-16 14:07:30'),
(18, 3, NULL, 'out', 1, 'd', 'd', 2, '2025-08-16 14:08:09'),
(19, 3, NULL, 'adjustment', 1, 'd', 's', 2, '2025-08-16 14:08:37'),
(20, 3, NULL, 'out', 1, NULL, 'Sale #SALE-2025-0628', 1, '2025-08-26 18:54:45'),
(21, 2, NULL, 'out', 1, NULL, 'Sale #SALE-2025-8924', 1, '2025-08-26 19:10:27'),
(22, 8, NULL, 'in', 70, NULL, 'Initial Stock', 1, '2025-08-27 14:42:58'),
(23, 8, NULL, 'out', 3, NULL, 'Sale #SALE-2025-1582', 1, '2025-08-27 17:20:38'),
(24, 9, NULL, 'in', 100, NULL, 'Initial Stock', 1, '2025-08-27 17:25:42'),
(25, 9, NULL, 'adjustment', 50, 'fsdfsdf', 'mesira mekalwang la', 1, '2025-08-27 17:28:53'),
(26, 10, NULL, 'in', 2, NULL, 'Initial Stock', 2, '2025-09-04 12:49:20'),
(27, 10, NULL, 'out', 1, NULL, 'Sale #SALE-2025-2776', 2, '2025-09-04 12:50:58'),
(28, 9, NULL, 'adjustment', 1, 'aedfsd', 'sfadfsdfsdf', 3, '2025-09-06 20:54:22'),
(29, 10, NULL, 'out', 1, NULL, 'Sale #SALE-2025-6684', 1, '2025-09-19 22:35:08'),
(30, 11, NULL, 'in', 11, NULL, 'Initial Stock', 1, '2025-09-19 23:05:41'),
(31, 7, NULL, 'in', 4, 'dasdads', 'asdasdassdas', 1, '2025-09-20 00:00:32'),
(32, 7, NULL, 'out', 2, NULL, 'Sale #SALE-2025-8917', 1, '2025-09-20 11:15:51'),
(33, 9, NULL, 'out', 1, NULL, 'Sale #SALE-2025-4281', 1, '2025-09-20 11:17:06'),
(34, 9, NULL, 'out', 1, NULL, 'Sale #SALE-2025-0085', 1, '2025-09-20 11:19:09'),
(35, 7, NULL, 'out', 1, NULL, 'Sale #SALE-2025-3438', 1, '2025-09-20 12:26:17'),
(36, 11, NULL, 'out', 7, NULL, 'Sale #SALE-2025-8953', 1, '2025-09-20 12:27:26'),
(37, 11, NULL, 'out', 1, NULL, 'Sale #SALE-2025-7549', 1, '2025-09-20 12:28:19'),
(38, 7, NULL, 'out', 1, NULL, 'Sale #SALE-2025-5284', 1, '2025-09-20 12:29:07'),
(39, 2, NULL, 'out', 10, NULL, 'Sale #SALE-2025-0301', 1, '2025-09-20 12:30:49'),
(40, 6, NULL, 'out', 9, NULL, 'Sale #SALE-2025-1917', 1, '2025-09-20 12:59:27'),
(41, 6, NULL, 'out', 1, NULL, 'Sale #SALE-2025-7552', 1, '2025-09-20 13:00:03'),
(42, 6, NULL, 'out', 1, NULL, 'Sale #SALE-2025-2014', 1, '2025-09-20 13:00:50'),
(43, 1, NULL, 'out', 1, NULL, 'Sale #SALE-2025-1183', 1, '2025-09-20 13:01:52'),
(44, 2, NULL, 'out', 1, NULL, 'Sale #SALE-2025-9105', 1, '2025-09-20 13:28:58'),
(45, 1, NULL, 'out', 1, NULL, 'Sale #SALE-2025-4331', 1, '2025-09-20 13:29:34'),
(46, 2, NULL, 'out', 2, NULL, 'Sale #SALE-2025-0224', 1, '2025-09-20 13:29:55'),
(47, 11, NULL, 'out', 1, NULL, 'Sale #SALE-2025-6303', 1, '2025-09-20 13:30:37'),
(48, 9, NULL, 'out', 32, NULL, 'Sale #SALE-2025-2216', 1, '2025-09-20 13:31:10'),
(49, 11, NULL, 'out', 1, NULL, 'Sale #SALE-2025-8358', 3, '2025-09-20 13:32:28'),
(50, 6, NULL, 'out', 1, NULL, 'Sale #SALE-2025-6537', 3, '2025-09-20 13:33:47'),
(51, 6, NULL, 'in', 5, 'qqw', 'wqqq', 3, '2025-09-20 13:35:30'),
(52, 6, NULL, 'out', 3, NULL, 'Sale #SALE-2025-4172', 3, '2025-09-20 13:35:54'),
(53, 1, NULL, 'out', 1, NULL, 'Sale #SALE-2025-8831', 1, '2025-09-20 13:49:40'),
(54, 12, NULL, 'in', 50, NULL, 'Initial Stock', 1, '2025-09-21 16:27:35'),
(55, 12, NULL, 'out', 27, NULL, 'Sale #SALE-2025-8640', 2, '2025-09-21 16:33:09'),
(56, 12, NULL, 'in', 70, '', 'restock', 1, '2025-09-21 16:39:24'),
(57, 12, NULL, 'out', 80, NULL, 'Sale #SALE-2025-5838', 3, '2025-09-21 16:40:50'),
(58, 12, NULL, 'in', 80, '', 'stock out', 3, '2025-09-21 16:42:18'),
(60, 14, NULL, 'in', 50, NULL, 'Initial Stock', 1, '2025-09-24 13:47:41'),
(61, 14, NULL, 'out', 27, NULL, 'Sale #SALE-2025-0432', 1, '2025-09-24 13:48:21'),
(62, 14, NULL, 'out', 3, '', 'sira ang item', 2, '2025-09-24 15:09:08'),
(63, 6, NULL, 'out', 1, NULL, 'Sale #SALE-2025-2314', 2, '2025-09-24 15:18:50'),
(65, 6, NULL, 'in', 10, '', 'stock in', 1, '2025-09-24 16:40:22'),
(66, 6, NULL, 'out', 2, '', 'nasira', 1, '2025-09-24 16:41:11'),
(67, 14, NULL, 'out', 5, NULL, 'Sale #SALE-2025-4909', 1, '2025-09-24 16:43:20'),
(68, 16, NULL, 'in', 50, NULL, 'Initial Stock', 1, '2025-09-25 05:33:28'),
(69, 17, NULL, 'in', 50, NULL, 'Initial Stock', 1, '2025-09-25 05:34:27'),
(70, 18, NULL, 'in', 60, NULL, 'Initial Stock', 1, '2025-09-25 05:36:03'),
(71, 19, NULL, 'in', 10, NULL, 'Initial Stock', 3, '2025-09-25 07:07:19'),
(72, 20, NULL, 'in', 50, NULL, 'Initial Stock', 1, '2025-09-25 08:55:59'),
(73, 21, NULL, 'in', 50, NULL, 'Initial Stock', 3, '2025-09-25 08:57:58'),
(74, 21, NULL, 'out', 30, NULL, 'Sale #SALE-2025-2297', 3, '2025-09-25 08:58:42'),
(75, 21, NULL, 'out', 10, NULL, 'Sale #SALE-2025-1860', 3, '2025-09-25 09:02:07'),
(76, 21, NULL, 'out', 10, NULL, 'Sale #SALE-2025-6685', 3, '2025-09-25 09:02:56'),
(77, 21, NULL, 'in', 50, '', 'restock', 3, '2025-09-25 09:04:15'),
(78, 17, NULL, 'out', 2, NULL, 'Sale #SALE-2025-3695', 1, '2025-09-25 13:27:46'),
(79, 22, NULL, 'in', 100, NULL, 'Initial Stock', 1, '2025-09-26 13:05:19'),
(80, 23, NULL, 'in', 50, NULL, 'Initial Stock', 1, '2025-09-26 13:07:09'),
(81, 24, NULL, 'in', 50, NULL, 'Initial Stock', 1, '2025-09-26 13:11:34'),
(82, 25, NULL, 'in', 100, NULL, 'Initial Stock', 1, '2025-09-26 13:13:10'),
(83, 25, NULL, 'out', 30, NULL, 'Sale #SALE-2025-9129', 1, '2025-09-26 13:14:04'),
(84, 25, NULL, 'out', 25, NULL, 'Sale #SALE-2025-6528', 1, '2025-09-26 13:16:57'),
(85, 22, NULL, 'out', 75, NULL, 'Sale #SALE-2025-9583', 1, '2025-09-26 13:18:15'),
(86, 26, 1, 'in', 17, NULL, 'Initial Stock', 1, '2025-09-26 17:43:40'),
(87, 26, 2, 'in', 10, NULL, 'Initial Stock', 1, '2025-09-26 17:43:40'),
(88, 26, 2, 'out', 7, NULL, 'Sale #SALE-2025-7553', 1, '2025-09-26 17:44:29'),
(89, 26, 2, 'out', 1, NULL, 'Sale #SALE-2025-5851', 1, '2025-09-26 17:45:21'),
(90, 26, 1, 'out', 14, NULL, 'Sale #SALE-2025-7588', 1, '2025-09-26 17:46:24'),
(91, 26, 1, 'out', 1, NULL, 'Sale #SALE-2025-0695', 1, '2025-09-26 17:50:43'),
(92, 26, 2, 'out', 1, 'xZxz', 'zxz', 1, '2025-09-26 18:01:19'),
(93, 26, 1, 'out', 1, 'sasdsa', 'asdas', 1, '2025-09-26 18:02:04'),
(94, 26, 1, 'out', 1, NULL, 'Sale #SALE-2025-0159', 1, '2025-09-26 18:04:27'),
(95, 26, 2, 'out', 1, 'sdasdas', 'sadassdsa', 1, '2025-09-26 18:05:26'),
(96, 26, 2, 'in', 12, 'aasdas', 'dsad', 1, '2025-09-26 18:06:19'),
(97, 26, 2, 'out', 8, NULL, 'Sale #SALE-2025-7773', 1, '2025-09-26 18:06:33'),
(98, 26, 2, 'out', 1, NULL, 'Sale #SALE-2025-7750', 3, '2025-09-26 18:10:27'),
(99, 27, 3, 'in', 50, NULL, 'Initial Stock', 3, '2025-09-26 22:49:10'),
(100, 28, 4, 'in', 25, NULL, 'Initial Stock', 1, '2025-09-26 22:53:49'),
(101, 29, 5, 'in', 15, NULL, 'Initial Stock', 1, '2025-09-26 22:55:44'),
(102, 30, 6, 'in', 20, NULL, 'Initial Stock', 1, '2025-09-26 23:02:34'),
(103, 30, 7, 'in', 20, NULL, 'Initial Stock', 1, '2025-09-26 23:02:34'),
(104, 30, 8, 'in', 20, NULL, 'Initial Stock', 1, '2025-09-26 23:02:34'),
(105, 26, 1, 'in', 7, '', 'restock', 1, '2025-09-26 23:04:31'),
(106, 29, 10, 'in', 10, '', 'restock', 1, '2025-09-26 23:06:24'),
(107, 29, 9, 'in', 10, '', 'restock', 1, '2025-09-26 23:06:47'),
(108, 31, 11, 'in', 25, NULL, 'Initial Stock', 3, '2025-09-27 01:11:21'),
(109, 32, 12, 'in', 50, NULL, 'Initial Stock', 1, '2025-09-27 02:43:19'),
(110, 32, 12, 'out', 33, NULL, 'Sale #SALE-2025-6208', 1, '2025-09-27 02:45:11'),
(111, 28, 4, 'out', 10, NULL, 'Sale #SALE-2025-3363', 1, '2025-09-27 05:41:26');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `supplier_name`, `contact_person`, `phone`, `email`, `address`, `status`, `created_at`) VALUES
(1, 'ABC Hardware Supply', 'John Doe', '09171234567', 'john@abc.com', '', 'active', '2025-08-12 20:04:21'),
(2, 'XYZ Tools Inc', 'Jane Smith', '09187654321', 'jane@xyz.com', NULL, 'active', '2025-08-12 20:04:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','manager','staff') NOT NULL DEFAULT 'staff',
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `full_name`, `role`, `email`, `phone`, `status`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'System Administrator1q', 'admin', 'mbtorres15sys@gmail.com', '', 'active', '2025-08-12 20:04:21'),
(2, 'manager', '0795151defba7a4b5dfa89170de46277', 'Store Manager', 'manager', 'manager@mbtorres.com', '', 'active', '2025-08-12 20:04:21'),
(3, 'staff1', 'de9bf5643eabf80f4a56fda3bbb84483', 'Sales Staff', 'staff', 'staff@mbtorres.com', '', 'inactive', '2025-08-12 20:04:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action_type` (`action_type`),
  ADD KEY `idx_table_name` (`table_name`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `email_notifications`
--
ALTER TABLE `email_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `price_history`
--
ALTER TABLE `price_history`
  ADD PRIMARY KEY (`history_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `product_code` (`product_code`);

--
-- Indexes for table `product_notifications`
--
ALTER TABLE `product_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_type` (`product_id`,`notification_type`),
  ADD KEY `idx_sent_at` (`sent_at`);

--
-- Indexes for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD PRIMARY KEY (`spec_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD UNIQUE KEY `sale_number` (`sale_number`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `spec_id` (`spec_id`);

--
-- Indexes for table `specification_notifications`
--
ALTER TABLE `specification_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_spec_type` (`spec_id`,`notification_type`),
  ADD KEY `idx_sent_at` (`sent_at`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`movement_id`),
  ADD KEY `spec_id` (`spec_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=325;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `email_notifications`
--
ALTER TABLE `email_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `price_history`
--
ALTER TABLE `price_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `product_notifications`
--
ALTER TABLE `product_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `product_specifications`
--
ALTER TABLE `product_specifications`
  MODIFY `spec_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `specification_notifications`
--
ALTER TABLE `specification_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `movement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD CONSTRAINT `product_specifications_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

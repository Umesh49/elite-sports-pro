-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2025 at 06:46 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--  
-- Database: `sportsgear_pro`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `log_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(50) NOT NULL,
  `brand_slug` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brand_id`, `brand_name`, `brand_slug`, `description`, `created_at`) VALUES
(1, 'Wilson', 'wilson', 'Champion\'s Choice Since 1913', '2025-11-11 18:05:48'),
(2, 'Nike', 'nike', 'Just Do It - Athletic Excellence', '2025-11-11 18:05:48'),
(3, 'Babolat', 'babolat', 'Premium tennis equipment', '2025-11-11 18:05:48'),
(4, 'Manduka', 'manduka', 'Premium yoga and fitness', '2025-11-11 18:05:48'),
(5, 'Garmin', 'garmin', 'GPS and fitness technology', '2025-11-11 18:05:48'),
(6, 'TRX', 'trx', 'Suspension training systems', '2025-11-11 18:05:48'),
(7, 'Yonex', 'yonex', 'Badminton excellence', '2025-11-11 18:05:48'),
(8, 'Titleist', 'titleist', 'Premium golf equipment', '2025-11-11 18:05:48');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `selected_size` varchar(50) DEFAULT NULL,
  `selected_color` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `category_slug` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_slug`, `description`, `created_at`) VALUES
(1, 'Basketball', 'basketball', 'Basketball equipment and accessories', '2025-11-11 18:05:48'),
(2, 'Running', 'running', 'Running shoes and gear', '2025-11-11 18:05:48'),
(3, 'Tennis', 'tennis', 'Tennis rackets and accessories', '2025-11-11 18:05:48'),
(4, 'Gym & Fitness', 'gym-fitness', 'Gym equipment and fitness gear', '2025-11-11 18:05:48'),
(5, 'Sports Tech', 'sports-tech', 'Sports technology and wearables', '2025-11-11 18:05:48'),
(6, 'Badminton', 'badminton', 'Badminton rackets and equipment', '2025-11-11 18:05:48'),
(7, 'Golf', 'golf', 'Golf balls and equipment', '2025-11-11 18:05:48');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`message_id`, `first_name`, `last_name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'John', 'Doe', 'johndoe@gmail.com', '0123456789', 'Order Inquiry', 'Where is my order?', 'new', '2025-11-15 17:30:44');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `subscriber_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`subscriber_id`, `email`, `subscribed_at`) VALUES
(4, 'johndoe@gmail.com', '2025-11-12 18:06:13');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_number` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `shipping_address` text NOT NULL,
  `shipping_city` varchar(100) DEFAULT NULL,
  `shipping_state` varchar(100) DEFAULT NULL,
  `shipping_zip` varchar(20) DEFAULT NULL,
  `shipping_method` varchar(50) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `tax` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_number`, `first_name`, `last_name`, `email`, `phone`, `shipping_address`, `shipping_city`, `shipping_state`, `shipping_zip`, `shipping_method`, `payment_method`, `subtotal`, `shipping_cost`, `tax`, `total`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'ORD-20251112-EC554D', 'John', 'Doe', 'johndoe@gmail.com', '0123456789', 'ABC Street', 'London', 'England', 'EC1A 1BB', 'Standard', 'PayPal', 1559.88, 0.00, 311.98, 1871.86, 'confirmed', '2025-11-12 16:17:18', '2025-11-12 17:40:43'),
(2, 1, 'ORD-20251112-7B467A', 'John', 'Doe', 'johndoe@gmail.com', '0123456789', 'ABC Street', 'London', 'England', 'EC1A 1BB', 'Standard', 'Credit Card', 1199.98, 0.00, 240.00, 1439.98, 'delivered', '2025-11-12 16:23:19', '2025-11-12 17:52:39'),
(3, 4, 'ORD-20251112-B9AD67', 'John', 'Doe', 'johndoe@gmail.com', '0123456789', 'ABC Street', 'London', 'England', 'EC1A 1BB', 'Express', 'Apple Pay', 179.98, 0.00, 36.00, 215.98, 'shipped', '2025-11-12 18:07:07', '2025-11-12 18:07:46');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL,
  `selected_size` varchar(50) DEFAULT NULL,
  `selected_color` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `product_name`, `quantity`, `selected_size`, `selected_color`, `price`, `total`) VALUES
(1, 1, 5, 'Garmin Forerunner 945 GPS Watch', 2, '', '', 599.99, 1199.98),
(2, 1, 6, 'TRX HOME2 Suspension Trainer System', 2, '', '', 179.95, 359.90),
(3, 2, 5, 'Garmin Forerunner 945 GPS Watch', 2, '', '', 599.99, 1199.98),
(4, 3, 1, 'Wilson Evolution Game Basketball', 1, 'youth', '#E87722', 49.99, 49.99),
(5, 3, 2, 'Nike Air Zoom Pegasus Trail 4', 1, '', '', 129.99, 129.99);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `full_description` longtext DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `compare_price` decimal(10,2) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `low_stock_alert` int(11) DEFAULT 10,
  `main_image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_new` tinyint(1) DEFAULT 0,
  `is_on_sale` tinyint(1) DEFAULT 0,
  `status` enum('published','draft') DEFAULT 'published',
  `rating` decimal(3,2) DEFAULT 0.00,
  `review_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `slug`, `description`, `full_description`, `category_id`, `brand_id`, `price`, `compare_price`, `sku`, `stock_quantity`, `low_stock_alert`, `main_image`, `is_featured`, `is_new`, `is_on_sale`, `status`, `rating`, `review_count`, `created_at`, `updated_at`) VALUES
(1, 'Wilson Evolution Game Basketball', 'wilson-evolution-basketball', 'Official size and weight basketball perfect for indoor and outdoor play. Features premium composite leather construction for superior grip and durability.', 'Experience professional-grade performance with our Pro Basketball. Crafted with premium composite leather, this official-size basketball delivers exceptional grip and control in all playing conditions. Whether you\'re practicing your jump shot or competing in intense games, this ball provides consistent bounce and durability. The deep channel design ensures superior handling, while the moisture-wicking surface maintains optimal grip even during intense play. Perfect for indoor courts and suitable for outdoor use, this basketball is built to withstand rigorous training sessions and competitive play.', 1, 1, 49.99, NULL, 'WIL-BASK-001', 44, 10, 'images/wilson-basketball.png', 1, 1, 0, 'published', 4.50, 127, '2025-11-11 18:05:48', '2025-11-15 17:09:38'),
(2, 'Nike Air Zoom Pegasus Trail 4', 'nike-air-zoom-pegasus-trail-4', 'Premium trail running shoes with responsive cushioning and durable traction for all-terrain performance.', 'The Nike Air Zoom Pegasus Trail 4 delivers responsive cushioning and durable traction for confident strides on rocky trails. React foam midsole with dual Zoom Air units provides soft, springy cushioning. Rugged outsole with multi-directional lugs ensures grip on varied terrain. Water-resistant upper keeps your feet dry in wet conditions.', 2, 2, 129.99, 162.49, 'NIKE-RUN-001', 7, 10, 'images/nike-shoes.jpg', 1, 0, 1, 'published', 4.70, 89, '2025-11-11 18:05:48', '2025-11-15 17:09:32'),
(3, 'Babolat Pure Drive Tennis Racket', 'babolat-pure-drive-tennis-racket', 'Professional-grade tennis racket with exceptional power and control for competitive players.', 'The Babolat Pure Drive is designed for players seeking explosive power combined with surgical precision. Features FSI Power technology for increased ball contact and enhanced feel. Cortex Pure Feel technology minimizes vibration for comfortable play. Elliptic beam geometry provides a larger sweet spot for consistent performance.', 3, 3, 189.99, NULL, 'BAB-TEN-001', 32, 10, 'images/tennis-racket.webp', 0, 0, 0, 'published', 4.60, 64, '2025-11-11 18:05:48', '2025-11-14 17:47:02'),
(4, 'Manduka PRO Eco Yoga Mat', 'manduka-pro-eco-yoga-mat', 'Premium eco-friendly yoga mat with superior cushioning and lifetime guarantee.', 'The Manduka PRO Eco Yoga Mat is crafted from non-Amazon harvested, sustainably sourced tree rubber for the ultimate in eco-friendly performance. High-density cushioning protects joints without compromising stability. Closed-cell surface prevents moisture and bacteria penetration. Ultra-thick 6mm construction for maximum comfort. Available in multiple colors including Purple.', 4, 4, 39.99, NULL, 'MAN-YOG-001', 67, 10, 'images/yoga-mat.jpg', 1, 1, 0, 'published', 4.80, 142, '2025-11-11 18:05:48', '2025-11-15 17:09:27'),
(5, 'Garmin Forerunner 945 GPS Watch', 'garmin-forerunner-945-gps-watch', 'Premium GPS running watch with advanced training metrics and performance monitoring.', 'The Garmin Forerunner 945 is a premium GPS running watch that provides comprehensive training and racing tools. Full-color maps guide you through your run. Advanced running dynamics track stride length, vertical oscillation, and ground contact time. VO2 max estimation helps track your fitness progress. Music storage allows streaming from select services.', 5, 5, 599.99, NULL, 'GAR-TECH-001', 24, 10, 'images/smart-watch.jpg', 1, 0, 0, 'published', 4.90, 203, '2025-11-11 18:05:48', '2025-11-14 17:47:02'),
(6, 'TRX HOME2 Suspension Trainer System', 'trx-home2-suspension-trainer', 'Complete suspension training system for total-body workouts at home or on the go.', 'The TRX HOME2 System delivers a total-body workout using your own bodyweight. Includes suspension trainer, mesh carry bag, door anchor, and workout guide. Adjustable straps accommodate all fitness levels. Durable construction supports up to 350 pounds. Compact design perfect for home gyms and travel.', 4, 6, 179.95, NULL, 'TRX-FIT-001', 13, 10, 'images/trainer-mex.jpg', 0, 0, 0, 'published', 4.70, 98, '2025-11-11 18:05:48', '2025-11-14 17:47:02'),
(7, 'Yonex Astrox 99 Badminton Racket', 'yonex-astrox-99-badminton-racket', 'Professional badminton racket with rotational generator system for powerful smashes.', 'The Yonex Astrox 99 features the revolutionary Rotational Generator System that distributes weight throughout the frame for maximum smash power. Namd graphite material in the shaft stores and releases energy efficiently. Slim shaft design reduces air resistance for faster swings. Isometric head shape expands the sweet spot for consistent performance.', 6, 7, 212.49, 249.99, 'YON-BAD-001', 5, 10, 'images/racket.jpg', 0, 0, 1, 'published', 4.50, 37, '2025-11-11 18:05:48', '2025-11-14 17:47:02'),
(8, 'Titleist Pro V1 Golf Balls (Dozen)', 'titleist-pro-v1-golf-balls-dozen', 'Tour-proven golf balls delivering exceptional distance, consistent flight, and soft feel.', 'Titleist Pro V1 golf balls feature a soft compression core for longer distance on all shots. Innovative ionomeric casing layer delivers fast ball speed. Urethane elastomer cover system provides Drop-and-Stop greenside control. Spherically-tiled 388 tetrahedral dimple design for consistent flight. Trusted by more tour professionals than any other ball.', 7, 8, 89.99, NULL, 'TIT-GLF-001', 22, 10, 'images/golf-ball.jpg', 0, 0, 0, 'published', 4.60, 156, '2025-11-11 18:05:48', '2025-11-14 17:47:02');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `image_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `image_url`, `image_order`) VALUES
(1, 1, 'images/wilson-basketball.png', 1),
(2, 1, 'images/wilson-basketball.png', 2),
(3, 1, 'images/wilson-basketball.png', 3),
(4, 2, 'images/nike-shoes.jpg', 1),
(5, 3, 'images/tennis-racket.webp', 1),
(6, 4, 'images/yoga-mat.jpg', 1),
(7, 5, 'images/smart-watch.jpg', 1),
(8, 6, 'images/trainer-mex.jpg', 1),
(9, 7, 'images/racket.jpg', 1),
(10, 8, 'images/golf-ball.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_specifications`
--

CREATE TABLE `product_specifications` (
  `spec_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `spec_name` varchar(100) NOT NULL,
  `spec_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_specifications`
--

INSERT INTO `product_specifications` (`spec_id`, `product_id`, `spec_name`, `spec_value`) VALUES
(1, 1, 'Size', 'Official (29.5\" circumference)'),
(2, 1, 'Material', 'Premium Composite Leather'),
(3, 1, 'Weight', '22 oz (624g)'),
(4, 1, 'Recommended Use', 'Indoor/Outdoor'),
(5, 1, 'Age Group', 'Adult (15+)'),
(6, 1, 'Warranty', '1 Year Manufacturer Warranty'),
(7, 1, 'Country of Origin', 'USA');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `variant_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_type` enum('size','color','other') NOT NULL,
  `variant_name` varchar(50) NOT NULL,
  `variant_value` varchar(100) NOT NULL,
  `additional_price` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`variant_id`, `product_id`, `variant_type`, `variant_name`, `variant_value`, `additional_price`) VALUES
(1, 1, 'size', 'Youth', 'youth', 0.00),
(2, 1, 'size', 'Official', 'official', 0.00),
(3, 1, 'color', 'Orange', '#E87722', 0.00),
(4, 1, 'color', 'Brown', '#8B4513', 0.00),
(5, 1, 'color', 'Black', '#2C2C2C', 0.00),
(6, 4, 'color', 'Purple', '#9B59B6', 0.00),
(7, 4, 'color', 'Black', '#000000', 0.00),
(8, 4, 'color', 'Blue', '#3498DB', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_role` varchar(100) DEFAULT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `product_id`, `user_id`, `user_name`, `user_role`, `rating`, `review_text`, `created_at`) VALUES
(1, 1, NULL, 'Dylan Lopez', 'College Basketball Player', 5, 'This Wilson basketball feels exactly like the ones we use in college games. The texture and weight distribution are spot-on for serious training sessions.', '2025-11-11 18:05:48'),
(2, 1, NULL, 'Keisha Williams', 'Community League Player', 4, 'Bought this for outdoor courts and it\'s held up amazingly well after 6 months. The grip doesn\'t fade even when the court gets dusty. Worth every dollar!', '2025-11-11 18:05:48'),
(3, 2, NULL, 'Elena Johnson', 'Marathon Runner', 5, 'The Nike shoes I bought here helped me crush my personal record at the marathon! The GPS tracking on my Garmin watch was incredibly accurate throughout the race.', '2025-11-11 18:05:48'),
(4, 3, NULL, 'Marcus Rodriguez', 'Tennis Instructor', 5, 'As a tennis instructor, I\'m very particular about equipment quality. The Babolat racket I purchased here has exceptional balance and power. My students notice the difference!', '2025-11-11 18:05:48'),
(5, 6, NULL, 'Zoe Chen', 'Personal Trainer', 5, 'My TRX suspension trainer has completely transformed my home workouts. The build quality is professional-grade and it\'s perfect for small spaces. Best investment I\'ve made!', '2025-11-11 18:05:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `password`, `phone`, `is_admin`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'User', 'admin@sportsgear.com', '$2y$10$L3bkirz5I2ddQ2WrDN07fOQm8xd34fyslsm/NgvB5mGvhVAZe7Ncm', NULL, 1, '2025-11-11 18:05:48', '2025-11-11 18:43:12'),
(4, 'John', 'Doe', 'johndoe@gmail.com', '$2y$10$GGv5bUwJQvXOXGRvb1T58eBsgsQuUxQ1DcZXRlGjkuJWXWC8/onnu', NULL, 0, '2025-11-12 18:06:13', '2025-11-12 18:06:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`),
  ADD UNIQUE KEY `brand_slug` (`brand_slug`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_session` (`session_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_slug` (`category_slug`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`subscriber_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_order_number` (`order_number`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_brand` (`brand_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD PRIMARY KEY (`spec_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`variant_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `subscriber_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `product_specifications`
--
ALTER TABLE `product_specifications`
  MODIFY `spec_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `variant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`cart_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`brand_id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD CONSTRAINT `product_specifications_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

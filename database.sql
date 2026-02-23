-- Database: handicraft_store

CREATE DATABASE IF NOT EXISTS handicraft_store;
USE handicraft_store;


-- Table structure for table `users`

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL, -- Storing plain text as per demo request, but should be hashed in production
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

-- Dumping data for table `users`

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Prajwol Shrestha', 'admin@example.com', 'password123', 'admin'),
(2, 'John Doe', 'customer@example.com', 'password123', 'customer');


-- Table structure for table `products`

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `metal_type` varchar(100) DEFAULT 'Mixed',
  `size` varchar(50) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `images` text, -- JSON array of image URLs
  `featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

-- Dumping data for table `products`

INSERT INTO `products` (`name`, `description`, `price`, `category`, `metal_type`, `size`, `weight`, `stock`, `images`, `featured`) VALUES
('Antique Buddha Statue', 'Hand-carved copper Buddha statue with gold plating. excellent craftsmanship from Patan.', 15000.00, 'Statues', 'Copper', '12 inches', '2.5 kg', 5, '["https://placehold.co/600x600?text=Buddha+Statue"]', 1),
('Singing Bowl Set', 'Traditional 7-metal singing bowl for meditation and healing.', 4500.00, 'Singing Bowls', 'Mixed', '8 inches', '1.2 kg', 10, '["https://placehold.co/600x600?text=Singing+Bowl"]', 1),
('Green Tara Statue', 'Exquisite Green Tara statue with turquoise inlays.', 22000.00, 'Statues', 'Brass', '15 inches', '3.0 kg', 3, '["https://placehold.co/600x600?text=Green+Tara"]', 0),
('Ritual Vajra (Dorje)', 'Brass Vajra used for ritual ceremonies.', 2500.00, 'Ritual Items', 'Brass', '6 inches', '0.4 kg', 20, '["https://placehold.co/600x600?text=Vajra"]', 0);


-- Table structure for table `orders`

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `shipping_address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Confirmed','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `payment_status` varchar(50) DEFAULT 'Unpaid',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
);

-- --------------------------------------------------------

-- Table structure for table `order_items`

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL, -- Storing snapshot
  `price` decimal(10,2) NOT NULL, -- Storing snapshot
  `quantity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
);

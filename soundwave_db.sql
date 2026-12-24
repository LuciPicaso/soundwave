-- SoundWave / PM.05. Select an empty database before import.
SET NAMES utf8mb4;

CREATE TABLE `access_rights` (
  `id_access_rights` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id_access_rights`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `categories` (
  `id_category` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id_category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `positions` (
  `id_position` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id_position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `personal` (
  `id_personal` int(11) NOT NULL AUTO_INCREMENT,
  `id_position` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  PRIMARY KEY (`id_personal`),
  KEY `id_position` (`id_position`),
  CONSTRAINT `personal_ibfk_1` FOREIGN KEY (`id_position`) REFERENCES `positions` (`id_position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `users` (
  `id_users` int(11) NOT NULL AUTO_INCREMENT,
  `id_access_rights` int(11) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `login` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `email` varchar(254) DEFAULT NULL,
  PRIMARY KEY (`id_users`),
  UNIQUE KEY `phone` (`phone`),
  UNIQUE KEY `uq_users_login` (`login`),
  KEY `id_access_rights` (`id_access_rights`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_access_rights`) REFERENCES `access_rights` (`id_access_rights`),
  CONSTRAINT `chk_user_profile` CHECK (`login` is null and `full_name` is null and `email` is null or `login` is not null and `full_name` is not null and `email` is not null and char_length(trim(`login`)) >= 3 and char_length(trim(`full_name`)) > 0 and char_length(trim(`email`)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `products` (
  `id_product` int(11) NOT NULL AUTO_INCREMENT,
  `id_category` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `archived_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_product`),
  KEY `id_category` (`id_category`),
  KEY `idx_catalog` (`archived_at`,`id_category`,`id_product`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`),
  CONSTRAINT `chk_product_price` CHECK (`price` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `feedback` (
  `id_feedback` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_feedback`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `shopping_cart` (
  `id_shopping_cart` int(11) NOT NULL AUTO_INCREMENT,
  `id_users` int(11) NOT NULL,
  `id_product` int(11) NOT NULL,
  `count` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_shopping_cart`),
  UNIQUE KEY `uq_cart_product` (`id_users`,`id_product`),
  KEY `id_users` (`id_users`),
  KEY `id_product` (`id_product`),
  CONSTRAINT `shopping_cart_ibfk_1` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`),
  CONSTRAINT `shopping_cart_ibfk_2` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`),
  CONSTRAINT `chk_cart_count` CHECK (`count` between 1 and 99)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `orders` (
  `id_order` int(11) NOT NULL AUTO_INCREMENT,
  `id_users` int(11) NOT NULL,
  `id_personal` int(11) DEFAULT NULL,
  `id_shopping_cart` int(11) DEFAULT NULL,
  `delivery_address` varchar(255) DEFAULT NULL,
  `order_status` varchar(50) NOT NULL DEFAULT 'new',
  `created_at` datetime DEFAULT current_timestamp(),
  `delivery` enum('pickup','courier') NOT NULL DEFAULT 'pickup',
  `payment` enum('cash','card') NOT NULL DEFAULT 'cash',
  PRIMARY KEY (`id_order`),
  KEY `id_users` (`id_users`),
  KEY `id_personal` (`id_personal`),
  KEY `id_shopping_cart` (`id_shopping_cart`),
  KEY `idx_order_owner` (`id_users`,`id_order`),
  KEY `idx_order_status` (`order_status`,`id_order`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`),
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`),
  CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`id_shopping_cart`) REFERENCES `shopping_cart` (`id_shopping_cart`),
  CONSTRAINT `chk_order_status` CHECK (`order_status` in ('new','processing','completed','cancelled'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `order_items` (
  `id_order` int(11) NOT NULL,
  `id_product` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` between 1 and 99),
  `unit_price` decimal(10,2) NOT NULL CHECK (`unit_price` > 0),
  PRIMARY KEY (`id_order`,`id_product`),
  KEY `id_product` (`id_product`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`),
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO access_rights (id_access_rights,name) VALUES (1,'ADMIN'),(2,'USER');
INSERT INTO categories (id_category,name) VALUES
(1,'Гитары'),(2,'Клавишные'),(3,'Ударные'),(4,'Микрофоны'),(5,'Аудиооборудование'),(6,'Аксессуары');
INSERT INTO products (id_product,id_category,name,price,image) VALUES
(1,1,'IBANEZ GRX70QA-TRB',24990,'product-guitar.png'),
(2,2,'ROLAND F701-WH',89990,'product-piano.png'),
(3,2,'YAMAHA MX49',74990,'category-synth.png'),
(4,3,'Electronic Drum Kit',45990,'category-drums.png'),
(5,6,'Quadrosticks 5A',790,'product-sticks.png');

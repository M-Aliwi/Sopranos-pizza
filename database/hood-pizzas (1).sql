-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2025 at 05:40 AM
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
-- Database: `hood-pizzas`
--
CREATE DATABASE IF NOT EXISTS `hood-pizzas` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hood-pizzas`;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`, `image`) VALUES
(10, 'Meat Pizzas', '/images/meat-category.jpg'),
(11, 'Veggie Pizzas', '/images/veggie-category.jpg'),
(12, 'Fish Pizzas', '/images/fish-category.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `doctrine_migration_versions`
--

CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20250327040238', '2025-03-27 05:12:09', 343);

-- --------------------------------------------------------

--
-- Table structure for table `messenger_messages`
--

CREATE TABLE `messenger_messages` (
  `id` bigint(20) NOT NULL,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `available_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `delivered_at` datetime DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `postcode` varchar(255) NOT NULL,
  `street` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `total` double NOT NULL,
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`id`, `user_id`, `first_name`, `last_name`, `email`, `postcode`, `street`, `phone`, `total`, `created_at`) VALUES
(1, 1, '123', '123', '123@gasg', '123', '123', '123', 71.122, '2025-03-27 05:32:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `pizza_id` int(11) NOT NULL,
  `size_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_item`
--

INSERT INTO `order_item` (`id`, `order_id`, `pizza_id`, `size_id`, `quantity`, `price`) VALUES
(1, 1, 14, 2, 2, 19.99),
(2, 1, 22, 1, 1, 15.192),
(3, 1, 26, 2, 1, 15.95);

-- --------------------------------------------------------

--
-- Table structure for table `pizza`
--

CREATE TABLE `pizza` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pizza`
--

INSERT INTO `pizza` (`id`, `category_id`, `name`, `description`, `image`, `price`) VALUES
(14, 10, 'BBQ Meatlovers pizza', 'BBQ saus, chorizo, ham (kalkoen), pepperoni, mozzarella, peterselie en knoflookolie op de rand.', 'BBQ_meat_lovers-7717.jpg', 19.99),
(15, 10, 'Brooklyn Style pizza', 'Tomatensaus, 3 soorten kaas, mozzarella, cheddar, Goudse en pepperoni. Met knoflookolie op de rand van de pizza.', 'Brooklyn_Style-7712.jpg', 19.99),
(16, 10, 'East Side Shoarma pizza', 'Tomatensaus, mozzarella, shoarma (100% kip), extra mozzarella. Met een swirl van knoflooksaus en knoflookolie op de rand.', 'East_side_shoarma-7719.jpg', 19.99),
(17, 10, 'Double Pepperoni pizza', 'Tomatensaus, mozzarella, pepperoni, nog meer pepperoni en extra mozzarella. Met knoflookolie op de rand.', 'double_pepperoni-7720.jpg', 19.99),
(18, 10, 'Salami', 'New Yorker Basic pizza met tomatensaus, mozzarella, runder salami en knoflookolie op de rand.', 'Brooklyn_Style-7712.jpg', 19.99),
(19, 10, 'Downtown Döner pizza', 'Tomatensaus, mozzarella, rode ui, krokante döner (halal), knoflooksaus en knoflookolie op de rand. TIP! klik op aanpassen en voeg de sriracha swirl toe.', 'doner-9540.jpg', 19.99),
(20, 10, 'Mexican Hot & Spicy pizza', 'Tomatensaus, mozzarella, jalapeño peper, pepperoni, rode ui en paprika. Met knoflookolie op de rand.', 'mexican_hot__spicey-7726.jpg', 19.99),
(21, 11, 'Caprese pizza', 'Tomatensaus, mozzarella, cherry tomaat, buffel mozzarella, swirl van pesto en knoflookolie op de rand.', 'Caprese-9592.png', 15.99),
(22, 11, 'Zwarte Truffel pizza', 'Tomatensaus, mozzarella, champignons, parmezaan flakes, truffeltapenade, peterselie en knoflookolie op de rand.', 'Zwarte_Truffel_-9591.png', 18.99),
(23, 11, 'Margherita pizza', 'Tomatensaus, mozzarella en met knoflookolie op de rand van de pizza. Tip! Ook lekker met oregano.', 'Margherita-9585.png', 19.99),
(24, 11, '4 Cheese pizza', 'Crème fraîche, mozzarella, cheddar, Goudse kaas en gorgonzola en knoflookolie op de rand.', '4_cheese_-9594.png', 15.99),
(25, 11, 'Californian Veggie pizza', 'Tomatensaus, mozzarella, rode ui, paprika, champignons, olijven en extra mozzarella. Met knoflookolie op de rand.', 'Californian_Veggie_Pizza_-9614.png', 17.50),
(26, 12, 'Tuna Treat pizza', 'Tomatensaus, mozzarella, tonijn, groene olijven, rode ui en knoflookolie op de rand.', 'Tuna_Treat_pizza_-9618.png', 15.95);

-- --------------------------------------------------------

--
-- Table structure for table `pizza_size`
--

CREATE TABLE `pizza_size` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price_multiplier` double NOT NULL,
  `diameter` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pizza_size`
--

INSERT INTO `pizza_size` (`id`, `name`, `price_multiplier`, `diameter`) VALUES
(1, 'Small', 0.8, 25),
(2, 'Medium', 1, 30),
(3, 'Large', 1.2, 35),
(4, 'Extra Large', 1.4, 40);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(180) NOT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT '(DC2Type:json)' CHECK (json_valid(`roles`)),
  `password` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `email`, `roles`, `password`, `first_name`) VALUES
(1, '132@gmail.com', '[]', '$2y$13$OW73wFH2p2DNBGPSEx7fuuOjlxFDmMKIB0YgTHs8FpGKuAY60FYye', '123'),
(2, 'admin@hoodpizzas.com', '[\"ROLE_ADMIN\"]', '$2y$13$8YhAzCWYRr.aDPj2yj7So.0LBnY6DsxiitLMAD7iS4zFAEBzMHQc6', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctrine_migration_versions`
--
ALTER TABLE `doctrine_migration_versions`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_75EA56E0FB7336F0` (`queue_name`),
  ADD KEY `IDX_75EA56E0E3BD61CE` (`available_at`),
  ADD KEY `IDX_75EA56E016BA31DB` (`delivered_at`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_F5299398A76ED395` (`user_id`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_52EA1F098D9F6D38` (`order_id`),
  ADD KEY `IDX_52EA1F09D41D1D42` (`pizza_id`),
  ADD KEY `IDX_52EA1F09498DA827` (`size_id`);

--
-- Indexes for table `pizza`
--
ALTER TABLE `pizza`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_CFDD826F12469DE2` (`category_id`);

--
-- Indexes for table `pizza_size`
--
ALTER TABLE `pizza_size`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_8D93D649E7927C74` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_item`
--
ALTER TABLE `order_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pizza`
--
ALTER TABLE `pizza`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `pizza_size`
--
ALTER TABLE `pizza_size`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `FK_F5299398A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `FK_52EA1F09498DA827` FOREIGN KEY (`size_id`) REFERENCES `pizza_size` (`id`),
  ADD CONSTRAINT `FK_52EA1F098D9F6D38` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`),
  ADD CONSTRAINT `FK_52EA1F09D41D1D42` FOREIGN KEY (`pizza_id`) REFERENCES `pizza` (`id`);

--
-- Constraints for table `pizza`
--
ALTER TABLE `pizza`
  ADD CONSTRAINT `FK_CFDD826F12469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

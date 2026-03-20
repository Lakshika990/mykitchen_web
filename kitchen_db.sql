-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2026 at 05:06 PM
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
-- Database: `kitchen_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `ingredients` text NOT NULL,
  `steps` text NOT NULL,
  `time` varchar(50) NOT NULL,
  `difficulty` varchar(50) NOT NULL,
  `image_url` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`id`, `name`, `ingredients`, `steps`, `time`, `difficulty`, `image_url`, `user_id`, `created_at`) VALUES
(1, 'Spanish Omelette', 'Onion,Potato', 'Slice potatoes and onions,Fry them in olive oil,Add beaten eggs,Cook until golden', '15 min', 'Easy', 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d', NULL, '2026-03-20 14:52:47'),
(2, 'Garlic Tomato Pasta', 'Garlic,Tomato', 'Boil pasta,Saute garlic,Add tomato sauce,Mix pasta with sauce', '25 min', 'Medium', 'https://i.pinimg.com/736x/f6/8f/f4/f68ff44d5f58e8e8743375da6543fca9.jpg', NULL, '2026-03-20 14:52:47'),
(3, 'Veggie Curry', 'Potato,Curry powder', 'Cut vegetables,Cook with curry powder,Add water and simmer,Serve hot', '20 min', 'Easy', 'https://i.pinimg.com/1200x/db/bd/b4/dbbdb4b8a786f423e75f15e023b63819.jpg', NULL, '2026-03-20 14:52:47'),
(4, 'Shakshuka', 'Tomato,Onion', 'Cook onions,Add tomato sauce,Crack eggs into sauce,Cook until eggs set', '30 min', 'Medium', 'https://i.pinimg.com/1200x/94/a1/99/94a199d724da80151a71389355bb52c0.jpg', NULL, '2026-03-20 14:52:47'),
(5, 'Creamy Mac & Veggie Pasta', 'Carrot,Cheddar', 'Cook pasta and drain.,Mix in mashed veggies cheese and milk.,Stir on low heat until creamy.,Add more milk for smoother texture', '25 min', 'Easy', 'https://i.pinimg.com/1200x/5c/21/61/5c2161770d5032a8f65e6c3944ae636f.jpg', NULL, '2026-03-20 14:52:47'),
(6, 'Creamy Oats with Banana', 'Banana,Oats,Milk', 'Cook oats with milk until soft.,Stir in mashed banana and cinnamon.', '10 min', 'Easy', 'https://i.pinimg.com/736x/43/c8/97/43c8973b1ff425d3b72c4e0491953435.jpg', NULL, '2026-03-20 14:52:47'),
(7, 'Fish Curry', 'Fish,Curry powder,Onion', 'Marinate fish with spices,Cook onions until golden,Add curry powder and water,Add fish and simmer', '30 min', 'Medium', 'https://i.pinimg.com/736x/f6/e8/31/f6e8316a80c7e683ebf9aa2abba7f101.jpg', NULL, '2026-03-20 14:52:47'),
(8, 'Cheesy Potato Bake', 'Potato,Cheddar,Milk', 'Slice potatoes thinly,Layer with cheese and milk,Bake until golden,Let rest before serving', '45 min', 'Medium', 'https://i.pinimg.com/1200x/6b/91/68/6b9168eb8cb2f8ba78acebbf9abc3c45.jpg', NULL, '2026-03-20 14:52:47'),
(9, 'coconut sambal', 'sdagsyfga', 'eefefef\r\ndfsdfsdf', '23min', 'Easy', 'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea', NULL, '2026-03-20 15:46:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'thimiralakshan', 'ict2023024@as.rjt.ac.lk', '$2y$10$wyxkHVbZbN2yOs9eqaRGn.cw6e74RdBWkHcuHVb1SbMospF0mlbti', '2026-03-20 14:57:26'),
(2, 'sankapala', 'abc123@gmail.com', '$2y$10$Vbkrk3FMXbuU.WSAk.z94.t90kow1i4FHPxOicEu/mnJT2u0G2qi6', '2026-03-20 15:48:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2025 at 09:23 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(256) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `confirmpassword` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `fullname`, `username`, `email`, `password`, `phone`, `confirmpassword`) VALUES
(14, 'vivek gauswami', 'vivek18', 'vivek18@gmail.com', 'cf8ba810b36b77d15c2ed15f133f7c2c', '7046024733', 'cf8ba810b36b77d15c2ed15f133f7c2c '),
(15, 'vaidehi hariyani', 'vaidehi24', 'vaidehi24@gmail.com', 'd326f96cdb2abb815de30c07aaf0fa94', '7284911413', 'd326f96cdb2abb815de30c07aaf0fa94');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `quantity` int(100) NOT NULL,
  `tot_amt` float NOT NULL,
  `description` varchar(500) NOT NULL,
  `pid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `name`, `price`, `image`, `quantity`, `tot_amt`, `description`, `pid`) VALUES
(56, 5, 'Stylish Black T-Shirt', '300', 'img/cat-item1.jpg', 1, 300, 'Black oversized T-shirt, Made from soft cotton fabric for all-day comfort.', 39),
(63, 10, 'Elegant White Textured Top ', '200', 'img/cat-item2.jpg', 2, 400, 'white textured top,Made from soft, fabric for a comfortable fit.   ', 40),
(64, 10, 'Elegant Beige Cape Coat', '600', 'img/cat-item6.jpg', 1, 600, '  A sophisticated beige cape coat with black detailing, perfect for a chic and polished look.', 42),
(94, 6, ' Chic Pink Co-ord Set', '1000', 'img/cat-item5.jpg', 1, 1000, 'A trendy pink co-ord set relaxed-fit joggers. fashionable streetwear look.', 41),
(95, 6, 'Elegant White Textured Top ', '200', 'img/cat-item2.jpg', 2, 400, 'white textured top,Made from soft, fabric for a comfortable fit.   ', 40);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` enum('pending','complete','reject','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `status`) VALUES
(1, 6, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `ragister`
--

CREATE TABLE `ragister` (
  `id` int(11) NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `confirmpassword` varchar(255) NOT NULL,
  `phone` varchar(10) CHARACTER SET armscii8 COLLATE armscii8_bin NOT NULL,
  `address` varchar(200) NOT NULL,
  `gender` char(7) NOT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ragister`
--

INSERT INTO `ragister` (`id`, `fullname`, `username`, `email`, `password`, `confirmpassword`, `phone`, `address`, `gender`, `image`) VALUES
(6, 'vaidehi hariyani', 'vaidehi_h09', 'vaidehi@gmail.com', '1101', '1101', '7284911413', 'chikhali', 'female', 'uploads/cat-item9.jpg'),
(7, 'John Doe	', 'john_doe.123', 'john.doe@example.com', 'John123', 'John123', '9876543210', '123, Main Street, New York	', 'male', 'uploads/cat-item4.jpg'),
(8, 'miss Johny ', 'miss_jonny.123', 'jonny123@gmail.com', 'jonny123', 'jonny123', '9714392882', '123, Main Street, New York	', 'female', 'img/cat-item2.jpg'),
(9, 'sahdevbhai hariyani', 'dev_123', 'dev123@gmail.com', 'dev3107', 'dev3107', '9723443731', 'murlidhar chok, plot vistar, chikhali', 'male', 'img/cat-item4.jpg'),
(10, 'hirva dodiya', 'hirva_01', 'hirva13@gmail.com', 'yagnik13', 'yagnik13', '1122334455', 'chikhali, murlidhar chok, plot vistar', 'female', 'img/cat-item37.jpg'),
(11, 'yagnik', 'yagnik13', 'yagnikhariyani@gmail.com', 'd12345', 'd12345', '6359438336', 'plot vistar', 'male', '');

-- --------------------------------------------------------

--
-- Table structure for table `store`
--

CREATE TABLE `store` (
  `pid` int(3) NOT NULL,
  `image` varchar(255) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(2000) NOT NULL,
  `qty` varchar(10) NOT NULL,
  `price` int(10) NOT NULL,
  `status` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `store`
--

INSERT INTO `store` (`pid`, `image`, `name`, `description`, `qty`, `price`, `status`) VALUES
(40, 'img/cat-item2.jpg', 'Elegant White Textured Top ', 'white textured top,Made from soft, fabric for a comfortable fit.   ', '2', 200, 'Available'),
(41, 'img/cat-item5.jpg', ' Chic Pink Co-ord Set', 'A trendy pink co-ord set relaxed-fit joggers. fashionable streetwear look.', '1', 1000, 'Available'),
(42, 'img/cat-item6.jpg', 'Elegant Beige Cape Coat', '  A sophisticated beige cape coat with black detailing, perfect for a chic and polished look.', '1', 600, 'Available'),
(43, 'img/cat-item7.jpg', 'Beige Cropped Sweatshirt', 'A stylish cropped sweatshirt with wide sleeves for a casual, relaxed look.', '1', 250, 'Available'),
(44, 'img/cat-item8.jpg', 'Classic Beige Trench Coat', 'A timeless beige trench coat with a relaxed fit, perfect for an elegant and modern look.', '1', 1000, 'Available'),
(45, 'img/cat-item9.jpg', 'Plaid Blazer Set', 'A stylish plaid blazer with a tailored fit, perfect for a chic and sophisticated look.', '1', 1200, 'Available'),
(46, 'img/cat-item10.jpg', 'Boho Linen Flow Dress', 'Boho linen dress with billowy sleeves and a relaxed, flowy fit for effortless style.', '1', 1000, 'Available'),
(47, 'img/cat-item11.jpg', 'Elegant Faux Fur & Leather Jacket', 'Luxurious faux fur and leather jacket with a bold, statement-making design.', '1', 800, 'Available'),
(48, 'img/cat-item12.jpg', 'Midnight Elegance Flowy Dress', 'A stylish black maxi dress with billowy sleeves and a graceful flow, perfect for any occasion.', '2', 1100, 'Available'),
(49, 'img/cat-item13.jpg', 'Chic Casual Denim Set', 'A trendy cropped top paired with high-waisted distressed denim shorts, perfect for a relaxed yet stylish look.', '1', 899, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `usermessage`
--

CREATE TABLE `usermessage` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` text NOT NULL,
  `message` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `usermessage`
--

INSERT INTO `usermessage` (`id`, `name`, `email`, `phone`, `message`) VALUES
(1, 'vaidehi', 'vaidehi@gmail.com', '9723411413', 'Hi'),
(3, 'yagnik hariyani', 'yagnik67@gmail.com', '6359438638', 'yesterday i recieved my product it was really nice!');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `name` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` varchar(2000) NOT NULL,
  `qty` varchar(10) NOT NULL,
  `price` int(10) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pid` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`name`, `image`, `description`, `qty`, `price`, `user_id`, `pid`) VALUES
(' Chic Pink Co-ord Set', 'img/cat-item5.jpg', 'A trendy pink co-ord set relaxed-fit joggers. fashionable streetwear look.', '1', 1000, 6, 41),
('Elegant Beige Cape Coat', 'img/cat-item6.jpg', '  A sophisticated beige cape coat with black detailing, perfect for a chic and polished look.', '1', 600, 6, 42);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `ragister`
--
ALTER TABLE `ragister`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `store`
--
ALTER TABLE `store`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `usermessage`
--
ALTER TABLE `usermessage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ragister`
--
ALTER TABLE `ragister`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `store`
--
ALTER TABLE `store`
  MODIFY `pid` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `usermessage`
--
ALTER TABLE `usermessage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id`) REFERENCES `ragister` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

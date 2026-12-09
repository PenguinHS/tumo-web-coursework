-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Mar 26, 2024 at 06:15 PM
-- Server version: 5.6.35
-- PHP Version: 7.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrant_safaryan_final`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `info` text NOT NULL,
  `image` text NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `info`, `image`, `price`) VALUES
(1, 'Iphone 15 Pro Natural Titanium', 'Introducing the iPhone 15 Pro Natural Titanium: a sleek, durable, and sophisticated smartphone that combines luxury with cutting-edge technology. With its stunning design, advanced camera system, and seamless integration into the Apple ecosystem, it offers a premium mobile experience unlike any other.', 'https://www.aptronixindia.com/media/catalog/product/cache/31f0162e6f7d821d2237f39577122a8a/i/p/iphone_15_pro_natural_titanium_pdp_image_position-1__wwen-removebg-preview.png', 1299),
(2, 'MacBook Pro', '\r\nThe MacBook Pro stands as the pinnacle of Apple\'s laptop lineup, blending power, portability, and premium design seamlessly. With high-performance processors, brilliant Retina displays, and innovative features like the Touch Bar, it empowers professionals and creatives to push boundaries and achieve more. Whether you\'re editing videos, coding software, or simply browsing the web, the MacBook Pro delivers an unparalleled user experience, making it the ultimate choice for those who demand the best from their laptops.', 'https://www.aptronixindia.com/media/catalog/product/cache/31f0162e6f7d821d2237f39577122a8a/s/i/	silver_macbook_pro_14.png', 2699),
(3, 'Apple Watch Ultra', 'Introducing the Apple Watch Ultra, a revolution in wearable technology. Packed with advanced features like enhanced health tracking, ultra-fast performance, and a sleek, futuristic design, it redefines what a smartwatch can do. Stay connected, stay healthy, and stay ahead with the Apple Watch Ultra.', 'https://www.aptronixindia.com/media/catalog/product/cache/31f0162e6f7d821d2237f39577122a8a/t/i/titanium_green_gray_trail_loop_pdp_image_position-1__en-us-removebg-preview_1.png', 799),
(4, 'AirPods Pro', 'Experience unparalleled audio quality with AirPods Pro. These wireless earbuds feature active noise cancellation for immersive sound, a customizable fit for all-day comfort, and water and sweat resistance for active lifestyles. With seamless integration into the Apple ecosystem and easy setup, AirPods Pro deliver an exceptional listening experience wherever you go.', 'https://www.aptronixindia.com/media/catalog/product/cache/31f0162e6f7d821d2237f39577122a8a/m/t/mtjv3_av2-removebg-preview.png', 249),
(5, 'Ipad pro\r\n', 'The iPad Pro redefines what\'s possible with a tablet, combining powerful performance, stunning displays, and versatile capabilities. With its sleek design, intuitive Apple Pencil support, and advanced cameras, it\'s perfect for productivity, creativity, and entertainment on the go. Whether you\'re sketching ideas, editing videos, or multitasking with ease, the iPad Pro sets the standard for modern computing.', 'https://www.aptronixindia.com/media/catalog/product/1/1/11-inch128gbipadprowi-fi-spacegrey.png', 1499),
(6, 'AirPods Max\r\n', 'Introducing AirPods Max, the ultimate listening experience in over-ear headphones. With high-fidelity audio, active noise cancellation, and a luxurious design, they deliver unparalleled sound quality and comfort. Seamlessly integrated with Apple devices, AirPods Max elevate your music, movies, and calls to new heights, wherever you go.', 'https://www.apple.com/v/airpods-max/f/images/overview/hero__gnfk5g59t0qe_xlarge_2x.png', 549);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 13, 2026 at 10:25 AM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 7.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simba`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_cred`
--

CREATE TABLE `admin_cred` (
  `sr_no` int(11) NOT NULL,
  `admin_name` varchar(150) NOT NULL,
  `admin_pass` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_cred`
--

INSERT INTO `admin_cred` (`sr_no`, `admin_name`, `admin_pass`) VALUES
(1, 'sabin', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `price` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `purchase_order_id` varchar(100) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `message` text DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `package_id`, `price`, `status`, `purchase_order_id`, `user_id`, `name`, `email`, `phone`, `message`, `booking_date`) VALUES
(16, 28, 7000, 'paid', 'order_6832072a84de1', 1, 'sabin', 'sabin@gmail.com', '980000001', '', '2025-05-24 17:51:38'),
(17, 26, 9999, 'paid', 'order_6832d31c431cf', 1, 'sabin', 'sabin@gmail.com', '980000001', '', '2025-05-25 08:21:48');

-- --------------------------------------------------------

--
-- Table structure for table `expect`
--

CREATE TABLE `expect` (
  `id` int(11) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `expect`
--

INSERT INTO `expect` (`id`, `icon`, `name`, `description`) VALUES
(8, 'IMG74198.png', 'Jungle Safari', 'Our jungle safari experience in Nepal offers a thrilling opportunity to explore the rich biodiversity of the region. You\'ll venture into observe a variety of wildlife, including elephants, rhinos, and exotic birds in their natural habitat.'),
(11, 'IMG43250.jpg', 'Museums', 'Our tour package includes visits to several fascinating museums that highlight the rich history and culture of the region. Each museum offers unique exhibits, showcasing everything from ancient artifacts to contemporary art.'),
(12, 'IMG28485.png', 'Hiking', 'Our hiking component is designed to give you an immersive experience in nature. You\'ll have the opportunity to explore scenic trails that vary in difficulty, catering to all skill levels. Each hike allows you to enjoy breathtaking views,'),
(13, 'IMG63578.jpg', 'World Heritage Site', ' Our tour package features visits to several UNESCO World Heritage Sites, showcasing the rich cultural and historical heritage of the region. These sites are recognized for their outstanding universal value and preservation of significant cultural or natural landmarks.'),
(15, 'IMG27154.png', 'Biking', 'Our biking activities are designed to offer an exhilarating way to explore the stunning landscapes and vibrant culture of the region. You\'ll have the chance to ride through scenic trails, rural villages, and countryside, providing a unique perspective on the local way of life.'),
(16, 'IMG87087.jpg', 'Boating', 'Our boating activities offer a fantastic way to experience the beauty of the region from a unique perspective. You’ll have the opportunity to explore serene lakes, rivers, or coastal areas, enjoying breathtaking views and the tranquility of the water.');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `price`, `description`, `image`, `status`, `created_at`) VALUES
(26, 'Pokhara', '9999.00', 'Join us for an incredible adventure in Pokhara, a place famous for its breathtaking beauty and vibrant culture. You’ll start with a peaceful boat ride on Phewa Lake, visiting the charming Tal Barahi Temple. Get ready for an early morning hike to Sarangkot, where you can witness a stunning sunrise over the Himalayas. For those who love to cycle, we’ll explore scenic biking routes that take you through picturesque countryside and local villages. You’ll also have the chance to visit fascinating museums that showcase the rich history and art of the region. Don’t forget to stop by the World Peace Pagoda for some amazing panoramic views! With comfortable accommodations, meals, guided tours, and transportation all taken care of, this trip to Pokhara promises to be an unforgettable blend of nature and culture. We can’t wait to share it with you!', 'IMG29579.jpg', 1, '2025-05-24 16:38:33'),
(27, 'Chitwan', '6800.00', 'Embark on an unforgettable adventure in Chitwan, where you’ll explore the wonders of Nepal\'s first national park, a UNESCO World Heritage Site. Experience the thrill of a jungle safari, where you can spot incredible wildlife like one-horned rhinoceroses and Bengal tigers. Enjoy a peaceful canoe ride on the Rapti River, taking in the serene surroundings and watching for crocodiles and birds. You’ll also have the opportunity to visit local museums that showcase the rich culture and history of the Tharu people. Engage with the community, learn about their traditions, and savor authentic local cuisine. With comfortable accommodations, meals, guided tours, and transportation included, this Chitwan package offers a perfect blend of adventure, nature, and culture that you won’t want to miss!', 'IMG45722.jpg', 1, '2025-05-24 16:43:50'),
(28, 'Lumbini', '7000.00', 'Embark on a transformative journey to Lumbini, the birthplace of Lord Buddha and a UNESCO World Heritage Site, where spirituality and history come together. Begin your exploration at the sacred Maya Devi Temple, the exact spot of Buddha’s birth, and marvel at the ancient Ashoka Pillar, a symbol of Emperor Ashoka\'s commitment to Buddhism. Enjoy a leisurely bike ride through the beautifully landscaped Lumbini Garden, where you can take in serene ponds and meditation spots. Visit local museums that showcase the rich history and cultural significance of Buddhism, enhancing your understanding of this spiritual heritage. Discover the diverse Monastic Zone, featuring monasteries built by various countries, each with its unique architectural style. With comfortable accommodations, meals, guided tours, and transportation included, this Lumbini package offers a perfect blend of adventure, culture, and spirituality that you won\'t want to miss!', 'IMG65433.png', 1, '2025-05-24 16:56:10');

-- --------------------------------------------------------

--
-- Table structure for table `package_expects`
--

CREATE TABLE `package_expects` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `expect_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `package_expects`
--

INSERT INTO `package_expects` (`id`, `package_id`, `expect_id`) VALUES
(16, 26, 11),
(17, 26, 12),
(18, 26, 15),
(19, 26, 16),
(20, 27, 8),
(21, 27, 11),
(22, 27, 13),
(23, 27, 16),
(24, 28, 11),
(25, 28, 13),
(26, 28, 15);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `dob` date NOT NULL,
  `address` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `dob`, `address`, `password`, `created_at`) VALUES
(1, 'sabin', 'sabin@gmail.com', '980000001', '2025-04-25', 'lakeside', '$2y$10$VztRXjkFOw3ti/PeqspAFuXDYGxAt7qGoLL6ogYRkowcoDXoJohpm', '2025-04-26 09:31:29'),
(2, 'sabinmgr', 'sabi@gmail.com', '98000000', '2025-04-27', 'kajsda', '$2y$10$CmtwA9mOFiX1QzPkpEGIsOwOsx/i3dW1uQzv3sK3KZQ8Oz9MgIuFC', '2025-04-26 09:34:22'),
(3, 'sabin', 'sab@gmail.com', '98000000', '2025-04-25', 'kajsda', '$2y$10$ubNXoqQmtSrZQ/v16s9CqOeDIXZs.FJYF4MRMgkPzN91/W6DHAahu', '2025-04-26 09:36:05'),
(4, 'sabin', 'sa@gmail.com', '980000000', '2025-04-23', 'aslkdasld', '$2y$10$9uHUX205/mIA55Pqv9XfS.jN1B5W0RCBBn1Bs9y/4bHQS7eFXvT56', '2025-04-26 09:36:47'),
(5, 'abc', 'abc@gmail.com', '98000000', '2025-04-04', 'asdasdasd', '$2y$10$X/1WS.kc2np7EJX1Qb8b0uhx3C8.81M66RzPT.pUyfbIkfBxPM4Yu', '2025-04-26 09:40:00'),
(6, 'ppp', 'ppp@gmail.com', '123456789', '2025-04-18', 'asdgregewrg', '$2y$10$avBYKFTg.u279ZJ0UU.rEusbXvf6gb9zqbekcbh1K7Omsu2xZXFQi', '2025-04-26 09:42:06'),
(7, 'test', 'test@gmail.com', '9000000000', '2025-04-03', 'lakeside', '$2y$10$OhbnFzDtYfzm/QHZm7REqeBczRDUFQ0HiMWDXmNzB8DlQcY2wWLEa', '2025-04-29 21:05:58'),
(9, 'simba', 'simba@gmail.com', '9800000000', '2024-03-19', 'lakeside', '$2y$10$2DAzCvsInYJMsFrELELCyOywkgTvVCo4y37756ewspZSjVB8f1JZy', '2025-04-30 03:50:13'),
(10, 'sujit', 'sujit@gmail.com', '98000001', '2025-04-10', 'LC', '$2y$10$zwwWjF226l.PqySmioKmaufHRTDPMDCB6IaI0jI5iaP9s5UWdnSEC', '2025-05-01 16:58:51');

-- --------------------------------------------------------

--
-- Table structure for table `user_queries`
--

CREATE TABLE `user_queries` (
  `sr_no` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` varchar(500) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `seen` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_queries`
--

INSERT INTO `user_queries` (`sr_no`, `name`, `email`, `subject`, `message`, `date`, `seen`) VALUES
(15, 'sabin', 'asjkhjk@gmail.com', 'asdasds', 'asoidjnkasda', '2025-05-14', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_cred`
--
ALTER TABLE `admin_cred`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `expect`
--
ALTER TABLE `expect`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package_expects`
--
ALTER TABLE `package_expects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`),
  ADD KEY `expect_id` (`expect_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_queries`
--
ALTER TABLE `user_queries`
  ADD PRIMARY KEY (`sr_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_cred`
--
ALTER TABLE `admin_cred`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `expect`
--
ALTER TABLE `expect`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `package_expects`
--
ALTER TABLE `package_expects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_queries`
--
ALTER TABLE `user_queries`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `package_expects`
--
ALTER TABLE `package_expects`
  ADD CONSTRAINT `package_expects_ibfk_1` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `package_expects_ibfk_2` FOREIGN KEY (`expect_id`) REFERENCES `expect` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

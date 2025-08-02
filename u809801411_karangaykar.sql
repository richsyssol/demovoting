-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 30, 2024 at 09:11 AM
-- Server version: 10.11.8-MariaDB-cll-lve
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u809801411_karangaykar`
--

-- --------------------------------------------------------

--
-- Table structure for table `distributor`
--

CREATE TABLE `distributor` (
  `id` int(11) NOT NULL,
  `first_name` text NOT NULL,
  `last_name` text NOT NULL,
  `email` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `mobile` text NOT NULL,
  `password` text NOT NULL,
  `gst` text NOT NULL,
  `pan_no` text NOT NULL,
  `status` text NOT NULL,
  `activate_code` text NOT NULL,
  `reset_code` text NOT NULL,
  `type` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `distributor`
--

INSERT INTO `distributor` (`id`, `first_name`, `last_name`, `email`, `mobile`, `password`, `gst`, `pan_no`, `status`, `activate_code`, `reset_code`, `type`, `created_on`, `updated_on`) VALUES
(1944400954, 'admin', '', 'admin@admin.com', '8888888888', '$2y$10$8wY63GX/y9Bq780GBMpxCesV9n1H6WyCqcA2hNy2uhC59hEnOpNaS', '', '', '1', '', '', 1, '2022-08-04 15:22:01', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `ip` text NOT NULL,
  `count` int(11) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `ip`, `count`, `date`) VALUES
(370, '103.173.241.218', 1, '2024-05-18'),
(371, '2409:40c2:204c:36ce:8000::', 1, '2024-05-18'),
(372, '2402:8100:23d3:cfcd:d1fc:99bf:4e0b:3298', 1, '2024-05-18'),
(373, '2409:4081:1c89:13cc:6ddd:e7c3:36a5:6535', 1, '2024-05-18'),
(374, '2409:4042:2c9b:f40d::ef09:ec00', 1, '2024-05-18'),
(375, '2409:4081:1219:f419::2177:48b0', 1, '2024-05-18'),
(376, '2401:4900:79ee:5d26:c80a:5d24:60dd:790c', 1, '2024-05-18'),
(377, '2409:40c2:304b:cbfc:8000::', 1, '2024-05-18'),
(378, '2409:40c2:2049:374d:70ad:99ff:feea:965b', 1, '2024-05-18'),
(379, '2402:8100:23ca:6200:d385:c728:6b05:d08a', 1, '2024-05-18'),
(380, '2409:4081:1e91:9d3c::c9cb:9511', 1, '2024-05-18'),
(381, '49.36.32.79', 1, '2024-05-18'),
(382, '2409:40c2:115b:4595:8000::', 1, '2024-05-18'),
(383, '2409:40c2:101d:e194:8000::', 1, '2024-05-18'),
(384, '2409:4081:1199:39b3:7677:6987:1108:36ae', 1, '2024-05-18'),
(385, '2401:4900:5309:7827:1cd0:534b:74be:e685', 1, '2024-05-18'),
(386, '2409:40c2:2014:8145:8000::', 1, '2024-05-18'),
(387, '2401:4900:1b96:b724:ac3:c185:f6e6:2656', 1, '2024-05-18'),
(388, '2409:40c2:1049:f20d:7402:10ff:fe93:9a9', 1, '2024-05-18'),
(389, '106.66.29.20', 1, '2024-05-18'),
(390, '2409:40c2:1168:f30d:8000::', 1, '2024-05-18'),
(391, '2409:40c2:104b:271:e0c6:74c4:1369:3b3b', 1, '2024-05-18'),
(392, '2409:4042:699:b011::1cf7:d8ac', 1, '2024-05-18'),
(393, '2409:4081:1497:5587:e4bf:968b:8026:10b5', 1, '2024-05-18'),
(394, '106.66.29.42', 1, '2024-05-18'),
(395, '2409:40c2:2054:48f4:c6c:deb:956:50e', 1, '2024-05-18'),
(396, '2409:40c2:1001:a464:b854:d8ff:fe3f:4bdc', 1, '2024-05-18'),
(397, '2409:40c2:1033:6048:cc2a:91ff:fe21:c099', 1, '2024-05-18'),
(398, '2401:4900:560d:3c6:a6f8:6b93:84e9:cb5b', 1, '2024-05-18'),
(399, '2409:40c2:1030:247e:8000::', 1, '2024-05-18'),
(400, '2409:40c2:100:b66:8000::', 1, '2024-05-18'),
(401, '2401:4900:54f9:e95e::82d:435', 1, '2024-05-18'),
(402, '2409:40c2:1018:9ec1:8000::', 1, '2024-05-18'),
(403, '2409:40c2:2:f857:8000::', 1, '2024-05-18'),
(404, '2405:204:9213:ca87:6c82:c8ff:feb3:4252', 1, '2024-05-18'),
(405, '2401:4900:54e2:7595::233:e92', 1, '2024-05-18'),
(406, '2401:4900:54f9:1ea5::a3d:150e', 1, '2024-05-18'),
(407, '152.58.30.128', 1, '2024-05-18'),
(408, '2409:4081:d91:4db8::860a:5b0d', 1, '2024-05-18'),
(409, '2401:4900:5617:933:3c5e:f6ff:febf:2753', 1, '2024-05-18'),
(410, '2401:4900:36c2:ca31:f94a:2cbd:d0f3:8f99', 1, '2024-05-18'),
(411, '2409:4081:48d:796f::2020:70a1', 1, '2024-05-18'),
(412, '2409:40c2:1003:c8f8:8000::', 1, '2024-05-18'),
(413, '2409:40c2:101c:172d:c83:10ff:fe0f:d9a0', 1, '2024-05-18'),
(414, '103.133.49.251', 1, '2024-05-18'),
(415, '2409:40c2:11e:48f1:8000::', 1, '2024-05-18'),
(416, '2409:40c2:2019:bcd5:8000::', 1, '2024-05-19'),
(417, '2401:4900:5194:4e21:40a1:9c5c:47bf:732f', 1, '2024-05-19'),
(418, '2409:4080:9a:6f94:6c07:aedf:9011:4494', 1, '2024-05-19'),
(419, '2409:40c2:1053:69fa:b873:5c3:68b4:4820', 1, '2024-05-19'),
(420, '2402:8100:23da:ef2d:f93d:d21a:39c1:6295', 1, '2024-05-19'),
(421, '2409:40c2:1f:8144:8914:abb1:e825:e2c0', 1, '2024-05-19'),
(422, '2402:8100:23db:728b:299d:ed13:dc85:7d54', 1, '2024-05-19'),
(423, '106.66.28.179', 1, '2024-05-19'),
(424, '2401:4900:7c75:6a2:4f6d:88b6:1f6c:229b', 1, '2024-05-19'),
(425, '103.183.81.35', 1, '2024-05-19'),
(426, '106.66.28.110', 1, '2024-05-19'),
(427, '2409:40c2:1f:8144:d07b:f0c4:a4d7:1aa0', 1, '2024-05-19'),
(428, '2409:40c2:e:7d32:cddf:2505:c9e0:e1c3', 1, '2024-05-19'),
(429, '2401:4900:5036:35ba:2a57:c3b:9eea:68eb', 1, '2024-05-19'),
(430, '106.66.29.66', 1, '2024-05-19'),
(431, '2409:40c2:3010:ab44:8000::', 1, '2024-05-19'),
(432, '2401:4900:57a6:af5:54a9:20ff:fee9:a04', 1, '2024-05-20'),
(433, '2409:40c2:28:88a6:8000::', 1, '2024-05-20'),
(434, '2402:8100:23db:728b:edc3:6f65:39de:9081', 1, '2024-05-20'),
(435, '2409:40c2:102a:2142:8000::', 1, '2024-05-21'),
(436, '2402:8100:23d4:4eef:a443:de52:f2ea:8705', 1, '2024-05-22'),
(437, '103.173.240.25', 1, '2024-08-30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `distributor`
--
ALTER TABLE `distributor`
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
-- AUTO_INCREMENT for table `distributor`
--
ALTER TABLE `distributor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2136024442;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=438;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

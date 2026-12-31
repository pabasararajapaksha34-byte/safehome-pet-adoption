-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 21, 2026 at 07:46 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `safehome_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `Pets`
--

CREATE TABLE `Pets` (
  `pet_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `species` varchar(50) NOT NULL,
  `breed` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Pets`
--

INSERT INTO `Pets` (`pet_id`, `name`, `species`, `breed`, `age`, `gender`, `description`, `image`, `status`) VALUES
(4, 'Mono', 'Cat', 'Tuxedo cat', 2, 'Male', 'Playful, curious black-and-white kitten ready for a loving home.\r\n', 'Mono.JPG', 'Available'),
(5, 'Silver', 'Cat', 'Tabby cat', 1, 'Female', 'Shy, sweet tabby kitten looking for a calm, cozy space.\r\n', 'Silver.JPG', 'Available'),
(6, 'Mini', 'Cat', 'Tabby Cat', 3, 'Male', 'Energetic tabby kitten with white paws who loves cuddles.\r\n', 'Mini.JPG', 'Available'),
(7, 'Shadow', 'Cat', 'Tuxedo cat', 24, 'Male', 'Calm, laid-back tuxedo cat who settles in easily.\r\n', 'Shadow.JPG', 'Available'),
(8, 'Mico', 'Dog', 'Poodle Mix', 3, 'Male', 'Curly-coated puppy, friendly and eager to bond with family.\r\n', 'Mico.JPG', 'Available'),
(9, 'Rex', 'Dog', 'Mixed Breed', 2, 'Male', 'Smart, loyal mixed-breed dog seeking a devoted owner.\r\n', 'Rex.JPG', 'Available'),
(10, 'Scruffy', 'Dog', 'Terrier Mix', 12, 'Male', 'Active terrier mix who loves walks and playtime.\r\n', 'Scruffy.JPG', 'Available'),
(11, 'Jimmy', 'Dog', 'Mixed Breed', 2, 'Male', 'Tiny, affectionate puppy ready for early training and care.\r\n', 'Jimmy.JPG', 'Available'),
(12, 'Bruno', 'Dog', 'Mixed Bred', 36, 'Male', 'Happy, people-oriented mixed-breed dog with a great smile.', 'Bruno.JPG', 'Available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Pets`
--
ALTER TABLE `Pets`
  ADD PRIMARY KEY (`pet_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Pets`
--
ALTER TABLE `Pets`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

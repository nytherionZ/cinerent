-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 03:48 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cinerent`
--

-- --------------------------------------------------------

--
-- Table structure for table `cartitems`
--

CREATE TABLE `cartitems` (
  `filmId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `addedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `films`
--

CREATE TABLE `films` (
  `id` int(10) NOT NULL,
  `genreId` int(10) DEFAULT NULL,
  `title` varchar(50) DEFAULT NULL,
  `description` varchar(300) DEFAULT NULL,
  `director` varchar(50) DEFAULT NULL,
  `releaseYear` int(10) DEFAULT NULL,
  `stock` int(10) DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `imageurl` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `films`
--

INSERT INTO `films` (`id`, `genreId`, `title`, `description`, `director`, `releaseYear`, `stock`, `poster`, `imageurl`) VALUES
(17, 1, 'The Avenger', 'After Matt Hollis wife is attacked and his daughter is kidnapped, he recruits his ex-special forces buddy in a violent rescue mission.\r\n\r\n', 'Simon Philips', 2024, 5, 'assets/1795836377_avenger.jpeg', NULL),
(18, 1, 'The Dark Knight', 'When a menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman, James Gordon and Harvey Dent must work together to put an end to the madness.\r\n\r\n', ' Christopher Nolan', 2008, 6, 'assets/1795836617_dark night.jpeg', NULL),
(19, 5, 'Get Out', 'A young African-American visits his white girlfriend\'s parents for the weekend, where his simmering uneasiness about their reception of him eventually reaches a boiling point.', 'Jordan Peele', 2017, 5, 'assets/1795836712_get out.jpeg', NULL),
(20, 3, 'The Grand Budapest Hotel', 'The owner of an aging high-class hotel regales a writer with tales of serving as a lobby boy under an exceptional concierge in the hotel\'s glory years.', ' Wes Anderson', 2014, 7, 'assets/1795836831_grand budapest.jpeg', NULL),
(21, 5, 'Hereditary', 'A grieving family is haunted by tragic and disturbing occurrences.', 'Ari Aster', 2018, 8, 'assets/1795836909_hereditary.jpeg', NULL),
(22, 7, 'Inception', 'A skilled thief who steals corporate secrets through dream-sharing technology is given the inverse task of planting an idea into the mind of a CEO, but his tragic past may doom the project and his team to disaster.', 'Christopher Nolan', 2010, 0, 'assets/1795837277_inception.jpeg', NULL),
(23, 4, 'Interstellar', 'In a dystopian future where Earth has become near-uninhabitable, a team of astronauts embark on a mission to find a new home for humanity.', ' Christopher Nolan', 2014, 8, 'assets/1795841659_interstelar.jpeg', NULL),
(24, 1, 'Mad Max: Fury Road', 'In a post-apocalyptic wasteland, a woman rebels against a tyrannical ruler in search for her homeland with the aid of a group of female prisoners, a psychotic worshipper and a drifter ', ' George Miller', 2015, 4, 'assets/1795841777_mad max.jpeg', NULL),
(25, 6, 'The Notebook', 'An elderly man reads to a woman with dementia the story of two young lovers whose romance is threatened by the difference in their respective social classes.', 'Nick Cassavetes', 2004, 4, 'assets/1795841817_notebook.jpeg', NULL),
(26, 2, 'Parasite', 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan', ' Bong Joon Ho', 2019, 1, 'assets/1795841863_prasite.jpeg', NULL),
(27, 3, 'Pulp Fiction', 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.\r\n\r\n', 'Quentin Tarantino', 1994, 7, 'assets/1795841913_pulp fiction.jpeg', NULL),
(28, 2, 'Seven', 'Two detectives try to track down a serial killer who chooses his victims based on the Seven Deadly Sins.\r\n\r\n', 'David Fincher', 1995, 5, 'assets/1795841994_seven.jpeg', NULL),
(29, 2, 'The Shawshank Redemption', 'After a banker is sentenced to life in Shawshank Prison, he forms an unlikely friendship with a seasoned inmate and clings to hope amid cruelty and corruption.', 'Frank Darabont', 1994, 3, 'assets/1795842043_shawshank.jpeg', NULL),
(30, 5, 'The Silence of the Lambs', 'A young FBI cadet is aided by a manipulative cannibal killer in her pursuit of a madman who skins his victims.', 'Jonathan Demme', 1991, 9, 'assets/1795842114_silence.jpeg', NULL),
(31, 8, 'Spirited Away', 'During her family\'s move to the suburbs, a sullen 10-year-old girl wanders into a world ruled by gods, witches and spirits, and where humans are changed into beasts.\r\n\r\n', 'Hayao Miyazaki', 2001, 6, 'assets/1795842172_spirited away.jpeg', NULL),
(32, 3, 'Superbad', 'Two co-dependent high school seniors are forced to deal with separation anxiety after their plan to stage a booze-soaked party goes awry.\r\n\r\n', 'Greg Mottola', 2007, 4, 'assets/1795842210_superbad.jpeg', NULL),
(33, 2, 'Forrest Gump', 'The history of the United States from the 1950s to the \'70s unfolds from the perspective of an Alabama man with an IQ of 75, who yearns to be reunited with his childhood sweetheart.', ' Robert Zemeckis', 1994, 6, 'assets/1795842321_tom hanks.jpeg', NULL),
(34, 8, 'Toy Story', 'A cowboy doll is profoundly jealous when a new spaceman action figure supplants him as the top toy in a boy\'s bedroom. When circumstances separate them from their owner, the duo have to put aside their differences to return to him.', 'John Lasseter', 1995, 4, 'assets/1796982601_1795137640_Toy Story.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `genre`
--

CREATE TABLE `genre` (
  `id` int(10) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genre`
--

INSERT INTO `genre` (`id`, `name`) VALUES
(1, 'Action'),
(8, 'Animation'),
(3, 'Comedy'),
(2, 'Drama'),
(5, 'Horror'),
(6, 'Romance'),
(4, 'Sci-Fi'),
(7, 'Thriller');

-- --------------------------------------------------------

--
-- Table structure for table `rentaldetails`
--

CREATE TABLE `rentaldetails` (
  `rentalId` int(11) NOT NULL,
  `filmId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentaldetails`
--

INSERT INTO `rentaldetails` (`rentalId`, `filmId`) VALUES
(21, 20),
(22, 20),
(23, 21),
(24, 25),
(25, 33);

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `id` int(10) NOT NULL,
  `userId` int(10) DEFAULT NULL,
  `borrowDate` date DEFAULT NULL,
  `dueDate` date DEFAULT NULL,
  `returnDate` date DEFAULT NULL,
  `status` varchar(15) DEFAULT NULL,
  `createdAt` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`id`, `userId`, `borrowDate`, `dueDate`, `returnDate`, `status`, `createdAt`) VALUES
(1, 2, '2026-04-01', '2026-04-08', '2026-04-06', 'Returned', '2026-11-18 08:10:17'),
(2, 2, '2026-04-10', '2026-04-17', NULL, 'Active', '2026-11-18 08:10:17'),
(3, 3, '2026-04-05', '2026-04-12', '2026-04-11', 'Returned', '2026-11-18 08:10:17'),
(4, 2, '2026-04-21', '2026-04-28', NULL, 'Active', '2026-11-18 08:10:17'),
(5, 11, '2026-11-19', '2026-11-26', '2026-11-19', 'Returned', '2026-11-19 05:09:32'),
(6, 11, '2026-11-19', '2026-11-26', '2026-11-19', 'Returned', '2026-11-19 05:20:47'),
(7, 11, '2026-11-19', '2026-11-26', '2026-11-19', 'Returned', '2026-11-19 05:21:05'),
(8, 11, '2026-11-19', '2026-11-26', '2026-11-19', 'Returned', '2026-11-19 05:35:33'),
(9, 11, '2026-11-19', '2026-11-26', '2026-11-19', 'Returned', '2026-11-19 05:36:14'),
(10, 11, '2026-11-19', '2026-11-26', '2026-11-19', 'Returned', '2026-11-19 05:36:22'),
(11, 11, '2026-11-19', '2026-11-26', '2026-11-19', 'Returned', '2026-11-19 05:36:27'),
(12, 11, '2026-11-20', '2026-11-27', '2026-11-20', 'Returned', '2026-11-20 00:14:32'),
(13, 11, '2026-11-20', '2026-11-27', '2026-11-20', 'Returned', '2026-11-20 00:41:17'),
(14, 11, '2026-11-20', '2026-11-27', '2026-11-20', 'Returned', '2026-11-20 01:21:00'),
(15, 11, '2026-11-20', '2026-11-27', '2026-11-20', 'Returned', '2026-11-20 01:22:49'),
(16, 11, '2026-11-20', '2026-11-27', '2026-11-20', 'Returned', '2026-11-20 01:22:56'),
(17, 12, '2026-11-20', '2026-11-27', '2026-11-20', 'Returned', '2026-11-20 02:37:11'),
(18, 11, '2026-11-28', '2026-12-05', '2026-11-28', 'Returned', '2026-11-28 02:58:01'),
(19, 11, '2026-12-11', '2026-12-18', '2026-12-11', 'Returned', '2026-12-11 09:32:15'),
(20, 11, '2026-12-11', '2026-12-18', '2026-12-11', 'Returned', '2026-12-11 09:40:17'),
(21, 11, '2026-12-11', '2026-12-18', '2026-12-11', 'Returned', '2026-12-11 09:40:41'),
(22, 11, '2026-12-11', '2026-12-18', '2026-12-11', 'Returned', '2026-12-11 09:40:52'),
(23, 12, '2026-12-11', '2026-12-18', '2026-12-11', 'Returned', '2026-12-11 09:44:39'),
(24, 11, '2026-12-11', '2026-12-18', '2026-12-11', 'Returned', '2026-12-11 14:30:46'),
(25, 11, '2026-12-11', '2026-12-18', '2026-12-11', 'Returned', '2026-12-11 14:31:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `username` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dateOfBirth` date NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'Member',
  `createdAt` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `gender`, `dateOfBirth`, `role`, `createdAt`) VALUES
(1, 'lauren', 'lauren@gmail.com', '$lauren123', 'Female', '1990-01-15', 'Admin', '2026-11-18 08:10:17'),
(2, 'boby_wong', 'boby@gmail.com', '$boby345', 'Male', '1995-06-20', 'Member', '2026-11-18 08:10:17'),
(3, 'alexander_jovan', 'alexander@gmail.com', '$alex567', 'Male', '1998-03-10', 'Member', '2026-11-18 08:10:17'),
(4, 'cika_alexabeth', 'cika@gmail.com', '$cika789', 'Female', '2000-11-05', 'Admin', '2026-11-18 08:10:17'),
(11, 'jesslyn', 'halobang@gmail.com', '$2y$12$162BnojgDCcMZyuBSUK6be005ji/fgm4/GyAn8OTpz9qqdwb7h5ha', 'Female', '2026-11-19', 'Admin', '2026-11-19 03:23:38'),
(12, 'wasap', 'gggeming@gmail.com', '$2y$12$ggHCz2EHVK9AzXHD4OJU5.mHjCmIF3bspRZFk3BQr6/rN3BczLAne', 'Male', '2026-11-20', 'Member', '2026-11-20 02:36:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cartitems`
--
ALTER TABLE `cartitems`
  ADD PRIMARY KEY (`filmId`,`userId`),
  ADD KEY `user_cart_fk` (`userId`);

--
-- Indexes for table `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`id`),
  ADD KEY `genre_genreid_fk` (`genreId`);

--
-- Indexes for table `genre`
--
ALTER TABLE `genre`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `rentaldetails`
--
ALTER TABLE `rentaldetails`
  ADD PRIMARY KEY (`rentalId`,`filmId`),
  ADD KEY `filmId` (`filmId`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_userid_fk` (`userId`);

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
-- AUTO_INCREMENT for table `films`
--
ALTER TABLE `films`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `genre`
--
ALTER TABLE `genre`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cartitems`
--
ALTER TABLE `cartitems`
  ADD CONSTRAINT `film_cart_fk` FOREIGN KEY (`filmId`) REFERENCES `films` (`id`),
  ADD CONSTRAINT `user_cart_fk` FOREIGN KEY (`userId`) REFERENCES `users` (`id`);

--
-- Constraints for table `films`
--
ALTER TABLE `films`
  ADD CONSTRAINT `genre_genreid_fk` FOREIGN KEY (`genreId`) REFERENCES `genre` (`id`);

--
-- Constraints for table `rentaldetails`
--
ALTER TABLE `rentaldetails`
  ADD CONSTRAINT `rentaldetails_ibfk_1` FOREIGN KEY (`rentalId`) REFERENCES `rentals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `rentaldetails_ibfk_2` FOREIGN KEY (`filmId`) REFERENCES `films` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `users_userid_fk` FOREIGN KEY (`userId`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

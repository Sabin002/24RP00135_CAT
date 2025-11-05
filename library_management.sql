-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 06:01 PM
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
-- Database: `library_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `availability_status` enum('available','borrowed') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `category`, `availability_status`, `created_at`) VALUES
(1, 'A History of Rwanda: From the Beginning to the End of the Twentieth Century', 'Jean-Pierre Chrétien', 'History', 'borrowed', '2025-11-05 16:59:02'),
(2, 'Rwanda: The Land of a Thousand Hills', 'Philip Briggs', 'Travel & Culture', 'available', '2025-11-05 16:59:02'),
(3, 'We Wish to Inform You That Tomorrow We Will Be Killed with Our Families', 'Philip Gourevitch', 'History & Politics', 'available', '2025-11-05 16:59:02'),
(4, 'Rwanda - Rebuilding of a Nation', 'President Paul Kagame', 'Politics & Development', 'available', '2025-11-05 16:59:02'),
(5, 'The Bishop of Rwanda: Finding Forgiveness Amidst the Carnage', 'John Rucyahana', 'Biography & Reconciliation', 'available', '2025-11-05 16:59:02'),
(6, 'Rwanda Before the Genocide: Catholic Politics and Ethnic Discourse', 'J.J. Carney', 'History & Religion', 'borrowed', '2025-11-05 16:59:28'),
(7, 'Innovation Africa: The Rwanda Story', 'Claudia N. Gathoni', 'Economics & Development', 'available', '2025-11-05 16:59:28'),
(8, 'Rwandan Women Rising', 'Swanee Hunt', 'Gender Studies', 'available', '2025-11-05 16:59:28'),
(9, 'The Antelope\'s Strategy: Living in Rwanda After the Genocide', 'Jean Hatzfeld', 'Sociology', 'available', '2025-11-05 16:59:28'),
(10, 'Rwanda: From Genocide to Precarious Peace', 'Susan Thomson', 'Political Science', 'available', '2025-11-05 16:59:28'),
(11, 'Rwanda: The Essential Guide to Culture and Customs', 'Julius K. Nyerere', 'Culture & Anthropology', 'available', '2025-11-05 16:59:58'),
(12, 'Economic Development in Rwanda: Lessons for Africa', 'Dr. Marie Uwase', 'Economics', 'available', '2025-11-05 16:59:58'),
(13, 'Wildlife of Rwanda: Akagera and Nyungwe Forests', 'Robert Mugabo', 'Environment & Wildlife', 'available', '2025-11-05 16:59:58'),
(14, 'Kinyarwanda Language Learning: Beginner to Advanced', 'Language Center of Rwanda', 'Languages', 'available', '2025-11-05 16:59:58'),
(15, 'Traditional Arts and Crafts of Rwanda', 'Immaculate Uwimana', 'Arts & Culture', 'borrowed', '2025-11-05 16:59:58');

-- --------------------------------------------------------

--
-- Table structure for table `borrowed_books`
--

CREATE TABLE `borrowed_books` (
  `borrow_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('borrowed','returned') DEFAULT 'borrowed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowed_books`
--

INSERT INTO `borrowed_books` (`borrow_id`, `student_id`, `book_id`, `borrow_date`, `return_date`, `status`) VALUES
(1, 1, 1, '2025-11-05', '2025-11-19', 'borrowed'),
(2, 1, 15, '2025-11-05', '2025-11-19', 'borrowed'),
(3, 1, 6, '2025-11-05', '2025-11-19', 'borrowed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `student_id`, `role`, `created_at`) VALUES
(1, 'Innocent', 'solangeniyodusenga1@gmail.com', '$2y$10$zbHpwRin7eKCUCv2UDir1eGVxMDX68rDi2suwtRl3X4w/k3cGNXC6', '24rp00135', 'student', '2025-11-05 16:54:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD PRIMARY KEY (`borrow_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  MODIFY `borrow_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD CONSTRAINT `borrowed_books_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrowed_books_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

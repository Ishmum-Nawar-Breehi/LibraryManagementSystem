-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2025 at 01:40 PM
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
-- Database: `library_management_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `publication_year` int(11) NOT NULL,
  `category` varchar(100) NOT NULL,
  `picture_url` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `publication_year`, `category`, `picture_url`, `quantity`) VALUES
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', '9780743273565', 1925, 'Classic', 'images/images.jpg', 10),
(2, '1984', 'George Orwell', '9780451524935', 1949, 'Dystopian', NULL, 10),
(3, 'To Kill a Mockingbird', 'Harper Lee', '9780061120084', 1960, 'Fiction', NULL, 10),
(4, 'The Catcher in the Rye', 'J.D. Salinger', '9780316769488', 1951, 'Fiction', NULL, 10),
(5, 'Pride and Prejudice', 'Jane Austen', '9780141439518', 1813, 'Romance', NULL, 10),
(6, 'The Hobbit', 'J.R.R. Tolkien', '9780618968633', 1937, 'Fantasy', NULL, 10),
(7, 'Moby-Dick', 'Herman Melville', '9781503280786', 1851, 'Adventure', NULL, 10),
(8, 'The Odyssey', 'Homer', '9780140268867', -800, 'Epic', NULL, 10),
(9, 'The Alchemist', 'Paulo Coelho', '9780062315007', 1988, 'Philosophy', NULL, 10),
(10, 'Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', '9780439708180', 1997, 'Fantasy', NULL, 10);

-- --------------------------------------------------------

--
-- Table structure for table `book_requests`
--

CREATE TABLE `book_requests` (
  `request_id` int(11) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `book_author` varchar(255) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `request_status` enum('Accepted','Denied','Pending') DEFAULT 'Pending',
  `book_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_requests`
--

INSERT INTO `book_requests` (`request_id`, `requester_id`, `book_name`, `book_author`, `isbn`, `request_date`, `request_status`, `book_id`) VALUES
(1, 11, '', '', '', '2025-04-05 22:55:43', 'Accepted', 1),
(3, 11, '1984', 'George Orwell', '9780451524935', '2025-04-06 23:26:37', 'Accepted', 2),
(4, 11, 'To Kill a Mockingbird', 'Harper Lee', '9780061120084', '2025-04-10 17:55:07', 'Accepted', 3),
(5, 11, 'The Catcher in the Rye', 'J.D. Salinger', '9780316769488', '2025-04-17 11:36:06', 'Accepted', 4);

-- --------------------------------------------------------

--
-- Table structure for table `borrowed_books`
--

CREATE TABLE `borrowed_books` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `borrow_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `return_date` timestamp NULL DEFAULT NULL,
  `picture_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `return_request`
--

CREATE TABLE `return_request` (
  `request_id` int(11) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `book_name` varchar(255) DEFAULT NULL,
  `book_author` varchar(255) DEFAULT NULL,
  `isbn` varchar(20) NOT NULL,
  `request_date` datetime DEFAULT current_timestamp(),
  `request_status` enum('Pending','Accepted') DEFAULT 'Pending',
  `book_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `return_request`
--

INSERT INTO `return_request` (`request_id`, `requester_id`, `book_name`, `book_author`, `isbn`, `request_date`, `request_status`, `book_id`) VALUES
(1, 11, 'The Great Gatsby', 'F. Scott Fitzgerald', '9780743273565', '2025-04-14 03:15:05', 'Accepted', 1),
(2, 11, 'The Catcher in the Rye', 'J.D. Salinger', '9780316769488', '2025-04-17 17:37:34', 'Accepted', 4),
(3, 11, 'To Kill a Mockingbird', 'Harper Lee', '9780061120084', '2025-04-17 17:38:41', 'Accepted', 3),
(4, 11, '1984', 'George Orwell', '9780451524935', '2025-04-17 17:38:51', 'Accepted', 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('student','librarian') NOT NULL,
  `picture_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `address`, `phone`, `role`, `picture_url`) VALUES
(11, 'Alice Johnson', 'alice@example.com', '$2y$10$QpkEm1PfMFXbQnbBe3jwYuNwyy.a7GHB8yD/6E.m9vfimoGaxIBsi', '123 Street, City', '1234567890', 'student', 'images/bf953419d76bf747cba69b55e6e03957.jpg'),
(12, 'Bob Smith', 'bob@example.com', '$2y$10$WRQGZuyl8Ihkqpk1fv1aUuBS4pwe1MRuUF0jqBL71mJUFnhXStpY2', '456 Avenue, City', '2345678901', 'student', NULL),
(13, 'Charlie Davis', 'charlie@example.com', '$2y$10$vFmlaVxGvpyFY1Bb6pujqeB8hAKBKNpCygJMIciOQpB4Sq28ME04O', '789 Road, City', '3456789012', 'student', NULL),
(14, 'David Brown', 'david@example.com', '$2y$10$j8EenHnM3Lwo.SOyPSfIueoq5XaHDpb6NBE2MixDHjBFk0.BCQtXa\r\n', '321 Lane, City', '4567890123', 'student', NULL),
(15, 'Emma Wilson', 'emma@example.com', '$2y$10$gnmUY7fIBh6zUOiwTGHzMupXZZM.Z1MwuxNBP/1ADlW1BgaBRqP3G\r\n', '654 Street, City', '5678901234', 'student', NULL),
(16, 'Fiona Carter', 'fiona@example.com', '$2y$10$C.9yHIznVbIBH5NwSY2yg.FfJwMIRS5dVv/aeGk0jxbiSD2B96JZG\r\n', '987 Avenue, City', '6789012345', 'student', NULL),
(17, 'George White', 'george@example.com', '$2y$10$ZdB6tlCVGhtBKbiyOKRKEuDEuVQsV6m9sw4NsLSNcGKKeMUgneHVS\r\n', '159 Road, City', '7890123456', 'student', NULL),
(18, 'Hannah Taylor', 'hannah@example.com', '$2y$10$hdoYTHXLtuSQZCv0qsJMIOivnZkzRAuGlZnJK9r/1P9bqLIM3EmGK\r\n', '753 Lane, City', '8901234567', 'student', NULL),
(19, 'Ian Thomas', 'ian@example.com', '$2y$10$u2F7ahulAG1oUSiRw4fk8uArJfSKX6YiCfRLocs8t7VLtJW9Rm0WS\r\n', '258 Street, City', '9012345678', 'student', NULL),
(20, 'Admin Librarian', 'admin@example.com', '$2y$10$5QWCpOd/FOtV1/usxvp1AOIbvgLjMTxsRSy2vxTsqcqnhugyRZxlS', 'Library Office, City', '9999999999', 'librarian', NULL),
(21, 'Nafee Khan', 'khan.nafee1994@gmail.com', '$2y$10$xiJ2b7/s90fNvcsHI4L1wee056An4baywSW7C8q9gNmk0mGdarftS', 'Lane 14, Mohakhali DOHS', '0123456789', 'student', NULL),
(22, 'Ishmum Nawar', 'ishmum@email.com', '$2y$10$Y4y/0RDrJZguFnKYarMD4.9m4YTG.0TTTmGoK1jEkfFVgY3b.X1oi', '123 Street Dhaka', '0123456780', 'student', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `book_requests`
--
ALTER TABLE `book_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `requester_id` (`requester_id`),
  ADD KEY `fk_book_requests_book` (`book_id`);

--
-- Indexes for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `fk_user_id` (`user_id`);

--
-- Indexes for table `return_request`
--
ALTER TABLE `return_request`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `fk_return_request_user` (`requester_id`),
  ADD KEY `fk_return_request_book` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `book_requests`
--
ALTER TABLE `book_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `return_request`
--
ALTER TABLE `return_request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `book_requests`
--
ALTER TABLE `book_requests`
  ADD CONSTRAINT `book_requests_ibfk_1` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_book_requests_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD CONSTRAINT `borrowed_books_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borrowed_books_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `return_request`
--
ALTER TABLE `return_request`
  ADD CONSTRAINT `fk_return_request_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_return_request_user` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

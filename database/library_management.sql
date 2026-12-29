-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2026 at 01:47 PM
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
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(150) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `category_id`, `title`, `author`, `isbn`, `description`, `cover_image`, `is_deleted`) VALUES
(1, 1, 'The Secret Garden', 'Frances Hodgson Burnett', '9780140364361', 'Puffin Classics (Puffin Books). A novel about young Mary Lennox and her discovery of a hidden garden, exploring friendship, renewal, and hope.', NULL, 0),
(2, 2, 'Pride and Prejudice', 'Jane Austen', '9780141439518', 'Penguin Classics (Penguin Books). A classic story of Elizabeth Bennet and Mr. Darcy examining love, class, first impressions, and English society.', NULL, 0),
(3, 4, 'Atomic Habits', 'James Clear', '9780735211292', 'Avery (2018). A practical, science-backed guide to building good habits, breaking bad ones, and making small daily improvements for lasting results.', NULL, 0),
(4, 6, 'Dune', 'Frank Herbert', '9780441013593', 'Ace (Penguin Publishing Group, 2005). A landmark science fiction novel set on the desert planet Arrakis, following Paul Atreides amid politics, ecology, and destiny.', NULL, 0),
(5, 3, 'Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', '9780590353427', 'Scholastic Paperbacks (1999). The first book in the Harry Potter series, following an orphan boy who discovers his magical heritage and enters Hogwarts.', NULL, 0),
(6, 7, 'To Kill a Mockingbird', 'Harper Lee', '9780060935467', 'Harper Perennial Modern Classics. A Pulitzer Prize-winning novel told through young Scout, exploring justice, conscience, and prejudice in the American South.', NULL, 0),
(7, 8, '1984', 'George Orwell', '9780451524935', 'Signet Classic. A classic dystopian novel about Winston Smith living under a totalitarian regime that tightly controls truth, history, and thought.', NULL, 0),
(8, 4, 'How Much Is Youth Worth?', 'Rosie Nguyen', '9786045360002', 'English title of the Vietnamese bestseller (uses the Vietnamese edition ISBN-13). Shares practical lessons on learning, career growth, travel, and self-development for young adults.', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `book_copies`
--

CREATE TABLE `book_copies` (
  `copy_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `copy_code` varchar(30) NOT NULL,
  `status` enum('Available','Borrowed') NOT NULL DEFAULT 'Available',
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `book_copies`
--

INSERT INTO `book_copies` (`copy_id`, `book_id`, `copy_code`, `status`, `is_deleted`) VALUES
(1, 1, 'BK-000001', 'Available', 0),
(2, 1, 'BK-000002', 'Available', 0),
(3, 1, 'BK-000003', 'Available', 0),
(4, 1, 'BK-000004', 'Available', 0),
(5, 1, 'BK-000005', 'Available', 0),
(6, 2, 'BK-000006', 'Available', 0),
(7, 2, 'BK-000007', 'Available', 0),
(8, 2, 'BK-000008', 'Available', 0),
(9, 3, 'BK-000009', 'Available', 0),
(10, 3, 'BK-000010', 'Available', 0),
(11, 3, 'BK-000011', 'Available', 0),
(12, 3, 'BK-000012', 'Available', 0),
(13, 4, 'BK-000013', 'Available', 0),
(14, 4, 'BK-000014', 'Available', 0),
(15, 5, 'BK-000015', 'Available', 0),
(16, 5, 'BK-000016', 'Available', 0),
(17, 5, 'BK-000017', 'Available', 0),
(18, 5, 'BK-000018', 'Available', 0),
(19, 5, 'BK-000019', 'Available', 0),
(20, 5, 'BK-000020', 'Available', 0),
(21, 6, 'BK-000021', 'Available', 0),
(22, 6, 'BK-000022', 'Available', 0),
(23, 6, 'BK-000023', 'Available', 0),
(24, 6, 'BK-000024', 'Available', 0),
(25, 7, 'BK-000025', 'Available', 0),
(26, 7, 'BK-000026', 'Available', 0),
(27, 7, 'BK-000027', 'Available', 0),
(28, 8, 'BK-000028', 'Available', 0),
(29, 8, 'BK-000029', 'Available', 0);

-- --------------------------------------------------------

--
-- Table structure for table `borrowings`
--

CREATE TABLE `borrowings` (
  `borrow_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date GENERATED ALWAYS AS (`borrow_date` + interval 30 day) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `borrow_details`
--

CREATE TABLE `borrow_details` (
  `id` int(11) NOT NULL,
  `borrow_id` int(11) NOT NULL,
  `copy_id` int(11) NOT NULL,
  `return_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(7, 'Classic'),
(8, 'Dystopian'),
(3, 'Fantasy'),
(1, 'Fiction'),
(5, 'History'),
(2, 'Romance'),
(6, 'Science Fiction'),
(4, 'Self-Help');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reserved_date` date NOT NULL,
  `status` enum('Pending','Fulfilled','Cancelled') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `role` enum('Admin','Member') NOT NULL DEFAULT 'Member',
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `phone`, `password`, `role`, `is_active`) VALUES
(1, 'Quản trị viên', 'admin@eloria.local', '0900000001', 'Admin@123', 'Admin', 1),
(2, 'Nguyễn Văn An', 'an@eloria.local', '0905000111', 'Member@123', 'Member', 1),
(3, 'Trần Thị Bình', 'binh@eloria.local', '0905000222', 'Member@123', 'Member', 1),
(4, 'Lê Hoàng Cường', 'cuong@eloria.local', '0905000333', 'Member@123', 'Member', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD UNIQUE KEY `uq_books_isbn` (`isbn`),
  ADD KEY `idx_books_category` (`category_id`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `idx_books_deleted` (`is_deleted`);

--
-- Indexes for table `book_copies`
--
ALTER TABLE `book_copies`
  ADD PRIMARY KEY (`copy_id`),
  ADD UNIQUE KEY `uq_book_copies_code` (`copy_code`),
  ADD KEY `idx_book_copies_book_status` (`book_id`,`status`,`is_deleted`);

--
-- Indexes for table `borrowings`
--
ALTER TABLE `borrowings`
  ADD PRIMARY KEY (`borrow_id`),
  ADD KEY `idx_borrowings_member` (`member_id`),
  ADD KEY `idx_borrowings_created_by` (`created_by`),
  ADD KEY `idx_borrowings_due_date` (`due_date`);

--
-- Indexes for table `borrow_details`
--
ALTER TABLE `borrow_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_borrow_details_borrow_copy` (`borrow_id`,`copy_id`),
  ADD KEY `idx_borrow_details_borrow` (`borrow_id`),
  ADD KEY `idx_borrow_details_copy` (`copy_id`),
  ADD KEY `idx_borrow_details_return_date` (`return_date`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `uq_categories_name` (`category_name`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `idx_reservations_member_status` (`member_id`,`status`),
  ADD KEY `idx_reservations_book_status` (`book_id`,`status`),
  ADD KEY `idx_reservations_date` (`reserved_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role_active` (`role`,`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `book_copies`
--
ALTER TABLE `book_copies`
  MODIFY `copy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `borrowings`
--
ALTER TABLE `borrowings`
  MODIFY `borrow_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `borrow_details`
--
ALTER TABLE `borrow_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON UPDATE CASCADE;

--
-- Constraints for table `book_copies`
--
ALTER TABLE `book_copies`
  ADD CONSTRAINT `fk_book_copies_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON UPDATE CASCADE;

--
-- Constraints for table `borrowings`
--
ALTER TABLE `borrowings`
  ADD CONSTRAINT `fk_borrowings_admin` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrowings_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `borrow_details`
--
ALTER TABLE `borrow_details`
  ADD CONSTRAINT `fk_borrow_details_borrowing` FOREIGN KEY (`borrow_id`) REFERENCES `borrowings` (`borrow_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrow_details_copy` FOREIGN KEY (`copy_id`) REFERENCES `book_copies` (`copy_id`) ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_reservations_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservations_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

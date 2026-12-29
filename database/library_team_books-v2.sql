-- =============================================================
-- TEAM BOOKS DATA (ENGLISH INPUT): library_management (7-table schema)
-- Matches team UI mockup: 8 categories, 8 books, 29 physical copies
--
-- Notes:
-- 1. Categories include the 5 filter pills (including History) plus
--    the 3 additional genre tags shown on book cards.
--    History currently has 0 books until new titles are added.
-- 2. All SQL input data (categories, titles, authors, descriptions)
--    is written in English with no Vietnamese diacritics.
-- 3. All 8 ISBN-13 values pass checksum validation. Book 8 keeps
--    the Vietnamese edition ISBN-13 (9786045360002) for reference.
-- 4. cover_image is set to NULL until real cover images are placed
--    in uploads/covers/book_01.jpg ... book_08.jpg. Uncomment Section 4
--    after saving those files.
-- 5. All 29 copies default to status = 'Available' to match empty
--    borrowings/borrow_details tables. Uncomment Section 5 only if
--    you want to preview the mockup counts (3/5, 1/3, 2/4, 0/2, etc.).
-- 6. The users table is kept intact. If borrowings / borrow_details /
--    reservations already contain test rows, uncomment their TRUNCATE
--    statements in Section 0 before running this script.
-- =============================================================

USE library_management;

-- =============================================================
-- 0. CLEAR OLD CATEGORIES, BOOKS, AND COPIES
-- =============================================================
SET FOREIGN_KEY_CHECKS = 0;

-- Uncomment the 3 lines below if borrowing/reservation test data exists:
-- TRUNCATE TABLE reservations;
-- TRUNCATE TABLE borrow_details;
-- TRUNCATE TABLE borrowings;

TRUNCATE TABLE book_copies;
TRUNCATE TABLE books;
TRUNCATE TABLE categories;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
-- 1. CATEGORIES (8 genres matching UI filter bar and book cards)
-- =============================================================
INSERT INTO categories (category_id, category_name) VALUES
(1, 'Fiction'),
(2, 'Romance'),
(3, 'Fantasy'),
(4, 'Self-Help'),
(5, 'History'),
(6, 'Science Fiction'),
(7, 'Classic'),
(8, 'Dystopian');

-- =============================================================
-- 2. BOOKS (8 books - English input data, cover_image = NULL)
-- =============================================================
INSERT INTO books (book_id, category_id, title, author, isbn, description, cover_image, is_deleted) VALUES
(1, 1, 'The Secret Garden', 'Frances Hodgson Burnett', '9780140364361', 'Puffin Classics (Puffin Books). A novel about young Mary Lennox and her discovery of a hidden garden, exploring friendship, renewal, and hope.', NULL, 0),
(2, 2, 'Pride and Prejudice', 'Jane Austen', '9780141439518', 'Penguin Classics (Penguin Books). A classic story of Elizabeth Bennet and Mr. Darcy examining love, class, first impressions, and English society.', NULL, 0),
(3, 4, 'Atomic Habits', 'James Clear', '9780735211292', 'Avery (2018). A practical, science-backed guide to building good habits, breaking bad ones, and making small daily improvements for lasting results.', NULL, 0),
(4, 6, 'Dune', 'Frank Herbert', '9780441013593', 'Ace (Penguin Publishing Group, 2005). A landmark science fiction novel set on the desert planet Arrakis, following Paul Atreides amid politics, ecology, and destiny.', NULL, 0),
(5, 3, 'Harry Potter and the Sorcerer''s Stone', 'J.K. Rowling', '9780590353427', 'Scholastic Paperbacks (1999). The first book in the Harry Potter series, following an orphan boy who discovers his magical heritage and enters Hogwarts.', NULL, 0),
(6, 7, 'To Kill a Mockingbird', 'Harper Lee', '9780060935467', 'Harper Perennial Modern Classics. A Pulitzer Prize-winning novel told through young Scout, exploring justice, conscience, and prejudice in the American South.', NULL, 0),
(7, 8, '1984', 'George Orwell', '9780451524935', 'Signet Classic. A classic dystopian novel about Winston Smith living under a totalitarian regime that tightly controls truth, history, and thought.', NULL, 0),
(8, 4, 'How Much Is Youth Worth?', 'Rosie Nguyen', '9786045360002', 'English title of the Vietnamese bestseller (uses the Vietnamese edition ISBN-13). Shares practical lessons on learning, career growth, travel, and self-development for young adults.', NULL, 0);

-- =============================================================
-- 3. BOOK_COPIES (29 physical copies - default Available)
-- =============================================================
INSERT INTO book_copies (copy_id, book_id, copy_code, status, is_deleted) VALUES
-- Book 1: The Secret Garden (total: 5 | mockup: 3 / 5)
(1, 1, 'BK-000001', 'Available', 0),
(2, 1, 'BK-000002', 'Available', 0),
(3, 1, 'BK-000003', 'Available', 0),
(4, 1, 'BK-000004', 'Available', 0),
(5, 1, 'BK-000005', 'Available', 0),
-- Book 2: Pride and Prejudice (total: 3 | mockup: 1 / 3)
(6, 2, 'BK-000006', 'Available', 0),
(7, 2, 'BK-000007', 'Available', 0),
(8, 2, 'BK-000008', 'Available', 0),
-- Book 3: Atomic Habits (total: 4 | mockup: 2 / 4)
(9, 3, 'BK-000009', 'Available', 0),
(10, 3, 'BK-000010', 'Available', 0),
(11, 3, 'BK-000011', 'Available', 0),
(12, 3, 'BK-000012', 'Available', 0),
-- Book 4: Dune (total: 2 | mockup: 0 / 2)
(13, 4, 'BK-000013', 'Available', 0),
(14, 4, 'BK-000014', 'Available', 0),
-- Book 5: Harry Potter and the Sorcerer's Stone (total: 6 | mockup: 4 / 6)
(15, 5, 'BK-000015', 'Available', 0),
(16, 5, 'BK-000016', 'Available', 0),
(17, 5, 'BK-000017', 'Available', 0),
(18, 5, 'BK-000018', 'Available', 0),
(19, 5, 'BK-000019', 'Available', 0),
(20, 5, 'BK-000020', 'Available', 0),
-- Book 6: To Kill a Mockingbird (total: 4 | mockup: 2 / 4)
(21, 6, 'BK-000021', 'Available', 0),
(22, 6, 'BK-000022', 'Available', 0),
(23, 6, 'BK-000023', 'Available', 0),
(24, 6, 'BK-000024', 'Available', 0),
-- Book 7: 1984 (total: 3 | mockup: 1 / 3)
(25, 7, 'BK-000025', 'Available', 0),
(26, 7, 'BK-000026', 'Available', 0),
(27, 7, 'BK-000027', 'Available', 0),
-- Book 8: How Much Is Youth Worth? (total: 2 | mockup: 1 / 2)
(28, 8, 'BK-000028', 'Available', 0),
(29, 8, 'BK-000029', 'Available', 0);

-- =============================================================
-- 4. (OPTIONAL) UPDATE COVER IMAGE PATHS AFTER DOWNLOADING COVERS
-- Save files to: uploads/covers/book_01.jpg ... book_08.jpg
-- (Adjust file extensions if using .png or .webp, then uncomment)
-- =============================================================
/*
UPDATE books
SET cover_image = CASE book_id
    WHEN 1 THEN 'uploads/covers/book_01.jpg' -- The Secret Garden
    WHEN 2 THEN 'uploads/covers/book_02.jpg' -- Pride and Prejudice
    WHEN 3 THEN 'uploads/covers/book_03.jpg' -- Atomic Habits
    WHEN 4 THEN 'uploads/covers/book_04.jpg' -- Dune
    WHEN 5 THEN 'uploads/covers/book_05.jpg' -- Harry Potter and the Sorcerer's Stone
    WHEN 6 THEN 'uploads/covers/book_06.jpg' -- To Kill a Mockingbird
    WHEN 7 THEN 'uploads/covers/book_07.jpg' -- 1984
    WHEN 8 THEN 'uploads/covers/book_08.jpg' -- How Much Is Youth Worth?
END
WHERE book_id BETWEEN 1 AND 8;
*/

-- =============================================================
-- 5. (OPTIONAL - UI PREVIEW ONLY) MATCH MOCKUP AVAILABILITY COUNTS
-- Sets counts to: 3/5, 1/3, 2/4, 0/2, 4/6, 2/4, 1/3, 1/2
-- Note: reset to Available or insert real borrowings rows when
-- testing full borrow/return logic.
-- =============================================================
/*
UPDATE book_copies
SET status = 'Borrowed'
WHERE copy_id IN (4, 5, 7, 8, 11, 12, 13, 14, 19, 20, 23, 24, 26, 27, 29);
*/

-- =============================================================
-- END OF SCRIPT
-- Next inserted copy via PHP will continue from copy_id = 30 (BK-000030).
-- =============================================================

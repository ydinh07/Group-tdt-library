-- =============================================================
-- DATABASE: library_management
-- He thong quan ly thu vien - Phien ban chot 7 bang (khop ERD & BR01-BR21)
-- Engine: InnoDB | Character set: utf8mb4 | Collation: utf8mb4_unicode_ci
--
-- Luu y:
-- 1. Script chi tao database, 7 bang, khoa, rang buoc va index.
--    Khong co bang reservation_violations va khong co stored procedure.
-- 2. Dat truoc ap dung theo kieu don gian (BR19-BR21):
--    Khong khoa ban sao vat ly; trang thai gom Pending, Fulfilled, Cancelled.
--    Trang thai Het han (Expired) tinh khi truy van (reserved_date + 3 ngay).
-- 3. Mat khau luu o cot password (khong dung password_hash) theo yeu cau nhom.
--    utf8mb4_bin dung de phan biet chu hoa / chu thuong khi so sanh trong SQL.
-- 4. due_date tu dong tinh = borrow_date + 30 ngay (BR01).
--    Khi INSERT vao borrowings, khong truyen cot due_date.
--    (Neu code PHP cua nhom muon tu truyen due_date, doi thanh: due_date DATE NOT NULL)
-- 5. Neu trong MySQL/MariaDB da co san database cu (8 bang), hay bo comment
--    dong DROP DATABASE ben duoi truoc khi chay (can nhac neu co du lieu that).
-- =============================================================

-- DROP DATABASE IF EXISTS library_management;

CREATE DATABASE IF NOT EXISTS library_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_management;

-- =============================================================
-- 1. USERS
-- Tai khoan Admin va Member
-- =============================================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,

    -- Mat khau luu nguyen ban (phu hop do an/hoc tap).
    -- utf8mb4_bin: phan biet chu hoa va chu thuong.
    password VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,

    role ENUM('Admin', 'Member') NOT NULL DEFAULT 'Member',
    is_active BOOLEAN NOT NULL DEFAULT 1,

    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role_active (role, is_active),

    -- BR13: mat khau toi thieu 8 ky tu.
    CONSTRAINT chk_users_password_min_length
        CHECK (CHAR_LENGTH(password) >= 8)
) ENGINE=InnoDB;

-- =============================================================
-- 2. CATEGORIES
-- Danh muc the loai sach (nap san bang du lieu mau / seed)
-- =============================================================
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,

    PRIMARY KEY (category_id),
    UNIQUE KEY uq_categories_name (category_name)
) ENGINE=InnoDB;

-- =============================================================
-- 3. BOOKS
-- Thong tin dau sach (xoa mem qua is_deleted theo BR07)
-- =============================================================
CREATE TABLE IF NOT EXISTS books (
    book_id INT AUTO_INCREMENT,
    category_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NOT NULL,
    description TEXT DEFAULT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    is_deleted BOOLEAN NOT NULL DEFAULT 0,

    PRIMARY KEY (book_id),
    UNIQUE KEY uq_books_isbn (isbn),
    KEY idx_books_category (category_id),
    KEY idx_books_title (title),
    KEY idx_books_deleted (is_deleted),

    CONSTRAINT fk_books_category
        FOREIGN KEY (category_id)
        REFERENCES categories (category_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================
-- 4. BOOK_COPIES
-- Cac ban sao vat ly cua dau sach
-- copy_code duy nhat, khong tai su dung ke ca khi xoa mem (BR09)
-- Status chi gom Available va Borrowed (BR11)
-- =============================================================
CREATE TABLE IF NOT EXISTS book_copies (
    copy_id INT AUTO_INCREMENT,
    book_id INT NOT NULL,
    copy_code VARCHAR(30) NOT NULL,
    status ENUM('Available', 'Borrowed') NOT NULL DEFAULT 'Available',
    is_deleted BOOLEAN NOT NULL DEFAULT 0,

    PRIMARY KEY (copy_id),
    UNIQUE KEY uq_book_copies_code (copy_code),
    KEY idx_book_copies_book_status (book_id, status, is_deleted),

    CONSTRAINT fk_book_copies_book
        FOREIGN KEY (book_id)
        REFERENCES books (book_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================
-- 5. BORROWINGS
-- Phieu muon sach (moi phieu 1-5 ban sao theo BR18)
-- Han tra tu dong = borrow_date + 30 ngay (BR01)
-- =============================================================
CREATE TABLE IF NOT EXISTS borrowings (
    borrow_id INT AUTO_INCREMENT,
    member_id INT NOT NULL,
    created_by INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE GENERATED ALWAYS AS
        (DATE_ADD(borrow_date, INTERVAL 30 DAY)) STORED,

    PRIMARY KEY (borrow_id),
    KEY idx_borrowings_member (member_id),
    KEY idx_borrowings_created_by (created_by),
    KEY idx_borrowings_due_date (due_date),

    CONSTRAINT fk_borrowings_member
        FOREIGN KEY (member_id)
        REFERENCES users (user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_borrowings_admin
        FOREIGN KEY (created_by)
        REFERENCES users (user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================
-- 6. BORROW_DETAILS
-- Chi tiet tung ban sao trong mot phieu muon
-- return_date IS NULL nghia la chua tra (BR02, BR03, BR04)
-- =============================================================
CREATE TABLE IF NOT EXISTS borrow_details (
    id INT AUTO_INCREMENT,
    borrow_id INT NOT NULL,
    copy_id INT NOT NULL,
    return_date DATE DEFAULT NULL,

    PRIMARY KEY (id),
    UNIQUE KEY uq_borrow_details_borrow_copy (borrow_id, copy_id),
    KEY idx_borrow_details_borrow (borrow_id),
    KEY idx_borrow_details_copy (copy_id),
    KEY idx_borrow_details_return_date (return_date),

    CONSTRAINT fk_borrow_details_borrowing
        FOREIGN KEY (borrow_id)
        REFERENCES borrowings (borrow_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_borrow_details_copy
        FOREIGN KEY (copy_id)
        REFERENCES book_copies (copy_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================
-- 7. RESERVATIONS
-- Dat truoc sach kieu don gian (BR19-BR21)
-- Khong khoa ban sao; khong tinh vao gioi han 5 cuon cua BR02.
-- Han nhan = reserved_date + 3 ngay (tinh khi truy van).
-- =============================================================
CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT AUTO_INCREMENT,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    reserved_date DATE NOT NULL,
    status ENUM('Pending', 'Fulfilled', 'Cancelled') NOT NULL DEFAULT 'Pending',

    PRIMARY KEY (reservation_id),
    KEY idx_reservations_member_status (member_id, status),
    KEY idx_reservations_book_status (book_id, status),
    KEY idx_reservations_date (reserved_date),

    CONSTRAINT fk_reservations_member
        FOREIGN KEY (member_id)
        REFERENCES users (user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_reservations_book
        FOREIGN KEY (book_id)
        REFERENCES books (book_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================
-- KET THUC TAO CAU TRUC DATABASE (7 BANG)
-- Du lieu mau (categories, Admin dau tien) nap bang file seed rieng.
-- =============================================================

ALTER TABLE users
    MODIFY name VARCHAR(100) NULL,
    ADD UNIQUE KEY uq_users_phone (phone);

SHOW CREATE TABLE users;
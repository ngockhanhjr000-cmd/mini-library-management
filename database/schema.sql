-- ============================================================
-- MINI LIBRARY | database/schema.sql
-- MySQL 8.x / MariaDB (XAMPP)
-- Chay file nay truoc seed.sql.
-- ============================================================

CREATE DATABASE IF NOT EXISTS mini_library
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mini_library;

-- 1. Vai tro tai khoan
CREATE TABLE IF NOT EXISTS roles (
    role_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_code VARCHAR(20) NOT NULL,
    role_name VARCHAR(50) NOT NULL,
    description VARCHAR(255) NULL,
    CONSTRAINT uq_roles_role_code UNIQUE (role_code),
    CONSTRAINT uq_roles_role_name UNIQUE (role_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tai khoan dang nhap
CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    username VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NULL,
    phone VARCHAR(20) NULL,
    status TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '1=hoat dong, 0=vo hieu hoa',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login_at DATETIME NULL,
    CONSTRAINT uq_users_username UNIQUE (username),
    CONSTRAINT uq_users_email UNIQUE (email),
    CONSTRAINT fk_users_role FOREIGN KEY (role_id)
        REFERENCES roles(role_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_users_role_status (role_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Ho so doc gia; moi ho so gan toi da mot tai khoan
CREATE TABLE IF NOT EXISTS readers (
    reader_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    reader_code VARCHAR(20) NOT NULL,
    class_name VARCHAR(50) NULL,
    faculty VARCHAR(100) NULL,
    CONSTRAINT uq_readers_user UNIQUE (user_id),
    CONSTRAINT uq_readers_code UNIQUE (reader_code),
    CONSTRAINT fk_readers_user FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Danh muc sach
CREATE TABLE IF NOT EXISTS categories (
    category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description VARCHAR(255) NULL,
    CONSTRAINT uq_categories_name UNIQUE (category_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Nha xuat ban
CREATE TABLE IF NOT EXISTS publishers (
    publisher_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    publisher_name VARCHAR(150) NOT NULL,
    address VARCHAR(255) NULL,
    CONSTRAINT uq_publishers_name UNIQUE (publisher_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tac gia
CREATE TABLE IF NOT EXISTS authors (
    author_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author_name VARCHAR(100) NOT NULL,
    biography TEXT NULL,
    INDEX idx_authors_name (author_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Dau sach (mot dau sach co the co nhieu ban sao)
CREATE TABLE IF NOT EXISTS books (
    book_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    publisher_id INT UNSIGNED NULL,
    book_code VARCHAR(20) NOT NULL,
    isbn VARCHAR(20) NULL,
    title VARCHAR(150) NOT NULL,
    published_year SMALLINT UNSIGNED NULL,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_books_book_code UNIQUE (book_code),
    CONSTRAINT uq_books_isbn UNIQUE (isbn),
    CONSTRAINT fk_books_category FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_books_publisher FOREIGN KEY (publisher_id)
        REFERENCES publishers(publisher_id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_books_title (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Bang trung gian: mot sach co nhieu tac gia va nguoc lai
CREATE TABLE IF NOT EXISTS book_authors (
    book_id INT UNSIGNED NOT NULL,
    author_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_book_authors_book FOREIGN KEY (book_id)
        REFERENCES books(book_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_book_authors_author FOREIGN KEY (author_id)
        REFERENCES authors(author_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_book_authors_author (author_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tung ban sao vat ly cua dau sach
CREATE TABLE IF NOT EXISTS book_copies (
    copy_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    barcode VARCHAR(30) NOT NULL,
    condition_status VARCHAR(20) NOT NULL DEFAULT 'GOOD'
        COMMENT 'GOOD, DAMAGED, LOST',
    acquired_at DATE NULL,
    note VARCHAR(255) NULL,
    CONSTRAINT uq_book_copies_barcode UNIQUE (barcode),
    CONSTRAINT fk_book_copies_book FOREIGN KEY (book_id)
        REFERENCES books(book_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_book_copies_book (book_id),
    INDEX idx_book_copies_condition (condition_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Phieu muon; created_by la tai khoan lap/tiep nhan phieu
CREATE TABLE IF NOT EXISTS borrow_slips (
    slip_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reader_id INT UNSIGNED NOT NULL,
    created_by INT UNSIGNED NOT NULL,
    borrow_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) NOT NULL DEFAULT 'BORROWING'
        COMMENT 'REQUESTED, APPROVED, BORROWING, PARTIAL, RETURNED, REJECTED, CANCELLED',
    note VARCHAR(255) NULL,
    CONSTRAINT fk_borrow_slips_reader FOREIGN KEY (reader_id)
        REFERENCES readers(reader_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_borrow_slips_creator FOREIGN KEY (created_by)
        REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_borrow_slips_reader_date (reader_id, borrow_date),
    INDEX idx_borrow_slips_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Chi tiet tung ban sao trong phieu muon
CREATE TABLE IF NOT EXISTS borrow_details (
    detail_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slip_id INT UNSIGNED NOT NULL,
    copy_id INT UNSIGNED NOT NULL,
    due_date DATE NOT NULL,
    return_date DATETIME NULL,
    condition_on_return VARCHAR(20) NULL
        COMMENT 'GOOD, DAMAGED, LOST; ghi nhan khi tra sach',
    return_note VARCHAR(255) NULL,
    CONSTRAINT uq_borrow_details_slip_copy UNIQUE (slip_id, copy_id),
    CONSTRAINT fk_borrow_details_slip FOREIGN KEY (slip_id)
        REFERENCES borrow_slips(slip_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_borrow_details_copy FOREIGN KEY (copy_id)
        REFERENCES book_copies(copy_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_borrow_details_due_return (due_date, return_date),
    INDEX idx_borrow_details_copy_return (copy_id, return_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Luu y nghiep vu:
-- Tinh trang dang duoc muon duoc suy ra tu borrow_details.return_date IS NULL.
-- Khong danh dau GOOD/DAMAGED trong condition_status de thay cho tinh trang muon.
-- Khi tao phieu muon, PHP can dung transaction va khoa ban sao (SELECT ... FOR UPDATE)
-- de tranh cho muon cung mot copy cho hai phieu dang hoat dong.

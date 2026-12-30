-- ============================================================
-- MINI LIBRARY | database/seed.sql
-- Du lieu mau tieng Viet. Chay schema.sql truoc file nay.
-- Tai khoan demo: admin01 / Demo@123
--                thuthu01 / Demo@123
--                khanh07 / Demo@123
--                minhanh / Demo@123
-- Tat ca tai khoan demo deu dung cung mot password_hash mau.
-- Khong dung tai khoan/mat khau nay tren he thong that.
-- ============================================================

USE mini_library;

INSERT INTO roles (role_id, role_code, role_name, description) VALUES
(1, 'ADMIN', 'Quản trị viên', 'Quản lý tài khoản và toàn bộ hệ thống'),
(2, 'LIBRARIAN', 'Thủ thư', 'Quản lý sách và nghiệp vụ mượn trả'),
(3, 'READER', 'Độc giả', 'Tra cứu và đăng ký mượn sách')
ON DUPLICATE KEY UPDATE
role_code = VALUES(role_code), role_name = VALUES(role_name), description = VALUES(description);

-- Hash duoc tao bang PHP password_hash('Demo@123', PASSWORD_DEFAULT).
INSERT INTO users
(user_id, role_id, username, password_hash, full_name, email, phone, status, created_at)
VALUES
(1, 1, 'admin01', '$2y$12$NnqayO/z.BF6ZQ7GiRMnBOeeFf6jMWPP8pfaFadqQSV3W5lwjm5WW', 'Nguyễn Văn Minh', 'admin@minilibrary.local', '0901000001', 1, NOW()),
(2, 2, 'thuthu01', '$2y$12$NnqayO/z.BF6ZQ7GiRMnBOeeFf6jMWPP8pfaFadqQSV3W5lwjm5WW', 'Trần Thị Lan', 'thuthu@minilibrary.local', '0901000002', 1, NOW()),
(3, 3, 'khanh07', '$2y$12$NnqayO/z.BF6ZQ7GiRMnBOeeFf6jMWPP8pfaFadqQSV3W5lwjm5WW', 'Nguyễn Ngọc Khánh', 'khanh07@minilibrary.local', '0901000003', 1, NOW()),
(4, 3, 'minhanh', '$2y$12$NnqayO/z.BF6ZQ7GiRMnBOeeFf6jMWPP8pfaFadqQSV3W5lwjm5WW', 'Lê Minh Anh', 'minhanh@minilibrary.local', '0901000004', 1, NOW())
ON DUPLICATE KEY UPDATE
role_id = VALUES(role_id), password_hash = VALUES(password_hash),
full_name = VALUES(full_name), email = VALUES(email), phone = VALUES(phone), status = VALUES(status);

INSERT INTO readers (reader_id, user_id, reader_code, class_name, faculty) VALUES
(1, 3, 'DG001', 'CNTT D2025A', 'Công nghệ thông tin'),
(2, 4, 'DG002', 'CNTT D2025B', 'Công nghệ thông tin')
ON DUPLICATE KEY UPDATE
user_id = VALUES(user_id), reader_code = VALUES(reader_code),
class_name = VALUES(class_name), faculty = VALUES(faculty);

INSERT INTO categories (category_id, category_name, description) VALUES
(1, 'Công nghệ thông tin', 'Sách về máy tính và công nghệ'),
(2, 'Cơ sở dữ liệu', 'Giáo trình và tài liệu về cơ sở dữ liệu'),
(3, 'Kỹ năng mềm', 'Kỹ năng học tập và làm việc'),
(4, 'Kinh tế', 'Sách kinh tế và quản trị')
ON DUPLICATE KEY UPDATE category_name = VALUES(category_name), description = VALUES(description);

INSERT INTO publishers (publisher_id, publisher_name, address) VALUES
(1, 'Nhà xuất bản Giáo dục Việt Nam', 'Hà Nội'),
(2, 'Nhà xuất bản Thông tin và Truyền thông', 'Hà Nội'),
(3, 'Nhà xuất bản Đại học Quốc gia Hà Nội', 'Hà Nội')
ON DUPLICATE KEY UPDATE publisher_name = VALUES(publisher_name), address = VALUES(address);

INSERT INTO authors (author_id, author_name, biography) VALUES
(1, 'Nguyễn Minh Tuấn', 'Dữ liệu tác giả mẫu phục vụ thực hành.'),
(2, 'Trần Thị Mai', 'Dữ liệu tác giả mẫu phục vụ thực hành.'),
(3, 'Lê Hoàng Nam', 'Dữ liệu tác giả mẫu phục vụ thực hành.'),
(4, 'Phạm Thu Hà', 'Dữ liệu tác giả mẫu phục vụ thực hành.')
ON DUPLICATE KEY UPDATE author_name = VALUES(author_name), biography = VALUES(biography);

INSERT INTO books
(book_id, category_id, publisher_id, book_code, isbn, title, published_year, description)
VALUES
(1, 1, 2, 'BK001', '9786048000011', 'Lập trình PHP cơ bản', 2023, 'Tài liệu nhập môn lập trình PHP.'),
(2, 2, 1, 'BK002', '9786048000012', 'Cơ sở dữ liệu', 2022, 'Giáo trình về mô hình dữ liệu và SQL.'),
(3, 1, 3, 'BK003', '9786048000013', 'Cấu trúc dữ liệu và giải thuật', 2024, 'Các cấu trúc dữ liệu và thuật toán cơ bản.'),
(4, 3, 1, 'BK004', '9786048000014', 'Kỹ năng học tập đại học', 2021, 'Phương pháp học tập và nghiên cứu.'),
(5, 1, 2, 'BK005', '9786048000015', 'Phân tích và thiết kế hệ thống', 2023, 'Nhập môn phân tích và thiết kế hệ thống thông tin.')
ON DUPLICATE KEY UPDATE
category_id = VALUES(category_id), publisher_id = VALUES(publisher_id),
book_code = VALUES(book_code), isbn = VALUES(isbn), title = VALUES(title),
published_year = VALUES(published_year), description = VALUES(description);

INSERT INTO book_authors (book_id, author_id) VALUES
(1, 1), (1, 2), (2, 2), (3, 3), (4, 4), (5, 1), (5, 3)
ON DUPLICATE KEY UPDATE author_id = VALUES(author_id);

INSERT INTO book_copies (copy_id, book_id, barcode, condition_status, acquired_at, note) VALUES
(1, 1, 'ML-BK001-001', 'GOOD', '2026-01-10', NULL),
(2, 1, 'ML-BK001-002', 'GOOD', '2026-01-10', NULL),
(3, 2, 'ML-BK002-001', 'GOOD', '2026-01-12', NULL),
(4, 2, 'ML-BK002-002', 'GOOD', '2026-01-12', NULL),
(5, 3, 'ML-BK003-001', 'GOOD', '2026-02-01', NULL),
(6, 4, 'ML-BK004-001', 'GOOD', '2026-02-01', NULL),
(7, 5, 'ML-BK005-001', 'DAMAGED', '2026-02-15', 'Bìa sách bị rách nhẹ'),
(8, 5, 'ML-BK005-002', 'GOOD', '2026-02-15', NULL)
ON DUPLICATE KEY UPDATE
book_id = VALUES(book_id), condition_status = VALUES(condition_status),
acquired_at = VALUES(acquired_at), note = VALUES(note);

INSERT INTO borrow_slips (slip_id, reader_id, created_by, borrow_date, status, note) VALUES
(1, 1, 2, DATE_SUB(NOW(), INTERVAL 2 DAY), 'BORROWING', 'Phiếu mượn mẫu còn trong hạn'),
(2, 2, 2, DATE_SUB(NOW(), INTERVAL 20 DAY), 'BORROWING', 'Phiếu mượn mẫu đã quá hạn'),
(3, 1, 2, DATE_SUB(NOW(), INTERVAL 30 DAY), 'RETURNED', 'Phiếu mượn mẫu đã trả đủ sách')
ON DUPLICATE KEY UPDATE
reader_id = VALUES(reader_id), created_by = VALUES(created_by),
borrow_date = VALUES(borrow_date), status = VALUES(status), note = VALUES(note);

INSERT INTO borrow_details
(detail_id, slip_id, copy_id, due_date, return_date, condition_on_return, return_note)
VALUES
(1, 1, 1, DATE_ADD(CURDATE(), INTERVAL 7 DAY), NULL, NULL, NULL),
(2, 2, 3, DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL, NULL, NULL),
(3, 3, 5, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 12 DAY), 'GOOD', 'Đã trả sách nguyên vẹn')
ON DUPLICATE KEY UPDATE
slip_id = VALUES(slip_id), copy_id = VALUES(copy_id), due_date = VALUES(due_date),
return_date = VALUES(return_date), condition_on_return = VALUES(condition_on_return),
return_note = VALUES(return_note);

-- Ket qua mong doi sau khi chay seed:
-- 5 dau sach; 2 doc gia hoat dong; 2 phieu dang co sach chua tra; 1 phieu qua han.

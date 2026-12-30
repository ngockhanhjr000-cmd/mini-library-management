-- ============================================================
-- MINI LIBRARY | database/queries-dashboard.sql
-- Chay sau schema.sql va seed.sql.
-- ============================================================
USE mini_library;

-- CAU 1: Tong so dau sach va so doc gia dang hoat dong.
-- books la dau sach; readers la ho so doc gia; status=1 la tai khoan hoat dong.
SELECT
    (SELECT COUNT(*) FROM books) AS tong_dau_sach,
    (
        SELECT COUNT(*)
        FROM readers r
        INNER JOIN users u ON u.user_id = r.user_id
        WHERE u.status = 1
    ) AS tong_doc_gia_dang_hoat_dong;

-- CAU 2: So phieu muon dang con it nhat mot cuon chua tra.
-- Dem phieu (DISTINCT slip_id), khong dem tung cuon sach.
SELECT
    COUNT(DISTINCT bd.slip_id) AS so_phieu_dang_muon
FROM borrow_details bd
INNER JOIN borrow_slips bs ON bs.slip_id = bd.slip_id
WHERE bd.return_date IS NULL
  AND bs.status IN ('BORROWING', 'PARTIAL');

-- CAU 3: Danh sach sach qua han chua duoc tra.
SELECT
    bs.slip_id,
    r.reader_code,
    u.full_name AS ten_doc_gia,
    b.title AS ten_sach,
    bd.due_date AS han_tra,
    DATEDIFF(CURDATE(), bd.due_date) AS so_ngay_qua_han
FROM borrow_details bd
INNER JOIN borrow_slips bs ON bs.slip_id = bd.slip_id
INNER JOIN readers r ON r.reader_id = bs.reader_id
INNER JOIN users u ON u.user_id = r.user_id
INNER JOIN book_copies bc ON bc.copy_id = bd.copy_id
INNER JOIN books b ON b.book_id = bc.book_id
WHERE bd.return_date IS NULL
  AND bd.due_date < CURDATE()
ORDER BY bd.due_date ASC;

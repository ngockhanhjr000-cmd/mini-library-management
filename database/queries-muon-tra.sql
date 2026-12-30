USE mini_library;

-- Câu 1: Các sách đang được mượn, kèm độc giả và hạn trả
SELECT bs.slip_id, r.reader_code, u.full_name, bc.barcode, b.title, bd.due_date
FROM borrow_details bd
INNER JOIN borrow_slips bs ON bs.slip_id = bd.slip_id
INNER JOIN readers r ON r.reader_id = bs.reader_id
INNER JOIN users u ON u.user_id = r.user_id
INNER JOIN book_copies bc ON bc.copy_id = bd.copy_id
INNER JOIN books b ON b.book_id = bc.book_id
WHERE bd.return_date IS NULL
  AND bs.status IN ('BORROWING', 'PARTIAL')
ORDER BY bd.due_date;

-- Câu 2: Lịch sử mượn của độc giả DG001
SELECT bs.slip_id, bs.borrow_date, b.title, bd.due_date, bd.return_date, bs.status
FROM readers r
INNER JOIN borrow_slips bs ON bs.reader_id = r.reader_id
INNER JOIN borrow_details bd ON bd.slip_id = bs.slip_id
INNER JOIN book_copies bc ON bc.copy_id = bd.copy_id
INNER JOIN books b ON b.book_id = bc.book_id
WHERE r.reader_code = 'DG001'
ORDER BY bs.borrow_date DESC;

-- Câu 3: Sách đã trả và tình trạng khi trả
SELECT bd.slip_id, b.title, bc.barcode, bd.return_date,
       bd.condition_on_return, bd.return_note
FROM borrow_details bd
INNER JOIN book_copies bc ON bc.copy_id = bd.copy_id
INNER JOIN books b ON b.book_id = bc.book_id
WHERE bd.return_date IS NOT NULL
ORDER BY bd.return_date DESC;

USE mini_library;

-- Câu 1: Danh sách đầu sách kèm danh mục và nhà xuất bản
SELECT b.book_code, b.title, c.category_name, p.publisher_name, b.published_year
FROM books b
INNER JOIN categories c ON c.category_id = b.category_id
LEFT JOIN publishers p ON p.publisher_id = b.publisher_id
ORDER BY b.book_code;

-- Câu 2: Mỗi đầu sách kèm các tác giả
SELECT b.book_code, b.title,
       GROUP_CONCAT(a.author_name ORDER BY a.author_name SEPARATOR ', ') AS tac_gia
FROM books b
INNER JOIN book_authors ba ON ba.book_id = b.book_id
INNER JOIN authors a ON a.author_id = ba.author_id
GROUP BY b.book_id, b.book_code, b.title
ORDER BY b.book_code;

-- Câu 3: Các bản sao còn tốt và đang không được mượn
SELECT bc.barcode, b.title, bc.condition_status
FROM book_copies bc
INNER JOIN books b ON b.book_id = bc.book_id
WHERE bc.condition_status = 'GOOD'
  AND NOT EXISTS (
      SELECT 1 FROM borrow_details bd
      WHERE bd.copy_id = bc.copy_id AND bd.return_date IS NULL
  )
ORDER BY bc.barcode;

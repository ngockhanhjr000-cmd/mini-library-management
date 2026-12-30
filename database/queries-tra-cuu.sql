USE mini_library;

-- Câu 1: Tìm sách có tên chứa "dữ liệu"
SELECT b.book_code, b.title, c.category_name
FROM books b
INNER JOIN categories c ON c.category_id = b.category_id
WHERE b.title LIKE '%dữ liệu%'
ORDER BY b.title;

-- Câu 2: Tìm sách theo tên tác giả
SELECT b.book_code, b.title, a.author_name
FROM books b
INNER JOIN book_authors ba ON ba.book_id = b.book_id
INNER JOIN authors a ON a.author_id = ba.author_id
WHERE a.author_name LIKE '%Trần Thị Mai%'
ORDER BY b.title;

-- Câu 3: Sách Công nghệ thông tin còn bản sao mượn được
SELECT b.book_code, b.title, COUNT(bc.copy_id) AS so_ban_con
FROM books b
INNER JOIN categories c ON c.category_id = b.category_id
INNER JOIN book_copies bc ON bc.book_id = b.book_id
WHERE c.category_name = 'Công nghệ thông tin'
  AND bc.condition_status = 'GOOD'
  AND NOT EXISTS (
      SELECT 1 FROM borrow_details bd
      WHERE bd.copy_id = bc.copy_id AND bd.return_date IS NULL
  )
GROUP BY b.book_id, b.book_code, b.title
ORDER BY b.book_code;

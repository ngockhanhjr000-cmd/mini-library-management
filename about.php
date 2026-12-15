<?php
$members = ['Nguyễn Ngọc Khánh', 'Trịnh Thị Tuyết Nga', 'Trần Thị Liễu', 'Nguyễn Thị Dịu Hiền', 'Chưa cập nhật'];
$functions = ['Quản lý tài khoản và phân quyền', 'Quản lý sách, danh mục và bản sao', 'Tra cứu và tìm kiếm sách', 'Quản lý mượn – trả sách', 'Thống kê và báo cáo'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Giới thiệu Nhóm 3</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f5f5;color:#222;margin:0;line-height:1.6}header{background:#263238;color:white;padding:24px}main,header div{max-width:850px;margin:auto}main{background:white;padding:24px;margin:24px auto}h1{font-size:26px}h2{font-size:20px;border-bottom:1px solid #ddd;padding-bottom:8px}li{margin:6px 0}@media(max-width:900px){main{margin:16px}}
</style>
</head>
<body>
<header><div><h1>Hệ thống quản lý thư viện mini</h1><p>Nhóm 3 – Bài tập lớn môn Lập trình Web</p></div></header>
<main>
<h2>Giới thiệu Nhóm 3</h2>
<p>Lớp CNTT D2025A – Trường Đại học Thủ đô Hà Nội</p>
<ol><?php foreach($members as $member): ?><li><?= htmlspecialchars($member, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ol>
<h2>Giới thiệu đề tài</h2>
<p>Xây dựng ứng dụng quản lý đầu sách, bản sao, độc giả và quy trình mượn – trả tại thư viện khoa hoặc phòng đọc nhỏ.</p>
<p>Đối tượng sử dụng: độc giả, thủ thư và quản trị viên.</p>
<h2>Chức năng dự kiến</h2>
<ol><?php foreach($functions as $function): ?><li><?= htmlspecialchars($function, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ol>
<h2>Công nghệ sử dụng</h2><p>PHP 8.x, MySQL, PDO, HTML5, CSS, JavaScript, Fetch API và MVC tự xây dựng.</p>
<p>Trạng thái: Đang khởi tạo dự án.</p>
</main>
</body>
</html>

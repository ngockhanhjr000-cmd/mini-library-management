# Hệ thống quản lý thư viện mini – Nhóm 3
Môn Lập trình Web · CNTT D2025A · Đại học Thủ đô Hà Nội.

## Phân công dự kiến (nhóm xác nhận lại)
| Thành viên | Phần việc |
|---|---|
| Nguyễn Ngọc Khánh | Tài khoản, đăng nhập và phân quyền |
| Trịnh Thị Tuyết Nga | Sách, danh mục, bản sao |
| Trần Thị Liễu | Tra cứu và tìm kiếm |
| Nguyễn Thị Dịu Hiền | Quản lý mượn – trả |
| Thành viên thứ 5 (chưa cập nhật) | Thống kê, báo cáo |

## Công nghệ và chức năng
PHP 8.x, MySQL, PDO, HTML5, CSS, JavaScript, Fetch API, MVC tự xây dựng (mục tiêu cuối kỳ).
Các nhóm chức năng: quản lý tài khoản; quản lý sách/danh mục/bản sao; tra cứu; mượn–trả; thống kê/báo cáo.

## Chạy local
1. Chép nội dung vào C:\xampp\htdocs\mini-library-management, giữ lại about.php, index.php và các thư mục MVC đã có.
2. Bật Apache, mở http://localhost/mini-library-management/login.php.
3. Nhập dữ liệu demo để kiểm tra validation PHP; mở Dashboard demo bằng liên kết bên dưới form.
4. Buổi 3 không cần MySQL.

## Form và giao diện
- login.php: gửi POST, validation server, giữ username, mã hóa output, token CSRF, hiện/ẩn mật khẩu; chưa xác thực.
- dashboard.php: tổng quan sử dụng số liệu mẫu.
- book-form.php, search.php, borrow.php, return.php: kế thừa form buổi 2, chưa xử lý CRUD/validation nghiệp vụ phía server.
- public/css/library.css: giao diện dùng chung.

## Tài liệu checkpoint buổi 3
- [Wireframe](docs/wireframe.md)
- [Quy tắc validation](docs/validation.md)
- [Route dự kiến](docs/routes.md)
- [Checklist kiểm thử](docs/kiem-thu.md)

Mỗi thành viên tự thực hiện và commit phần việc thực tế. Chưa triển khai MySQL, cơ chế xác thực/phân quyền thật, JSON API hoặc MVC hoàn chỉnh.

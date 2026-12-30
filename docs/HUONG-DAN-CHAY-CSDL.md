# Hướng dẫn chạy CSDL MINI LIBRARY (Bài 4)

## 1. Yêu cầu
- XAMPP có Apache và MySQL/MariaDB.
- phpMyAdmin truy cập được tại `http://localhost/phpmyadmin`.

## 2. Import database
1. Mở XAMPP Control Panel, bật **MySQL**.
2. Mở `http://localhost/phpmyadmin`.
3. Chọn tab **Import**.
4. Chọn file `database/schema.sql`, bấm **Import/Go**.
5. Tiếp tục import `database/seed.sql`.
6. Chọn database `mini_library`, mở tab SQL và chạy nội dung `database/queries-dashboard.sql`.

`schema.sql` tự tạo database `mini_library` và 11 bảng. `seed.sql` thêm dữ liệu mẫu tiếng Việt.

## 3. Tài khoản thực hành
Các tài khoản mẫu đều có mật khẩu `Demo@123`:

| Vai trò | Username | Password |
|---|---|---|
| Quản trị viên | `admin01` | `Demo@123` |
| Thủ thư | `thuthu01` | `Demo@123` |
| Độc giả | `khanh07` | `Demo@123` |
| Độc giả | `minhanh` | `Demo@123` |

Đây là tài khoản chỉ dùng để thực hành trên máy local. Không sử dụng mật khẩu này trên hệ thống thật.

## 4. Kết quả dữ liệu mẫu dự kiến
- 3 vai trò.
- 4 tài khoản, trong đó 2 tài khoản độc giả.
- 5 đầu sách và 8 bản sao sách.
- 3 phiếu mượn, gồm 2 phiếu còn sách chưa trả và 1 phiếu đã trả.
- Có 1 chi tiết mượn quá hạn để kiểm thử truy vấn Dashboard.

## 5. Ba truy vấn cá nhân
File `database/queries-dashboard.sql` có 3 câu SELECT:
1. Tổng đầu sách và số độc giả có tài khoản hoạt động.
2. Số phiếu đang mượn (đếm phiếu, không đếm từng cuốn).
3. Danh sách chi tiết sách quá hạn chưa trả, có JOIN nhiều bảng.

## 6. Lưu ý về trạng thái hiện tại của website
Các file PHP hiện tại vẫn là phiên bản giao diện/validation demo. Việc import schema và seed **chưa tự động kết nối** `login.php` hoặc `dashboard.php` với MySQL. Bước tích hợp PDO, xác thực tài khoản và truy vấn Dashboard sẽ thực hiện ở buổi tiếp theo.

<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Quản lý sách | Mini Library</title>
        <link rel="stylesheet" href="public/css/library.css">
    </head>
    <body>
        <!-- Thanh điều hướng dùng chung -->
        <aside class="sidebar">
            <a class="brand" href="dashboard.php">
                <span class="brand-icon">▤</span>
                <div><strong>Mini Library</strong><small>ĐẠI HỌC THỦ ĐÔ HÀ NỘI</small></div>
            </a>
            <div class="nav-label">QUẢN LÝ THƯ VIỆN</div>
            <nav>
                <a href="dashboard.php" class=""><span class="nav-icon">⌂</span>Tổng quan</a>
                <a href="book-form.php" class="active"><span class="nav-icon">▤</span>Quản lý sách</a>
                <a href="search.php" class=""><span class="nav-icon">⌕</span>Tra cứu sách</a>
                <a href="borrow.php" class=""><span class="nav-icon">↗</span>Mượn sách</a>
                <a href="return.php" class=""><span class="nav-icon">↙</span>Trả sách</a>
                <a href="about.php"><span class="nav-icon">◎</span>Giới thiệu nhóm</a>
                <a href="login.php"><span class="nav-icon">↪</span>Về đăng nhập</a>
            </nav>
            <div class="side-bottom">Nhóm 3 · CNTT D2025A<br>Phiên bản thiết kế học phần</div>
        </aside>
        <div class="main">
            <!-- Thanh thông tin phía trên -->
            <header class="topbar">
                <div class="crumb">Thư viện / <b>Quản lý sách</b></div>
                <div class="user">
                    <div class="avatar">TL</div>
                    <div><b>Thủ thư</b><small>Tài khoản minh họa</small></div>
                </div>
            </header>
            <!-- Nội dung chính của trang -->
            <main class="content">
                <div class="heading">
                    <div>
                        <h1>Quản lý sách</h1>
                        <p class="muted">Thêm hoặc chỉnh sửa thông tin đầu sách trong thư viện.</p>
                    </div>
                    <span class="tag">Bản demo giao diện</span>
                </div>
                <div class="form-layout">
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Thông tin đầu sách</h2>
                        </div>
                        <div class="panel-body">
                            <!-- Biểu mẫu nhập liệu -->
                            <form id="form" method="post">
                                <div class="fields">
                                    <div class="field">
                                        <label for="code">Mã sách <span class=required>*</span></label>
                                        <input id="code" name="code" type="text" placeholder="VD: S001" required>
                                    </div>
                                    <div class="field">
                                        <label for="title">Tên sách <span class=required>*</span></label>
                                        <input id="title" name="title" type="text" placeholder="Nhập tên sách" required>
                                    </div>
                                    <div class="field">
                                        <label for="author">Tác giả <span class=required>*</span></label>
                                        <input id="author" name="author" type="text" placeholder="Nhập tên tác giả" required>
                                    </div>
                                    <div class="field">
                                        <label for="category">Danh mục</label>
                                        <select id="category" name="category" required>
                                            <option value="">Chọn danh mục</option>
                                            <option value="it">Công nghệ thông tin</option>
                                            <option value="lit">Văn học</option>
                                            <option value="eco">Kinh tế</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="publisher">Nhà xuất bản </label>
                                        <input id="publisher" name="publisher" type="text" placeholder="Nhập nhà xuất bản" >
                                    </div>
                                    <div class="field">
                                        <label for="year">Năm xuất bản </label>
                                        <input id="year" name="year" type="number" placeholder="2025" min="1000" max="2026">
                                    </div>
                                    <div class="field full">
                                        <label for="description">Mô tả</label>
                                        <textarea name="description" id="description" placeholder="Nhập nội dung nếu có..."></textarea>
                                    </div>
                                </div>
                                <div class="actions">
                                    <button class="btn" type="submit">Lưu thông tin sách</button>
                                    <button class="btn secondary" type="reset">Nhập lại</button>
                                </div>
                                <p class="message" id="message" role="status"></p>
                            </form>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Lưu ý nghiệp vụ</h2>
                        </div>
                        <div class="panel-body">
                            <p class="note">Các trường có dấu * là bắt buộc.</p>
                            <ul class="rules">
                                <li>Mã sách phải là duy nhất.</li>
                                <li>Mỗi đầu sách có thể có nhiều bản sao.</li>
                                <li>Kiểm tra năm xuất bản trước khi lưu.</li>
                            </ul>
                        </div>
                    </section>
                </div>
            </main>
            <!-- Thông tin cuối trang -->
            <footer class="footer">© 2026 Mini Library · Nhóm 3 · CNTT D2025A</footer>
        </div>
        <!-- Xử lý tương tác trên trình duyệt -->
        <script>
            // Lấy form và vùng thông báo.
            const form = document.getElementById('form');
            const message = document.getElementById('message');

            // Bản demo chỉ kiểm tra dữ liệu, chưa gửi dữ liệu tới MySQL.
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                message.textContent = 'Thông tin hợp lệ. Bản demo chưa lưu dữ liệu vào MySQL.';
            });

            // Xóa thông báo khi người dùng nhập lại.
            form.addEventListener('reset', function () {
                message.textContent = '';
            });
        </script>
    </body>
</html>

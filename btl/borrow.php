<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mượn sách | Mini Library</title>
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
                <a href="book-form.php" class=""><span class="nav-icon">▤</span>Quản lý sách</a>
                <a href="search.php" class=""><span class="nav-icon">⌕</span>Tra cứu sách</a>
                <a href="borrow.php" class="active"><span class="nav-icon">↗</span>Mượn sách</a>
                <a href="return.php" class=""><span class="nav-icon">↙</span>Trả sách</a>
                <a href="about.php"><span class="nav-icon">◎</span>Giới thiệu nhóm</a>
                <a href="login.php"><span class="nav-icon">↪</span>Về đăng nhập</a>
            </nav>
            <div class="side-bottom">Nhóm 3 · CNTT D2025A<br>Phiên bản thiết kế học phần</div>
        </aside>
        <div class="main">
            <!-- Thanh thông tin phía trên -->
            <header class="topbar">
                <div class="crumb">Thư viện / <b>Mượn sách</b></div>
                <div class="user">
                    <div class="avatar">TL</div>
                    <div><b>Thủ thư</b><small>Tài khoản minh họa</small></div>
                </div>
            </header>
            <!-- Nội dung chính của trang -->
            <main class="content">
                <div class="heading">
                    <div>
                        <h1>Mượn sách</h1>
                        <p class="muted">Ghi nhận lượt mượn bản sao sách cho độc giả.</p>
                    </div>
                    <span class="tag">Bản demo giao diện</span>
                </div>
                <div class="form-layout">
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Phiếu mượn sách</h2>
                        </div>
                        <div class="panel-body">
                            <!-- Biểu mẫu nhập liệu -->
                            <form id="form" method="post">
                                <div class="fields">
                                    <div class="field">
                                        <label for="reader">Mã độc giả <span class=required>*</span></label>
                                        <input id="reader" name="reader" type="text" placeholder="VD: DG001" required>
                                    </div>
                                    <div class="field">
                                        <label for="copy">Mã bản sao <span class=required>*</span></label>
                                        <input id="copy" name="copy" type="text" placeholder="VD: BS001" required>
                                    </div>
                                    <div class="field">
                                        <label for="borrowDate">Ngày mượn <span class=required>*</span></label>
                                        <input id="borrowDate" name="borrowDate" type="date" placeholder="" required>
                                    </div>
                                    <div class="field">
                                        <label for="dueDate">Hạn trả <span class=required>*</span></label>
                                        <input id="dueDate" name="dueDate" type="date" placeholder="" required readonly>
                                        <small class="help">Tự tính 14 ngày sau ngày mượn.</small>
                                    </div>
                                </div>
                                <div class="actions">
                                    <button class="btn" type="submit">Xác nhận mượn</button>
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
                                <li>Bản sao phải đang rảnh.</li>
                                <li>Tài khoản độc giả không bị khóa.</li>
                                <li>Không vượt hạn mức mượn.</li>
                                <li>Hạn trả 14 ngày là cấu hình minh họa.</li>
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

            // Tính hạn trả sau 14 ngày kể từ ngày mượn.
            const borrowDate = document.getElementById('borrowDate');
            const dueDate = document.getElementById('dueDate');

            function calculateDueDate() {
                if (!borrowDate.value) {
                    dueDate.value = '';
                    return;
                }

                const date = new Date(borrowDate.value + 'T00:00:00Z');
                date.setUTCDate(date.getUTCDate() + 14);
                dueDate.value = date.toISOString().slice(0, 10);
            }

            borrowDate.onchange = calculateDueDate;
            form.addEventListener('reset', function () {
                setTimeout(calculateDueDate, 0);
            });
        </script>
    </body>
</html>

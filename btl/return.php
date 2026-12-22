<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Trả sách | Mini Library</title>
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
                <a href="borrow.php" class=""><span class="nav-icon">↗</span>Mượn sách</a>
                <a href="return.php" class="active"><span class="nav-icon">↙</span>Trả sách</a>
                <a href="about.php"><span class="nav-icon">◎</span>Giới thiệu nhóm</a>
                <a href="login.php"><span class="nav-icon">↪</span>Về đăng nhập</a>
            </nav>
            <div class="side-bottom">Nhóm 3 · CNTT D2025A<br>Phiên bản thiết kế học phần</div>
        </aside>
        <div class="main">
            <!-- Thanh thông tin phía trên -->
            <header class="topbar">
                <div class="crumb">Thư viện / <b>Trả sách</b></div>
                <div class="user">
                    <div class="avatar">TL</div>
                    <div><b>Thủ thư</b><small>Tài khoản minh họa</small></div>
                </div>
            </header>
            <!-- Nội dung chính của trang -->
            <main class="content">
                <div class="heading">
                    <div>
                        <h1>Trả sách</h1>
                        <p class="muted">Xác nhận ngày trả và tình trạng bản sao.</p>
                    </div>
                    <span class="tag">Bản demo giao diện</span>
                </div>
                <div class="form-layout">
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Phiếu trả sách</h2>
                        </div>
                        <div class="panel-body">
                            <!-- Biểu mẫu nhập liệu -->
                            <form id="form" method="post">
                                <div class="fields">
                                    <div class="field">
                                        <label for="loan">Mã lượt mượn <span class=required>*</span></label>
                                        <input id="loan" name="loan" type="text" placeholder="VD: LM001" required>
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
                                        <label for="returnDate">Ngày trả <span class=required>*</span></label>
                                        <input id="returnDate" name="returnDate" type="date" placeholder="" required>
                                    </div>
                                    <div class="field">
                                        <label for="condition">Tình trạng sách</label>
                                        <select id="condition" name="condition" >
                                            <option value="good">Bình thường</option>
                                            <option value="damaged">Hư hỏng</option>
                                        </select>
                                    </div>
                                    <div class="field full">
                                        <label for="note">Ghi chú</label>
                                        <textarea name="note" id="note" placeholder="Nhập nội dung nếu có..."></textarea>
                                    </div>
                                </div>
                                <div class="actions">
                                    <button class="btn" type="submit">Xác nhận trả</button>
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
                                <li>Ngày trả không trước ngày mượn.</li>
                                <li>Chỉ thủ thư hoặc admin được xác nhận trả khi triển khai backend.</li>
                                <li>Cập nhật lượt mượn và bản sao cùng lúc.</li>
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

            // Không cho chọn ngày trả trước ngày mượn.
            const borrowDate = document.getElementById('borrowDate');
            const returnDate = document.getElementById('returnDate');

            function validateReturnDate() {
                returnDate.min = borrowDate.value;

                const invalid = borrowDate.value &&
                    returnDate.value &&
                    returnDate.value < borrowDate.value;

                returnDate.setCustomValidity(
                    invalid ? 'Ngày trả không thể nhỏ hơn ngày mượn.' : ''
                );
            }

            borrowDate.onchange = validateReturnDate;
            returnDate.onchange = validateReturnDate;
            form.addEventListener('reset', function () {
                setTimeout(validateReturnDate, 0);
            });
        </script>
    </body>
</html>

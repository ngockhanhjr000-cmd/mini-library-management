<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Đăng nhập | Mini Library</title>
        <link rel="stylesheet" href="public/css/library.css">
    </head>
    <body>
        <main class="login-shell">
            <!-- Khối giới thiệu và hình kệ sách -->
            <section class="login-art">
                <div class="brand">
                    <span class="brand-icon">▤</span>
                    <div><strong>Mini Library</strong><small>ĐẠI HỌC THỦ ĐÔ HÀ NỘI</small></div>
                </div>
                <div class="shelf" role="img" aria-label="Kệ sách thư viện">
                    <div class="shelf-row">
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                    </div>
                    <div class="shelf-row">
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                    </div>
                    <div class="shelf-row">
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                        <div class="book"></div>
                    </div>
                </div>
                <h1>Thư viện trong<br>tầm tay bạn.</h1>
                <p>Tra cứu đầu sách, quản lý bản sao và mượn – trả thuận tiện.</p>
            </section>
            <!-- Khối giao diện đăng nhập -->
            <section class="login-main">
                <div class="login-box">
                    <h2>Đăng nhập</h2>
                    <p class="muted">Truy cập hệ thống quản lý thư viện.</p>
                    <!-- Biểu mẫu nhập liệu -->
                    <form id="login" method="post">
                        <div class="field">
                            <label for="username">Tên đăng nhập</label>
                            <input id="username" name="username" placeholder="Nhập tên đăng nhập" required autocomplete="username">
                        </div>
                        <div class="field">
                            <label for="password">Mật khẩu</label>
                            <div class="password-wrap">
                                <input id="password" name="password" type="password" placeholder="Nhập mật khẩu" required autocomplete="current-password">
                                <button class="toggle" type="button" id="toggle">Hiện</button>
                            </div>
                        </div>
                        <label class="remember"><input type="checkbox" id="remember"> Ghi nhớ tên đăng nhập</label>
                        <button class="btn">Đăng nhập thử</button>
                        <p id="message" class="muted" role="status">Bản demo giao diện, không xác thực tài khoản. Không nhập mật khẩu thật.</p>
                    </form>
                    <div class="login-foot">Quên mật khẩu? Liên hệ thủ thư.<br><a href="about.php">Giới thiệu nhóm 3</a></div>
                </div>
            </section>
        </main>
        <!-- Xử lý tương tác trên trình duyệt -->
        <script>
            // Lấy các ô nhập và nút hiện/ẩn mật khẩu.
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            const toggle = document.getElementById('toggle');
            const remember = document.getElementById('remember');

            // Khôi phục tên đăng nhập đã ghi nhớ (không lưu mật khẩu).
            try {
                username.value = localStorage.getItem('libraryDemoUser') || '';
                remember.checked = !!username.value;
            } catch (error) {
                // Trình duyệt có thể chặn localStorage.
            }

            // Chuyển đổi giữa kiểu password và text.
            toggle.onclick = function () {
                password.type = password.type === 'password' ? 'text' : 'password';
                toggle.textContent = password.type === 'password' ? 'Hiện' : 'Ẩn';
            };

            // Đây chỉ là luồng đăng nhập minh họa, chưa xác thực phía server.
            document.getElementById('login').onsubmit = function (event) {
                event.preventDefault();

                try {
                    if (remember.checked) {
                        localStorage.setItem('libraryDemoUser', username.value);
                    } else {
                        localStorage.removeItem('libraryDemoUser');
                    }
                } catch (error) {
                    // Vẫn cho phép mở trang tổng quan khi localStorage không khả dụng.
                }

                location.href = 'dashboard.php';
            };
        </script>
    </body>
</html>

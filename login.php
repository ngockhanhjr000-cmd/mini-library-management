<?php
// Buổi 3: kiểm tra dữ liệu phía server, chưa xác thực với CSDL.
session_start();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function validateLogin(array $data): array
{
    $username = is_string($data['username'] ?? null) ? trim($data['username']) : '';
    $password = is_string($data['password'] ?? null) ? $data['password'] : '';
    $errors = [];

    // Chuẩn hóa tên đăng nhập; không trim mật khẩu.
    if ($username === '') {
        $errors['username'] = 'Vui lòng nhập tên đăng nhập.';
    } elseif (!preg_match('/\A[A-Za-z0-9_.-]{3,50}\z/', $username)) {
        $errors['username'] = 'Tên đăng nhập từ 3–50 ký tự, chỉ gồm chữ không dấu, số, dấu chấm, gạch dưới hoặc gạch ngang.';
    }

    if ($password === '') {
        $errors['password'] = 'Vui lòng nhập mật khẩu.';
    } elseif (strlen($password) < 6 || strlen($password) > 72) {
        $errors['password'] = 'Mật khẩu phải dài từ 6 đến 72 byte.';
    } elseif (strpos($password, "\0") !== false) {
        $errors['password'] = 'Mật khẩu chứa ký tự không hợp lệ.';
    }

    // Giới hạn dữ liệu được hiển thị lại; không bao giờ trả về mật khẩu.
    return [substr($username, 0, 200), $errors];
}

if (!isset($_SESSION['csrf_login'])) {
    $_SESSION['csrf_login'] = bin2hex(random_bytes(32));
}

$username = '';
$errors = [];
$success = false;
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$remember = false;

if ($submitted) {
    [$username, $errors] = validateLogin($_POST);
    $remember = ($_POST['remember'] ?? '') === '1';
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_login'], $token)) {
        $errors['form'] = 'Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang.';
    }

    // Thành công ở bước validation không đồng nghĩa với đăng nhập thành công.
    $success = count($errors) === 0;
}
?>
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
                    <!-- Biểu mẫu gửi POST để PHP kiểm tra ở server -->
                    <form id="login" method="post" novalidate
                          data-submitted="<?= $submitted ? '1' : '0' ?>"
                          data-success="<?= $success ? '1' : '0' ?>">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_login']) ?>">
                        <?php if (isset($errors['form'])): ?>
                            <p class="field-error" role="alert"><?= e($errors['form']) ?></p>
                        <?php endif; ?>

                        <div class="field">
                            <label for="username">Tên đăng nhập <span class="required">*</span></label>
                            <input id="username" name="username" type="text"
                                   placeholder="Nhập tên đăng nhập" autocomplete="username"
                                   value="<?= e($username) ?>"
                                   class="<?= isset($errors['username']) ? 'invalid' : '' ?>"
                                   aria-describedby="username-error"
                                   aria-invalid="<?= isset($errors['username']) ? 'true' : 'false' ?>">
                            <?php if (isset($errors['username'])): ?>
                                <small id="username-error" class="field-error" role="alert"><?= e($errors['username']) ?></small>
                            <?php else: ?>
                                <small id="username-error" class="help">3–50 ký tự: chữ không dấu, số, dấu chấm, gạch dưới hoặc gạch ngang.</small>
                            <?php endif; ?>
                        </div>

                        <div class="field">
                            <label for="password">Mật khẩu <span class="required">*</span></label>
                            <div class="password-wrap">
                                <input id="password" name="password" type="password"
                                       placeholder="Nhập mật khẩu demo" autocomplete="off"
                                       class="<?= isset($errors['password']) ? 'invalid' : '' ?>"
                                       aria-describedby="password-error"
                                       aria-invalid="<?= isset($errors['password']) ? 'true' : 'false' ?>">
                                <button class="toggle" type="button" id="toggle">Hiện</button>
                            </div>
                            <?php if (isset($errors['password'])): ?>
                                <small id="password-error" class="field-error" role="alert"><?= e($errors['password']) ?></small>
                            <?php else: ?>
                                <small id="password-error" class="help">6–72 byte; không nhập mật khẩu thật.</small>
                            <?php endif; ?>
                        </div>

                        <label class="remember">
                            <input type="checkbox" id="remember" name="remember" value="1" <?= $remember ? 'checked' : '' ?>>
                            Ghi nhớ tên đăng nhập
                        </label>
                        <button class="btn" type="submit">Kiểm tra đăng nhập</button>
                        <?php if ($success): ?>
                            <p class="success-box" role="status">
                                Dữ liệu hợp lệ, <?= e($username) ?>! Đã qua validation phía server.
                                Chưa xác thực tài khoản hoặc lưu CSDL.
                            </p>
                        <?php endif; ?>
                        <p class="muted">Bản thực hành buổi 3 – không nhập mật khẩu thật.</p>
                    </form>
                    <div class="login-foot">Quên mật khẩu? Liên hệ thủ thư.<br><a href="about.php">Giới thiệu nhóm 3</a> · <a href="dashboard.php">Xem Dashboard demo</a></div>
                </div>
            </section>
        </main>
        <script>
            // JavaScript chỉ hỗ trợ giao diện, không thay thế kiểm tra phía server.
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            const toggle = document.getElementById('toggle');
            const remember = document.getElementById('remember');
            const form = document.getElementById('login');

            toggle.onclick = function () {
                password.type = password.type === 'password' ? 'text' : 'password';
                toggle.textContent = password.type === 'password' ? 'Hiện' : 'Ẩn';
            };

            // Chỉ ghi nhớ tên đăng nhập khi PHP đã xác nhận dữ liệu hợp lệ.
            try {
                if (form.dataset.success === '1') {
                    if (remember.checked) {
                        localStorage.setItem('libraryDemoUser', username.value);
                    } else {
                        localStorage.removeItem('libraryDemoUser');
                    }
                } else if (form.dataset.submitted === '0') {
                    username.value = localStorage.getItem('libraryDemoUser') || '';
                    remember.checked = !!username.value;
                }
            } catch (error) {
                // Không ảnh hưởng đến quá trình gửi POST nếu localStorage bị chặn.
            }
        </script>
    </body>
</html>

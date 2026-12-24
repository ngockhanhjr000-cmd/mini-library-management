<?php
// Buổi 3: kiểm tra dữ liệu đầu sách phía server, chưa kết nối MySQL.
session_start();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Đếm ký tự Unicode, không đếm số byte của tiếng Việt.
function characterCount(string $value): int
{
    $count = preg_match_all('/./us', $value);
    return $count === false ? -1 : $count;
}

$categories = [
    'it' => 'Công nghệ thông tin',
    'lit' => 'Văn học',
    'eco' => 'Kinh tế'
];

$values = [
    'code' => '',
    'title' => '',
    'author' => '',
    'category' => '',
    'publisher' => '',
    'year' => '',
    'description' => ''
];
$errors = [];
$success = false;
$currentYear = (int) date('Y');

// Token riêng cho form sách, tránh ảnh hưởng token của form đăng nhập.
if (!isset($_SESSION['csrf_book'])) {
    $_SESSION['csrf_book'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Chuẩn hóa dữ liệu và từ chối kiểu mảng gửi thay cho văn bản.
    foreach ($values as $field => $default) {
        $input = $_POST[$field] ?? '';

        if (!is_string($input)) {
            $errors[$field] = 'Dữ liệu không hợp lệ.';
            continue;
        }

        $values[$field] = trim($input);

        if (preg_match('//u', $values[$field]) !== 1) {
            $errors[$field] = 'Dữ liệu không đúng mã hóa UTF-8.';
        }
    }

    $values['code'] = strtoupper($values['code']);

    // 1. Kiểm tra CSRF.
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_book'], $token)) {
        $errors['form'] = 'Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang.';
    }

    // 2. Kiểm tra mã sách.
    if (!isset($errors['code'])) {
        if ($values['code'] === '') {
            $errors['code'] = 'Vui lòng nhập mã sách.';
        } elseif (!preg_match('/\A(?=[A-Z0-9]*[A-Z])(?=[A-Z0-9]*[0-9])[A-Z0-9]{2,20}\z/', $values['code'])) {
            $errors['code'] = 'Mã sách phải gồm cả chữ và số, từ 2–20 ký tự, không chứa ký tự đặc biệt.';
        }
    }

    // 3. Kiểm tra tên sách, tác giả, nhà xuất bản và mô tả.
    // Văn bản được coi là dữ liệu thuần; mã hóa khi xuất ra HTML.
    $textRules = [
        'title' => [true, 200, 'tên sách'],
        'author' => [true, 120, 'tác giả'],
        'publisher' => [false, 120, 'nhà xuất bản'],
        'description' => [false, 2000, 'mô tả']
    ];

    foreach ($textRules as $field => [$required, $max, $label]) {
        if (isset($errors[$field])) {
            continue;
        }

        $value = $values[$field];

        if ($required && $value === '') {
            $errors[$field] = 'Vui lòng nhập ' . $label . '.';
        } elseif (characterCount($value) > $max) {
            $errors[$field] = 'Nội dung không được vượt quá ' . $max . ' ký tự.';
        } elseif (strpos($value, "\0") !== false) {
            $errors[$field] = 'Dữ liệu chứa ký tự không hợp lệ.';
        }
    }

    // 4. Danh mục phải thuộc danh sách được phép.
    if (!isset($errors['category']) && !array_key_exists($values['category'], $categories)) {
        $errors['category'] = 'Vui lòng chọn danh mục hợp lệ.';
    }

    // 5. Năm xuất bản là tùy chọn, nếu nhập phải là năm hợp lệ.
    if (!isset($errors['year']) && $values['year'] !== '') {
        if (!preg_match('/\A[0-9]{4}\z/', $values['year'])
            || (int) $values['year'] < 1000
            || (int) $values['year'] > $currentYear) {
            $errors['year'] = 'Năm xuất bản phải từ 1000 đến ' . $currentYear . '.';
        }
    }

    // Chỉ xác nhận đã qua kiểm tra dữ liệu; chưa lưu hoặc sửa database.
    $success = count($errors) === 0;
}

// Hạn chế kích thước chuỗi hiển thị lại và encode mọi dữ liệu đầu vào.
function oldValue(array $values, string $field): string
{
    return e(substr($values[$field], 0, 8000));
}

// Hiển thị lỗi tại đúng trường tương ứng.
function fieldError(array $errors, string $field): void
{
    if (isset($errors[$field])) {
        echo '<small class="field-error" role="alert">' . e($errors[$field]) . '</small>';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Quản lý sách | Mini Library</title>
        <link rel="stylesheet" href="public/css/library.css">
        <style>
            .field-error { display: block; color: #a32c29; margin-top: 6px; font-size: 12px; }
            input.invalid, select.invalid, textarea.invalid { border-color: #b6534f; background: #fffafa; }
            .success-box { padding: 12px; margin-top: 16px; background: #e7f2e8; color: #286440; border: 1px solid #b5d1bb; border-radius: 6px; }
        </style>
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
                    <span class="tag">Validation PHP · Buổi 3</span>
                </div>
                <div class="form-layout">
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Thông tin đầu sách</h2>
                        </div>
                        <div class="panel-body">
                            <!-- Form gửi POST để kiểm tra dữ liệu phía server -->
                            <form id="form" method="post" novalidate>
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_book']) ?>">
                                <?php if (isset($errors['form'])): ?>
                                    <p class="field-error" role="alert"><?= e($errors['form']) ?></p>
                                <?php endif; ?>
                                <div class="fields">
                                    <div class="field">
                                        <label for="code">Mã sách <span class="required">*</span></label>
                                        <input id="code" name="code" type="text"
                                               placeholder="VD: S001" 
                                               value="<?= oldValue($values, 'code') ?>"
                                               class="<?= isset($errors['code']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['code']) ? 'true' : 'false' ?>">
                                        <?php fieldError($errors, 'code'); ?>
                                    </div>
                                    <div class="field">
                                        <label for="title">Tên sách <span class="required">*</span></label>
                                        <input id="title" name="title" type="text"
                                               placeholder="Nhập tên sách" 
                                               value="<?= oldValue($values, 'title') ?>"
                                               class="<?= isset($errors['title']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['title']) ? 'true' : 'false' ?>">
                                        <?php fieldError($errors, 'title'); ?>
                                    </div>
                                    <div class="field">
                                        <label for="author">Tác giả <span class="required">*</span></label>
                                        <input id="author" name="author" type="text"
                                               placeholder="Nhập tên tác giả" 
                                               value="<?= oldValue($values, 'author') ?>"
                                               class="<?= isset($errors['author']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['author']) ? 'true' : 'false' ?>">
                                        <?php fieldError($errors, 'author'); ?>
                                    </div>
                                    <div class="field">
                                        <label for="category">Danh mục <span class="required">*</span></label>
                                        <select id="category" name="category"
                                                class="<?= isset($errors['category']) ? 'invalid' : '' ?>"
                                                aria-invalid="<?= isset($errors['category']) ? 'true' : 'false' ?>">
                                            <option value="">Chọn danh mục</option>
                                            <?php foreach ($categories as $key => $name): ?>
                                                <option value="<?= e($key) ?>" <?= $values['category'] === $key ? 'selected' : '' ?>>
                                                    <?= e($name) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php fieldError($errors, 'category'); ?>
                                    </div>
                                    <div class="field">
                                        <label for="publisher">Nhà xuất bản</label>
                                        <input id="publisher" name="publisher" type="text"
                                               placeholder="Nhập nhà xuất bản" 
                                               value="<?= oldValue($values, 'publisher') ?>"
                                               class="<?= isset($errors['publisher']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['publisher']) ? 'true' : 'false' ?>">
                                        <?php fieldError($errors, 'publisher'); ?>
                                    </div>
                                    <div class="field">
                                        <label for="year">Năm xuất bản</label>
                                        <input id="year" name="year" type="text"
                                               placeholder="2025" inputmode="numeric"
                                               value="<?= oldValue($values, 'year') ?>"
                                               class="<?= isset($errors['year']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['year']) ? 'true' : 'false' ?>">
                                        <?php fieldError($errors, 'year'); ?>
                                    </div>
                                    <div class="field full">
                                        <label for="description">Mô tả</label>
                                        <textarea name="description" id="description"
                                                  class="<?= isset($errors['description']) ? 'invalid' : '' ?>"
                                                  aria-invalid="<?= isset($errors['description']) ? 'true' : 'false' ?>"
                                                  placeholder="Nhập nội dung nếu có..."><?= oldValue($values, 'description') ?></textarea>
                                        <?php fieldError($errors, 'description'); ?>
                                    </div>
                                </div>
                                <div class="actions">
                                    <button class="btn" type="submit">Kiểm tra thông tin sách</button>
                                    <a class="btn secondary" href="book-form.php">Nhập lại</a>
                                </div>
                                <?php if ($success): ?>
                                    <div class="success-box" role="status">
                                        <strong>Dữ liệu hợp lệ!</strong>
                                        <p>Mã sách: <?= e($values['code']) ?> – <?= e($values['title']) ?></p>
                                        <p>Thông tin đã qua validation PHP. Chưa lưu vào MySQL.</p>
                                    </div>
                                <?php endif; ?>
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
                                <li>Mã sách phải duy nhất khi tích hợp MySQL; hiện chưa kiểm tra trùng.</li>
                                <li>Mỗi đầu sách có thể có nhiều bản sao.</li>
                                <li>Năm xuất bản nếu nhập phải hợp lệ.</li>
                                <li>Chưa lưu dữ liệu vào cơ sở dữ liệu.</li>
                            </ul>
                        </div>
                    </section>
                </div>
            </main>
            <!-- Thông tin cuối trang -->
            <footer class="footer">© 2026 Mini Library · Nhóm 3 · CNTT D2025A</footer>
        </div>
    </body>
</html>

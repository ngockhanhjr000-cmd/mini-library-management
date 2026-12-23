<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tổng quan thư viện | Mini Library</title>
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
                <a href="dashboard.php" class="active"><span class="nav-icon">⌂</span>Tổng quan</a>
                <a href="book-form.php" class=""><span class="nav-icon">▤</span>Quản lý sách</a>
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
                <div class="crumb">Thư viện / <b>Tổng quan thư viện</b></div>
                <div class="user">
                    <div class="avatar">TL</div>
                    <div><b>Thủ thư</b><small>Tài khoản minh họa</small></div>
                </div>
            </header>
            <!-- Nội dung chính của trang -->
            <main class="content">
                <div class="heading">
                    <div>
                        <h1>Tổng quan thư viện</h1>
                        <p class="muted">Theo dõi tình hình sách và hoạt động mượn – trả.</p>
                    </div>
                    <span class="tag">Bản demo giao diện</span>
                </div>
                <!-- Các thẻ thống kê minh họa -->
                <div class="cards">
                    <div class="card">
                        <div class="card-icon">▤</div>
                        <strong>250</strong>
                        <span>Tổng đầu sách</span>
                    </div>
                    <div class="card">
                        <div class="card-icon">♙</div>
                        <strong>120</strong>
                        <span>Độc giả</span>
                    </div>
                    <div class="card">
                        <div class="card-icon">↗</div>
                        <strong>35</strong>
                        <span>Lượt đang mượn</span>
                    </div>
                    <div class="card">
                        <div class="card-icon">◷</div>
                        <strong>5</strong>
                        <span>Lượt quá hạn</span>
                    </div>
                </div>
                <section class="panel">
                    <div class="panel-head">
                        <h2>Thao tác nhanh</h2>
                    </div>
                    <div class="panel-body">
                        <div class="quick"><a href="book-form.php">＋ Thêm sách</a><a href="search.php">⌕ Tra cứu sách</a><a href="borrow.php">↗ Ghi nhận mượn</a><a href="return.php">↙ Xác nhận trả</a></div>
                    </div>
                </section>
                <section class="panel">
                    <div class="panel-head">
                        <h2>Lượt mượn cần theo dõi</h2>
                        <span class="tag">Dữ liệu mẫu</span>
                    </div>
                    <div class="table-wrap">
                        <!-- Bảng dữ liệu minh họa -->
                        <table>
                            <thead>
                                <tr>
                                    <th>Mã lượt</th>
                                    <th>Độc giả</th>
                                    <th>Tên sách</th>
                                    <th>Hạn trả</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>LM001</td>
                                    <td>DG001</td>
                                    <td>Lập trình PHP</td>
                                    <td>18/12/2026</td>
                                    <td><span class="status red">Quá hạn</span></td>
                                </tr>
                                <tr>
                                    <td>LM002</td>
                                    <td>DG002</td>
                                    <td>Cơ sở dữ liệu</td>
                                    <td>22/12/2026</td>
                                    <td><span class="status amber">Sắp đến hạn</span></td>
                                </tr>
                                <tr>
                                    <td>LM003</td>
                                    <td>DG003</td>
                                    <td>Kinh tế học đại cương</td>
                                    <td>28/12/2026</td>
                                    <td><span class="status">Trong hạn</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
            <!-- Thông tin cuối trang -->
            <footer class="footer">© 2026 Mini Library · Nhóm 3 · CNTT D2025A</footer>
        </div>
    </body>
</html>

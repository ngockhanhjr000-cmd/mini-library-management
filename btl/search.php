<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tra cứu sách | Mini Library</title>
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
                <a href="search.php" class="active"><span class="nav-icon">⌕</span>Tra cứu sách</a>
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
                <div class="crumb">Thư viện / <b>Tra cứu sách</b></div>
                <div class="user">
                    <div class="avatar">TL</div>
                    <div><b>Thủ thư</b><small>Tài khoản minh họa</small></div>
                </div>
            </header>
            <!-- Nội dung chính của trang -->
            <main class="content">
                <div class="heading">
                    <div>
                        <h1>Tra cứu sách</h1>
                        <p class="muted">Tìm sách theo tên, tác giả, danh mục và tình trạng bản sao.</p>
                    </div>
                    <span class="tag">Bản demo giao diện</span>
                </div>
                <section class="panel">
                    <div class="panel-head">
                        <h2>Bộ lọc tìm kiếm</h2>
                    </div>
                    <div class="panel-body">
                        <!-- Biểu mẫu nhập liệu -->
                        <form id="search">
                            <div class="filters">
                                <div class="field">
                                    <label for="keyword">Từ khóa </label>
                                    <input id="keyword" name="keyword" type="search" placeholder="Tên sách, tác giả, mã sách..." >
                                </div>
                                <div class="field">
                                    <label for="category">Danh mục</label>
                                    <select id="category" name="category" >
                                        <option value="">Tất cả</option>
                                        <option value="Công nghệ thông tin">Công nghệ thông tin</option>
                                        <option value="Văn học">Văn học</option>
                                        <option value="Kinh tế">Kinh tế</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label for="status">Trạng thái</label>
                                    <select id="status" name="status" >
                                        <option value="">Tất cả</option>
                                        <option value="Còn sách">Còn sách</option>
                                        <option value="Đang mượn">Đang mượn</option>
                                    </select>
                                </div>
                                <button class="btn">Tìm kiếm</button>
                            </div>
                            <div class="actions">
                                <button class="btn secondary" type="reset">Xóa bộ lọc</button>
                            </div>
                        </form>
                    </div>
                </section>
                <section class="panel">
                    <div class="panel-head">
                        <h2>Danh sách đầu sách</h2>
                        <span id="count" class="muted" role="status"></span>
                    </div>
                    <div class="table-wrap">
                        <!-- Bảng dữ liệu minh họa -->
                        <table>
                            <thead>
                                <tr>
                                    <th>Mã sách</th>
                                    <th>Tên sách</th>
                                    <th>Tác giả</th>
                                    <th>Danh mục</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>S001</td>
                                    <td><span class="book-icon">▤</span><strong>Lập trình PHP</strong></td>
                                    <td>Nguyễn Văn A</td>
                                    <td>Công nghệ thông tin</td>
                                    <td><span class="status ">Còn sách</span></td>
                                </tr>
                                <tr>
                                    <td>S002</td>
                                    <td><span class="book-icon">▤</span><strong>Cơ sở dữ liệu</strong></td>
                                    <td>Trần Văn B</td>
                                    <td>Công nghệ thông tin</td>
                                    <td><span class="status amber">Đang mượn</span></td>
                                </tr>
                                <tr>
                                    <td>S003</td>
                                    <td><span class="book-icon">▤</span><strong>Dế Mèn phiêu lưu ký</strong></td>
                                    <td>Tô Hoài</td>
                                    <td>Văn học</td>
                                    <td><span class="status ">Còn sách</span></td>
                                </tr>
                                <tr>
                                    <td>S004</td>
                                    <td><span class="book-icon">▤</span><strong>Kinh tế học đại cương</strong></td>
                                    <td>Tác giả minh họa</td>
                                    <td>Kinh tế</td>
                                    <td><span class="status ">Còn sách</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="empty" class="panel-body" hidden>Không tìm thấy sách phù hợp.</div>
                </section>
            </main>
            <!-- Thông tin cuối trang -->
            <footer class="footer">© 2026 Mini Library · Nhóm 3 · CNTT D2025A</footer>
        </div>
        <!-- Xử lý tương tác trên trình duyệt -->
        <script>
            // Lọc các hàng dữ liệu mẫu trên bảng bằng JavaScript.
            const form = document.getElementById('search');

            function filterBooks() {
                const keyword = form.keyword.value.trim().toLocaleLowerCase('vi');
                const category = form.category.value;
                const status = form.status.value;
                let count = 0;

                // Lần lượt kiểm tra mã sách, tên sách, tác giả, danh mục và trạng thái.
                document.querySelectorAll('tbody tr').forEach(function (row) {
                    const cells = row.cells;

                    const matchesKeyword = [cells[0], cells[1], cells[2]].some(
                        function (cell) {
                            return cell.textContent.toLocaleLowerCase('vi').includes(keyword);
                        }
                    );

                    const matchesCategory = !category || cells[3].textContent === category;
                    const matchesStatus = !status || cells[4].textContent === status;
                    const matches = matchesKeyword && matchesCategory && matchesStatus;

                    row.hidden = !matches;

                    if (matches) {
                        count++;
                    }
                });

                // Cập nhật số đầu sách và thông báo khi không có kết quả.
                document.getElementById('count').textContent = count + ' đầu sách';
                document.getElementById('empty').hidden = count !== 0;
            }

            // Gắn sự kiện tìm kiếm và lọc tức thời.
            form.onsubmit = function (event) {
                event.preventDefault();
                filterBooks();
            };

            form.onreset = function () {
                setTimeout(filterBooks, 0);
            };

            form.keyword.oninput = filterBooks;
            form.category.onchange = filterBooks;
            form.status.onchange = filterBooks;

            // Hiển thị số kết quả ban đầu.
            filterBooks();
        </script>
    </body>
</html>

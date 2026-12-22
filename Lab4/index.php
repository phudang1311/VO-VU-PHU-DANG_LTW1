<?php
$pageTitle = "Phú Đăng - Quản lý sinh viên";
require __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="hero-card p-4 p-md-5 rounded-4 shadow-sm mb-4">
        <span class="badge rounded-pill text-bg-light mb-2">Hệ thống quản lý · Lab 4</span>
        <h2 class="display-6 fw-bold mb-2">Chào mừng đến với website của Phú Đăng</h2>
        <p class="text-muted mb-4">Quản lý danh sách, thêm mới, cập nhật, xem chi tiết và xóa sinh viên kết nối MySQL (MySQLi OOP).</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="student_index.php" class="btn btn-light text-primary fw-semibold px-4">Danh sách sinh viên</a>
            <a href="student_add.php" class="btn btn-outline-light px-4">Thêm sinh viên</a>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                <h3 class="h5 fw-bold text-primary">1. Cơ sở dữ liệu</h3>
                <p class="text-muted small mb-0">Sử dụng database <code>vovuphudang_mydb1</code> với hai bảng <code>students</code> và <code>courses</code> (file SQL sẵn trong thư mục <code>database/</code>).</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                <h3 class="h5 fw-bold text-primary">2. CRUD Sinh viên</h3>
                <p class="text-muted small mb-0">Đầy đủ chức năng xem danh sách, chi tiết, thêm mới, cập nhật có kiểm tra dữ liệu và xóa an toàn bằng POST + confirm().</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                <h3 class="h5 fw-bold text-primary">3. Bảo mật &amp; Giao diện</h3>
                <p class="text-muted small mb-0">Truy vấn sử dụng MySQLi Prepared Statement chống SQL Injection, escape dữ liệu chống XSS và đồng bộ Bootstrap 5.</p>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>

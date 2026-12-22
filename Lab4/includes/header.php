<?php
$currentPage = basename($_SERVER["PHP_SELF"] ?? "");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? "Phú Đăng - Quản lý sinh viên", ENT_QUOTES, "UTF-8") ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-xs">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">Phú Đăng</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <div class="navbar-nav ms-auto gap-lg-2">
                <a class="nav-link <?= $currentPage === 'index.php' ? 'active fw-semibold text-primary' : '' ?>" href="index.php">Trang chủ</a>
                <a class="nav-link <?= in_array($currentPage, ['student_index.php', 'student_detail.php', 'student_edit.php'], true) ? 'active fw-semibold text-primary' : '' ?>" href="student_index.php">Danh sách sinh viên</a>
                <a class="nav-link <?= $currentPage === 'student_add.php' ? 'active fw-semibold text-primary' : '' ?>" href="student_add.php">Thêm sinh viên</a>
            </div>
        </div>
    </div>
</nav>

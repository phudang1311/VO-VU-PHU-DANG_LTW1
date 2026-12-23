<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/functions.php";

$studentDAO = new StudentDAO();

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $id > 0 ? $studentDAO->getById($id) : null;

$pageTitle = "Chi tiết sinh viên - Phú Đăng";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="card border-0 shadow-sm rounded-4 p-4">
        <?php if ($student === null): ?>
            <div class="alert alert-warning rounded-3 mb-3">
                Không tìm thấy thông tin sinh viên!
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <small class="text-primary fw-semibold">Phú Đăng Portal</small>
                    <h2 class="h4 fw-bold mb-0">Chi tiết sinh viên</h2>
                </div>
                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                    <?= e($student->studentCode) ?>
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <tr>
                        <th width="220" class="bg-light">Mã sinh viên</th>
                        <td class="fw-semibold"><?= e($student->studentCode) ?></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Họ và tên</th>
                        <td><?= e($student->fullName) ?></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Số điện thoại</th>
                        <td><?= $student->phone ? e($student->phone) : '<span class="text-muted fst-italic">Chưa cập nhật</span>' ?></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Giới tính</th>
                        <td><?= e($student->gender) ?></td>
                    </tr>
                    <?php if ($student->createdAt): ?>
                    <tr>
                        <th class="bg-light">Ngày tạo</th>
                        <td><?= e($student->createdAt) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        <?php endif; ?>

        <div class="mt-4 d-flex gap-2">
            <?php if ($student !== null): ?>
                <a href="student_edit.php?id=<?= (int)$student->id ?>" class="btn btn-warning px-4">Sửa</a>
            <?php endif; ?>
            <a href="student_index.php" class="btn btn-outline-secondary px-4">Quay lại</a>
        </div>
    </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>

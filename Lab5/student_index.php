<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/functions.php";

$studentDAO = new StudentDAO();
$students = $studentDAO->getAll();

$pageTitle = "Danh sách sinh viên - Phú Đăng";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="card border-0 shadow-sm rounded-4 p-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <small class="text-primary fw-semibold">Phú Đăng Portal</small>
                <h2 class="h4 fw-bold mb-0">Danh sách sinh viên</h2>
            </div>
            <a href="student_add.php" class="btn btn-primary px-4">+ Thêm sinh viên</a>
        </div>

        <?php if (empty($students)): ?>
            <div class="alert alert-info rounded-3 mb-0">
                Chưa có sinh viên nào trong cơ sở dữ liệu. Hãy nhấn <strong>Thêm sinh viên</strong> để bắt đầu.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="65" class="text-center">STT</th>
                            <th width="130">Mã SV</th>
                            <th>Họ và tên</th>
                            <th width="150">Điện thoại</th>
                            <th width="110" class="text-center">Giới tính</th>
                            <th width="220" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $key => $student): ?>
                            <tr>
                                <td class="text-center"><?= $key + 1 ?></td>
                                <td class="fw-semibold text-primary"><?= e($student->studentCode) ?></td>
                                <td><?= e($student->fullName) ?></td>
                                <td><?= $student->phone ? e($student->phone) : '<span class="text-muted fst-italic">Chưa cập nhật</span>' ?></td>
                                <td class="text-center">
                                    <span class="badge rounded-pill <?= $student->gender === 'Nữ' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' ?>">
                                        <?= e($student->gender) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="student_detail.php?id=<?= (int)$student->id ?>" class="btn btn-info btn-sm text-white">Chi tiết</a>
                                        <a href="student_edit.php?id=<?= (int)$student->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <form method="post" action="student_delete.php" class="d-inline" onsubmit="return confirmDelete('<?= e($student->fullName) ?>');">
                                            <input type="hidden" name="id" value="<?= (int)$student->id ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>

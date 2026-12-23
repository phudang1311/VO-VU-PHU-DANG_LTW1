<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/functions.php";

$dao = new StudentDAO();
$id = (int)($_GET["id"] ?? 0);
$student = $id > 0 ? $dao->getById($id) : null;
$errors = [];

if ($student !== null && $_SERVER["REQUEST_METHOD"] === "POST") {
    $student = studentFromPost();
    $student->id = $id;
    $errors = validateStudent($student);

    if (!$errors) {
        try {
            if ($dao->update($student)) {
                header("Location: student_index.php");
                exit;
            }
            $errors[] = "Cập nhật thất bại!";
        } catch (mysqli_sql_exception $ex) {
            $errors[] = ((int)$ex->getCode() === 1062)
                ? "Mã sinh viên đã tồn tại."
                : "Cập nhật thất bại!";
        }
    }
}

$pageTitle = "Cập nhật sinh viên - Phú Đăng";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <?php if ($student === null): ?>
                    <div class="alert alert-warning rounded-3">Không tìm thấy thông tin sinh viên!</div>
                    <a href="student_index.php" class="btn btn-secondary align-self-start">Quay lại</a>
                <?php else: ?>
                    <div class="mb-3">
                        <small class="text-primary fw-semibold">Phú Đăng Portal</small>
                        <h2 class="h4 fw-bold mt-1 mb-0">Cập nhật sinh viên</h2>
                    </div>
                    <?php require __DIR__ . "/includes/student_form.php"; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>

<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}

$dao = new StudentDAO();
$id = (int)($_POST["id"] ?? 0);
$error = "Sinh viên không tồn tại.";

if ($id > 0 && $dao->getById($id) !== null) {
    try {
        if ($dao->delete($id)) {
            header("Location: student_index.php");
            exit;
        }
        $error = "Xóa thất bại!";
    } catch (mysqli_sql_exception $ex) {
        $error = "Xóa thất bại!";
    }
}

$pageTitle = "Xóa sinh viên - Phú Đăng";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h2 class="h5 fw-bold text-danger mb-3">Phú Đăng - Thông báo xóa</h2>
        <div class="alert alert-danger rounded-3">
            <?= e($error) ?>
        </div>
        <a href="student_index.php" class="btn btn-secondary align-self-start">Quay lại</a>
    </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>

<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/functions.php";

$studentDAO = new StudentDAO();
$student = new Student("", "", null, "Nam");
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student = studentFromPost();
    $errors = validateStudent($student);

    if (!$errors) {
        try {
            if ($studentDAO->insert($student)) {
                header("Location: student_index.php");
                exit;
            }
            $errors[] = "Thêm sinh viên thất bại!";
        } catch (mysqli_sql_exception $ex) {
            $errors[] = ((int)$ex->getCode() === 1062)
                ? "Mã sinh viên đã tồn tại."
                : "Thêm sinh viên thất bại!";
        }
    }
}

$pageTitle = "Thêm sinh viên - Phú Đăng";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="mb-3">
                    <small class="text-primary fw-semibold">Phú Đăng Portal</small>
                    <h2 class="h4 fw-bold mt-1 mb-0">Thêm sinh viên</h2>
                </div>
                <?php require __DIR__ . "/includes/student_form.php"; ?>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>

<?php
// Câu F (nhận POST) + Câu G (validation phía Server)
$errors = [];
$fullname = $age = $email = $gender = $mclass = "";
$classes = ["CNTT1", "CNTT2", "CNTT3", "CNTT4"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = trim($_POST['fullname'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';


    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }
    if ($age === '') {
        $errors[] = "Tuổi không được để trống.";
    } elseif (filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 18, "max_range" => 60]]) === false) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }
    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    if (!in_array($gender, ["1", "2", "3"], true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    if (!in_array($mclass, $classes, true)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }

    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}
require __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5 shadow p-3 mx-auto bg-white" style="max-width: 500px;">
        <h2>Thông tin sinh viên</h2>
        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($fullname) ?>" required>
            </div>
            <div class="mb-3">
                <label for="age">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age" value="<?= htmlspecialchars($age) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="mb-3 mt-3">
                <label>Giới tính: </label>
                <?php foreach (["1" => "Nam", "2" => "Nữ", "3" => "Khác"] as $v => $t) { ?>
                    <div class="form-check-inline">
                        <input type="radio" class="form-check-input" id="gender<?= $v ?>" name="gender" value="<?= $v ?>"
                            <?= ($gender === (string)$v || ($gender === '' && $v === "1")) ? "checked" : "" ?>>
                        <label class="form-check-label" for="gender<?= $v ?>"><?= $t ?></label>
                    </div>
                <?php } ?>
            </div>
            <div class="mb-3">
                <label for="mclass">Lớp</label>
                <select class="form-select" id="mclass" name="mclass">
                    <?php foreach ($classes as $c) { ?>
                        <option value="<?= $c ?>" <?= $mclass === $c ? "selected" : "" ?>><?= $c ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <a href="form-post.php" class="btn btn-secondary">Làm lại</a>
            </div>
        </form>
    </section>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">Thông tin đã nhập</div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr><th>Họ và tên</th><td><?= htmlspecialchars($fullname) ?></td></tr>
                        <tr><th>Tuổi</th><td><?= htmlspecialchars($age) ?></td></tr>
                        <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
                        <tr><th>Giới tính</th><td><?= htmlspecialchars($genderText) ?></td></tr>
                        <tr><th>Lớp</th><td><?= htmlspecialchars($mclass) ?></td></tr>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>

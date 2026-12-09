<?php
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Nguyễn Văn An",   "Nam", 2005, 8.5, 9.0, 7.5, "CNTT1"),
    new Student("SV002", "Trần Thị Bình",   "Nữ",  2004, 9.0, 8.0, 9.5, "CNTT2"),
    new Student("SV003", "Lê Văn Cường",    "Nam", 2005, 7.5, 8.0, 8.5, "CNTT1"),
    new Student("SV004", "Phạm Thị Dung",   "Nữ",  2006, 6.5, 7.5, 8.0, "CNTT3"),
    new Student("SV005", "Hoàng Văn Em",    "Nam", 2005, 8.0, 8.5, 9.0, "CNTT2"),
    new Student("SV006", "Đặng Thị Phương", "Nữ",  2004, 9.5, 9.5, 9.0, "CNTT4"),
    new Student("SV007", "Vũ Minh Quân",    "Nam", 2003, 5.0, 6.0, 5.5, "CNTT3"),
    new Student("SV008", "Bùi Thị Hạnh",    "Nữ",  2006, 7.0, 6.5, 7.5, "CNTT1"),
    new Student("SV009", "Ngô Quốc Khánh",  "Nam", 2004, 4.5, 5.0, 4.0, "CNTT4"),
    new Student("SV010", "Lý Thu Trang",    "Nữ",  2005, 8.5, 8.0, 8.5, "CNTT2")
];
$classes = ["CNTT1", "CNTT2", "CNTT3", "CNTT4"];
$genders = ["Nam", "Nữ"];

$errors = [];
$keyword = trim($_GET['keyword'] ?? '');
$gender = $_GET['gender'] ?? '';
$class = $_GET['class'] ?? '';
$searched = isset($_GET['search']);
$results = [];

if ($searched) {

    if (mb_strlen($keyword) > 50) {
        $errors[] = "Họ tên tìm kiếm tối đa 50 ký tự.";
    }
    if ($gender !== '' && !in_array($gender, $genders, true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }
    if ($class !== '' && !in_array($class, $classes, true)) {
        $errors[] = "Lớp không hợp lệ.";
    }

    if (count($errors) === 0) {
        foreach ($students as $s) {
            if ($keyword !== '' && mb_stripos($s->fullName, $keyword) === false) continue;
            if ($gender !== '' && $s->gender !== $gender) continue;
            if ($class !== '' && $s->className !== $class) continue;
            $results[] = $s;
        }
    }
}
require __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-4 shadow p-4 bg-white rounded">
        <h3 class="mb-3 text-primary">Tìm kiếm sinh viên</h3>
        <form action="student-search.php" method="get" class="row g-3">
            <div class="col-md-5">
                <label class="form-label" for="keyword">Họ tên</label>
                <input type="text" class="form-control" id="keyword" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Nhập một phần họ tên">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="gender">Giới tính</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="">-- Tất cả --</option>
                    <?php foreach ($genders as $g) { ?>
                        <option value="<?= $g ?>" <?= $gender === $g ? "selected" : "" ?>><?= $g ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="class">Lớp</label>
                <select class="form-select" id="class" name="class">
                    <option value="">-- Tất cả --</option>
                    <?php foreach ($classes as $c) { ?>
                        <option value="<?= $c ?>" <?= $class === $c ? "selected" : "" ?>><?= $c ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" name="search" value="1" class="btn btn-primary">Tìm</button>
                <a href="student-search.php" class="btn btn-secondary">Xóa</a>
            </div>
        </form>
    </section>

    <?php if ($searched): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif (count($results) === 0): ?>
            <div class="alert alert-warning">Không tìm thấy sinh viên phù hợp.</div>
        <?php else: ?>
            <p>Tìm thấy <strong><?= count($results) ?></strong> sinh viên.</p>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Lớp</th>
                            <th>Năm sinh</th><th>Tuổi</th><th>HTML</th><th>CSS</th><th>PHP</th>
                            <th>Tổng điểm</th><th>Điểm TB</th><th>Xếp loại</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $s) { ?>
                            <tr>
                                <td><?= $s->studentId ?></td>
                                <td><?= htmlspecialchars($s->fullName) ?></td>
                                <td><?= $s->gender ?></td>
                                <td><?= $s->className ?></td>
                                <td><?= $s->birthYear ?></td>
                                <td><?= $s->getAge() ?></td>
                                <td><?= $s->scoreHtml ?></td>
                                <td><?= $s->scoreCss ?></td>
                                <td><?= $s->scorePhp ?></td>
                                <td><?= number_format($s->getTotalScore(), 1) ?></td>
                                <td><?= number_format($s->getAverage(), 2) ?></td>
                                <td><?= $s->getRank() ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>

<?php
session_start();
require_once __DIR__ . "/../models/Student.php";

// ===== Kết nối PDO =====
function getConn(): PDO
{
    $dsn = "mysql:host=localhost;port=3306;dbname=vovuphudang_mydb1;charset=utf8mb4";
    $conn = new PDO($dsn, "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

// Thông báo kết quả sau mỗi thao tác
function flash(string $type, string $text): void
{
    $_SESSION["flash"] = ["type" => $type, "text" => $text];
}

$action = $_GET["action"] ?? "list";
$keyword = trim($_GET["keyword"] ?? "");
$errors = [];
$formStudent = new Student("", "", "", "Nam");   // dữ liệu cho form thêm/sửa

// ===== Xử lý POST: thêm, sửa, xóa =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postAction = $_POST["action"] ?? "";
    $conn = null;
    try {
        $conn = getConn();

        if ($postAction === "delete") {
            $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
            $stmt->execute([":id" => (int)($_POST["id"] ?? 0)]);
            flash($stmt->rowCount() > 0 ? "success" : "warning",
                  $stmt->rowCount() > 0 ? "Xóa sinh viên thành công!" : "Không tìm thấy sinh viên cần xóa.");
            header("Location: test-pdo4.php");
            exit;
        }

        if ($postAction === "add" || $postAction === "edit") {
            $formStudent = new Student(
                trim($_POST["studentCode"] ?? ""),
                trim($_POST["fullName"] ?? ""),
                trim($_POST["phone"] ?? "") ?: null,
                $_POST["gender"] ?? ""
            );
            $formStudent->id = (int)($_POST["id"] ?? 0) ?: null;

            if ($formStudent->studentCode === "") $errors[] = "Mã sinh viên không được để trống.";
            if ($formStudent->fullName === "") $errors[] = "Họ tên không được để trống.";
            if (!in_array($formStudent->gender, ["Nam", "Nữ"], true)) $errors[] = "Giới tính không hợp lệ.";

            if (!$errors) {
                if ($postAction === "add") {
                    $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                            VALUES (:code, :name, :phone, :gender)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ":code" => $formStudent->studentCode,
                        ":name" => $formStudent->fullName,
                        ":phone" => $formStudent->phone,
                        ":gender" => $formStudent->gender,
                    ]);
                    flash("success", "Thêm sinh viên thành công!");
                } else {
                    $sql = "UPDATE students
                            SET studentcode = :code, fullname = :name, phone = :phone, gender = :gender
                            WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ":code" => $formStudent->studentCode,
                        ":name" => $formStudent->fullName,
                        ":phone" => $formStudent->phone,
                        ":gender" => $formStudent->gender,
                        ":id" => $formStudent->id,
                    ]);
                    flash("success", "Cập nhật sinh viên thành công!");
                }
                header("Location: test-pdo4.php");
                exit;
            }
            $action = $postAction;   // có lỗi: hiển thị lại form với dữ liệu đã nhập
        }
    } catch (PDOException $e) {
        $errors[] = $e->getCode() === "23000" ? "Mã sinh viên đã tồn tại." : "Lỗi: " . $e->getMessage();
        $action = $postAction === "edit" ? "edit" : "add";
    } finally {
        $conn = null;
    }
}

// ===== Lấy dữ liệu để hiển thị =====
$students = [];
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
$conn = null;
$stmt = null;
try {
    $conn = getConn();

    if ($action === "edit" && $_SERVER["REQUEST_METHOD"] === "GET") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => (int)($_GET["id"] ?? 0)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            flash("warning", "Không tìm thấy sinh viên.");
            header("Location: test-pdo4.php");
            exit;
        }
        $formStudent = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $formStudent->id = (int)$row["id"];
    }

    if ($action === "list") {
        if ($keyword !== "") {
            $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id");
            $stmt->execute([":keyword" => "%" . $keyword . "%"]);
        } else {
            $stmt = $conn->query("SELECT * FROM students ORDER BY id");
        }
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
            $s->id = (int)$row["id"];
            $s->createdAt = $row["created_at"];
            $students[] = $s;
        }
    }
} catch (PDOException $e) {
    $errors[] = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sinh viên (PDO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<main class="container my-5">

    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash["type"] ?>"><?= htmlspecialchars($flash["text"]) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

<?php if ($action === "add" || $action === "edit"): ?>

    <h4 class="mb-3"><?= $action === "add" ? "THÊM SINH VIÊN" : "SỬA SINH VIÊN" ?></h4>
    <form method="post" action="test-pdo4.php">
        <input type="hidden" name="action" value="<?= $action ?>">
        <input type="hidden" name="id" value="<?= (int)$formStudent->id ?>">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($formStudent->studentCode) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($formStudent->fullName) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($formStudent->phone ?? "") ?>">
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <?php foreach (["Nam", "Nữ"] as $g): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="<?= $g ?>" id="g<?= $g ?>"
                           <?= $formStudent->gender === $g ? "checked" : "" ?>>
                    <label class="form-check-label" for="g<?= $g ?>"><?= $g ?></label>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="test-pdo4.php" class="btn btn-secondary">Quay lại</a>
    </form>

<?php else: ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">DANH SÁCH SINH VIÊN</h4>
        <a href="test-pdo4.php?action=add" class="btn btn-success">+ Thêm sinh viên</a>
    </div>

    <form method="get" class="d-flex gap-2 mb-2">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm"
               value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>
    <p class="small text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-hover align-middle">
        <thead>
            <tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Thao tác</th></tr>
        </thead>
        <tbody>
            <?php foreach ($students as $key => $s): ?>
                <tr>
                    <td><?= $key + 1 ?></td>
                    <td><?= htmlspecialchars($s->studentCode) ?></td>
                    <td><?= htmlspecialchars($s->fullName) ?></td>
                    <td><?= htmlspecialchars($s->gender) ?></td>
                    <td class="d-flex gap-1">
                        <a href="test-pdo4.php?action=edit&id=<?= $s->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="post" action="test-pdo4.php" onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $s->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$students): ?>
                <tr><td colspan="5" class="text-center text-muted">Không có sinh viên nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

<?php endif; ?>

</main>
</body>
</html>
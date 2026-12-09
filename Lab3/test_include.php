<?php
$mode = $_GET['mode'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thử nghiệm include / require</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container my-4">
    <h2>Thử nghiệm các lệnh nhúng file</h2>
    <div class="list-group mb-4">
        <a class="list-group-item" href="?mode=include_ok">1. include - file tồn tại</a>
        <a class="list-group-item" href="?mode=include_missing">2. include - file KHÔNG tồn tại</a>
        <a class="list-group-item" href="?mode=require_ok">3. require - file tồn tại</a>
        <a class="list-group-item" href="?mode=require_missing">4. require - file KHÔNG tồn tại</a>
        <a class="list-group-item" href="?mode=include_twice">5. include nhúng 2 lần</a>
        <a class="list-group-item" href="?mode=include_once_twice">6. include_once nhúng 2 lần</a>
        <a class="list-group-item" href="?mode=require_twice">7. require nhúng 2 lần</a>
        <a class="list-group-item" href="?mode=require_once_twice">8. require_once nhúng 2 lần</a>
    </div>

    <h4>Kết quả:</h4>
    <div class="border p-3">
    <?php
    switch ($mode) {
        case 'include_ok':
            include __DIR__ . "/test_files/hello.php";
            echo "<p>Dòng này vẫn chạy.</p>";
            break;
        case 'include_missing':
            include __DIR__ . "/test_files/khong_ton_tai.php";
            echo "<p>Có Warning nhưng dòng này VẪN chạy tiếp.</p>";
            break;
        case 'require_ok':
            require __DIR__ . "/test_files/hello.php";
            echo "<p>Dòng này vẫn chạy.</p>";
            break;
        case 'require_missing':
            require __DIR__ . "/test_files/khong_ton_tai.php";
            echo "<p>Dòng này KHÔNG bao giờ hiện vì require gây lỗi nghiêm trọng (Fatal error).</p>";
            break;
        case 'include_twice':
            include __DIR__ . "/test_files/hello.php";
            include __DIR__ . "/test_files/hello.php";
            break;
        case 'include_once_twice':
            include_once __DIR__ . "/test_files/hello.php";
            include_once __DIR__ . "/test_files/hello.php";
            break;
        case 'require_twice':
            require __DIR__ . "/test_files/hello.php";
            require __DIR__ . "/test_files/hello.php";
            break;
        case 'require_once_twice':
            require_once __DIR__ . "/test_files/hello.php";
            require_once __DIR__ . "/test_files/hello.php";
            break;
        default:
            echo "Chọn một trường hợp ở trên.";
    }
    ?>
    </div>
</body>
</html>

<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/functions/common.php";

$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 15", "quantity" => 12, "price" => 14900000],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad 3", "quantity" => 9, "price" => 13800000],
    ["id" => "LT005", "proname" => "Acer Aspire 5", "quantity" => 7, "price" => 12600000],
    ["id" => "LT006", "proname" => "MSI Modern 14", "quantity" => 6, "price" => 15400000],
    ["id" => "LT007", "proname" => "MacBook Air M1", "quantity" => 5, "price" => 19800000],
 
];

$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe Sony WH-CH510", "quantity" => 25, "price" => 990000],
    ["id" => "PK004", "proname" => "Webcam Logitech C270", "quantity" => 18, "price" => 550000],
    ["id" => "PK005", "proname" => "USB Kingston 64GB", "quantity" => 50, "price" => 180000],
    ["id" => "PK006", "proname" => "Balo laptop Targus", "quantity" => 22, "price" => 450000],
    ["id" => "PK007", "proname" => "Đế tản nhiệt Cooler", "quantity" => 16, "price" => 260000],

];
?>

<main class="container my-5">
    <section class="mb-5 stable1">
        <?php showProductTable($products_C1, "Danh sách Laptop (Loại C1)"); ?>
    </section>

    <section class="mb-5 stable2">
        <?php showProductTable($products_C2, "Danh sách Phụ kiện máy tính (Loại C2)", "VNĐ", 2); ?>
    </section>

    <section class="hero text-center mb-5">
        <h2>Chào mừng đến với Website của Võ Vũ Phú Đăng</h2>
        <p class="lead mb-0">Trang thực hành tổ chức mã nguồn, function và nhúng file trong PHP.</p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>

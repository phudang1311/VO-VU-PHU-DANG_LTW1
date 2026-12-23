<?php
require_once __DIR__ . "/functions.php";
?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" novalidate>
    <div class="mb-3">
        <label for="studentCode" class="form-label fw-medium">Mã sinh viên</label>
        <input
            type="text"
            id="studentCode"
            name="studentCode"
            class="form-control form-control-lg"
            value="<?= e($student->studentCode ?? "") ?>"
            placeholder="Ví dụ: SV001"
            required
        >
    </div>

    <div class="mb-3">
        <label for="fullName" class="form-label fw-medium">Họ và tên</label>
        <input
            type="text"
            id="fullName"
            name="fullName"
            class="form-control form-control-lg"
            value="<?= e($student->fullName ?? "") ?>"
            placeholder="Nhập họ và tên sinh viên"
            required
        >
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label fw-medium">Số điện thoại</label>
        <input
            type="text"
            id="phone"
            name="phone"
            class="form-control form-control-lg"
            value="<?= e($student->phone ?? "") ?>"
            placeholder="Ví dụ: 0901234567"
        >
    </div>

    <div class="mb-4">
        <label class="form-label fw-medium d-block">Giới tính</label>
        <?php $selectedGender = $student->gender ?? "Nam"; ?>
        <div class="form-check form-check-inline">
            <input
                class="form-check-input"
                type="radio"
                name="gender"
                id="genderNam"
                value="Nam"
                <?= $selectedGender === "Nam" ? "checked" : "" ?>
            >
            <label class="form-check-label" for="genderNam">Nam</label>
        </div>
        <div class="form-check form-check-inline">
            <input
                class="form-check-input"
                type="radio"
                name="gender"
                id="genderNu"
                value="Nữ"
                <?= $selectedGender === "Nữ" ? "checked" : "" ?>
            >
            <label class="form-check-label" for="genderNu">Nữ</label>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">Lưu</button>
        <a href="student_index.php" class="btn btn-outline-secondary px-4">Quay lại</a>
    </div>
</form>

<?php

require_once __DIR__ . "/../models/Student.php";

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function studentFromPost(): Student
{
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "Nam");

    return new Student(
        $studentCode,
        $fullName,
        $phone === "" ? null : $phone,
        $gender
    );
}

function validateStudent(Student $student): array
{
    $errors = [];

    if ($student->studentCode === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    } elseif (mb_strlen($student->studentCode) > 20) {
        $errors[] = "Mã sinh viên tối đa 20 ký tự.";
    }

    if ($student->fullName === "") {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($student->fullName) > 100) {
        $errors[] = "Họ và tên tối đa 100 ký tự.";
    }

    if ($student->phone !== null && $student->phone !== "" && !preg_match('/^[0-9+\-\s]{8,20}$/', $student->phone)) {
        $errors[] = "Số điện thoại không hợp lệ (8-20 chữ số).";
    }

    if (!in_array($student->gender, ["Nam", "Nữ"], true)) {
        $errors[] = "Giới tính chỉ nhận giá trị Nam hoặc Nữ.";
    }

    return $errors;
}

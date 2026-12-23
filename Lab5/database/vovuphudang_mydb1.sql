-- Cơ sở dữ liệu Lab 4: vovuphudang_mydb1
CREATE DATABASE IF NOT EXISTS `vovuphudang_mydb1`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `vovuphudang_mydb1`;

DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `studentcode` VARCHAR(20) NOT NULL,
  `fullname` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `gender` VARCHAR(10) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_studentcode` (`studentcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `students` (`studentcode`, `fullname`, `phone`, `gender`) VALUES
('SV001', 'Võ Vũ Phú Đăng', '0901234567', 'Nam'),
('SV003', 'Trần Thị B', '0912345678', 'Nữ'),
('SV004', 'Lê Văn C', '0987654321', 'Nam'),
('SV005', 'Phạm Thị D', NULL, 'Nữ');

DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `course_code` VARCHAR(20) NOT NULL,
  `course_name` VARCHAR(100) NOT NULL,
  `credits` INT(11) NOT NULL,
  `tuition_fee` DECIMAL(10,0) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses` (`course_code`, `course_name`, `credits`, `tuition_fee`) VALUES
('PHP101', 'PHP MySQL', 3, 2700000),
('DB301', 'Cơ sở dữ liệu', 3, 2200000),
('JAVA101', 'Lập trình Java', 4, 3000000),
('NET201', '.NET C#', 3, 2800000);

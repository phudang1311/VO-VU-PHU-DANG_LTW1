# Lab 4 - Kết nối và truy vấn cơ sở dữ liệu trong PHP (Phú Đăng)

## Cấu trúc thư mục
- `config/Database.php`: Kết nối MySQL sử dụng MySQLi Object-Oriented (`utf8mb4`).
- `models/Student.php`: Model đối tượng `Student`.
- `dao/StudentDAO.php`: Các thao tác CRUD (`getAll`, `getById`, `insert`, `update`, `delete`) với Prepared Statement.
- `includes/`: `header.php`, `footer.php`, `functions.php`, `student_form.php`.
- `assets/`: `style.css`, `script.js`.
- `database/vovuphudang_mydb1.sql`: File SQL tạo database `vovuphudang_mydb1` cùng hai bảng `students` và `courses`.
- Các trang chức năng: `index.php`, `student_index.php`, `student_detail.php`, `student_add.php`, `student_edit.php`, `student_delete.php`.

---

## Câu H. Trả lời các câu hỏi lý thuyết

### 1. Phân biệt MySQL và phpMyAdmin
- **MySQL**: Là hệ quản trị cơ sở dữ liệu quan hệ (RDBMS) chịu trách nhiệm lưu trữ, quản lý, truy xuất và xử lý dữ liệu thông qua ngôn ngữ SQL.
- **phpMyAdmin**: Là công cụ giao diện web (viết bằng PHP) giúp người dùng quản trị MySQL trực quan trên trình duyệt (tạo database, tạo bảng, nhập/xuất dữ liệu, chạy câu lệnh SQL) mà không cần dùng dòng lệnh.

### 2. Phân biệt Database, Table, Record và Field
- **Database (Cơ sở dữ liệu)**: Tập hợp có tổ chức các bảng dữ liệu liên quan nhau của một hệ thống/ứng dụng (ví dụ: `vovuphudang_mydb1`).
- **Table (Bảng)**: Đối tượng lưu trữ dữ liệu theo cấu trúc hàng và cột cho một thực thể cụ thể (ví dụ: `students`, `courses`).
- **Record (Bản ghi / Hàng / Row)**: Một dòng dữ liệu cụ thể trong bảng, biểu diễn thông tin của một đối tượng (ví dụ: thông tin của một sinh viên `SV001`).
- **Field (Trường / Cột / Column)**: Một thuộc tính của bảng, quy định tên và kiểu dữ liệu cho từng thông tin (ví dụ: `studentcode`, `fullname`, `phone`).

### 3. Giải thích `PRIMARY KEY`, `AUTO_INCREMENT` và `UNIQUE`
- **`PRIMARY KEY` (Khóa chính)**: Ràng buộc xác định tính duy nhất cho mỗi bản ghi trong bảng; giá trị không được trùng lặp và không được `NULL`.
- **`AUTO_INCREMENT` (Tự động tăng)**: Thuộc tính thường đi kèm khóa chính kiểu số nguyên (`INT`), giúp MySQL tự động sinh giá trị tăng dần (1, 2, 3...) khi thêm bản ghi mới mà không cần nhập thủ công.
- **`UNIQUE` (Duy nhất)**: Ràng buộc đảm bảo giá trị trong cột không bị trùng lặp giữa các bản ghi (ví dụ: `studentcode` không được trùng giữa hai sinh viên).

### 4. Phân biệt MySQLi Procedural và MySQLi Object-Oriented
- **MySQLi Procedural (Hướng thủ tục)**: Sử dụng các hàm dạng `mysqli_*` và truyền biến kết nối `$conn` vào tham số đầu tiên (ví dụ: `mysqli_connect()`, `mysqli_query($conn, $sql)`).
- **MySQLi Object-Oriented (Hướng đối tượng)**: Thao tác thông qua lớp và đối tượng `new mysqli(...)`, gọi phương thức trực tiếp trên đối tượng kết nối và statement (ví dụ: `$conn->prepare($sql)`, `$stmt->execute()`, `$result->fetch_assoc()`), giúp mã nguồn gọn, dễ đóng gói theo mô hình OOP/DAO.

### 5. Phân biệt `fetch_assoc()` và `fetch_all()`
- **`fetch_assoc()`**: Lấy **từng dòng** kết quả tiếp theo dưới dạng mảng kết hợp (`key` là tên cột). Thường dùng trong vòng lặp `while ($row = $result->fetch_assoc())` để tiết kiệm bộ nhớ khi dữ liệu lớn.
- **`fetch_all(MYSQLI_ASSOC)`**: Lấy **toàn bộ** các dòng kết quả cùng lúc trả về một mảng hai chiều. Tiện lợi khi tập dữ liệu nhỏ nhưng tốn nhiều RAM hơn nếu bảng có nhiều bản ghi.

### 6. Mục đích của Export và Import cơ sở dữ liệu
- **Export (Xuất / Sao lưu)**: Kết xuất cấu trúc bảng và dữ liệu ra tệp (thường là `.sql`) để sao lưu dự phòng, lưu trữ vào thư mục dự án hoặc chuyển sang máy chủ khác.
- **Import (Nhập / Phục hồi)**: Nạp tệp `.sql` vào hệ quản trị cơ sở dữ liệu để khôi phục dữ liệu đã sao lưu hoặc triển khai nhanh cơ sở dữ liệu sang môi trường mới.

# Lab 3 - Tổ chức mã nguồn, Function, OOP và xử lý Form trong PHP

Sinh viên: Võ Vũ Phú Đăng

## 1. Các lệnh nhúng file (test_include.php)

| Lệnh | File tồn tại | File không tồn tại | Nhúng 2 lần |
|---|---|---|---|
| `include` | Nhúng bình thường | Báo Warning, chương trình **chạy tiếp** | Nhúng 2 lần (nội dung hiện 2 lần) |
| `require` | Nhúng bình thường | Báo Fatal error, chương trình **dừng** | Nhúng 2 lần |
| `include_once` | Nhúng bình thường | Báo Warning, chạy tiếp | Chỉ nhúng **1 lần** |
| `require_once` | Nhúng bình thường | Báo Fatal error, dừng | Chỉ nhúng **1 lần** |

Nhận xét: `require` dùng cho file bắt buộc (header, footer, class, function). `include` dùng cho phần không quan trọng. Hậu tố `_once` tránh nhúng trùng, ví dụ tránh lỗi khai báo lại hàm hoặc lớp.

## 2. Function

- **Mục đích và lợi ích:** gom đoạn mã thực hiện một việc để dùng lại nhiều lần, giảm lặp code, dễ đọc, dễ sửa và dễ kiểm tra.
- **Các loại function đã dùng:** hàm có tham số và giá trị trả về (`getTotalPrice`), hàm không trả về giá trị mà chỉ in ra (`showProductTable`), hàm có tham số mặc định (`formatPrice`), và hàm có sẵn của PHP (`number_format`, `count`, `htmlspecialchars`).
- **Parameter và Argument:** Parameter (tham số) là biến khai báo trong định nghĩa hàm, ví dụ `$price`. Argument (đối số) là giá trị thực tế truyền vào khi gọi hàm, ví dụ `16500000`.
- **Hàm dùng tham số mặc định:** `formatPrice($price, $currency = "đ", $decimals = 0)` và `showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)`. Nhờ vậy các lời gọi cũ vẫn chạy.
- **return và echo:** `return` trả giá trị về nơi gọi để tiếp tục xử lý và kết thúc hàm. `echo` chỉ in nội dung ra màn hình, không trả giá trị.
- **Lợi ích khi để hàm trong file riêng:** dùng chung cho nhiều trang, chỉ sửa một nơi, mã nguồn gọn và dễ bảo trì.

## 3. Class và Object

- **Khi nào dùng Function, khi nào dùng Class/Object:** dùng Function cho một thao tác độc lập (định dạng giá, tính tổng). Dùng Class/Object khi cần mô tả một đối tượng có dữ liệu và hành vi đi cùng nhau, ví dụ sinh viên có thuộc tính (tên, điểm) và phương thức (tính điểm trung bình, xếp loại).
- **Từ khóa `$this`:** tham chiếu đến đối tượng hiện tại, dùng trong lớp để truy cập thuộc tính và phương thức của chính đối tượng đó, ví dụ `$this->scoreHtml`.
- **Toán tử mũi tên `->`:** truy cập thuộc tính hoặc gọi phương thức của đối tượng, ví dụ `$student->showInfo()`.
- **Lợi ích của tái sử dụng phương thức:** viết một lần dùng cho mọi đối tượng, ví dụ `getRank()` gọi lại `getAverage()`. Sửa một chỗ thì mọi nơi đều cập nhật, giảm lỗi và code gọn hơn.

## 4. GET và POST

- **Cách truyền dữ liệu:** GET gửi dữ liệu nối vào địa chỉ URL (Query String), ví dụ `form-get.php?fullname=An&age=20`. POST gửi dữ liệu trong phần thân yêu cầu (Request Body), không hiện trên URL.
- **Vị trí dữ liệu:** GET nằm ở URL (Query String). POST nằm ở Request Body (xem ở tab Payload trong Developer Tools).
- **Khi nào dùng:** GET cho tìm kiếm, lọc, phân trang, những thao tác chỉ đọc và có thể lưu hoặc chia sẻ đường dẫn. POST cho đăng nhập, đăng ký, gửi dữ liệu nhạy cảm hoặc dữ liệu lớn, và những thao tác tạo hoặc thay đổi dữ liệu.

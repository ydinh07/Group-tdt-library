# Eloria Library

Ứng dụng quản lý thư viện xây dựng bằng PHP thuần, MySQL/MariaDB, HTML, CSS và JavaScript thuần theo mô hình MVC.

## Tài liệu dự án

- [Quy tắc kiến trúc, use case và nghiệp vụ cho contributors/Codex](AGENTS.md)
- [ERD](docs/erd.png)
- Use case: [Admin](docs/usecase-admin.png) · [Member](docs/usecase-member.png)
- [Schema database chuẩn (7 bảng)](database/library_management_final_7tables.sql)

## Chức năng theo use case

**Admin:** đăng nhập/đăng xuất, tạo và quản lý tài khoản Member và Admin, quản lý đầu sách và bản sao, dashboard, lập phiếu mượn, xác nhận trả, theo dõi sách đang mượn và xử lý đặt trước.

**Khách:** tự đăng ký tài khoản Member.

**Member:** đăng nhập/đăng xuất, tìm kiếm và xem chi tiết sách, đặt trước và quản lý đặt trước, xem tài khoản/lịch sử mượn/hạn trả, cập nhật thông tin cá nhân và đổi mật khẩu.

Khách tự đăng ký tài khoản Member chỉ bằng số điện thoại, email và mật khẩu, bổ sung thông tin trong hồ sơ sau; Admin tạo được tài khoản Member và Admin.

## Kiến trúc

- `app/Controllers/`: nhận và kiểm tra request/quyền, gọi Model, chọn View.
- `app/Models/`: nơi duy nhất chứa SQL và truy cập database qua `Database::get()` với prepared statements.
- `app/Views/`: hiển thị dữ liệu, escape nội dung động bằng `htmlspecialchars`.
- `app/Core/`: thành phần nền tảng MVC và database.
- `public/assets/`: CSS, JavaScript và hình ảnh giao diện.

Không viết SQL hoặc gọi database trong Controller/View. Xem [AGENTS.md](AGENTS.md) để biết đầy đủ ranh giới MVC và quy tắc nghiệp vụ. Khi ERD minh họa khác schema SQL chốt, schema SQL là chuẩn cho tên cột, kiểu dữ liệu và ENUM.

## Chạy trên máy cá nhân

1. Đặt repository dưới thư mục XAMPP `htdocs`, bật Apache và MySQL.
2. Import `database/library_management_final_7tables.sql` vào MySQL. Có thể import thêm `database/library_test_accounts.sql` để tạo tài khoản mẫu.
3. Kiểm tra tên database và thông tin kết nối trong `configs/configs.php`.
4. Mở `http://localhost/library/` (cấu hình `BASE_URL` và `.htaccess` dùng đường dẫn `/library`).

Không có bước build hoặc dependency manager. Kiểm tra cú pháp PHP bằng `php -l path/to/file.php`, sau đó kiểm tra thủ công route liên quan.

## Ghi chú database

Schema chuẩn có bảy bảng: `users`, `categories`, `books`, `book_copies`, `borrowings`, `borrow_details`, `reservations`. Hạn trả được database tính từ ngày mượn cộng 30 ngày. Bảng `reservations` dùng `reserved_date` và các trạng thái `Pending`, `Fulfilled`, `Cancelled`. Xem SQL và AGENTS.md trước khi sửa schema hoặc nghiệp vụ.

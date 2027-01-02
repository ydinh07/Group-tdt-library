# Eloria Library: hướng dẫn cho Codex

## 1. Cách làm việc

- Trao đổi và giải thích bằng tiếng Việt, ngắn gọn, phù hợp với sinh viên mới học. Giao diện web dùng tiếng Anh theo thiết kế Figma.
- Đọc file này và code hiện có trước khi sửa; ưu tiên dùng lại class, hàm, route và CSS sẵn có.
- Chỉ làm use case hoặc phần việc được yêu cầu. Không tự thêm tính năng hay viết lại phần đang hoạt động tốt.
- Nếu thiếu thông tin hoặc tài liệu mâu thuẫn, kiểm tra mục **Điểm cần hỏi** và hỏi trước khi làm phần phụ thuộc vào đó.
- Khi hoàn thành, nêu file đã sửa và cách kiểm tra thủ công, gồm trường hợp hợp lệ và không hợp lệ nếu phù hợp.

## 2. Công nghệ và cấu trúc dự án
- Dùng PHP thuần, MySQL/MariaDB, HTML, CSS và JavaScript thuần.
- Không thêm framework hoặc thư viện mới. Giữ nguyên Bootstrap, Font Awesome và các thư viện đã được dự án sử dụng.
- `index.php` là front controller; mã PHP nằm trong `app/Core/`, `app/Controllers/`, `app/Models/` và `app/Views/` theo đúng trách nhiệm MVC.
- CSS, JavaScript và hình ảnh trình duyệt đặt trong `public/assets/`. Tài liệu sơ đồ đặt trong `docs/`.
- Controller kế thừa `Controller`, dùng `$this->view()` và `$this->redirect()` theo quy ước hiện có; URL nội bộ dùng `BASE_URL`.

## 3. MVC — ranh giới bắt buộc

- **Controllers (`app/Controllers/`)** nhận request, kiểm tra dữ liệu đầu vào và quyền truy cập, gọi Model, chọn response/view và truyền dữ liệu hiển thị. Controller chỉ điều phối luồng HTTP.
- **Models (`app/Models/`)** là nơi duy nhất chứa SQL và thao tác database. Dùng `Database::get()` (mysqli) cùng prepared statements. Model không đọc `$_POST`, `$_GET`, `$_SESSION`, không xử lý HTTP và không in HTML.
- **Views (`app/Views/`)** chỉ trình bày dữ liệu được truyền vào. Không gọi database/Model, không chứa SQL hoặc logic nghiệp vụ. Escape dữ liệu động bằng `htmlspecialchars`.
- Cấm SQL, PDO/mysqli query hoặc gọi `Database` trực tiếp trong Controller, View, Core route/controller helper hay JavaScript. Nếu cần dữ liệu, Controller gọi phương thức Model.
- Không tạo HTML trong Controller hoặc Model; không đưa xử lý request/session vào Model.
- CSRF token: chưa áp dụng, chờ hỏi giảng viên xem có được dùng không.
- Viết comment ngắn ở logic nghiệp vụ và truy vấn SQL quan trọng để nhóm có thể trích dẫn trong báo cáo.

## 4. Database và ERD

ERD báo cáo: [docs/erd.png](docs/erd.png). Schema MySQL chuẩn của repository là [`database/library_management_final_7tables.sql`](database/library_management_final_7tables.sql). Khi tên cột hoặc kiểu dữ liệu trên ảnh ERD khác file SQL, **không tự sửa schema hay viết code theo tên trên ảnh**; dùng đúng file SQL và hỏi trước nếu cần thay đổi schema.

| Bảng | Vai trò và cột chính theo file SQL chuẩn |
|---|---|
| `users` | `user_id` PK, `name` (cho phép trống), `email` (unique), `phone` (unique), `password`, `role` (`Admin`/`Member`), `is_active` |
| `categories` | `category_id` PK, `category_name` (unique) |
| `books` | `book_id` PK, `category_id` FK, `title`, `author`, `isbn` (unique), `description`, `cover_image`, `is_deleted` |
| `book_copies` | `copy_id` PK, `book_id` FK, `copy_code` (unique), `status` (`Available`/`Borrowed`), `is_deleted` |
| `borrowings` | `borrow_id` PK, `member_id` FK tới `users`, `created_by` FK tới `users`, `borrow_date`, `due_date` generated từ `borrow_date + 30 ngày` |
| `borrow_details` | `id` PK, `borrow_id` FK, `copy_id` FK, `return_date` nullable |
| `reservations` | `reservation_id` PK, `member_id` FK, `book_id` FK, `reserved_date`, `status` (`Pending`/`Fulfilled`/`Cancelled`) |

Tên trên ERD có một số điểm khác schema chốt: SQL dùng `borrow_details.id` (không phải `borrow_details_id`), `due_date` thuộc `borrowings` và được sinh tự động (không thuộc `borrow_details`), và `reservations.reserved_date` (không phải `reserved_id`). Không đổi tên bảng/cột hoặc giá trị ENUM. Khi tạo phiếu, không truyền `due_date` vào INSERT vì database tự tính.

## 5. Vai trò và use case

Hai vai trò là `Admin` (thủ thư) và `Member`. Mọi action phải xác thực đăng nhập và role tại Controller; chỉ ẩn nút trong View không được xem là phân quyền. Member chỉ được xem/sửa dữ liệu của chính mình: lấy `user_id` từ session, không tin `user_id` gửi từ URL/form. Tài khoản `is_active = 0` không được đăng nhập.

Use case theo [Admin](docs/usecase-admin.png) và [Member](docs/usecase-member.png):

| UC | Chức năng | Vai trò / ghi chú |
|---|---|---|
| UC01 | Đăng nhập | Admin tới `/admin/dashboard`, Member tới `/member/account` |
| UC02 | Tạo tài khoản | Admin; tạo được Member hoặc Admin (mặc định Member) |
| UC03 | Đăng xuất | Admin, Member; có hộp xác nhận |
| UC04 | Đổi mật khẩu | Admin, Member |
| UC05 | Thêm đầu sách | Admin; có thể tạo kèm bản sao |
| UC06 | Chỉnh sửa đầu sách | Admin; không đổi số bản sao tại luồng sửa đầu sách |
| UC07 | Xóa đầu sách | Admin; xóa mềm |
| UC08 | Quản lý bản sao | Admin; thêm và xóa mềm |
| UC09 | Dashboard | Admin |
| UC10 | Xem danh sách tài khoản | Admin; tìm kiếm, phân trang, chi tiết |
| UC11 | Cập nhật tài khoản | Admin; đặt lại mật khẩu, khóa/mở tài khoản |
| UC12 | Tạo phiếu mượn | Admin; bao gồm kiểm tra điều kiện mượn |
| UC13 | Xác nhận trả sách | Admin |
| UC14 | Theo dõi sách đang mượn | Admin; quá hạn xếp trước |
| UC15 | Tìm kiếm danh mục sách | Member; theo tên, tác giả, ISBN, thể loại |
| UC16 | Xem chi tiết sách | Member |
| UC17 | Xem tài khoản cá nhân | Member; gồm hạn trả và lịch sử mượn |
| UC18 | Cập nhật thông tin cá nhân | Member; bổ sung họ tên; đổi số điện thoại hoặc email cần mật khẩu hiện tại |
| UC19 | Đăng ký tài khoản | Khách; chỉ nhập số điện thoại, email và mật khẩu; luôn tạo tài khoản Member |
| UC20 | Đặt trước sách | Member |
| UC21 | Xem và hủy đặt trước | Member |
| UC22 | Xử lý đặt trước | Admin |

Khách được tự đăng ký tài khoản Member (UC19); Admin tạo được tài khoản Member và Admin (UC02). Người đăng ký không được chọn vai trò.

## 6. Quy tắc nghiệp vụ

- Đăng nhập chỉ dùng email và mật khẩu. Form đăng ký chỉ có số điện thoại, email và mật khẩu (không có ô xác nhận). Số điện thoại gồm 10 chữ số, bắt đầu bằng 0. Khi chưa có họ tên thì hiển thị số điện thoại.
- Số điện thoại, email và ISBN phải duy nhất. Tài khoản mới mặc định active. Khi Admin sửa Member, mật khẩu để trống nghĩa là giữ nguyên.
- Mật khẩu tối thiểu 8 ký tự. Khi người dùng tự đổi mật khẩu, mật khẩu mới phải khác mật khẩu hiện tại và có bước xác nhận.
- Theo yêu cầu coursework, lưu và so sánh mật khẩu dạng chuỗi trực tiếp; không dùng `password_hash`, `password_verify`, `md5`, `sha1` hoặc thuật toán băm/mã hóa mật khẩu.
- Thông báo lỗi trên giao diện viết bằng tiếng Anh.
- Nhãn "Due Soon": còn từ 3 ngày trở xuống tới hạn trả (chưa quá hạn).
- Mỗi Member có tối đa 3 lượt đặt trước đang chờ (`Pending`), mỗi đầu sách tối đa một lượt. Chỉ tài khoản đang hoạt động mới đặt trước được.
- Nếu khóa Member đang giữ sách, hiển thị cảnh báo.
- Số bản sao tạo mới là số nguyên từ 1 đến 100. Mã bản sao lấy từ `copy_id`, hiển thị dạng `BK-000451`, không tái sử dụng mã.
- Ảnh bìa chấp nhận JPG, PNG, WEBP, tối đa 2 MB.
- Không xóa bản sao đang được mượn; phải xác nhận trả trước. Xóa sách và bản sao dùng xóa mềm qua `is_deleted`.
- Điều kiện được mượn: Member active, đang giữ dưới 5 cuốn, bản sao chưa xóa và có trạng thái `Available`.
- Hạn trả là ngày mượn cộng 30 ngày. Trả trễ chỉ ghi nhận số ngày, không phạt tiền.
- Mượn/trả phải cập nhật `book_copies.status` ngay trong cùng transaction với dữ liệu phiếu mượn/trả.
- Đang mượn khi `borrow_details.return_date IS NULL`. Quá hạn khi đang mượn và `borrowings.due_date` nhỏ hơn ngày hiện tại; tính khi truy vấn, không lưu trạng thái quá hạn riêng.
- Dashboard thống kê tổng đầu sách, tổng bản sao, bản sao có sẵn, đang mượn (bao gồm quá hạn) và quá hạn; chỉ tính đầu sách chưa xóa.
- Ngày hiển thị dạng `dd/mm/yyyy`.
- Đặt trước theo schema chốt: không giữ một bản sao vật lý; trạng thái lưu là `Pending`, `Fulfilled`, `Cancelled`. Hạn nhận tính bằng `reserved_date + 3 ngày`; trạng thái hết hạn được tính khi truy vấn, không lưu ENUM `Expired`.

## 7. Giao diện

Thiết kế tham chiếu Figma: [Eloria Library](https://www.figma.com/design/8lUr47lMiY6u98zQofDJDt/Eloria-Library-%E2%80%93-B%E1%BA%A3n-c%E1%BA%ADp-nh%E1%BA%ADt?node-id=0-1). Mở đúng frame trước khi làm View nếu công cụ Figma khả dụng; nếu không, dùng tài liệu/ảnh đã có và không tự bịa chi tiết còn thiếu. Giao diện dùng tiếng Anh. Giữ font DM Sans và màu hiện có trong `public/assets/css/auth.css` (xanh `#294d34`, `#497350`, nền `#eaf3e9`).

## 8. Chạy dự án và kiểm tra

1. Đặt repository dưới XAMPP `htdocs`, bật Apache và MySQL.
2. Import `database/library_management_final_7tables.sql`; import `database/library_test_accounts.sql` nếu cần tài khoản mẫu.
3. Kiểm tra cấu hình database trong `configs/configs.php` và mở `http://localhost/library/`.
4. Không có test framework/build step. Có thể lint file PHP đã sửa bằng `php -l path/to/file.php` và kiểm tra thủ công route bị ảnh hưởng.

Không đưa thông tin đăng nhập database thật hoặc dữ liệu test tạm vào commit.

## 9. Điểm cần hỏi trước khi làm phần liên quan

- UC21/UC22 chưa có màn Figma chi tiết. Nếu yêu cầu vượt khỏi hành vi được chốt trong SQL, hỏi về ưu tiên xử lý đặt trước và điều kiện cụ thể.
- Nếu yêu cầu xử lý Member đang có sách quá hạn hoặc xóa đầu sách còn bản sao đang mượn, hỏi khi hành vi đó chưa được xác định rõ.

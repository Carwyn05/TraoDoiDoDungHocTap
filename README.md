# EDULOOP — HỆ THỐNG TRAO ĐỔI ĐỒ DÙNG HỌC TẬP SINH VIÊN

Ứng dụng web hỗ trợ sinh viên Trường Đại học Sư phạm – Đại học Đà Nẵng kết nối trao đổi, mua bán giáo trình, tài liệu và dụng cụ học tập trực tuyến.

Trang web trực tuyến: https://eduloop.up.railway.app

Kho lưu trữ mã nguồn: https://github.com/Carwyn05/TraoDoiDoDungHocTap

## 1. Tính năng nổi bật

- Xác thực và hồ sơ cá nhân: Đăng nhập bằng tài khoản nội bộ hoặc Google OAuth 2.0, thiết lập hồ sơ lần đầu và cập nhật thông tin cá nhân.
- Đăng tin và quản lý bài đăng: Đăng tin trao đổi hoặc bán kèm tải nhiều hình ảnh; xem, chỉnh sửa và xóa mềm tin đăng cá nhân.
- Tìm kiếm, lưu tin và trao đổi: Tìm kiếm theo từ khóa và bộ lọc đa tiêu chí (danh mục, ngành học, môn học, hình thức, tình trạng, khoảng giá); lưu tin quan tâm; gửi, phản hồi và xác nhận giao dịch.
- Kiểm duyệt và quản trị nội dung: Kiểm duyệt tin mới, ẩn hoặc xóa tin vi phạm, quản lý danh mục (đồ dùng, ngành, môn), xử lý báo cáo vi phạm, tra cứu và khóa/mở khóa tài khoản người dùng.
- Thống kê và quản trị hệ thống: Xem báo cáo thống kê, lịch sử giao dịch, phân quyền động (vai trò – quyền), cấu hình website, xem nhật ký hoạt động và sao lưu/phục hồi cơ sở dữ liệu.

## 2. Công nghệ sử dụng

- Backend: PHP 8+ (kiến trúc MVC thuần, PDO Prepared Statements).
- Cơ sở dữ liệu: MySQL (bảng mã utf8mb4_unicode_ci).
- Frontend: HTML5, CSS3, Bootstrap 5, JavaScript.
- Xác thực và hạ tầng triển khai: Google OAuth 2.0, Docker, Railway.

## 3. Kiến trúc và cấu trúc thư mục

| Đường dẫn | Vai trò và nhiệm vụ chính |
| :--- | :--- |
| `app/config/` | Đọc biến môi trường (.env) và cấu hình kết nối cơ sở dữ liệu, Google OAuth, đường dẫn hệ thống. |
| `app/controllers/` | Tiếp nhận yêu cầu từ người dùng, điều phối xử lý nghiệp vụ và trả về giao diện tương ứng. |
| `app/core/` | Chứa các lớp nền tảng dùng chung (App, Controller, Model, Database, Upload, Logger). |
| `app/models/` | Tương tác trực tiếp với cơ sở dữ liệu MySQL và thực hiện các truy vấn dữ liệu. |
| `app/views/` | Chứa toàn bộ giao diện hiển thị của trang chủ, xác thực, tin đăng, trao đổi và trang quản trị. |
| `database/` | Lưu trữ các tệp SQL khởi tạo cấu trúc bảng, phân quyền mặc định và dữ liệu mẫu chạy thử. |
| `public/` | Thư mục gốc công khai chứa điểm vào index.php, tài nguyên tĩnh (CSS, JS, ảnh) và thư mục uploads/. |
| `backups/` | Lưu trữ các tệp sao lưu cơ sở dữ liệu được xuất ra từ chức năng quản trị hệ thống. |
| `Dockerfile` | Cấu hình môi trường PHP và Apache phục vụ đóng gói và triển khai ứng dụng lên Railway. |

## 4. Hướng dẫn cài đặt và chạy trên máy cục bộ

- Bước 1 — Chuẩn bị môi trường: Cài đặt XAMPP hỗ trợ PHP 8.0 trở lên và hệ quản trị cơ sở dữ liệu MySQL.
- Bước 2 — Tải mã nguồn: Tải hoặc clone mã nguồn dự án từ GitHub về thư mục htdocs của XAMPP (lệnh: git clone https://github.com/Carwyn05/TraoDoiDoDungHocTap.git).
- Bước 3 — Khởi tạo cơ sở dữ liệu: Mở phpMyAdmin, tạo cơ sở dữ liệu mới với bảng mã utf8mb4_unicode_ci và nạp lần lượt các tệp SQL trong thư mục database/ theo thứ tự đánh số (01_... đến 02_... và 04_...).
- Bước 4 — Cấu hình biến môi trường: Tạo tệp .env tại thư mục gốc dự án và khai báo các tham số DB_HOST, DB_NAME, DB_USER, DB_PASS, GOOGLE_CLIENT_ID và GOOGLE_CLIENT_SECRET.
- Bước 5 — Chạy ứng dụng: Khởi động dịch vụ Apache và MySQL trên XAMPP, sau đó truy cập địa chỉ http://localhost/TraoDoiDoDungHocTap/public trên trình duyệt.

## 5. Tài khoản trải nghiệm và nhóm thực hiện

- Tài khoản mẫu: Hệ thống thiết lập sẵn ba nhóm tài khoản mẫu phục vụ kiểm thử gồm Sinh viên, Quản trị nghiệp vụ (Admin) và Quản trị hệ thống (System Admin).
- Nhóm phát triển: Nhóm sinh viên thực hiện đồ án tại Trường Đại học Sư phạm – Đại học Đà Nẵng.

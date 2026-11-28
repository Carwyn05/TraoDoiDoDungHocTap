<?php
class HomeController extends Controller
{
    public function index()
    {
        // 1. Test đọc cấu hình từ bảng CauHinh
        $tenWeb = Controller::getConfig('ten_website', 'Chưa kết nối được CSDL');

        // 2. Test ghi 1 dòng vào bảng NhatKyHoatDong
        Logger::log('test_he_thong', 'Kiểm tra khởi chạy khung MVC thành công');

        echo "<h2>✅ Khung lõi MVC hoạt động tốt!</h2>";
        echo "<p>Tên website lấy từ TestDB: <b>$tenWeb</b></p>";
        echo "<p>Hãy mở phpMyAdmin kiểm tra bảng <code>NhatKyHoatDong</code> xem đã có dòng log mới chưa.</p>";
    }
}
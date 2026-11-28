<?php

class Controller
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->syncCurrentUserStatus();
    }

    /**
     * Đồng bộ trạng thái & vai trò mới nhất từ CSDL (xử lý khi Admin vừa khóa tài khoản hoặc đổi vai trò)
     */
    private function syncCurrentUserStatus(): void
    {
        if (!isset($_SESSION['user']['maND'])) {
            return;
        }

        $stmt = $this->db->prepare("SELECT maND, email, hoTen, tenHienThi, vaiTro, trangThai, daThietLapHoSo FROM NguoiDung WHERE maND = ?");
        $stmt->execute([$_SESSION['user']['maND']]);
        $user = $stmt->fetch();

        if (!$user || $user['trangThai'] === 'khoa') {
            session_unset();
            session_destroy();
            session_start();
            $_SESSION['flash_error'] = 'Tài khoản của bạn đã bị khóa hoặc không còn tồn tại.';
            $this->redirect('/auth/login');
        }

        // Cập nhật lại session (vai trò mới có hiệu lực ngay không cần đăng nhập lại - MOD-03-05)
        $_SESSION['user'] = array_merge($_SESSION['user'], $user);
    }

    /**
     * Bắt buộc đăng nhập & đã thiết lập hồ sơ (MOD-01-03)
     */
    protected function requireLogin(bool $allowIncompleteProfile = false): void
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['flash_error'] = 'Vui lòng đăng nhập để tiếp tục.';
            $this->redirect('/auth/login');
        }

        if (!$allowIncompleteProfile && (int)$_SESSION['user']['daThietLapHoSo'] === 0) {
            $this->redirect('/profile/setup');
        }
    }

    /**
     * Kiểm tra quyền ở máy chủ qua view vw_QuyenNguoiDung (MOD-03-06)
     */
    protected function requirePermission(string $maQuyen): void
    {
        $this->requireLogin();

        $stmt = $this->db->prepare("SELECT 1 FROM vw_QuyenNguoiDung WHERE maND = ? AND tenQuyen = ? LIMIT 1");
        $stmt->execute([$_SESSION['user']['maND'], $maQuyen]);

        if (!$stmt->fetch()) {
            Logger::log('truy_cap_trai_phep', "Từ chối truy cập quyền [$maQuyen] tại URI: " . ($_SERVER['REQUEST_URI'] ?? ''), 'that_bai');
            http_response_code(403);
            die("<h3>403 - Truy cập bị từ chối</h3><p>Bạn không có quyền thực hiện chức năng này (<code>$maQuyen</code>).</p><a href='" . BASE_URL . "'>Quay về trang chủ</a>");
        }
    }

    /**
     * Kiểm tra nhanh quyền để ẩn/hiện menu trên giao diện
     */
    public static function hasPermission(string $maQuyen): bool
    {
        if (!isset($_SESSION['user']['maND'])) {
            return false;
        }
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT 1 FROM vw_QuyenNguoiDung WHERE maND = ? AND tenQuyen = ? LIMIT 1");
        $stmt->execute([$_SESSION['user']['maND'], $maQuyen]);
        return (bool)$stmt->fetch();
    }

    /**
     * Sinh và kiểm tra CSRF Token (NFR-01)
     */
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            die('Phiên làm việc không hợp lệ (Lỗi xác thực CSRF). Vui lòng tải lại trang.');
        }
    }

    /**
     * Đọc cấu hình website từ bảng CauHinh (MOD-03-07)
     */
    public static function getConfig(string $khoa, string $default = ''): string
    {
        static $configs = null;
        if ($configs === null) {
            try {
                $db = Database::getConnection();
                $rows = $db->query("SELECT khoa, giaTri FROM CauHinh")->fetchAll();
                $configs = array_column($rows, 'giaTri', 'khoa');
            } catch (Throwable $e) {
                $configs = [];
            }
        }
        return $configs[$khoa] ?? $default;
    }

    protected function view(string $viewPath, array $data = []): void
    {
        extract($data);
        $file = dirname(__DIR__) . '/views/' . $viewPath . '.php';
        if (file_exists($file)) {
            require $file;
        } else {
            die("Không tìm thấy giao diện: $viewPath");
        }
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
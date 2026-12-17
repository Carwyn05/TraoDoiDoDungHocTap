<?php

class AuthController extends Controller
{
    private const SO_LAN_TOI_DA = 5;

    private function dieuHuongTheoVaiTro(): void
    {
        $vaiTro = $_SESSION['user']['vaiTro'] ?? 'sinh_vien';
        $daThietLap = (int)($_SESSION['user']['daThietLapHoSo'] ?? 0);

        if ($vaiTro === 'system_admin') {
            $this->redirect('/sysAdmin');
        } elseif ($vaiTro === 'admin') {
            $this->redirect('/adminPost');
        } else {
            $this->redirect($daThietLap === 0 ? '/profile/setup' : '/');
        }
    }

    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            $this->dieuHuongTheoVaiTro();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->xuLyDangNhap();
            return;
        }

        $this->view('auth/login', ['email' => '', 'loi' => null]);
    }

    public function googleLogin(): void
    {
        if (isset($_SESSION['user'])) {
            $this->dieuHuongTheoVaiTro();
        }

        if (GOOGLE_CLIENT_ID === '' || GOOGLE_CLIENT_SECRET === '') {
            $_SESSION['flash_error'] = 'Chức năng đăng nhập Google chưa được cấu hình Client ID / Secret.';
            $this->redirect('/auth/login');
        }

        $state = bin2hex(random_bytes(24));
        $_SESSION['google_oauth_state'] = $state;

        $params = [
            'client_id'     => GOOGLE_CLIENT_ID,
            'redirect_uri'  => GOOGLE_REDIRECT_URI,
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ];

        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
        exit;
    }

    public function googleCallback(): void
    {
        $nhatKy = new NhatKyDangNhapModel();

        if (!empty($_GET['error'])) {
            $nhatKy->ghi(null, 'google_oauth', 'dang_nhap', 'google', 'that_bai', 'Người dùng hủy xác thực Google');
            $_SESSION['flash_error'] = 'Bạn đã hủy đăng nhập bằng Google.';
            $this->redirect('/auth/login');
        }

        $state = (string)($_GET['state'] ?? '');
        $savedState = (string)($_SESSION['google_oauth_state'] ?? '');
        unset($_SESSION['google_oauth_state']);

        if ($state === '' || $savedState === '' || !hash_equals($savedState, $state)) {
            $nhatKy->ghi(null, 'google_oauth', 'dang_nhap', 'google', 'that_bai', 'Sai tham số state OAuth');
            $_SESSION['flash_error'] = 'Phiên xác thực Google không hợp lệ. Vui lòng thử lại.';
            $this->redirect('/auth/login');
        }

        $code = (string)($_GET['code'] ?? '');
        if ($code === '') {
            $_SESSION['flash_error'] = 'Không nhận được mã xác thực từ Google.';
            $this->redirect('/auth/login');
        }

        // Bước 1: Đổi authorization code lấy access_token
        $tokenResponse = $this->httpPostJson('https://oauth2.googleapis.com/token', [
            'code'          => $code,
            'client_id'     => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri'  => GOOGLE_REDIRECT_URI,
            'grant_type'    => 'authorization_code',
        ]);

        $accessToken = $tokenResponse['access_token'] ?? '';
        if ($accessToken === '') {
            $nhatKy->ghi(null, 'google_oauth', 'dang_nhap', 'google', 'that_bai', 'Không lấy được access_token từ Google');
            $_SESSION['flash_error'] = 'Không thể kết nối xác thực với Google. Vui lòng thử lại.';
            $this->redirect('/auth/login');
        }

        // Bước 2: Lấy thông tin hồ sơ người dùng từ Google
        $googleUser = $this->httpGetJson('https://openidconnect.googleapis.com/v1/userinfo', $accessToken);
        $email = strtolower(trim((string)($googleUser['email'] ?? '')));

        if (empty($googleUser['sub']) || $email === '' || empty($googleUser['email_verified'])) {
            $nhatKy->ghi(null, $email ?: 'google_oauth', 'dang_nhap', 'google', 'that_bai', 'Email Google chưa xác minh');
            $_SESSION['flash_error'] = 'Tài khoản Google không hợp lệ hoặc chưa xác minh email.';
            $this->redirect('/auth/login');
        }

        // (Tùy chọn) Nếu chỉ cho phép email sinh viên @ued.udn.vn, bỏ comment 4 dòng dưới:
        // if (!str_ends_with($email, '@ued.udn.vn')) {
        //     $_SESSION['flash_error'] = 'Vui lòng sử dụng email sinh viên Trường Đại học Sư phạm (@ued.udn.vn).';
        //     $this->redirect('/auth/login');
        // }

        $userModel = new UserModel();
        $laNguoiMoi = $userModel->findByEmail($email) === null && $userModel->findByGoogleId((string)$googleUser['sub']) === null;
        $user = $userModel->timHoacTaoTuGoogle($googleUser);

        if ($user['trangThai'] === 'khoa') {
            $nhatKy->ghi((int)$user['maND'], $email, 'dang_nhap', 'google', 'that_bai', 'Tài khoản bị khóa');
            $_SESSION['flash_error'] = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.';
            $this->redirect('/auth/login');
        }
session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['user'] = [
            'maND' => (int)$user['maND'],
            'email' => $user['email'],
            'hoTen' => $user['hoTen'],
            'tenHienThi' => $user['tenHienThi'],
            'anhDaiDien' => $user['anhDaiDien'] ?? null,
            'vaiTro' => $user['vaiTro'],
            'trangThai' => $user['trangThai'],
            'daThietLapHoSo' => (int)$user['daThietLapHoSo'],
        ];
        $_SESSION['phuong_thuc_dang_nhap'] = 'google';

        $nhatKy->ghi(
            (int)$user['maND'],
            $email,
            'dang_nhap',
            'google',
            'thanh_cong',
            $laNguoiMoi ? 'Đăng nhập lần đầu, tạo tài khoản' : null
        );

        $_SESSION['flash_success'] = 'Đăng nhập bằng Google thành công.';
        $this->dieuHuongTheoVaiTro();
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }

        $this->verifyCsrf();

        if (isset($_SESSION['user'])) {
            (new NhatKyDangNhapModel())->ghi(
                (int)$_SESSION['user']['maND'],
                (string)$_SESSION['user']['email'],
                'dang_xuat',
                $_SESSION['phuong_thuc_dang_nhap'] ?? 'mat_khau',
                'thanh_cong'
            );
        }

        session_unset();
        session_destroy();
        session_start();
        session_regenerate_id(true);
        $_SESSION['flash_success'] = 'Bạn đã đăng xuất.';
        $this->redirect('/');
    }

    private function xuLyDangNhap(): void
    {
        $this->verifyCsrf();

        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $matKhau = (string)($_POST['mat_khau'] ?? '');
        $nhatKy = new NhatKyDangNhapModel();

        if ($email === '' || $matKhau === '') {
            $this->hienLoi('Vui lòng nhập email và mật khẩu.', $email);
            return;
        }

        if ($nhatKy->demThatBaiGanDay($email) >= self::SO_LAN_TOI_DA) {
            $nhatKy->ghi(null, $email, 'dang_nhap', 'mat_khau', 'that_bai', 'Bị tạm khóa do nhập sai nhiều lần');
            $this->hienLoi('Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.', $email);
            return;
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (!$user || empty($user['matKhau']) || !password_verify($matKhau, $user['matKhau'])) {
            $nhatKy->ghi($user ? (int)$user['maND'] : null, $email, 'dang_nhap', 'mat_khau', 'that_bai', 'Sai email hoặc mật khẩu');
            $this->hienLoi('Email hoặc mật khẩu không đúng.', $email);
            return;
        }

        if ($user['trangThai'] === 'khoa') {
            $nhatKy->ghi((int)$user['maND'], $email, 'dang_nhap', 'mat_khau', 'that_bai', 'Tài khoản bị khóa');
            $this->hienLoi('Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.', $email);
            return;
        }

        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['user'] = [
            'maND' => (int)$user['maND'],
            'email' => $user['email'],
            'hoTen' => $user['hoTen'],
            'tenHienThi' => $user['tenHienThi'],
            'vaiTro' => $user['vaiTro'],
            'trangThai' => $user['trangThai'],
            'daThietLapHoSo' => (int)$user['daThietLapHoSo'],
        ];
        $_SESSION['phuong_thuc_dang_nhap'] = 'mat_khau';

        $userModel->capNhatLanDangNhapCuoi((int)$user['maND']);
        $nhatKy->ghi((int)$user['maND'], $email, 'dang_nhap', 'mat_khau', 'thanh_cong');

        $_SESSION['flash_success'] = 'Đăng nhập thành công.';
        $this->dieuHuongTheoVaiTro();
    }

    private function hienLoi(string $thongBao, string $email): void
    {
        $this->view('auth/login', ['email' => $email, 'loi' => $thongBao]);
    }

    private function httpPostJson(string $url, array $postFields): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($postFields),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
        return is_string($raw) ? (json_decode($raw, true) ?: []) : [];
    }

    private function httpGetJson(string $url, string $bearerToken): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $bearerToken],
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
        return is_string($raw) ? (json_decode($raw, true) ?: []) : [];
    }
}
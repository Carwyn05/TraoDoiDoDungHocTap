<?php

class AuthController extends Controller
{
    private const SO_LAN_TOI_DA = 5;

    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('/');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->xuLyDangNhap();
            return;
        }

        $this->view('auth/login', ['email' => '', 'loi' => null]);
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
        $this->redirect((int)$user['daThietLapHoSo'] === 0 ? '/profile/setup' : '/');
    }

    private function hienLoi(string $thongBao, string $email): void
    {
        $this->view('auth/login', ['email' => $email, 'loi' => $thongBao]);
    }
}
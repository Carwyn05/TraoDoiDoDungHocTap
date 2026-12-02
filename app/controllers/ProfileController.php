<?php

class ProfileController extends Controller
{
    private const TRUONG_MAC_DINH = 'Trường Đại học Sư phạm - ĐHĐN';

    public function index(): void
    {
        $this->requirePermission('ho_so.xem');
        $hoSo = (new UserModel())->find((int)$_SESSION['user']['maND']);
        $this->view('profile/index', ['hoSo' => $hoSo]);
    }
        public function edit(): void
    {
        $this->requirePermission('ho_so.cap_nhat');

        $userModel = new UserModel();
        $user = $userModel->find((int)$_SESSION['user']['maND']);
        $form = [
            'hoTen' => (string)$user['hoTen'],
            'tenHienThi' => (string)$user['tenHienThi'],
            'truong' => (string)$user['truong'],
            'sdt' => (string)($user['sdt'] ?? ''),
        ];
        $loi = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $form = $this->docForm();
            $loi = $this->kiemTra($form);

            if (!$loi) {
                $userModel->capNhatHoSo((int)$user['maND'], $form);
                $_SESSION['user']['hoTen'] = $form['hoTen'];
                $_SESSION['user']['tenHienThi'] = $form['tenHienThi'];
                Logger::log('cap_nhat_ho_so', 'Cập nhật hồ sơ cá nhân');
                $_SESSION['flash_success'] = 'Đã cập nhật hồ sơ.';
                $this->redirect('/profile');
            }
        }

        $this->view('profile/edit', ['form' => $form, 'loi' => $loi, 'email' => $user['email']]);
    }

    public function setup(): void
    {
        $this->requireLogin(true);

        if ((int)$_SESSION['user']['daThietLapHoSo'] === 1) {
            $this->redirect('/');
        }

        if (!Controller::hasPermission('ho_so.thiet_lap')) {
            http_response_code(403);
            die('Bạn không có quyền thiết lập hồ sơ.');
        }

        $userModel = new UserModel();
        $user = $userModel->find((int)$_SESSION['user']['maND']);
        $form = [
            'hoTen' => (string)$user['hoTen'],
            'tenHienThi' => (string)(($user['tenHienThi'] ?? '') ?: $user['hoTen']),
            'truong' => (string)(($user['truong'] ?? '') ?: self::TRUONG_MAC_DINH),
            'sdt' => (string)($user['sdt'] ?? ''),
        ];
        $loi = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $form = $this->docForm();
            $loi = $this->kiemTra($form);

            if (!$loi) {
                $userModel->capNhatHoSo((int)$user['maND'], $form, true);
                $_SESSION['user']['daThietLapHoSo'] = 1;
                $_SESSION['user']['hoTen'] = $form['hoTen'];
                $_SESSION['user']['tenHienThi'] = $form['tenHienThi'];
                Logger::log('thiet_lap_ho_so', 'Thiết lập hồ sơ lần đầu');
                $_SESSION['flash_success'] = 'Đã lưu hồ sơ. Chào mừng bạn đến với cổng trao đổi!';
                $this->redirect('/');
            }
        }

        $this->view('profile/setup', ['form' => $form, 'loi' => $loi, 'email' => $user['email']]);
    }

    private function docForm(): array
    {
        return [
            'hoTen' => trim((string)($_POST['ho_ten'] ?? '')),
            'tenHienThi' => trim((string)($_POST['ten_hien_thi'] ?? '')),
            'truong' => trim((string)($_POST['truong'] ?? '')),
            'sdt' => preg_replace('/[\s.\-]/', '', (string)($_POST['sdt'] ?? '')),
        ];
    }

    private function kiemTra(array $form): array
    {
        $loi = [];

        $doDaiHoTen = mb_strlen($form['hoTen'], 'UTF-8');
        if ($doDaiHoTen < 2 || $doDaiHoTen > 100) {
            $loi['hoTen'] = 'Họ tên phải từ 2 đến 100 ký tự.';
        }

        $doDaiTen = mb_strlen($form['tenHienThi'], 'UTF-8');
        if ($doDaiTen < 2 || $doDaiTen > 60) {
            $loi['tenHienThi'] = 'Tên hiển thị phải từ 2 đến 60 ký tự.';
        }

        $doDaiTruong = mb_strlen($form['truong'], 'UTF-8');
        if ($doDaiTruong < 2 || $doDaiTruong > 150) {
            $loi['truong'] = 'Tên trường phải từ 2 đến 150 ký tự.';
        }

        if ($form['sdt'] === '') {
            $loi['sdt'] = 'Vui lòng nhập số điện thoại để hai bên liên hệ khi trao đổi.';
        } elseif (!preg_match('/^[0-9]{8,15}$/', $form['sdt'])) {
            $loi['sdt'] = 'Số điện thoại gồm 8 đến 15 chữ số.';
        }

        return $loi;
    }
}
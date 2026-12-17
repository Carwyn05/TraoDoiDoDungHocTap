<?php

class PaymentController extends Controller
{
    public function checkout(string $id = ''): void
    {
        $this->requireLogin();

        $maTin = ctype_digit($id) ? (int)$id : 0;
        if ($maTin <= 0) {
            $_SESSION['flash_error'] = 'Tin đăng không hợp lệ.';
            $this->redirect('/');
        }

        $postModel = new PostModel();
        $tin = $postModel->timChiTietCongKhai($maTin);
        if (!$tin || ($tin['trangThai'] ?? '') !== 'da_duyet' || ($tin['hinhThuc'] ?? '') !== 'ban') {
            $_SESSION['flash_error'] = 'Tin đăng không tồn tại, không mở bán hoặc đã giao dịch.';
            $this->redirect('/');
        }

        $nguoiDung = current_user();
        $maNguoiMua = (int)$nguoiDung['maND'];
        $maNguoiBan = (int)$tin['maND'];

        if ($maNguoiMua === $maNguoiBan) {
            $_SESSION['flash_error'] = 'Bạn không thể tự mua tin đăng của chính mình.';
            $this->redirect('/home/detail/' . $maTin);
        }

        $phuongThucTT = 'chuyen_khoan';
        $ghiChu = '';
        $loi = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $rawPTTT = trim((string)($_POST['phuong_thuc_tt'] ?? 'chuyen_khoan'));
            $phuongThucTT = in_array($rawPTTT, ['chuyen_khoan', 'tien_mat'], true) ? $rawPTTT : 'chuyen_khoan';
            $ghiChu = mb_substr(trim((string)($_POST['ghi_chu'] ?? '')), 0, 300);

            $paymentModel = new PaymentModel();

            if ($phuongThucTT === 'chuyen_khoan') {
                $maGD = $paymentModel->taoGiaoDichChoQR($tin, $maNguoiMua, $ghiChu);
                Logger::log('khoi_tao_thanh_toan_qr', 'Tạo giao dịch QR #' . $maGD . ' cho tin #' . $maTin);
                $this->redirect('/payment/qr/' . $maGD);
            } else {
                $ketQua = $paymentModel->taoDonTienMat($tin, $maNguoiMua, $ghiChu);
                Logger::log('dat_mua_tien_mat', 'Tạo yêu cầu #' . $ketQua['maYC'] . ' & giao dịch tiền mặt #' . $ketQua['maGD'] . ' cho tin #' . $maTin);
                $_SESSION['flash_success'] = 'Đã tạo đơn mua tiền mặt! Vui lòng theo dõi và xác nhận nhận tiền tại Quản lý yêu cầu trao đổi.';
                $this->redirect('/exchange?tab=gui');
            }
        }

        $danhSachAnh = $postModel->anhCuaTin($maTin);
        $this->view('payment/checkout', [
            'tin' => $tin,
            'danhSachAnh' => $danhSachAnh,
            'phuongThucTT' => $phuongThucTT,
            'ghiChu' => $ghiChu,
            'loi' => $loi,
        ]);
    }

    public function qr(string $gdId = ''): void
    {
        $this->requireLogin();

        $maGD = ctype_digit($gdId) ? (int)$gdId : 0;
        $maND = (int)current_user()['maND'];

        $paymentModel = new PaymentModel();
        $gd = $paymentModel->timChiTietGiaoDich($maGD);

        if (!$gd || ((int)$gd['maNguoiMua'] !== $maND && (int)$gd['maNguoiBan'] !== $maND)) {
            $_SESSION['flash_error'] = 'Không tìm thấy giao dịch hoặc bạn không có quyền xem.';
            $this->redirect('/');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'confirm_qr') {
            $this->verifyCsrf();
            if ((int)$gd['maNguoiMua'] !== $maND) {
                $_SESSION['flash_error'] = 'Chỉ người mua mới có thể xác nhận đã chuyển khoản.';
                $this->redirect('/payment/qr/' . $maGD);
            }

            $ok = $paymentModel->hoanTatThanhToanQR($maGD, (int)$gd['maTin']);
            if ($ok) {
                Logger::log('thanh_toan_qr_thanh_cong', 'Thanh toán QR thành công giao dịch #' . $maGD . ', ẩn/chốt tin #' . $gd['maTin']);
                $_SESSION['flash_success'] = 'Thanh toán thành công! Mã giao dịch EDULP-GD' . $maGD . ' đã được ghi nhận và tin đã ngừng hiển thị trên trang chính.';
            } else {
                $_SESSION['flash_error'] = 'Giao dịch này đã được xử lý trước đó hoặc không còn khả dụng.';
            }
            $this->redirect('/payment/qr/' . $maGD);
        }

        $this->view('payment/qr', [
            'gd' => $gd,
            'maThamChieu' => 'EDULP-GD' . (int)$gd['maGD'],
        ]);
    }
}
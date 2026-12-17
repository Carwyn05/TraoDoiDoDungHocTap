<?php

class ExchangeController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];

        $rawTab = $_GET['tab'] ?? 'nhan';
        $tab = in_array($rawTab, ['nhan', 'gui', 'lich_su'], true) ? $rawTab : 'nhan';

        $exchangeModel = new ExchangeModel();
        $tatCaNhan = Controller::hasPermission('trao_doi.xu_ly_yeu_cau')
            ? $exchangeModel->danhSachNhanDuoc($maND)
            : [];
        $tatCaGui = Controller::hasPermission('trao_doi.theo_doi')
            ? $exchangeModel->danhSachDaGui($maND)
            : [];

        $dangMo = ['cho_phan_hoi', 'chap_nhan'];
        $danhSachNhan = array_values(array_filter(
            $tatCaNhan,
            fn($r) => in_array($r['trangThai'], $dangMo, true)
        ));
        $danhSachGui = array_values(array_filter(
            $tatCaGui,
            fn($r) => in_array($r['trangThai'], $dangMo, true)
        ));

        $lichSuNhan = array_values(array_filter(
            $tatCaNhan,
            fn($r) => !in_array($r['trangThai'], $dangMo, true)
        ));
        $lichSuGui = array_values(array_filter(
            $tatCaGui,
            fn($r) => !in_array($r['trangThai'], $dangMo, true)
        ));

        $this->view('exchange/index', [
            'tab' => $tab,
            'danhSachNhan' => $danhSachNhan,
            'danhSachGui' => $danhSachGui,
            'lichSuNhan' => $lichSuNhan,
            'lichSuGui' => $lichSuGui,
            'coQuyenXuLy' => Controller::hasPermission('trao_doi.xu_ly_yeu_cau'),
            'coQuyenXacNhanGD' => Controller::hasPermission('giao_dich.xac_nhan'),
        ]);
    }
        public function request(string $id = ''): void
    {
        $this->requirePermission('trao_doi.gui_yeu_cau');

        $maTin = ctype_digit($id) ? (int)$id : 0;
        if ($maTin <= 0) {
            $_SESSION['flash_error'] = 'Tin đăng không hợp lệ.';
            $this->redirect('/');
        }

        $postModel = new PostModel();
        $tin = $postModel->timChiTietCongKhai($maTin);
        if (!$tin || $tin['trangThai'] !== 'da_duyet') {
            $_SESSION['flash_error'] = 'Tin đăng không tồn tại hoặc hiện không còn khả dụng để trao đổi.';
            $this->redirect('/');
        }

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];

        if ((int)$tin['maND'] === $maND) {
            $_SESSION['flash_error'] = 'Bạn không thể gửi yêu cầu trao đổi cho chính tin đăng của mình.';
            $this->redirect('/home/detail/' . $maTin);
        }

        $exchangeModel = new ExchangeModel();
        if ($exchangeModel->tinDaCoNguoiChapNhan($maTin)) {
            $_SESSION['flash_error'] = 'Tin đăng này đã được chủ tin chấp nhận giao dịch với người khác.';
            $this->redirect('/home/detail/' . $maTin);
        }

        $yeuCauCu = $exchangeModel->timYeuCauDangMo($maTin, $maND);
        if ($yeuCauCu) {
            $_SESSION['flash_error'] = 'Bạn đã gửi yêu cầu cho tin này rồi. Hãy theo dõi tại trang Yêu cầu trao đổi.';
            $this->redirect('/exchange?tab=gui');
        }

        $danhSachAnh = $postModel->anhCuaTin($maTin);
        $noiDung = '';
        $phuongThucTT = 'tien_mat';
        $loi = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $noiDung = trim((string)($_POST['noi_dung'] ?? ''));
            $rawPTTT = trim((string)($_POST['phuong_thuc_tt'] ?? 'tien_mat'));
            $phuongThucTT = in_array($rawPTTT, ['tien_mat', 'chuyen_khoan'], true) ? $rawPTTT : 'tien_mat';

            if ($noiDung === '') {
                $loi = 'Vui lòng nhập lời nhắn đề xuất trao đổi / nhận đồ.';
            } elseif (mb_strlen($noiDung) > 500) {
                $loi = 'Lời nhắn tối đa 500 ký tự.';
            } else {
                $noiDungLuu = $noiDung;
                if (($tin['hinhThuc'] ?? '') === 'ban') {
                    $nhanPTTT = $phuongThucTT === 'chuyen_khoan' ? 'Chuyển khoản ngân hàng' : 'Tiền mặt khi gặp trực tiếp';
                    $prefix = '[Thanh toán dự kiến: ' . $nhanPTTT . '] ';
                    if (mb_strlen($prefix . $noiDungLuu) <= 500) {
                        $noiDungLuu = $prefix . $noiDungLuu;
                    }
                }

                $maYC = $exchangeModel->taoYeuCau($maTin, $maND, $noiDungLuu);
                Logger::log('gui_yeu_cau_trao_doi', 'Gửi yêu cầu #' . $maYC . ' cho tin #' . $maTin);
                $_SESSION['flash_success'] = 'Đã gửi yêu cầu! Vui lòng chờ chủ tin phản hồi.';
                $this->redirect('/exchange?tab=gui');
            }
        }

        $this->view('exchange/request', [
            'tin' => $tin,
            'danhSachAnh' => $danhSachAnh,
            'noiDung' => $noiDung,
            'phuongThucTT' => $phuongThucTT,
            'loi' => $loi,
        ]);
    }

    public function accept(string $id = ''): void
    {
        $this->requirePermission('trao_doi.xu_ly_yeu_cau');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/exchange?tab=nhan');
        }
        $this->verifyCsrf();

        $maYC = ctype_digit($id) ? (int)$id : 0;
        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];

        $exchangeModel = new ExchangeModel();
        $yc = $exchangeModel->timChiTietYeuCau($maYC);

        if (!$yc || (int)$yc['maChuTin'] !== $maND) {
            $_SESSION['flash_error'] = 'Không tìm thấy yêu cầu trao đổi hoặc bạn không có quyền thao tác.';
            $this->redirect('/exchange?tab=nhan');
        }

        if ($yc['trangThai'] !== 'cho_phan_hoi' || $yc['trangThaiTin'] !== 'da_duyet') {
            $_SESSION['flash_error'] = 'Trạng thái hiện tại không thể chấp nhận yêu cầu này.';
            $this->redirect('/exchange?tab=nhan');
        }

        if ($exchangeModel->tinDaCoNguoiChapNhan((int)$yc['maTin'])) {
            $_SESSION['flash_error'] = 'Tin này đã chấp nhận một yêu cầu khác trước đó.';
            $this->redirect('/exchange?tab=nhan');
        }

        $exchangeModel->chapNhanYeuCau($maYC, (int)$yc['maTin']);
        Logger::log('chap_nhan_trao_doi', 'Chấp nhận yêu cầu #' . $maYC . ' cho tin #' . $yc['maTin']);
        $_SESSION['flash_success'] = 'Đã chấp nhận yêu cầu! Thông tin liên hệ của hai bên đã được mở khóa.';
        $this->redirect('/exchange?tab=nhan');
    }

    public function reject(string $id = ''): void
    {
        $this->requirePermission('trao_doi.xu_ly_yeu_cau');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/exchange?tab=nhan');
        }
        $this->verifyCsrf();

        $maYC = ctype_digit($id) ? (int)$id : 0;
        $lyDo = mb_substr(trim((string)($_POST['ly_do'] ?? '')), 0, 255);
        $nguoiMuaKhongDen = !empty($_POST['no_show']);
        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];

        $exchangeModel = new ExchangeModel();
        $yc = $exchangeModel->timChiTietYeuCau($maYC);

        if (!$yc || (int)$yc['maChuTin'] !== $maND) {
            $_SESSION['flash_error'] = 'Không tìm thấy yêu cầu hoặc bạn không có quyền thao tác.';
            $this->redirect('/exchange?tab=nhan');
        }

        if (!in_array($yc['trangThai'], ['cho_phan_hoi', 'chap_nhan'], true)) {
            $_SESSION['flash_error'] = 'Không thể hủy/từ chối yêu cầu ở trạng thái hiện tại.';
            $this->redirect('/exchange?tab=nhan');
        }

        if ($yc['trangThai'] === 'chap_nhan' && $nguoiMuaKhongDen) {
            $ok = $exchangeModel->huyGiaoDichKhongDen($maYC, (int)$yc['maTin'], $lyDo);
            if ($ok) {
                Logger::log(
                    'huy_giao_dich_khong_den',
                    'Hủy kèo #' . $maYC . ' trên tin #' . (int)$yc['maTin'] . ' do người mua không đến'
                );
                $_SESSION['flash_success'] = 'Đã hủy kèo do người mua không đến. Tin đăng vẫn mở để bạn tiếp tục giao dịch.';
            } else {
                $_SESSION['flash_error'] = 'Không thể hủy kèo ở trạng thái hiện tại.';
            }
            $this->redirect('/exchange?tab=nhan');
        }

        $exchangeModel->tuChoiYeuCau($maYC, $lyDo);
        Logger::log('tu_choi_trao_doi', 'Từ chối yêu cầu #' . $maYC);
        $_SESSION['flash_success'] = 'Đã cập nhật yêu cầu trao đổi.';
        $this->redirect('/exchange?tab=nhan');
    }

    public function cancel(string $id = ''): void
    {
        $this->requirePermission('trao_doi.theo_doi');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/exchange?tab=gui');
        }
        $this->verifyCsrf();

        $maYC = ctype_digit($id) ? (int)$id : 0;
        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];

        $exchangeModel = new ExchangeModel();
        $yc = $exchangeModel->timChiTietYeuCau($maYC);

        if (!$yc || (int)$yc['maNguoiGui'] !== $maND) {
            $_SESSION['flash_error'] = 'Không tìm thấy yêu cầu hoặc bạn không có quyền hủy.';
            $this->redirect('/exchange?tab=gui');
        }

        if (!in_array($yc['trangThai'], ['cho_phan_hoi', 'chap_nhan'], true)) {
            $_SESSION['flash_error'] = 'Không thể hủy yêu cầu ở trạng thái hiện tại.';
            $this->redirect('/exchange?tab=gui');
        }

        $exchangeModel->huyYeuCau($maYC, $maND);
        Logger::log('huy_yeu_cau_trao_doi', 'Hủy yêu cầu #' . $maYC);
        $_SESSION['flash_success'] = 'Đã hủy yêu cầu trao đổi.';
        $this->redirect('/exchange?tab=gui');
    }

   public function complete(string $id = ''): void
    {
        $this->requirePermission('giao_dich.xac_nhan');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/exchange?tab=nhan');
        }
        $this->verifyCsrf();

        $maYC = ctype_digit($id) ? (int)$id : 0;
        $rawPTTT = trim((string)($_POST['phuong_thuc_tt'] ?? 'tien_mat'));
        $phuongThucTT = in_array($rawPTTT, ['tien_mat', 'chuyen_khoan'], true) ? $rawPTTT : 'tien_mat';

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];

        $exchangeModel = new ExchangeModel();
        $yc = $exchangeModel->timChiTietYeuCau($maYC);

        if (!$yc || (int)$yc['maChuTin'] !== $maND) {
            $_SESSION['flash_error'] = 'Chỉ chủ tin đăng mới có thể xác nhận hoàn tất giao dịch.';
            $this->redirect('/exchange?tab=nhan');
        }

        if ($yc['trangThai'] !== 'chap_nhan') {
            $_SESSION['flash_error'] = 'Yêu cầu phải ở trạng thái đã chấp nhận mới có thể xác nhận hoàn tất.';
            $this->redirect('/exchange?tab=nhan');
        }

        if (($yc['hinhThuc'] ?? '') === 'ban') {
            $paymentModel = new PaymentModel();
            $ok = $paymentModel->xacNhanTienMatHoanTat($yc);
            if (!$ok) {
                $_SESSION['flash_error'] = 'Không thể xác nhận hoàn tất giao dịch tiền mặt.';
                $this->redirect('/exchange?tab=nhan');
            }
            Logger::log(
                'xac_nhan_thanh_toan_tien_mat',
                'Xác nhận đã nhận tiền mặt & hoàn tất tin #' . (int)$yc['maTin'] . ' (yêu cầu #' . $maYC . ', số tiền ' . (float)$yc['gia'] . ')'
            );
            $_SESSION['flash_success'] = 'Đã xác nhận nhận tiền mặt! Giao dịch hoàn tất và tin đăng đã tự động rời khỏi trang chính.';
            $this->redirect('/exchange?tab=nhan');
        }

        $exchangeModel->hoanTatGiaoDich($yc, $phuongThucTT);
        Logger::log('hoan_tat_giao_dich', 'Hoàn tất giao dịch cho tin #' . $yc['maTin'] . ' (yêu cầu #' . $maYC . ')');
        $_SESSION['flash_success'] = 'Chúc mừng! Giao dịch đã hoàn tất và tin đăng đã được đánh dấu Đã trao đổi.';
        $this->redirect('/exchange?tab=nhan');
    }
    
}
<?php

class ReportController extends Controller
{
    private const LOAI_VI_PHAM = ['spam', 'lua_dao', 'noi_dung_khong_phu_hop', 'sai_su_that', 'khac'];

    public function create(): void
    {
        $this->requirePermission('bao_cao.gui');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }
        $this->verifyCsrf();

        $rawMaTin = trim((string)($_POST['ma_tin'] ?? ''));
        $maTin = ctype_digit($rawMaTin) ? (int)$rawMaTin : 0;
        $urlQuayLai = $maTin > 0 ? '/home/detail/' . $maTin : '/';

        $loaiDoiTuong = trim((string)($_POST['loai_doi_tuong'] ?? 'tin_dang'));
        if (!in_array($loaiDoiTuong, ['tin_dang', 'nguoi_dung'], true)) {
            $loaiDoiTuong = 'tin_dang';
        }

        $rawLoaiVP = trim((string)($_POST['loai_vi_pham'] ?? 'khac'));
        $loaiViPham = in_array($rawLoaiVP, self::LOAI_VI_PHAM, true) ? $rawLoaiVP : 'khac';

        $noiDung = trim((string)($_POST['noi_dung'] ?? ''));
        if ($noiDung === '') {
            $_SESSION['flash_error'] = 'Vui lòng mô tả chi tiết nội dung vi phạm.';
            $this->redirect($urlQuayLai);
        }
        if (mb_strlen($noiDung) > 500) {
            $_SESSION['flash_error'] = 'Nội dung báo cáo tối đa 500 ký tự.';
            $this->redirect($urlQuayLai);
        }

        $postModel = new PostModel();
        $tin = $postModel->timChiTietCongKhai($maTin);
        if (!$tin) {
            $_SESSION['flash_error'] = 'Không tìm thấy tin đăng cần báo cáo.';
            $this->redirect('/');
        }

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];
        $maChuTin = (int)$tin['maND'];

        if ($maChuTin === $maND) {
            $_SESSION['flash_error'] = 'Bạn không thể tự báo cáo tin đăng hoặc tài khoản của chính mình.';
            $this->redirect($urlQuayLai);
        }

        $maDoiTuong = $loaiDoiTuong === 'tin_dang' ? $maTin : $maChuTin;
        $reportModel = new ReportModel();

        if ($reportModel->daBaoCaoChoXuLy($maND, $loaiDoiTuong, $maDoiTuong)) {
            $_SESSION['flash_error'] = 'Bạn đã gửi báo cáo cho đối tượng này và đang chờ quản trị viên xử lý.';
            $this->redirect($urlQuayLai);
        }

        $maBC = $reportModel->taoBaoCao($maND, $loaiDoiTuong, $maDoiTuong, $loaiViPham, $noiDung);
        Logger::log('gui_bao_cao', 'Gửi báo cáo #' . $maBC . ' (' . $loaiDoiTuong . ' #' . $maDoiTuong . ')');
        $_SESSION['flash_success'] = 'Đã gửi báo cáo vi phạm tới quản trị viên. Cảm ơn bạn đã góp phần giữ cộng đồng an toàn!';
        $this->redirect($urlQuayLai);
    }
}
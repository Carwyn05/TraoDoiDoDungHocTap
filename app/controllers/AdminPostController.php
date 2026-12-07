<?php

class AdminPostController extends Controller
{
    private const TABS = ['tin', 'bao_cao', 'nguoi_dung', 'danh_muc', 'thong_ke'];

    private function kiemTraTruyCapQuanTri(): void
    {
        $this->requireLogin();
        $coQuyen = Controller::hasPermission('tin.kiem_duyet')
            || Controller::hasPermission('tin.quan_ly')
            || Controller::hasPermission('bao_cao.xem')
            || Controller::hasPermission('nguoi_dung.xem')
            || Controller::hasPermission('danh_muc.quan_ly')
            || Controller::hasPermission('thong_ke.xem');

        if (!$coQuyen) {
            $_SESSION['flash_error'] = 'Bạn không có quyền truy cập khu vực quản trị.';
            $this->redirect('/');
        }
    }

    public function index(): void
    {
        $this->kiemTraTruyCapQuanTri();

        $rawTab = trim((string)($_GET['tab'] ?? 'tin'));
        $tab = in_array($rawTab, self::TABS, true) ? $rawTab : 'tin';

        $adminModel = new AdminModel();
        $reportModel = new ReportModel();
        $categoryModel = new CategoryModel();

        $thongKe = $adminModel->thongKeTongQuan();
        $locTrangThaiTin = trim((string)($_GET['tt_tin'] ?? ''));
        $tuKhoaTin = trim((string)($_GET['q_tin'] ?? ''));
        $locTrangThaiBC = trim((string)($_GET['tt_bc'] ?? ''));
        $tuKhoaND = trim((string)($_GET['q_nd'] ?? ''));
        $locTrangThaiND = trim((string)($_GET['tt_nd'] ?? ''));

        $danhSachTin = (Controller::hasPermission('tin.kiem_duyet') || Controller::hasPermission('tin.quan_ly'))
            ? $adminModel->danhSachTinQuanTri($locTrangThaiTin, $tuKhoaTin)
            : [];

        $danhSachBaoCao = Controller::hasPermission('bao_cao.xem')
            ? $reportModel->danhSachBaoCao($locTrangThaiBC)
            : [];

        $danhSachNguoiDung = Controller::hasPermission('nguoi_dung.xem')
            ? $adminModel->danhSachNguoiDung($tuKhoaND, $locTrangThaiND)
            : [];

        $danhSachGiaoDich = Controller::hasPermission('giao_dich.xem_tat_ca')
            ? $adminModel->danhSachGiaoDich()
            : [];

        $this->view('admin/index', [
            'tab' => $tab,
            'thongKe' => $thongKe,
            'danhSachTin' => $danhSachTin,
            'danhSachBaoCao' => $danhSachBaoCao,
            'danhSachNguoiDung' => $danhSachNguoiDung,
            'danhSachGiaoDich' => $danhSachGiaoDich,
            'danhMuc' => $categoryModel->danhSachDanhMuc(),
            'nganh' => $categoryModel->danhSachNganh(),
            'monHoc' => $categoryModel->danhSachMonHoc(),
            'locTrangThaiTin' => $locTrangThaiTin,
            'tuKhoaTin' => $tuKhoaTin,
            'locTrangThaiBC' => $locTrangThaiBC,
            'tuKhoaND' => $tuKhoaND,
            'locTrangThaiND' => $locTrangThaiND,
        ]);
    }

    public function approvePost(string $id = ''): void
    {
        $this->requirePermission('tin.kiem_duyet');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/adminPost?tab=tin');
        }
        $this->verifyCsrf();

        $maTin = ctype_digit($id) ? (int)$id : 0;
        $adminModel = new AdminModel();
        $tin = $adminModel->timTinQuanTri($maTin);

        if (!$tin) {
            $_SESSION['flash_error'] = 'Không tìm thấy tin đăng.';
            $this->redirect('/adminPost?tab=tin');
        }

        $maAdmin = (int)current_user()['maND'];
        $adminModel->duyetTin($maTin, $maAdmin);
        Logger::log('duyet_tin', 'Duyệt / hiển thị lại tin #' . $maTin);
        $_SESSION['flash_success'] = 'Đã duyệt hiển thị công khai tin đăng #' . $maTin . '.';
        $this->redirect('/adminPost?tab=tin');
    }

    public function rejectPost(string $id = ''): void
    {
        $this->requirePermission('tin.kiem_duyet');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/adminPost?tab=tin');
        }
        $this->verifyCsrf();

        $maTin = ctype_digit($id) ? (int)$id : 0;
        $lyDo = mb_substr(trim((string)($_POST['ly_do'] ?? '')), 0, 255);
        if ($lyDo === '') {
            $_SESSION['flash_error'] = 'Vui lòng nhập lý do từ chối tin đăng.';
            $this->redirect('/adminPost?tab=tin');
        }

        $adminModel = new AdminModel();
        if (!$adminModel->timTinQuanTri($maTin)) {
            $_SESSION['flash_error'] = 'Không tìm thấy tin đăng.';
            $this->redirect('/adminPost?tab=tin');
        }

        $maAdmin = (int)current_user()['maND'];
        $adminModel->tuChoiTin($maTin, $lyDo, $maAdmin);
        Logger::log('tu_choi_tin', 'Từ chối tin #' . $maTin . ': ' . $lyDo);
        $_SESSION['flash_success'] = 'Đã từ chối tin đăng #' . $maTin . '.';
        $this->redirect('/adminPost?tab=tin');
    }

    public function hidePost(string $id = ''): void
    {
        $this->requirePermission('tin.quan_ly');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/adminPost?tab=tin');
        }
        $this->verifyCsrf();

        $maTin = ctype_digit($id) ? (int)$id : 0;
        $lyDo = mb_substr(trim((string)($_POST['ly_do'] ?? '')), 0, 255);
        if ($lyDo === '') {
            $_SESSION['flash_error'] = 'Vui lòng nhập lý do ẩn tin đăng.';
            $this->redirect('/adminPost?tab=tin');
        }

        $adminModel = new AdminModel();
        if (!$adminModel->timTinQuanTri($maTin)) {
            $_SESSION['flash_error'] = 'Không tìm thấy tin đăng.';
            $this->redirect('/adminPost?tab=tin');
        }

        $maAdmin = (int)current_user()['maND'];
        $adminModel->anTin($maTin, $lyDo, $maAdmin);
        Logger::log('an_tin', 'Ẩn tin #' . $maTin . ': ' . $lyDo);
        $_SESSION['flash_success'] = 'Đã ẩn tin đăng #' . $maTin . '.';
        $this->redirect('/adminPost?tab=tin');
    }

    public function deletePost(string $id = ''): void
    {
        $this->requirePermission('tin.quan_ly');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/adminPost?tab=tin');
        }
        $this->verifyCsrf();

        $maTin = ctype_digit($id) ? (int)$id : 0;
        $adminModel = new AdminModel();
        if (!$adminModel->timTinQuanTri($maTin)) {
            $_SESSION['flash_error'] = 'Không tìm thấy tin đăng.';
            $this->redirect('/adminPost?tab=tin');
        }

        $maAdmin = (int)current_user()['maND'];
        $adminModel->xoaTinQuanTri($maTin, $maAdmin);
        Logger::log('xoa_tin_quan_tri', 'Gỡ bỏ tin #' . $maTin);
        $_SESSION['flash_success'] = 'Đã gỡ bỏ tin đăng #' . $maTin . '.';
        $this->redirect('/adminPost?tab=tin');
    }

    public function handleReport(string $id = ''): void
    {
        $this->requirePermission('bao_cao.xu_ly');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/adminPost?tab=bao_cao');
        }
        $this->verifyCsrf();

        $maBC = ctype_digit($id) ? (int)$id : 0;
        $hanhDong = trim((string)($_POST['hanh_dong'] ?? ''));
        $ketQua = mb_substr(trim((string)($_POST['ket_qua'] ?? '')), 0, 255);
        $anTinViPham = isset($_POST['an_tin_vi_pham']) && $_POST['an_tin_vi_pham'] === '1';
        $khoaTaiKhoanViPham = isset($_POST['khoa_tai_khoan_vi_pham']) && $_POST['khoa_tai_khoan_vi_pham'] === '1';

        if (!in_array($hanhDong, ['da_xu_ly', 'bi_tu_choi'], true)) {
            $_SESSION['flash_error'] = 'Thao tác xử lý báo cáo không hợp lệ.';
            $this->redirect('/adminPost?tab=bao_cao');
        }
        if ($ketQua === '') {
            $_SESSION['flash_error'] = 'Vui lòng nhập ghi chú kết quả xử lý báo cáo.';
            $this->redirect('/adminPost?tab=bao_cao');
        }

        $reportModel = new ReportModel();
        $bc = $reportModel->timBaoCao($maBC);
        if (!$bc) {
            $_SESSION['flash_error'] = 'Không tìm thấy báo cáo vi phạm.';
            $this->redirect('/adminPost?tab=bao_cao');
        }

        $maAdmin = (int)current_user()['maND'];
        $adminModel = new AdminModel();

        if ($hanhDong === 'da_xu_ly') {
            if ($anTinViPham && !empty($bc['maTin']) && Controller::hasPermission('tin.quan_ly')) {
                $adminModel->anTin((int)$bc['maTin'], 'Vi phạm từ báo cáo #' . $maBC . ': ' . $ketQua, $maAdmin);
            }
            if ($khoaTaiKhoanViPham && Controller::hasPermission('nguoi_dung.khoa')) {
                $maNDViPham = $bc['loaiDoiTuong'] === 'nguoi_dung' ? (int)$bc['maNguoiBi'] : (int)($bc['maChuTin'] ?? 0);
                if ($maNDViPham > 0 && $maNDViPham !== $maAdmin) {
                    $ndViPham = $adminModel->timNguoiDung($maNDViPham);
                    if ($ndViPham && $ndViPham['vaiTro'] === 'sinh_vien') {
                        $adminModel->khoaTaiKhoan($maNDViPham, 'Vi phạm từ báo cáo #' . $maBC . ': ' . $ketQua, $maAdmin);
                    }
                }
            }
        }

        $reportModel->xuLyBaoCao($maBC, $hanhDong, $ketQua, $maAdmin);
        Logger::log('xu_ly_bao_cao', 'Xử lý báo cáo #' . $maBC . ' -> ' . $hanhDong . ': ' . $ketQua);
        $_SESSION['flash_success'] = 'Đã cập nhật kết quả xử lý báo cáo #' . $maBC . '.';
        $this->redirect('/adminPost?tab=bao_cao');
    }

    public function lockUser(string $id = ''): void
    {
        $this->requirePermission('nguoi_dung.khoa');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/adminPost?tab=nguoi_dung');
        }
        $this->verifyCsrf();

        $maND = ctype_digit($id) ? (int)$id : 0;
        $lyDo = mb_substr(trim((string)($_POST['ly_do'] ?? '')), 0, 255);
        $maAdmin = (int)current_user()['maND'];

        if ($lyDo === '') {
            $_SESSION['flash_error'] = 'Vui lòng nhập lý do khóa tài khoản.';
            $this->redirect('/adminPost?tab=nguoi_dung');
        }
        if ($maND === $maAdmin) {
            $_SESSION['flash_error'] = 'Bạn không thể tự khóa tài khoản của chính mình.';
            $this->redirect('/adminPost?tab=nguoi_dung');
        }

        $adminModel = new AdminModel();
        $nd = $adminModel->timNguoiDung($maND);
        if (!$nd) {
            $_SESSION['flash_error'] = 'Không tìm thấy người dùng.';
            $this->redirect('/adminPost?tab=nguoi_dung');
        }
        if ($nd['vaiTro'] !== 'sinh_vien') {
            $_SESSION['flash_error'] = 'Không thể khóa tài khoản quản trị hệ thống tại đây.';
            $this->redirect('/adminPost?tab=nguoi_dung');
        }

        $adminModel->khoaTaiKhoan($maND, $lyDo, $maAdmin);
        Logger::log('khoa_tai_khoan', 'Khóa tài khoản #' . $maND . ': ' . $lyDo);
        $_SESSION['flash_success'] = 'Đã khóa tài khoản ' . $nd['hoTen'] . '.';
        $this->redirect('/adminPost?tab=nguoi_dung');
    }

    public function unlockUser(string $id = ''): void
    {
        $this->requirePermission('nguoi_dung.mo_khoa');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/adminPost?tab=nguoi_dung');
        }
        $this->verifyCsrf();

        $maND = ctype_digit($id) ? (int)$id : 0;
        $adminModel = new AdminModel();
        $nd = $adminModel->timNguoiDung($maND);

        if (!$nd) {
            $_SESSION['flash_error'] = 'Không tìm thấy người dùng.';
            $this->redirect('/adminPost?tab=nguoi_dung');
        }

        $adminModel->moKhoaTaiKhoan($maND);
        Logger::log('mo_khoa_tai_khoan', 'Mở khóa tài khoản #' . $maND);
        $_SESSION['flash_success'] = 'Đã mở khóa tài khoản ' . $nd['hoTen'] . '.';
        $this->redirect('/adminPost?tab=nguoi_dung');
    }

    public function saveCatalog(): void
    {
        $this->requirePermission('danh_muc.quan_ly');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/adminPost?tab=danh_muc');
        }
        $this->verifyCsrf();

        $loai = trim((string)($_POST['loai'] ?? ''));
        $adminModel = new AdminModel();

        if ($loai === 'them_danh_muc') {
            $ten = mb_substr(trim((string)($_POST['ten_danh_muc'] ?? '')), 0, 100);
            $moTa = mb_substr(trim((string)($_POST['mo_ta'] ?? '')), 0, 255);
            if ($ten === '') {
                $_SESSION['flash_error'] = 'Vui lòng nhập tên danh mục.';
            } else {
                $adminModel->themDanhMuc($ten, $moTa);
                Logger::log('them_danh_muc', 'Thêm danh mục: ' . $ten);
                $_SESSION['flash_success'] = 'Đã thêm danh mục mới.';
            }
        } elseif ($loai === 'xoa_danh_muc') {
            $ma = ctype_digit((string)($_POST['id'] ?? '')) ? (int)$_POST['id'] : 0;
            if ($ma > 0 && $adminModel->xoaDanhMuc($ma)) {
                Logger::log('xoa_danh_muc', 'Xóa danh mục #' . $ma);
                $_SESSION['flash_success'] = 'Đã xóa danh mục.';
            } else {
                $_SESSION['flash_error'] = 'Không thể xóa danh mục đang có tin đăng sử dụng.';
            }
        } elseif ($loai === 'them_nganh') {
            $ten = mb_substr(trim((string)($_POST['ten_nganh'] ?? '')), 0, 100);
            if ($ten === '') {
                $_SESSION['flash_error'] = 'Vui lòng nhập tên ngành học.';
            } else {
                $adminModel->themNganh($ten);
                Logger::log('them_nganh', 'Thêm ngành học: ' . $ten);
                $_SESSION['flash_success'] = 'Đã thêm ngành học mới.';
            }
        } elseif ($loai === 'xoa_nganh') {
            $ma = ctype_digit((string)($_POST['id'] ?? '')) ? (int)$_POST['id'] : 0;
            if ($ma > 0 && $adminModel->xoaNganh($ma)) {
                Logger::log('xoa_nganh', 'Xóa ngành học #' . $ma);
                $_SESSION['flash_success'] = 'Đã xóa ngành học.';
            } else {
                $_SESSION['flash_error'] = 'Không thể xóa ngành học đang có môn học trực thuộc.';
            }
        } elseif ($loai === 'them_mon') {
            $ten = mb_substr(trim((string)($_POST['ten_mon'] ?? '')), 0, 100);
            $maNganh = ctype_digit((string)($_POST['ma_nganh'] ?? '')) ? (int)$_POST['ma_nganh'] : 0;
            if ($ten === '' || $maNganh <= 0) {
                $_SESSION['flash_error'] = 'Vui lòng chọn ngành và nhập tên môn học.';
            } else {
                $adminModel->themMonHoc($ten, $maNganh);
                Logger::log('them_mon_hoc', 'Thêm môn học: ' . $ten);
                $_SESSION['flash_success'] = 'Đã thêm môn học mới.';
            }
        } elseif ($loai === 'xoa_mon') {
            $ma = ctype_digit((string)($_POST['id'] ?? '')) ? (int)$_POST['id'] : 0;
            if ($ma > 0 && $adminModel->xoaMonHoc($ma)) {
                Logger::log('xoa_mon_hoc', 'Xóa môn học #' . $ma);
                $_SESSION['flash_success'] = 'Đã xóa môn học.';
            } else {
                $_SESSION['flash_error'] = 'Không thể xóa môn học đang có tin đăng sử dụng.';
            }
        }

        $this->redirect('/adminPost?tab=danh_muc');
    }
}
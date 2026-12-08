<?php

class PostController extends Controller
{
    private const TINH_TRANG = ['Mới', 'Còn 90%', 'Còn 80%', 'Còn 70%', 'Đã dùng nhiều'];
    private const HINH_THUC = ['trao_doi', 'ban', 'tang'];
    private const TRANG_THAI_CHO_SUA = ['cho_duyet', 'da_duyet', 'tu_choi'];

    private const TRANG_THAI_CHO_XOA = ['cho_duyet', 'da_duyet', 'tu_choi', 'an'];

    public function index(): void
    {
        $this->redirect('/post/mine');
    }

    public function mine(): void
    {
        $this->requirePermission('tin.xem_cua_toi');

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];

        $postModel = new PostModel();
        $danhSachTin = $postModel->danhSachCuaToi($maND);

        $this->view('post/mine', [
            'danhSachTin' => $danhSachTin,
            'coTheDang' => Controller::hasPermission('tin.dang'),
            'coTheSua' => Controller::hasPermission('tin.sua_cua_toi'),
            'coTheXoa' => Controller::hasPermission('tin.xoa_cua_toi'),
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('tin.dang');

        $form = [
            'tieuDe' => '',
            'moTa' => '',
            'tinhTrang' => '',
            'hinhThuc' => 'trao_doi',
            'gia' => '',
            'namPhienBan' => '',
            'diaDiemGiaoDich' => '',
            'maDanhMuc' => '',
            'maNganh' => '',
            'maMon' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->hienThiForm('post/create', $form, []);
            return;
        }

        $this->verifyCsrf();
        $form = $this->layDuLieuForm();

        $danhMucModel = new CategoryModel();
        $loi = $this->kiemTraDuLieu($form, $danhMucModel);

        $ketQuaAnh = Upload::kiemTra('anh');
        if (!empty($ketQuaAnh['loi'])) {
            $loi['anh'] = implode(' ', $ketQuaAnh['loi']);
        } elseif (empty($ketQuaAnh['hopLe'])) {
            $loi['anh'] = 'Vui lòng tải lên ít nhất 1 ảnh đồ dùng.';
        }

        if (!empty($loi)) {
            $this->hienThiForm('post/create', $form, $loi);
            return;
        }

        $duongDanAnh = Upload::luu($ketQuaAnh['hopLe']);
        if (count($duongDanAnh) !== count($ketQuaAnh['hopLe'])) {
            foreach ($duongDanAnh as $tep) {
                Upload::xoa($tep);
            }
            $loi['anh'] = 'Không thể lưu ảnh tải lên, vui lòng thử lại.';
            $this->hienThiForm('post/create', $form, $loi);
            return;
        }

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];
        $postModel = new PostModel();
        $maTin = $postModel->tao($maND, $form);

        foreach ($duongDanAnh as $thuTu => $duongDan) {
            $postModel->themAnh($maTin, $duongDan, $thuTu === 0, $thuTu + 1);
        }

        Logger::log('dang_tin', 'Đăng tin mới #' . $maTin . ': ' . $form['tieuDe']);
        $_SESSION['flash_success'] = 'Đăng tin thành công! Tin của bạn đang chờ quản trị viên duyệt.';
        $this->redirect('/post/mine');
    }

    public function edit(string $id = ''): void
    {
        $this->requirePermission('tin.sua_cua_toi');

        $maTin = ctype_digit($id) ? (int)$id : 0;
        if ($maTin <= 0) {
            $_SESSION['flash_error'] = 'Tin đăng không hợp lệ.';
            $this->redirect('/post/mine');
        }

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];
        $postModel = new PostModel();
        $tin = $postModel->timCuaToi($maTin, $maND);

        if (!$tin) {
            $_SESSION['flash_error'] = 'Không tìm thấy tin đăng hoặc bạn không có quyền chỉnh sửa.';
            $this->redirect('/post/mine');
        }

        $lyDoChan = $this->kiemTraQuyenSuaTin($postModel, $tin);
        if ($lyDoChan !== null) {
            $_SESSION['flash_error'] = $lyDoChan;
            $this->redirect('/post/mine');
        }

        $anhHienTai = $postModel->anhCuaTin($maTin);
        $soYeuCauCho = $postModel->demYeuCauTheoTrangThai($maTin, 'cho_phan_hoi');

        $form = [
            'tieuDe' => (string)$tin['tieuDe'],
            'moTa' => (string)($tin['moTa'] ?? ''),
            'tinhTrang' => (string)($tin['tinhTrang'] ?? ''),
            'hinhThuc' => (string)$tin['hinhThuc'],
            'gia' => (int)$tin['gia'] > 0 ? (string)(int)$tin['gia'] : '',
            'namPhienBan' => (string)($tin['namPhienBan'] ?? ''),
            'diaDiemGiaoDich' => (string)($tin['diaDiemGiaoDich'] ?? ''),
            'maDanhMuc' => $tin['maDanhMuc'] !== null ? (string)$tin['maDanhMuc'] : '',
            'maNganh' => $tin['maNganh'] !== null ? (string)$tin['maNganh'] : '',
            'maMon' => $tin['maMon'] !== null ? (string)$tin['maMon'] : '',
        ];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->hienThiForm('post/edit', $form, [], [
                'tin' => $tin,
                'anhHienTai' => $anhHienTai,
                'anhXoa' => [],
                'soYeuCauCho' => $soYeuCauCho,
            ]);
            return;
        }

        $this->verifyCsrf();
        $form = $this->layDuLieuForm();

        $danhMucModel = new CategoryModel();
        $loi = $this->kiemTraDuLieu($form, $danhMucModel);

        $anhXoaHopLe = [];
        $banDoAnh = [];
        foreach ($anhHienTai as $anh) {
            $banDoAnh[(int)$anh['maAnh']] = $anh['duongDan'];
        }

        $rawAnhXoa = $_POST['xoa_anh'] ?? [];
        if (is_array($rawAnhXoa)) {
            foreach ($rawAnhXoa as $maAnhStr) {
                if (ctype_digit((string)$maAnhStr)) {
                    $maAnh = (int)$maAnhStr;
                    if (isset($banDoAnh[$maAnh])) {
                        $anhXoaHopLe[$maAnh] = $banDoAnh[$maAnh];
                    }
                }
            }
        }

        $ketQuaAnh = Upload::kiemTra('anh');
        if (!empty($ketQuaAnh['loi'])) {
            $loi['anh'] = implode(' ', $ketQuaAnh['loi']);
        }

        $soAnhConLai = count($anhHienTai) - count($anhXoaHopLe) + count($ketQuaAnh['hopLe']);
        if (!isset($loi['anh'])) {
            if ($soAnhConLai < 1) {
                $loi['anh'] = 'Tin đăng phải giữ lại ít nhất 1 ảnh.';
            } elseif ($soAnhConLai > 5) {
                $loi['anh'] = 'Tổng số ảnh tối đa là 5 ảnh (hiện còn ' . (count($anhHienTai) - count($anhXoaHopLe)) . ' ảnh cũ).';
            }
        }

        if (!empty($loi)) {
            $this->hienThiForm('post/edit', $form, $loi, [
                'tin' => $tin,
                'anhHienTai' => $anhHienTai,
                'anhXoa' => array_keys($anhXoaHopLe),
                'soYeuCauCho' => $soYeuCauCho,
            ]);
            return;
        }

        $duongDanAnhMoi = [];
        if (!empty($ketQuaAnh['hopLe'])) {
            $duongDanAnhMoi = Upload::luu($ketQuaAnh['hopLe']);
            if (count($duongDanAnhMoi) !== count($ketQuaAnh['hopLe'])) {
                foreach ($duongDanAnhMoi as $tep) {
                    Upload::xoa($tep);
                }
                $loi['anh'] = 'Không thể lưu ảnh mới tải lên, vui lòng thử lại.';
                $this->hienThiForm('post/edit', $form, $loi, [
                    'tin' => $tin,
                    'anhHienTai' => $anhHienTai,
                    'anhXoa' => array_keys($anhXoaHopLe),
                    'soYeuCauCho' => $soYeuCauCho,
                ]);
                return;
            }
        }

        if (!empty($anhXoaHopLe)) {
            $postModel->xoaAnhTheoDanhSach($maTin, array_keys($anhXoaHopLe));
            foreach ($anhXoaHopLe as $duongDanCu) {
                Upload::xoa($duongDanCu);
            }
        }

        $thuTuBatDau = count($anhHienTai) - count($anhXoaHopLe);
        foreach ($duongDanAnhMoi as $index => $duongDan) {
            $postModel->themAnh($maTin, $duongDan, false, $thuTuBatDau + $index + 1);
        }

        $postModel->datLaiAnhBia($maTin);
        $postModel->capNhat($maTin, $maND, $form);

        Logger::log('sua_tin', 'Cập nhật tin #' . $maTin . ': ' . $form['tieuDe']);
        $_SESSION['flash_success'] = 'Cập nhật tin thành công! Tin đã được chuyển sang trạng thái chờ duyệt.';
        $this->redirect('/post/mine');
    }

    private function kiemTraQuyenSuaTin(PostModel $postModel, array $tin): ?string
    {
        $tt = $tin['trangThai'];

        if ($tt === 'da_trao_doi') {
            return 'Tin đã hoàn tất trao đổi nên không thể chỉnh sửa.';
        }
        if ($tt === 'an') {
            return 'Tin đang bị quản trị viên ẩn nên không thể tự chỉnh sửa.';
        }
        if (!in_array($tt, self::TRANG_THAI_CHO_SUA, true)) {
            return 'Trạng thái hiện tại của tin không cho phép chỉnh sửa.';
        }

        $soChapNhan = $postModel->demYeuCauTheoTrangThai((int)$tin['maTin'], 'chap_nhan');
        if ($soChapNhan > 0) {
            return 'Tin này đã chấp nhận một yêu cầu trao đổi nên không thể chỉnh sửa.';
        }

        return null;
    }

    private function layDuLieuForm(): array
    {
        return [
            'tieuDe' => trim((string)($_POST['tieu_de'] ?? '')),
            'moTa' => trim((string)($_POST['mo_ta'] ?? '')),
            'tinhTrang' => trim((string)($_POST['tinh_trang'] ?? '')),
            'hinhThuc' => trim((string)($_POST['hinh_thuc'] ?? 'trao_doi')),
            'gia' => trim((string)($_POST['gia'] ?? '')),
            'namPhienBan' => trim((string)($_POST['nam_phien_ban'] ?? '')),
            'diaDiemGiaoDich' => trim((string)($_POST['dia_diem'] ?? '')),
            'maDanhMuc' => trim((string)($_POST['ma_danh_muc'] ?? '')),
            'maNganh' => trim((string)($_POST['ma_nganh'] ?? '')),
            'maMon' => trim((string)($_POST['ma_mon'] ?? '')),
        ];
    }

    private function kiemTraDuLieu(array $form, CategoryModel $danhMucModel): array
    {
        $loi = [];

        if ($form['tieuDe'] === '') {
            $loi['tieuDe'] = 'Vui lòng nhập tên đồ dùng.';
        } elseif (mb_strlen($form['tieuDe']) > 200) {
            $loi['tieuDe'] = 'Tên đồ dùng tối đa 200 ký tự.';
        }

        if (mb_strlen($form['moTa']) > 2000) {
            $loi['moTa'] = 'Mô tả tối đa 2000 ký tự.';
        }

        if (!in_array($form['tinhTrang'], self::TINH_TRANG, true)) {
            $loi['tinhTrang'] = 'Vui lòng chọn tình trạng hợp lệ.';
        }

        if (!in_array($form['hinhThuc'], self::HINH_THUC, true)) {
            $loi['hinhThuc'] = 'Hình thức không hợp lệ.';
        }

        if ($form['hinhThuc'] === 'ban') {
            if ($form['gia'] === '' || !ctype_digit($form['gia']) || (int)$form['gia'] <= 0) {
                $loi['gia'] = 'Vui lòng nhập giá lớn hơn 0 đồng.';
            }
        }

        if (mb_strlen($form['namPhienBan']) > 20) {
            $loi['namPhienBan'] = 'Năm hoặc phiên bản tối đa 20 ký tự.';
        }

        if ($form['diaDiemGiaoDich'] === '') {
            $loi['diaDiemGiaoDich'] = 'Vui lòng nhập địa điểm giao dịch.';
        } elseif (mb_strlen($form['diaDiemGiaoDich']) > 150) {
            $loi['diaDiemGiaoDich'] = 'Địa điểm giao dịch tối đa 150 ký tự.';
        }

        if ($form['maDanhMuc'] !== '') {
            $maDanhMuc = ctype_digit($form['maDanhMuc']) ? (int)$form['maDanhMuc'] : 0;
            if ($maDanhMuc <= 0 || !$danhMucModel->danhMucTonTai($maDanhMuc)) {
                $loi['maDanhMuc'] = 'Danh mục không hợp lệ.';
            }
        }

        $maNganh = 0;
        if ($form['maNganh'] !== '') {
            $maNganh = ctype_digit($form['maNganh']) ? (int)$form['maNganh'] : 0;
            if ($maNganh <= 0) {
                $loi['maNganh'] = 'Ngành học không hợp lệ.';
            }
        }

        if ($form['maMon'] !== '') {
            $maMon = ctype_digit($form['maMon']) ? (int)$form['maMon'] : 0;
            if ($maMon <= 0 || $maNganh <= 0 || !$danhMucModel->monHocThuocNganh($maMon, $maNganh)) {
                $loi['maMon'] = 'Vui lòng chọn môn học thuộc ngành đã chọn.';
            }
        }

        return $loi;
    }

    private function hienThiForm(string $viewName, array $form, array $loi, array $duLieuBoSung = []): void
    {
        $danhMucModel = new CategoryModel();

        $this->view($viewName, array_merge([
            'form' => $form,
            'loi' => $loi,
            'danhMuc' => $danhMucModel->danhSachDanhMuc(),
            'nganh' => $danhMucModel->danhSachNganh(),
            'monHoc' => $danhMucModel->danhSachMonHoc(),
            'danhSachTinhTrang' => self::TINH_TRANG,
        ], $duLieuBoSung));
    }
    public function delete(string $id = ''): void
    {
        $this->requirePermission('tin.xoa_cua_toi');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/post/mine');
        }

        $this->verifyCsrf();

        $maTin = ctype_digit($id) ? (int)$id : 0;
        if ($maTin <= 0) {
            $_SESSION['flash_error'] = 'Tin đăng không hợp lệ.';
            $this->redirect('/post/mine');
        }

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];
        $postModel = new PostModel();
        $tin = $postModel->timCuaToi($maTin, $maND);

        if (!$tin) {
            $_SESSION['flash_error'] = 'Không tìm thấy tin đăng hoặc bạn không có quyền xóa.';
            $this->redirect('/post/mine');
        }

        if ($tin['trangThai'] === 'da_trao_doi') {
            $_SESSION['flash_error'] = 'Tin đã hoàn tất trao đổi nên không thể xóa.';
            $this->redirect('/post/mine');
        }

        if (!in_array($tin['trangThai'], self::TRANG_THAI_CHO_XOA, true)) {
            $_SESSION['flash_error'] = 'Trạng thái hiện tại của tin không cho phép xóa.';
            $this->redirect('/post/mine');
        }

        $soChapNhan = $postModel->demYeuCauTheoTrangThai($maTin, 'chap_nhan');
        if ($soChapNhan > 0) {
            $_SESSION['flash_error'] = 'Tin này đang có yêu cầu trao đổi đã chấp nhận, vui lòng hủy yêu cầu trước khi xóa tin.';
            $this->redirect('/post/mine');
        }

        if ($postModel->xoaMem($maTin, $maND)) {
            Logger::log('xoa_tin', 'Xóa tin #' . $maTin . ': ' . $tin['tieuDe']);
            $_SESSION['flash_success'] = 'Đã xóa tin đăng thành công.';
        } else {
            $_SESSION['flash_error'] = 'Không thể xóa tin đăng, vui lòng thử lại.';
        }

        $this->redirect('/post/mine');
    }
    public function saved(): void
    {
        $this->requireLogin();

        $nguoiDung = current_user();
        $maND = (int)$nguoiDung['maND'];

        $postModel = new PostModel();
        $danhSachDaLuu = $postModel->danhSachDaLuu($maND);

        $this->view('post/saved', [
            'danhSachDaLuu' => $danhSachDaLuu,
        ]);
    }

    public function toggleSave(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'message' => 'Phương thức không được hỗ trợ.']);
            return;
        }

        $token = (string)($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Phiên làm việc không hợp lệ.']);
            return;
        }

        $nguoiDung = current_user();
        if (!$nguoiDung || empty($nguoiDung['maND'])) {
            http_response_code(401);
            echo json_encode([
                'ok' => false,
                'requireLogin' => true,
                'loginUrl' => BASE_URL . '/auth/login',
                'message' => 'Vui lòng đăng nhập để lưu tin.',
            ]);
            return;
        }

        if ((int)($nguoiDung['daThietLapHoSo'] ?? 0) === 0) {
            http_response_code(403);
            echo json_encode([
                'ok' => false,
                'profileUrl' => BASE_URL . '/profile/setup',
                'message' => 'Vui lòng hoàn thiện hồ sơ trước khi lưu tin.',
            ]);
            return;
        }

        $rawMaTin = trim((string)($_POST['ma_tin'] ?? ''));
        $maTin = ctype_digit($rawMaTin) ? (int)$rawMaTin : 0;
        if ($maTin <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'Tin đăng không hợp lệ.']);
            return;
        }

        $postModel = new PostModel();
        $tin = $postModel->timChiTietCongKhai($maTin);
        if (!$tin || $tin['trangThai'] !== 'da_duyet') {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Tin đăng không tồn tại hoặc không khả dụng.']);
            return;
        }

        $ketQua = $postModel->toggleLuuTin((int)$nguoiDung['maND'], $maTin);

        echo json_encode([
            'ok' => true,
            'maTin' => $maTin,
            'daLuu' => $ketQua['daLuu'],
            'soLuotLuu' => $ketQua['soLuotLuu'],
        ]);
    }
}
<?php

class HomeController extends Controller
{
    private const TINH_TRANG = ['Mới', 'Còn 90%', 'Còn 80%', 'Còn 70%', 'Đã dùng nhiều'];
    private const HINH_THUC = ['trao_doi', 'ban', 'tang'];
    private const SAP_XEP = ['moi_nhat', 'cu_nhat', 'gia_tang', 'gia_giam'];

    public function index(): void
    {
        $postModel = new PostModel();
        $categoryModel = new CategoryModel();
        $exchangeModel = new ExchangeModel();

        $nguoiDung = current_user();
        $maNDHienTai = $nguoiDung ? (int)$nguoiDung['maND'] : 0;

        $featuredPosts = $postModel->danhSachNoiBat(7, $maNDHienTai);
        $posts = $postModel->danhSachDaDuyet(24, $maNDHienTai);
        $categories = $categoryModel->danhSachDanhMuc();
        $thongKe = $postModel->thongKeCongKhai();

        $badgeCounts = $maNDHienTai > 0
            ? $exchangeModel->demBadgeYeuCau(
                $maNDHienTai,
                Controller::hasPermission('trao_doi.xu_ly_yeu_cau'),
                Controller::hasPermission('trao_doi.theo_doi')
            )
            : ['nhanChoXuLy' => 0, 'guiChapNhan' => 0];

        $soYcNhanChoXuLy = $badgeCounts['nhanChoXuLy'];
        $soYcGuiChapNhan = $badgeCounts['guiChapNhan'];

        $this->view('home/index', compact(
            'featuredPosts',
            'posts',
            'categories',
            'thongKe',
            'soYcNhanChoXuLy',
            'soYcGuiChapNhan'
        ));
    }

    public function search(): void
    {
        $rawDanhMuc = trim((string)($_GET['danh_muc'] ?? ''));
        $rawNganh = trim((string)($_GET['nganh'] ?? ''));
        $rawMon = trim((string)($_GET['mon'] ?? ''));
        $rawHinhThuc = trim((string)($_GET['hinh_thuc'] ?? ''));
        $rawTinhTrang = trim((string)($_GET['tinh_trang'] ?? ''));
        $rawGiaTu = trim((string)($_GET['gia_tu'] ?? ''));
        $rawGiaDen = trim((string)($_GET['gia_den'] ?? ''));
        $rawSapXep = trim((string)($_GET['sap_xep'] ?? 'moi_nhat'));
        $rawTrang = trim((string)($_GET['page'] ?? '1'));

        $boLoc = [
            'q' => mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100),
            'maDanhMuc' => ctype_digit($rawDanhMuc) ? (int)$rawDanhMuc : 0,
            'maNganh' => ctype_digit($rawNganh) ? (int)$rawNganh : 0,
            'maMon' => ctype_digit($rawMon) ? (int)$rawMon : 0,
            'hinhThuc' => in_array($rawHinhThuc, self::HINH_THUC, true) ? $rawHinhThuc : '',
            'tinhTrang' => in_array($rawTinhTrang, self::TINH_TRANG, true) ? $rawTinhTrang : '',
            'giaTu' => ($rawGiaTu !== '' && ctype_digit($rawGiaTu)) ? (int)$rawGiaTu : null,
            'giaDen' => ($rawGiaDen !== '' && ctype_digit($rawGiaDen)) ? (int)$rawGiaDen : null,
            'sapXep' => in_array($rawSapXep, self::SAP_XEP, true) ? $rawSapXep : 'moi_nhat',
        ];

        $soTinMoiTrang = 12;
        $trangHienTai = max(1, ctype_digit($rawTrang) ? (int)$rawTrang : 1);

        $postModel = new PostModel();
        $categoryModel = new CategoryModel();

        $tongKetQua = $postModel->demKetQuaTimKiem($boLoc);
        $tongTrang = max(1, (int)ceil($tongKetQua / $soTinMoiTrang));
        if ($trangHienTai > $tongTrang) {
            $trangHienTai = $tongTrang;
        }
        $viTri = ($trangHienTai - 1) * $soTinMoiTrang;

        $posts = $postModel->timKiemVaLoc($boLoc, $soTinMoiTrang, $viTri);

        $this->view('home/search', [
            'posts' => $posts,
            'boLoc' => $boLoc,
            'tongKetQua' => $tongKetQua,
            'trangHienTai' => $trangHienTai,
            'tongTrang' => $tongTrang,
            'danhMuc' => $categoryModel->danhSachDanhMuc(),
            'nganh' => $categoryModel->danhSachNganh(),
            'monHoc' => $categoryModel->danhSachMonHoc(),
            'danhSachTinhTrang' => self::TINH_TRANG,
        ]);
    }

    public function detail(string $id = ''): void
    {
        $maTin = ctype_digit($id) ? (int)$id : 0;
        if ($maTin <= 0) {
            $_SESSION['flash_error'] = 'Tin đăng không hợp lệ.';
            $this->redirect('/');
        }

        $postModel = new PostModel();
        $tin = $postModel->timChiTietCongKhai($maTin);

        if (!$tin) {
            $_SESSION['flash_error'] = 'Tin đăng không tồn tại hoặc đã bị xóa.';
            $this->redirect('/');
        }

        $nguoiDung = current_user();
        $maNDHienTai = $nguoiDung ? (int)$nguoiDung['maND'] : 0;
        $laChuTin = $maNDHienTai > 0 && $maNDHienTai === (int)$tin['maND'];
        $laQuanTri = Controller::hasPermission('tin.kiem_duyet');

        $congKhai = in_array($tin['trangThai'], ['da_duyet', 'da_trao_doi'], true);
        if (!$congKhai && !$laChuTin && !$laQuanTri) {
            $_SESSION['flash_error'] = 'Tin đăng này hiện chưa được công khai.';
            $this->redirect('/');
        }

        $danhSachAnh = $postModel->anhCuaTin($maTin);
        $exchangeModel = new ExchangeModel();
        $yeuCauCuaToi = ($maNDHienTai > 0 && !$laChuTin) ? $exchangeModel->timYeuCauDangMo($maTin, $maNDHienTai) : null;
        $tinDaChot = $exchangeModel->tinDaCoNguoiChapNhan($maTin);

        $this->view('home/detail', [
            'tin' => $tin,
            'danhSachAnh' => $danhSachAnh,
            'laChuTin' => $laChuTin,
            'daDangNhap' => $nguoiDung !== null,
            'yeuCauCuaToi' => $yeuCauCuaToi,
            'tinDaChot' => $tinDaChot,
        ]);
    }
}
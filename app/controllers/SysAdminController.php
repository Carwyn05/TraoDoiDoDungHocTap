<?php

class SysAdminController extends Controller
{
    private SysAdminModel $sysModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();

        $coQuyen = self::hasPermission('nhat_ky.xem')
            || self::hasPermission('phan_quyen.vai_tro')
            || self::hasPermission('phan_quyen.quyen')
            || self::hasPermission('phan_quyen.gan_vai_tro')
            || self::hasPermission('cau_hinh.quan_ly')
            || self::hasPermission('sao_luu.thuc_hien')
            || self::hasPermission('sao_luu.phuc_hoi');

        if (!$coQuyen) {
            Logger::log('truy_cap_trai_phep', 'Từ chối truy cập /sysAdmin tại URI: ' . ($_SERVER['REQUEST_URI'] ?? ''), 'that_bai');
            http_response_code(403);
            die("<h3>403 - Truy cập bị từ chối</h3><p>Bạn không có quyền truy cập khu vực Quản trị hệ thống.</p><a href='" . BASE_URL . "'>Quay về trang chủ</a>");
        }

        $this->sysModel = new SysAdminModel();
    }

    private function tachHostVaPort(): array
    {
        $parts = explode(':', (string)DB_HOST, 2);
        $host = $parts[0] !== '' ? $parts[0] : '127.0.0.1';
        $port = $parts[1] ?? '3306';
        return [$host, $port];
    }

    public function index(): void
    {
        $tab = $_GET['tab'] ?? 'tong_quan';
        $tuKhoa = trim((string)($_GET['q'] ?? ''));
        $boLoc = trim((string)($_GET['loc'] ?? ''));

        $thongKe = $this->sysModel->thongKeHeThong();
        $nhatKyHD = [];
        $nhatKyDN = [];
        $danhSachVaiTro = [];
        $tatCaQuyen = [];
        $quyenTheoVaiTro = [];
        $danhSachTaiKhoan = [];
        $danhSachCauHinh = [];
        $lichSuSaoLuu = [];

        if ($tab === 'nhat_ky_hd' && self::hasPermission('nhat_ky.xem')) {
            $nhatKyHD = $this->sysModel->layNhatKyHoatDong($tuKhoa, $boLoc, 150);
        } elseif ($tab === 'nhat_ky_dn' && self::hasPermission('nhat_ky.xem')) {
            $nhatKyDN = $this->sysModel->layNhatKyDangNhap($tuKhoa, $boLoc, 150);
        } elseif ($tab === 'phan_quyen' && (self::hasPermission('phan_quyen.vai_tro') || self::hasPermission('phan_quyen.quyen'))) {
            $danhSachVaiTro = $this->sysModel->layDanhSachVaiTro();
            $tatCaQuyen = $this->sysModel->layTatCaQuyen();
            $quyenTheoVaiTro = $this->sysModel->layQuyenTheoVaiTro();
        } elseif ($tab === 'gan_vai_tro' && self::hasPermission('phan_quyen.gan_vai_tro')) {
            $danhSachVaiTro = $this->sysModel->layDanhSachVaiTro();
            $danhSachTaiKhoan = $this->sysModel->layDanhSachTaiKhoan($tuKhoa, $boLoc);
        } elseif ($tab === 'cau_hinh' && self::hasPermission('cau_hinh.quan_ly')) {
            $danhSachCauHinh = $this->sysModel->layTatCaCauHinh();
        } elseif ($tab === 'sao_luu' && (self::hasPermission('sao_luu.thuc_hien') || self::hasPermission('sao_luu.phuc_hoi'))) {
            $lichSuSaoLuu = $this->sysModel->layLichSuSaoLuu();
        } else {
            $tab = 'tong_quan';
        }

        $this->view('sysadmin/index', compact(
            'tab',
            'tuKhoa',
            'boLoc',
            'thongKe',
            'nhatKyHD',
            'nhatKyDN',
            'danhSachVaiTro',
            'tatCaQuyen',
            'quyenTheoVaiTro',
            'danhSachTaiKhoan',
            'danhSachCauHinh',
            'lichSuSaoLuu'
        ));
    }

    public function createRole(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sysAdmin?tab=phan_quyen');
        }
        $this->verifyCsrf();
        $this->requirePermission('phan_quyen.vai_tro');

        $tenVaiTro = strtolower(trim((string)($_POST['ten_vai_tro'] ?? '')));
        $nhan = trim((string)($_POST['nhan'] ?? ''));
        $moTa = trim((string)($_POST['mo_ta'] ?? ''));

        if (!preg_match('/^[a-z0-9_]{3,30}$/', $tenVaiTro) || $nhan === '') {
            $_SESSION['flash_error'] = 'Mã vai trò chỉ gồm chữ thường, số, gạch dưới (3-30 ký tự) và tên hiển thị không được trống.';
            $this->redirect('/sysAdmin?tab=phan_quyen');
        }

        try {
            $this->sysModel->taoVaiTro($tenVaiTro, $nhan, $moTa);
            Logger::log('tao_vai_tro', "Tạo vai trò mới: {$tenVaiTro} ({$nhan})");
            $_SESSION['flash_success'] = "Đã tạo vai trò mới: {$nhan}.";
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Không thể tạo vai trò (mã vai trò có thể đã tồn tại).';
        }

        $this->redirect('/sysAdmin?tab=phan_quyen');
    }

    public function deleteRole(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sysAdmin?tab=phan_quyen');
        }
        $this->verifyCsrf();
        $this->requirePermission('phan_quyen.vai_tro');

        $maVaiTro = (int)$id;
        if ($this->sysModel->xoaVaiTro($maVaiTro)) {
            Logger::log('xoa_vai_tro', "Xóa vai trò mã #{$maVaiTro}");
            $_SESSION['flash_success'] = 'Đã xóa vai trò thành công.';
        } else {
            $_SESSION['flash_error'] = 'Không thể xóa vai trò hệ thống hoặc vai trò đang có tài khoản sử dụng.';
        }

        $this->redirect('/sysAdmin?tab=phan_quyen');
    }

    public function saveRolePermissions(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sysAdmin?tab=phan_quyen');
        }
        $this->verifyCsrf();
        $this->requirePermission('phan_quyen.quyen');

        $maVaiTro = (int)$id;
        $quyenIds = $_POST['quyen'] ?? [];
        if (!is_array($quyenIds)) {
            $quyenIds = [];
        }

        if ($this->sysModel->capNhatQuyenVaiTro($maVaiTro, $quyenIds)) {
            Logger::log('cap_nhat_quyen', "Cập nhật " . count($quyenIds) . " quyền cho vai trò #{$maVaiTro}");
            $_SESSION['flash_success'] = 'Đã lưu phân quyền cho vai trò.';
        } else {
            $_SESSION['flash_error'] = 'Lỗi khi lưu phân quyền.';
        }

        $this->redirect('/sysAdmin?tab=phan_quyen');
    }

    public function assignRole(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sysAdmin?tab=gan_vai_tro');
        }
        $this->verifyCsrf();
        $this->requirePermission('phan_quyen.gan_vai_tro');

        $maND = (int)$id;
        $vaiTroMoi = trim((string)($_POST['vai_tro'] ?? ''));
        $currentUser = current_user();

        if ($maND === (int)($currentUser['maND'] ?? 0) && $vaiTroMoi !== 'system_admin') {
            $_SESSION['flash_error'] = 'Không thể tự hạ vai trò System Admin của chính bạn.';
            $this->redirect('/sysAdmin?tab=gan_vai_tro');
        }

        if ($this->sysModel->ganVaiTroNguoiDung($maND, $vaiTroMoi)) {
            Logger::log('gan_vai_tro', "Gán vai trò '{$vaiTroMoi}' cho tài khoản #{$maND}");
            $_SESSION['flash_success'] = 'Đã cập nhật vai trò cho tài khoản.';
        } else {
            $_SESSION['flash_error'] = 'Vai trò không hợp lệ.';
        }

        $this->redirect('/sysAdmin?tab=gan_vai_tro');
    }

    public function saveConfig(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sysAdmin?tab=cau_hinh');
        }
        $this->verifyCsrf();
        $this->requirePermission('cau_hinh.quan_ly');

        $cauHinhPost = $_POST['cfg'] ?? [];
        if (!is_array($cauHinhPost) || empty($cauHinhPost)) {
            $_SESSION['flash_error'] = 'Không có dữ liệu cấu hình để lưu.';
            $this->redirect('/sysAdmin?tab=cau_hinh');
        }

        $khoaMoi = trim((string)($_POST['khoa_moi'] ?? ''));
        $giaTriMoi = trim((string)($_POST['gia_tri_moi'] ?? ''));
        if ($khoaMoi !== '' && preg_match('/^[a-z0-9_]{2,50}$/', $khoaMoi)) {
            $cauHinhPost[$khoaMoi] = $giaTriMoi;
        }

        $maND = (int)(current_user()['maND'] ?? 0);
        $this->sysModel->luuCauHinh($cauHinhPost, $maND);
        Logger::log('cap_nhat_cau_hinh', 'Cập nhật cấu hình: ' . implode(', ', array_keys($cauHinhPost)));
        $_SESSION['flash_success'] = 'Đã lưu cấu hình website thành công.';
        $this->redirect('/sysAdmin?tab=cau_hinh');
    }

    public function backupDatabase(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sysAdmin?tab=sao_luu');
        }
        $this->verifyCsrf();
        $this->requirePermission('sao_luu.thuc_hien');

        $user = current_user();
        $maND = (int)($user['maND'] ?? 0);
        $email = (string)($user['email'] ?? '');

        $thuMucBackup = rtrim((string)BACKUP_DIR, '/\\');
        if (!is_dir($thuMucBackup)) {
            mkdir($thuMucBackup, 0775, true);
        }

        $tenFile = 'backup_' . strtolower((string)DB_NAME) . '_' . date('Ymd_His') . '.sql';
        $duongDanFile = $thuMucBackup . DIRECTORY_SEPARATOR . $tenFile;

        $mysqldump = file_exists('C:\\xampp\\mysql\\bin\\mysqldump.exe')
            ? '"C:\\xampp\\mysql\\bin\\mysqldump.exe"'
            : 'mysqldump';

        [$host, $port] = $this->tachHostVaPort();
        $passArg = DB_PASS !== '' ? '-p' . escapeshellarg((string)DB_PASS) : '';

        $cmd = sprintf(
            '%s --host=%s --port=%s --user=%s %s --routines --triggers --single-transaction %s > %s 2>&1',
            $mysqldump,
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg((string)DB_USER),
            $passArg,
            escapeshellarg((string)DB_NAME),
            escapeshellarg($duongDanFile)
        );

        exec($cmd, $output, $exitCode);

        if ($exitCode === 0 && file_exists($duongDanFile) && filesize($duongDanFile) > 0) {
            $size = (int)filesize($duongDanFile);
            $this->sysModel->ghiLichSuSaoLuu('sao_luu', $tenFile, $size, $maND, $email, 'thanh_cong', 'Sao lưu toàn bộ CSDL thành công');
            Logger::log('sao_luu', "Sao lưu thành công: {$tenFile}");
            $_SESSION['flash_success'] = "Đã tạo bản sao lưu CSDL: {$tenFile}.";
        } else {
            @unlink($duongDanFile);
            $err = implode(' ', $output);
            $this->sysModel->ghiLichSuSaoLuu('sao_luu', $tenFile, 0, $maND, $email, 'that_bai', mb_strimwidth($err ?: 'Lỗi chạy mysqldump', 0, 280, '…', 'UTF-8'));
            Logger::log('sao_luu', "Sao lưu thất bại: {$tenFile}", 'that_bai');
            $_SESSION['flash_error'] = 'Sao lưu CSDL thất bại: ' . ($err ?: 'Vui lòng kiểm tra mysqldump.');
        }

        $this->redirect('/sysAdmin?tab=sao_luu');
    }

    public function restoreDatabase(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sysAdmin?tab=sao_luu');
        }
        $this->verifyCsrf();
        $this->requirePermission('sao_luu.phuc_hoi');

        $user = current_user();
        $maND = (int)($user['maND'] ?? 0);
        $email = (string)($user['email'] ?? '');

        $tenFile = basename((string)($_POST['ten_file'] ?? ''));
        $duongDanFile = rtrim((string)BACKUP_DIR, '/\\') . DIRECTORY_SEPARATOR . $tenFile;

        if ($tenFile === '' || !str_ends_with($tenFile, '.sql') || !file_exists($duongDanFile)) {
            $_SESSION['flash_error'] = 'Không tìm thấy tệp sao lưu hợp lệ trong thư mục backups/.';
            $this->redirect('/sysAdmin?tab=sao_luu');
        }

        $mysqlBin = file_exists('C:\\xampp\\mysql\\bin\\mysql.exe')
            ? '"C:\\xampp\\mysql\\bin\\mysql.exe"'
            : 'mysql';

        [$host, $port] = $this->tachHostVaPort();
        $passArg = DB_PASS !== '' ? '-p' . escapeshellarg((string)DB_PASS) : '';

        $cmd = sprintf(
            '%s --host=%s --port=%s --user=%s %s %s < %s 2>&1',
            $mysqlBin,
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg((string)DB_USER),
            $passArg,
            escapeshellarg((string)DB_NAME),
            escapeshellarg($duongDanFile)
        );

        exec($cmd, $output, $exitCode);
        $size = (int)filesize($duongDanFile);

        if ($exitCode === 0) {
            $this->sysModel->ghiLichSuSaoLuu('phuc_hoi', $tenFile, $size, $maND, $email, 'thanh_cong', 'Phục hồi CSDL từ bản sao lưu');
            Logger::log('phuc_hoi', "Phục hồi CSDL từ tệp: {$tenFile}");
            $_SESSION['flash_success'] = "Đã phục hồi cơ sở dữ liệu từ tệp {$tenFile}.";
        } else {
            $err = implode(' ', $output);
            $this->sysModel->ghiLichSuSaoLuu('phuc_hoi', $tenFile, $size, $maND, $email, 'that_bai', mb_strimwidth($err ?: 'Lỗi phục hồi CSDL', 0, 280, '…', 'UTF-8'));
            Logger::log('phuc_hoi', "Phục hồi CSDL thất bại từ tệp: {$tenFile}", 'that_bai');
            $_SESSION['flash_error'] = 'Phục hồi CSDL thất bại.';
        }

        $this->redirect('/sysAdmin?tab=sao_luu');
    }
}
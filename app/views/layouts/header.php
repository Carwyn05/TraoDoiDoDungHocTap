<?php
$user = current_user();
$currentPath = rtrim((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
$homePath = rtrim((string)parse_url(base_url(), PHP_URL_PATH), '/');
$isHomePage = ($currentPath === '' || $currentPath === $homePath);
$rulesHref = $isHomePage ? '#rules' : base_url('#rules');
$tenWeb = Controller::getConfig('ten_website', 'Trao đổi đồ dùng học tập');
$tenNguoiDung = $user ? trim((string)($user['tenHienThi'] ?? '')) : '';
if ($user && $tenNguoiDung === '') {
    $tenNguoiDung = (string)($user['hoTen'] ?? 'Sinh viên');
}

$avatarUrl = '';
if ($user) {
    $rawAvatar = trim((string)($user['anhDaiDien'] ?? ''));
    if ($rawAvatar !== '') {
        if (preg_match('#^https?://#i', $rawAvatar)) {
            $avatarUrl = $rawAvatar;
        } else {
            $clean = ltrim($rawAvatar, '/');
            $clean = preg_replace('#^public/#i', '', $clean);
            $avatarUrl = str_starts_with($clean, 'uploads/')
                ? base_url($clean)
                : base_url('uploads/' . $clean);
        }
    }
}

$coQuyen = fn(string $quyen): bool => $user !== null && Controller::hasPermission($quyen);
$thongBaoLoi = $_SESSION['flash_error'] ?? null;
$thongBaoThanhCong = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
$tieuDeTrang = $pageTitle ?? ($tieuDe ?? $tenWeb);

$ycNhanDo = (int)($soYcNhanChoXuLy ?? 0);
$ycGuiXanh = (int)($soYcGuiChapNhan ?? 0);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tieuDeTrang) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset_url('css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <div class="ued-topbar py-1 d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <span>EduLoop – Every Item Deserves Another Chance.</span>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-glass sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="<?= base_url() ?>">
                 <span><i class="bi bi-mortarboard me-1" style="color: var(--ued-yellow);"></i></a>
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-6 lh-1" style="color: var(--ued-blue);">EduLoop</span>
                    <span class="fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.4px; color: var(--ued-blue-dark);"><?= e(mb_strtoupper($tenWeb, 'UTF-8')) ?></span>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
                <i class="bi bi-list fs-2" style="color: var(--ued-blue);"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-lg-auto me-lg-3 gap-lg-2 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-ued <?= $isHomePage ? 'active' : '' ?>" href="<?= base_url() ?>">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-ued" href="<?= base_url('home/search') ?>">Danh sách tin</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-ued" href="<?= e($rulesHref) ?>">Quy định</a>
                    </li>
                </ul>

                <div class="ms-auto d-flex flex-wrap align-items-center gap-2">
                    <?php if ($user): ?>
                        <a href="<?= base_url('post/saved') ?>" class="btn btn-ued-outline btn-sm d-flex align-items-center gap-1 px-3 py-2">
                            <i class="bi bi-bookmark-heart text-danger"></i>
                            <span>Tin đã lưu</span>
                        </a>

                        <a href="<?= base_url('exchange') ?>" class="btn btn-ued-outline btn-sm d-flex align-items-center gap-1 px-3 py-2">
                            <i class="bi bi-arrow-left-right"></i>
                            <span>Yêu cầu trao đổi</span>
                            <?php if ($ycNhanDo > 0): ?>
                                <span class="badge rounded-pill bg-danger" title="Yêu cầu nhận được đang chờ xử lý">
                                    <?= $ycNhanDo ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($ycGuiXanh > 0): ?>
                                <span class="badge rounded-pill bg-success" title="Yêu cầu đã gửi được chấp nhận">
                                    <?= $ycGuiXanh ?>
                                </span>
                            <?php endif; ?>
                        </a>

                        <?php if ($coQuyen('tin.dang')): ?>
                            <a href="<?= base_url('post/create') ?>" class="btn btn-ued-yellow btn-sm d-flex align-items-center gap-1 px-3 py-2">
                                <i class="bi bi-plus-lg"></i> Đăng tin
                            </a>
                        <?php endif; ?>
                        <div class="dropdown">
                            <button class="btn btn-ued-outline btn-sm dropdown-toggle d-flex align-items-center gap-2 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php if ($avatarUrl !== ''): ?>
                                    <img src="<?= e($avatarUrl) ?>"
                                         alt="<?= e($tenNguoiDung) ?>"
                                         class="rounded-circle object-fit-cover flex-shrink-0"
                                         style="width: 24px; height: 24px;"
                                         referrerpolicy="no-referrer"
                                         onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                                    <span class="avatar-circle d-none" style="width: 24px; height: 24px;"><?= e(get_initials($tenNguoiDung)) ?></span>
                                <?php else: ?>
                                    <span class="avatar-circle" style="width: 24px; height: 24px;"><?= e(get_initials($tenNguoiDung)) ?></span>
                                <?php endif; ?>
                                <span><?= e($tenNguoiDung) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2">
                                <?php if ($coQuyen('ho_so.xem')): ?>
                                    <li><a class="dropdown-item py-2" href="<?= base_url('profile') ?>"><i class="bi bi-person me-2"></i>Hồ sơ sinh viên</a></li>
                                <?php endif; ?>

                                <?php if ($coQuyen('tin.xem_cua_toi')): ?>
                                    <li><a class="dropdown-item py-2" href="<?= base_url('post/mine') ?>"><i class="bi bi-box-seam me-2"></i>Bài đăng của tôi</a></li>
                                <?php endif; ?>

                                <?php if ($coQuyen('tin.kiem_duyet') || $coQuyen('tin.quan_ly') || $coQuyen('bao_cao.xem') || $coQuyen('nguoi_dung.xem') || $coQuyen('danh_muc.quan_ly') || $coQuyen('thong_ke.xem')): ?>
                                    <li><a class="dropdown-item py-2" href="<?= base_url('adminPost') ?>"><i class="bi bi-shield-check me-2 text-primary"></i>Quản trị nội dung</a></li>
                                <?php endif; ?>

                                <?php if ($coQuyen('nhat_ky.xem') || $coQuyen('phan_quyen.vai_tro') || $coQuyen('phan_quyen.quyen') || $coQuyen('phan_quyen.gan_vai_tro') || $coQuyen('cau_hinh.quan_ly') || $coQuyen('sao_luu.thuc_hien') || $coQuyen('sao_luu.phuc_hoi')): ?>
                                    <li><a class="dropdown-item py-2" href="<?= base_url('sysAdmin') ?>"><i class="bi bi-gear-wide-connected me-2 text-danger"></i>Quản trị hệ thống</a></li>
                                <?php endif; ?>

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="post" action="<?= base_url('auth/logout') ?>" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('post/saved') ?>" class="btn btn-ued-outline btn-sm">
                            <i class="bi bi-bookmark-heart me-1 text-danger"></i>Tin đã lưu
                        </a>
                        <a href="<?= base_url('auth/login') ?>" class="btn btn-ued-outline btn-sm">Đăng nhập</a>
                        <a href="<?= base_url('post/create') ?>" class="btn btn-ued-blue btn-sm">Đăng tin</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <?php if ($thongBaoLoi || $thongBaoThanhCong): ?>
            <div class="container pt-3">
                <?php if ($thongBaoLoi): ?>
                    <div class="alert alert-danger mb-2" role="alert"><?= e($thongBaoLoi) ?></div>
                <?php endif; ?>
                <?php if ($thongBaoThanhCong): ?>
                    <div class="alert alert-success mb-2" role="alert"><?= e($thongBaoThanhCong) ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
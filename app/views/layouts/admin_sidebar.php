<?php
$uriHienTai = $_SERVER['REQUEST_URI'] ?? '';
$tabHienTai = $_GET['tab'] ?? '';
$laTrangSysAdmin = str_contains($uriHienTai, '/sysAdmin');
$laTrangAdminPost = str_contains($uriHienTai, '/adminPost');

$coQuyenAdmin = Controller::hasPermission('tin.kiem_duyet')
    || Controller::hasPermission('tin.quan_ly')
    || Controller::hasPermission('bao_cao.xem')
    || Controller::hasPermission('nguoi_dung.xem')
    || Controller::hasPermission('danh_muc.quan_ly')
    || Controller::hasPermission('thong_ke.xem');

$coQuyenSysAdmin = Controller::hasPermission('nhat_ky.xem')
    || Controller::hasPermission('phan_quyen.vai_tro')
    || Controller::hasPermission('phan_quyen.quyen')
    || Controller::hasPermission('phan_quyen.gan_vai_tro')
    || Controller::hasPermission('cau_hinh.quan_ly')
    || Controller::hasPermission('sao_luu.thuc_hien')
    || Controller::hasPermission('sao_luu.phuc_hoi');
?>

<aside class="col-lg-3 mb-4 mb-lg-0">
    <div class="section-header-glass p-3 sticky-top" style="top: 90px;">
        <div class="px-2 py-2 border-bottom mb-2">
            <div class="fw-bold small text-uppercase" style="color: var(--ued-blue-dark);">Khu vực Quản trị</div>
            <div class="text-muted" style="font-size: 0.78rem;"><?= e($_SESSION['user']['hoTen'] ?? '') ?></div>
        </div>

        <?php if ($coQuyenSysAdmin): ?>
            <div class="px-2 pt-2 pb-1 text-uppercase fw-bold text-secondary" style="font-size: 0.7rem;">Hệ thống</div>
            <nav class="nav flex-column gap-1 mb-3 small">
                <a class="nav-link rounded-3 <?= ($laTrangSysAdmin && ($tabHienTai === '' || $tabHienTai === 'tong_quan')) ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('sysAdmin?tab=tong_quan') ?>">
                    <i class="bi bi-speedometer2 me-2"></i>Tổng quan hệ thống
                </a>
                <?php if (Controller::hasPermission('nhat_ky.xem')): ?>
                    <a class="nav-link rounded-3 <?= ($laTrangSysAdmin && $tabHienTai === 'nhat_ky_hd') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('sysAdmin?tab=nhat_ky_hd') ?>">
                        <i class="bi bi-journal-text me-2"></i>Nhật ký hoạt động
                    </a>
                    <a class="nav-link rounded-3 <?= ($laTrangSysAdmin && $tabHienTai === 'nhat_ky_dn') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('sysAdmin?tab=nhat_ky_dn') ?>">
                        <i class="bi bi-shield-lock me-2"></i>Nhật ký đăng nhập
                    </a>
                <?php endif; ?>
                <?php if (Controller::hasPermission('phan_quyen.vai_tro') || Controller::hasPermission('phan_quyen.quyen')): ?>
                    <a class="nav-link rounded-3 <?= ($laTrangSysAdmin && $tabHienTai === 'phan_quyen') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('sysAdmin?tab=phan_quyen') ?>">
                        <i class="bi bi-diagram-3 me-2"></i>Vai trò &amp; Phân quyền
                    </a>
                <?php endif; ?>
                <?php if (Controller::hasPermission('phan_quyen.gan_vai_tro')): ?>
                    <a class="nav-link rounded-3 <?= ($laTrangSysAdmin && $tabHienTai === 'gan_vai_tro') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('sysAdmin?tab=gan_vai_tro') ?>">
                        <i class="bi bi-person-gear me-2"></i>Gán vai trò tài khoản
                    </a>
                <?php endif; ?>
                <?php if (Controller::hasPermission('cau_hinh.quan_ly')): ?>
                    <a class="nav-link rounded-3 <?= ($laTrangSysAdmin && $tabHienTai === 'cau_hinh') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('sysAdmin?tab=cau_hinh') ?>">
                        <i class="bi bi-sliders me-2"></i>Cấu hình website
                    </a>
                <?php endif; ?>
                <?php if (Controller::hasPermission('sao_luu.thuc_hien') || Controller::hasPermission('sao_luu.phuc_hoi')): ?>
                    <a class="nav-link rounded-3 <?= ($laTrangSysAdmin && $tabHienTai === 'sao_luu') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('sysAdmin?tab=sao_luu') ?>">
                        <i class="bi bi-database-down me-2"></i>Sao lưu &amp; Phục hồi
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

        <?php if ($coQuyenAdmin): ?>
            <div class="px-2 pt-2 pb-1 text-uppercase fw-bold text-secondary border-top" style="font-size: 0.7rem;">Kiểm duyệt nội dung</div>
            <nav class="nav flex-column gap-1 small">
                <a class="nav-link rounded-3 <?= ($laTrangAdminPost && ($tabHienTai === '' || $tabHienTai === 'tin')) ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('adminPost?tab=tin') ?>">
                    <i class="bi bi-card-checklist me-2"></i>Kiểm duyệt tin đăng
                </a>
                <a class="nav-link rounded-3 <?= ($laTrangAdminPost && $tabHienTai === 'bao_cao') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('adminPost?tab=bao_cao') ?>">
                    <i class="bi bi-flag me-2"></i>Báo cáo vi phạm
                </a>
                <a class="nav-link rounded-3 <?= ($laTrangAdminPost && $tabHienTai === 'nguoi_dung') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('adminPost?tab=nguoi_dung') ?>">
                    <i class="bi bi-people me-2"></i>Quản lý sinh viên
                </a>
                <a class="nav-link rounded-3 <?= ($laTrangAdminPost && $tabHienTai === 'danh_muc') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('adminPost?tab=danh_muc') ?>">
                    <i class="bi bi-tags me-2"></i>Danh mục &amp; Môn học
                </a>
                <a class="nav-link rounded-3 <?= ($laTrangAdminPost && $tabHienTai === 'thong_ke') ? 'active bg-primary text-white' : 'text-dark' ?>" href="<?= base_url('adminPost?tab=thong_ke') ?>">
                    <i class="bi bi-bar-chart-line me-2"></i>Thống kê giao dịch
                </a>
            </nav>
        <?php endif; ?>
    </div>
</aside>
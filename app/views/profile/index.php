<?php
$pageTitle = 'Hồ sơ cá nhân — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$nhanVaiTro = ['sinh_vien' => 'Sinh viên', 'admin' => 'Quản trị viên', 'system_admin' => 'Quản trị hệ thống'];
$tenHienThiHoSo = trim((string)($hoSo['tenHienThi'] ?? '')) !== '' ? $hoSo['tenHienThi'] : $hoSo['hoTen'];
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-6">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="avatar-circle" style="width: 56px; height: 56px; font-size: 1.3rem;"><?= e(get_initials($tenHienThiHoSo)) ?></div>
                        <div>
                            <h1 class="font-serif-display fw-bold fs-4 mb-0" style="color: var(--ued-blue-dark);"><?= e($tenHienThiHoSo) ?></h1>
                            <span class="item-category-tag"><?= e($nhanVaiTro[$hoSo['vaiTro']] ?? $hoSo['vaiTro']) ?></span>
                        </div>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4">Họ tên</dt>
                        <dd class="col-sm-8"><?= e($hoSo['hoTen']) ?></dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8"><?= e($hoSo['email']) ?></dd>

                        <dt class="col-sm-4">Trường</dt>
                        <dd class="col-sm-8"><?= e($hoSo['truong'] ?: 'Chưa cập nhật') ?></dd>

                        <dt class="col-sm-4">Số điện thoại</dt>
                        <dd class="col-sm-8"><?= e($hoSo['sdt'] ?: 'Chưa cập nhật') ?></dd>

                        <dt class="col-sm-4">Tham gia từ</dt>
                        <dd class="col-sm-8"><?= e(date('d/m/Y', strtotime((string)$hoSo['ngayTao']))) ?></dd>
                    </dl>
                    <?php if (Controller::hasPermission('ho_so.cap_nhat')): ?>
    <div class="mt-4">
        <a href="<?= base_url('profile/edit') ?>" class="btn btn-ued-outline">Chỉnh sửa hồ sơ</a>
    </div>
<?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
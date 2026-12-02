<?php
$pageTitle = 'Chỉnh sửa hồ sơ — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$loi = $loi ?? [];
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-6">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Chỉnh sửa hồ sơ</h1>
                        <p class="text-secondary small mb-0">Cập nhật thông tin cá nhân của bạn</p>
                    </div>

                    <form method="post" action="<?= base_url('profile/edit') ?>" novalidate>
                        <?= csrf_field() ?>
                        <?php require __DIR__ . '/_fields.php'; ?>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-ued-blue flex-grow-1">Lưu thay đổi</button>
                            <a href="<?= base_url('profile') ?>" class="btn btn-ued-outline">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
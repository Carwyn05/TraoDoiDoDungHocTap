<?php
$pageTitle = 'Thiết lập hồ sơ — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$loi = $loi ?? [];
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-6">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Thiết lập hồ sơ</h1>
                        <p class="text-secondary small mb-0">Hoàn thành thông tin để bắt đầu trao đổi học liệu</p>
                    </div>

                    <form method="post" action="<?= base_url('profile/setup') ?>" novalidate>
                        <?= csrf_field() ?>
                        <?php require __DIR__ . '/_fields.php'; ?>
                        <button type="submit" class="btn btn-ued-blue w-100">Lưu hồ sơ</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
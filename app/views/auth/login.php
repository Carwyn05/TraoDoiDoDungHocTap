<?php
$email = $email ?? '';
$loi = $loi ?? null;
$pageTitle = 'Đăng nhập — ' . Controller::getConfig('ten_website', 'Cổng trao đổi tài liệu học tập');
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="brand-badge mb-3">UED</span>
                        <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Đăng nhập</h1>
                        <p class="text-secondary small mb-0">Dành cho sinh viên Trường Đại học Sư phạm</p>
                    </div>

                    <?php if ($loi): ?>
                        <div class="alert alert-danger" role="alert"><?= e($loi) ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('auth/login') ?>" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="mat_khau" class="form-label fw-semibold">Mật khẩu</label>
                            <input type="password" class="form-control" id="mat_khau" name="mat_khau" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-ued-blue w-100">Đăng nhập</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
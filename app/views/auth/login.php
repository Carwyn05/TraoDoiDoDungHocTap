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

                    <a href="<?= base_url('auth/googleLogin') ?>" class="btn btn-outline-dark w-100 py-2 d-flex align-items-center justify-content-center gap-2 bg-white fw-semibold shadow-sm mb-3">
                        <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>
                        <span>Đăng nhập bằng Google</span>
                    </a>

                    <div class="d-flex align-items-center my-3">
                        <hr class="flex-grow-1 text-secondary">
                        <span class="px-2 small text-secondary">hoặc đăng nhập bằng tài khoản</span>
                        <hr class="flex-grow-1 text-secondary">
                    </div>

                    <form method="post" action="<?= base_url('auth/login') ?>" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required>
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
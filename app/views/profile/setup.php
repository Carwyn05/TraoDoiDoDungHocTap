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

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" value="<?= e($email) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="ho_ten" class="form-label fw-semibold">Họ tên</label>
                            <input type="text" class="form-control <?= isset($loi['hoTen']) ? 'is-invalid' : '' ?>" id="ho_ten" name="ho_ten" maxlength="100" value="<?= e($form['hoTen']) ?>" required>
                            <?php if (isset($loi['hoTen'])): ?>
                                <div class="invalid-feedback"><?= e($loi['hoTen']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="ten_hien_thi" class="form-label fw-semibold">Tên hiển thị</label>
                            <input type="text" class="form-control <?= isset($loi['tenHienThi']) ? 'is-invalid' : '' ?>" id="ten_hien_thi" name="ten_hien_thi" maxlength="60" value="<?= e($form['tenHienThi']) ?>" required>
                            <?php if (isset($loi['tenHienThi'])): ?>
                                <div class="invalid-feedback"><?= e($loi['tenHienThi']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="truong" class="form-label fw-semibold">Trường</label>
                            <input type="text" class="form-control <?= isset($loi['truong']) ? 'is-invalid' : '' ?>" id="truong" name="truong" maxlength="150" value="<?= e($form['truong']) ?>" required>
                            <?php if (isset($loi['truong'])): ?>
                                <div class="invalid-feedback"><?= e($loi['truong']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="sdt" class="form-label fw-semibold">Số điện thoại</label>
                            <input type="tel" class="form-control <?= isset($loi['sdt']) ? 'is-invalid' : '' ?>" id="sdt" name="sdt" maxlength="20" value="<?= e($form['sdt']) ?>" required>
                            <?php if (isset($loi['sdt'])): ?>
                                <div class="invalid-feedback"><?= e($loi['sdt']) ?></div>
                            <?php else: ?>
                                <div class="form-text">Chỉ hiển thị cho bên trao đổi sau khi yêu cầu được chấp nhận.</div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-ued-blue w-100">Lưu hồ sơ</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
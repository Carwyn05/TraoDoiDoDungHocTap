<?php
$pageTitle = 'Thanh toán QR — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';

$daThanhToan = (($gd['trangThai'] ?? '') === 'da_thanh_toan');
$soTien = (float)($gd['soTien'] ?? 0);
$noiDungCK = $maThamChieu . ' ' . mb_substr((string)($gd['tieuDe'] ?? ''), 0, 30);
// QR VietQR/text đơn giản dùng dịch vụ tạo QR công khai từ nội dung chuyển khoản
$qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode($noiDungCK . ' - ' . number_format($soTien, 0, '', '') . 'VND');
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-header-glass p-4 p-md-5 text-center">
                    <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">
                        <?= $daThanhToan ? 'Thanh toán thành công' : 'Quét mã QR thanh toán' ?>
                    </h1>
                    <p class="text-secondary small mb-4">
                        Mã giao dịch: <strong><?= e($maThamChieu) ?></strong>
                    </p>

                    <div class="card border-0 bg-white shadow-sm rounded-4 p-4 mb-4">
                        <div class="fw-bold text-primary fs-5 mb-2"><?= number_format($soTien, 0, ',', '.') ?> đ</div>
                        <div class="h6 fw-bold mb-2"><?= e($gd['tieuDe']) ?></div>
                        <div class="small text-secondary mb-3">
                            Người bán: <strong><?= e($gd['tenNguoiBan']) ?></strong> • Điểm giao dịch: <strong><?= e($gd['diaDiemGiaoDich'] ?? 'Thỏa thuận') ?></strong>
                        </div>

                        <?php if (!$daThanhToan): ?>
                            <div class="d-flex justify-content-center mb-3">
                                <img src="<?= e($qrUrl) ?>" alt="Mã QR thanh toán <?= e($maThamChieu) ?>" class="rounded-3 border p-2 bg-white" width="220" height="220">
                            </div>
                            <div class="bg-light rounded-3 p-2 small mb-3 border">
                                Nội dung chuyển khoản: <strong><?= e($noiDungCK) ?></strong>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success small mb-0">
                                Giao dịch đã hoàn tất lúc <strong><?= e(date('d/m/Y H:i', strtotime((string)$gd['ngayThanhToan']))) ?></strong>. Tin đăng đã tự động rời khỏi trang chính.
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!$daThanhToan && (int)$gd['maNguoiMua'] === (int)current_user()['maND']): ?>
                        <form method="post" action="<?= base_url('payment/qr/' . (int)$gd['maGD']) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="confirm_qr">
                            <button type="submit" class="btn btn-success fw-bold w-100 py-2 mb-2">
                                <i class="bi bi-check2-circle me-1"></i>Xác nhận đã thanh toán thành công
                            </button>
                        </form>
                    <?php endif; ?>

                    <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary w-100">Về trang chính</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
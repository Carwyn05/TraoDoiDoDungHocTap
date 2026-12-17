<?php
$pageTitle = 'Gửi yêu cầu — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$anhMacDinh = asset_url('images/default-item.svg');
$anhBia = !empty($danhSachAnh[0]['duongDan']) ? base_url($danhSachAnh[0]['duongDan']) : $anhMacDinh;
$hinhThuc = (string)($tin['hinhThuc'] ?? 'trao_doi');
$phuongThucTT = $phuongThucTT ?? 'tien_mat';

$goiYNoiDung = match ($hinhThuc) {
    'ban' => 'Ví dụ: Chào bạn, mình muốn mua món này với giá niêm yết. Mình có thể gặp bạn ở thư viện trường vào chiều mai lúc 15h được không?',
    'tang' => 'Ví dụ: Chào bạn, mình đang cần tài liệu/đồ dùng này cho môn học sắp tới. Mình có thể qua nhận trực tiếp tại điểm hẹn trong trường nhé.',
    default => 'Ví dụ: Chào bạn, mình muốn đề xuất trao đổi món đồ học tập của mình lấy món này. Chúng ta hẹn gặp ở trường trao đổi trực tiếp nhé?',
};
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">
                                <?= $hinhThuc === 'ban' ? 'Đặt mua & gửi yêu cầu' : 'Gửi yêu cầu trao đổi' ?>
                            </h1>
                            <p class="text-secondary small mb-0">
                                <?= $hinhThuc === 'ban'
                                    ? 'Chọn hình thức thanh toán và gửi lời nhắn hẹn giao dịch với người bán'
                                    : 'Gửi lời nhắn hẹn gặp hoặc đề xuất trao đổi tới người đăng' ?>
                            </p>
                        </div>
                        <a href="<?= base_url('home/detail/' . (int)$tin['maTin']) ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                    </div>

                    <div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <img src="<?= e($anhBia) ?>" alt="<?= e($tin['tieuDe']) ?>" class="rounded-3 object-fit-cover border" style="width: 84px; height: 84px;" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                            <div>
                                <div class="fw-bold text-primary small mb-1"><?= e(format_price_or_exchange((float)$tin['gia'], $hinhThuc)) ?></div>
                                <h2 class="h6 fw-bold mb-1"><?= e($tin['tieuDe']) ?></h2>
                                <div class="small text-secondary">
                                    <span class="me-3"><i class="bi bi-person me-1"></i><?= e($tin['hoTen']) ?></span>
                                    <span><i class="bi bi-geo-alt me-1"></i><?= e($tin['diaDiemGiaoDich'] ?? 'Thỏa thuận') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="post" action="<?= base_url('exchange/request/' . (int)$tin['maTin']) ?>" novalidate>
                        <?= csrf_field() ?>

                        <?php if ($hinhThuc === 'ban'): ?>
                            <div class="mb-3">
                                <label for="phuong_thuc_tt" class="form-label fw-semibold">Hình thức thanh toán dự kiến</label>
                                <select class="form-select" id="phuong_thuc_tt" name="phuong_thuc_tt">
                                    <option value="tien_mat" <?= $phuongThucTT === 'tien_mat' ? 'selected' : '' ?>>Tiền mặt khi nhận đồ tại điểm hẹn</option>
                                    <option value="chuyen_khoan" <?= $phuongThucTT === 'chuyen_khoan' ? 'selected' : '' ?>>Chuyển khoản ngân hàng / QR</option>
                                </select>
                                <div class="form-text">
                                    Số tiền cần thanh toán: <strong><?= number_format((float)$tin['gia'], 0, ',', '.') ?> đ</strong>. Hai bên đối chiếu và xác nhận khi giao dịch tại trường.
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-4">
                            <label for="noi_dung" class="form-label fw-semibold">Lời nhắn gửi người đăng <span class="text-danger">*</span></label>
                            <textarea class="form-control<?= $loi !== '' ? ' is-invalid' : '' ?>" id="noi_dung" name="noi_dung" rows="4" maxlength="500" placeholder="<?= e($goiYNoiDung) ?>" required><?= e($noiDung) ?></textarea>
                            <?php if ($loi !== ''): ?>
                                <div class="invalid-feedback"><?= e($loi) ?></div>
                            <?php endif; ?>
                            <div class="form-text">Khi chủ tin chấp nhận yêu cầu, số điện thoại và email của hai bên sẽ được hiển thị để tiện liên hệ.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-ued-yellow fw-bold flex-grow-1 py-2">
                                <i class="bi bi-send me-1"></i><?= $hinhThuc === 'ban' ? 'Gửi yêu cầu mua' : 'Gửi yêu cầu ngay' ?>
                            </button>
                            <a href="<?= base_url('home/detail/' . (int)$tin['maTin']) ?>" class="btn btn-outline-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
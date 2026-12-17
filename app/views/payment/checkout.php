<?php
$pageTitle = 'Thanh toán mua hàng — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$anhMacDinh = asset_url('images/default-item.svg');
$anhBia = !empty($danhSachAnh[0]['duongDan']) ? base_url($danhSachAnh[0]['duongDan']) : $anhMacDinh;
$soTien = (float)($tin['gia'] ?? 0);
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Chọn hình thức thanh toán</h1>
                            <p class="text-secondary small mb-0">Áp dụng trực tiếp cho tin đăng bán, không cần chờ duyệt yêu cầu trao đổi</p>
                        </div>
                        <a href="<?= base_url('home/detail/' . (int)$tin['maTin']) ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                    </div>

                    <div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <img src="<?= e($anhBia) ?>" alt="<?= e($tin['tieuDe']) ?>" class="rounded-3 object-fit-cover border" style="width: 84px; height: 84px;" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-primary fs-6 mb-1"><?= number_format($soTien, 0, ',', '.') ?> đ</div>
                                <h2 class="h6 fw-bold mb-1"><?= e($tin['tieuDe']) ?></h2>
                                <div class="small text-secondary">
                                    <span class="me-3"><i class="bi bi-person me-1"></i><?= e($tin['hoTen']) ?></span>
                                    <span><i class="bi bi-geo-alt me-1"></i><?= e($tin['diaDiemGiaoDich'] ?? 'Thỏa thuận tại trường') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="post" action="<?= base_url('payment/checkout/' . (int)$tin['maTin']) ?>">
                        <?= csrf_field() ?>

                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block mb-2">Hình thức thanh toán</label>

                            <label class="border rounded-3 p-3 d-flex align-items-start gap-3 bg-white mb-2" style="cursor: pointer;">
                                <input class="form-check-input mt-1" type="radio" name="phuong_thuc_tt" value="chuyen_khoan" <?= $phuongThucTT === 'chuyen_khoan' ? 'checked' : '' ?>>
                                <div>
                                    <div class="fw-bold">Quét mã QR / Chuyển khoản</div>
                                    <div class="small text-secondary">Hiển thị mã thanh toán; khi xác nhận thành công sẽ tự động gỡ tin khỏi trang chính và ghi log hệ thống.</div>
                                </div>
                            </label>

                            <label class="border rounded-3 p-3 d-flex align-items-start gap-3 bg-white" style="cursor: pointer;">
                                <input class="form-check-input mt-1" type="radio" name="phuong_thuc_tt" value="tien_mat" <?= $phuongThucTT === 'tien_mat' ? 'checked' : '' ?>>
                                <div>
                                    <div class="fw-bold">Thanh toán tiền mặt</div>
                                    <div class="small text-secondary">Lưu vào Quản lý yêu cầu trao đổi; khi người bán nhận tiền và bấm xác nhận sẽ hoàn tất giao dịch.</div>
                                </div>
                            </label>
                        </div>

                        <div class="mb-4">
                            <label for="ghi_chu" class="form-label fw-semibold">Ghi chú giao nhận / thời gian hẹn (tùy chọn)</label>
                            <input type="text" class="form-control" id="ghi_chu" name="ghi_chu" maxlength="300" value="<?= e($ghiChu) ?>" placeholder="Ví dụ: Giao tại thư viện lúc 14h30...">
                        </div>

                        <button type="submit" class="btn btn-ued-yellow fw-bold w-100 py-2">
                            <i class="bi bi-check2-circle me-1"></i>Tiếp tục thanh toán
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
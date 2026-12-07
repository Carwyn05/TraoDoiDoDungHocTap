<?php
$pageTitle = e($tin['tieuDe']) . ' — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$anhMacDinh = asset_url('images/default-item.svg');
$anhChinh = !empty($danhSachAnh[0]['duongDan']) ? base_url($danhSachAnh[0]['duongDan']) : $anhMacDinh;
?>

<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Trang chủ</a></li>
                <?php if (!empty($tin['tenDanhMuc'])): ?>
                    <li class="breadcrumb-item"><?= e($tin['tenDanhMuc']) ?></li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page"><?= e(mb_strimwidth($tin['tieuDe'], 0, 50, '…', 'UTF-8')) ?></li>
            </ol>
        </nav>

        <?php if ($tin['trangThai'] !== 'da_duyet'): ?>
            <div class="alert alert-warning small mb-4">
                <i class="bi bi-info-circle-fill me-1"></i>
                Tin đăng này hiện đang ở trạng thái <strong><?= e($tin['trangThai']) ?></strong> nên chưa hiển thị công khai với mọi người.
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="section-header-glass p-3">
                    <div class="rounded-4 overflow-hidden bg-white border mb-3 d-flex align-items-center justify-content-center" style="height: 380px;">
                        <img id="anhChinhChiTiet" src="<?= e($anhChinh) ?>" alt="<?= e($tin['tieuDe']) ?>" class="w-100 h-100 object-fit-contain" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                    </div>

                    <?php if (count($danhSachAnh) > 1): ?>
                        <div class="d-flex gap-2 flex-wrap">
                            <?php foreach ($danhSachAnh as $index => $anh): ?>
                                <?php $urlAnh = base_url($anh['duongDan']); ?>
                                <button type="button" class="btn p-0 border rounded-3 overflow-hidden anh-thu-nho <?= $index === 0 ? 'border-primary border-2' : '' ?>" data-src="<?= e($urlAnh) ?>" style="width: 72px; height: 72px;">
                                    <img src="<?= e($urlAnh) ?>" alt="Ảnh <?= $index + 1 ?>" class="w-100 h-100 object-fit-cover">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="section-header-glass p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <?php if (!empty($tin['tenDanhMuc'])): ?>
                                <span class="badge bg-primary-subtle text-primary"><?= e($tin['tenDanhMuc']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($tin['tinhTrang'])): ?>
                                <span class="badge bg-light text-dark border">Tình trạng: <?= e($tin['tinhTrang']) ?></span>
                            <?php endif; ?>
                            <?php if ($tin['trangThai'] === 'da_trao_doi'): ?>
                                <span class="badge bg-secondary">Đã trao đổi</span>
                            <?php endif; ?>
                        </div>

                        <h1 class="font-serif-display fw-bold fs-3 mb-2" style="color: var(--ued-blue-dark);"><?= e($tin['tieuDe']) ?></h1>

                        <div class="fs-4 fw-bold mb-3" style="color: var(--ued-blue);">
                            <?= e(format_price_or_exchange((float)$tin['gia'], (string)$tin['hinhThuc'])) ?>
                        </div>

                        <div class="bg-white rounded-3 p-3 border mb-3 small">
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <span class="text-secondary d-block">Địa điểm giao dịch</span>
                                    <strong><i class="bi bi-geo-alt text-danger me-1"></i><?= e($tin['diaDiemGiaoDich'] ?? 'Thỏa thuận') ?></strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-secondary d-block">Ngày đăng</span>
                                    <strong><i class="bi bi-clock me-1"></i><?= e(date('d/m/Y H:i', strtotime((string)$tin['ngayDang']))) ?></strong>
                                </div>
                                <?php if (!empty($tin['tenNganh'])): ?>
                                    <div class="col-sm-6">
                                        <span class="text-secondary d-block">Ngành học</span>
                                        <strong><?= e($tin['tenNganh']) ?></strong>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($tin['tenMon'])): ?>
                                    <div class="col-sm-6">
                                        <span class="text-secondary d-block">Môn học</span>
                                        <strong><?= e($tin['tenMon']) ?></strong>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($tin['namPhienBan'])): ?>
                                    <div class="col-sm-6">
                                        <span class="text-secondary d-block">Năm / Phiên bản</span>
                                        <strong><?= e($tin['namPhienBan']) ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h2 class="h6 fw-bold mb-2">Mô tả chi tiết</h2>
                            <?php if (!empty($tin['moTa'])): ?>
                                <p class="text-secondary small mb-0" style="white-space: pre-line;"><?= e($tin['moTa']) ?></p>
                            <?php else: ?>
                                <p class="text-muted small fst-italic mb-0">Người đăng không thêm mô tả chi tiết.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-white border mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle" style="width: 44px; height: 44px; font-size: 1rem;">
                                    <?= e(get_initials((string)$tin['hoTen'])) ?>
                                </div>
                                <div>
                                    <div class="fw-bold small"><?= e($tin['hoTen']) ?></div>
                                    <div class="text-secondary" style="font-size: 0.78rem;">
                                        <i class="bi bi-shield-check text-success me-1"></i>Thông tin liên hệ được mở khi yêu cầu trao đổi được chấp nhận
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if ($laChuTin): ?>
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('post/mine') ?>" class="btn btn-ued-blue flex-grow-1">Quản lý tin của tôi</a>
                                <?php if (in_array($tin['trangThai'], ['cho_duyet', 'da_duyet', 'tu_choi'], true)): ?>
                                    <a href="<?= base_url('post/edit/' . (int)$tin['maTin']) ?>" class="btn btn-outline-primary">Chỉnh sửa</a>
                                <?php endif; ?>
                            </div>
                        <?php elseif ($tin['trangThai'] === 'da_duyet'): ?>
                            <?php if (!$daDangNhap): ?>
                                <a href="<?= base_url('auth/login') ?>" class="btn btn-ued-blue w-100 py-2">
                                    Đăng nhập để gửi yêu cầu trao đổi
                                </a>
                            <?php elseif (!empty($yeuCauCuaToi)): ?>
                                <div class="alert alert-info small mb-2">
                                    Bạn đã gửi yêu cầu cho tin này (Trạng thái: <strong><?= e($yeuCauCuaToi['trangThai']) ?></strong>).
                                </div>
                                <a href="<?= base_url('exchange?tab=gui') ?>" class="btn btn-ued-blue w-100">
                                    Theo dõi yêu cầu trao đổi
                                </a>
                            <?php elseif (!empty($tinDaChot)): ?>
                                <div class="alert alert-secondary small mb-0">
                                    Tin đăng này hiện đang trong quá trình giao dịch với một sinh viên khác.
                                </div>
                            <?php else: ?>
                                <a href="<?= base_url('exchange/request/' . (int)$tin['maTin']) ?>" class="btn btn-ued-yellow w-100 fw-bold py-2">
                                    <i class="bi bi-arrow-left-right me-1"></i> Gửi yêu cầu trao đổi / nhận đồ
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($daDangNhap && !$laChuTin && Controller::hasPermission('bao_cao.gui')): ?>
                            <div class="mt-3 pt-2 border-top text-end">
                                <button type="button" class="btn btn-link btn-sm text-danger text-decoration-none p-0" data-bs-toggle="modal" data-bs-target="#modalBaoCaoViPham">
                                    <i class="bi bi-flag me-1"></i>Báo cáo tin đăng hoặc người dùng vi phạm
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($daDangNhap && !$laChuTin && Controller::hasPermission('bao_cao.gui')): ?>
    <div class="modal fade" id="modalBaoCaoViPham" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="<?= base_url('report/create') ?>" class="modal-content">
                <?= csrf_field() ?>
                <input type="hidden" name="ma_tin" value="<?= (int)$tin['maTin'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title fs-6 fw-bold">Báo cáo vi phạm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Đối tượng báo cáo</label>
                        <select class="form-select form-select-sm" name="loai_doi_tuong">
                            <option value="tin_dang">Nội dung tin đăng này</option>
                            <option value="nguoi_dung">Tài khoản người đăng (<?= e($tin['hoTen']) ?>)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nhóm vi phạm</label>
                        <select class="form-select form-select-sm" name="loai_vi_pham">
                            <option value="lua_dao">Dấu hiệu lừa đảo / yêu cầu chuyển khoản trước</option>
                            <option value="sai_su_that">Thông tin sai sự thật</option>
                            <option value="spam">Spam / Quảng cáo</option>
                            <option value="noi_dung_khong_phu_hop">Nội dung không phù hợp môi trường học đường</option>
                            <option value="khac">Vi phạm khác</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Mô tả chi tiết <span class="text-danger">*</span></label>
                        <textarea class="form-control form-control-sm" name="noi_dung" rows="3" maxlength="500" required placeholder="Mô tả cụ thể vấn đề bạn phát hiện..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-danger">Gửi báo cáo</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<script>
(function () {
    const anhChinh = document.getElementById('anhChinhChiTiet');
    const cacNut = document.querySelectorAll('.anh-thu-nho');
    cacNut.forEach(function (nut) {
        nut.addEventListener('click', function () {
            anhChinh.src = nut.dataset.src;
            cacNut.forEach(function (n) { n.classList.remove('border-primary', 'border-2'); });
            nut.classList.add('border-primary', 'border-2');
        });
    });
})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php
$pageTitle = 'Chỉnh sửa tin đăng — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$loi = $loi ?? [];
$anhXoa = $anhXoa ?? [];
$soYeuCauCho = (int)($soYeuCauCho ?? 0);
$lop = fn(string $khoa): string => isset($loi[$khoa]) ? ' is-invalid' : '';
$bao = fn(string $khoa): string => isset($loi[$khoa]) ? '<div class="invalid-feedback">' . e($loi[$khoa]) . '</div>' : '';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Chỉnh sửa tin đăng</h1>
                            <p class="text-secondary small mb-0">Sau khi lưu thay đổi, tin sẽ được chuyển về trạng thái chờ duyệt</p>
                        </div>
                        <a href="<?= base_url('post/mine') ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                    </div>

                    <?php if ($tin['trangThai'] === 'tu_choi' && !empty($tin['lyDoTuChoi'])): ?>
                        <div class="alert alert-danger small">
                            <strong>Lý do bị từ chối trước đó:</strong> <?= e($tin['lyDoTuChoi']) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($soYeuCauCho > 0): ?>
                        <div class="alert alert-warning small">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Tin này đang có <strong><?= $soYeuCauCho ?></strong> yêu cầu chờ phản hồi. Nếu bạn thay đổi giá hoặc nội dung, người gửi yêu cầu có thể hủy đề nghị.
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('post/edit/' . (int)$tin['maTin']) ?>" enctype="multipart/form-data" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="tieu_de" class="form-label fw-semibold">Tên đồ dùng <span class="text-danger">*</span></label>
                            <input type="text" class="form-control<?= $lop('tieuDe') ?>" id="tieu_de" name="tieu_de" maxlength="200" value="<?= e($form['tieuDe']) ?>" required>
                            <?= $bao('tieuDe') ?>
                        </div>

                        <div class="mb-3">
                            <label for="mo_ta" class="form-label fw-semibold">Mô tả</label>
                            <textarea class="form-control<?= $lop('moTa') ?>" id="mo_ta" name="mo_ta" rows="4" maxlength="2000"><?= e($form['moTa']) ?></textarea>
                            <?= $bao('moTa') ?>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="tinh_trang" class="form-label fw-semibold">Tình trạng <span class="text-danger">*</span></label>
                                <select class="form-select<?= $lop('tinhTrang') ?>" id="tinh_trang" name="tinh_trang" required>
                                    <option value="">-- Chọn tình trạng --</option>
                                    <?php foreach ($danhSachTinhTrang as $tt): ?>
                                        <option value="<?= e($tt) ?>" <?= $form['tinhTrang'] === $tt ? 'selected' : '' ?>><?= e($tt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?= $bao('tinhTrang') ?>
                            </div>
                            <div class="col-md-6">
                                <label for="nam_phien_ban" class="form-label fw-semibold">Năm hoặc phiên bản</label>
                                <input type="text" class="form-control<?= $lop('namPhienBan') ?>" id="nam_phien_ban" name="nam_phien_ban" maxlength="20" value="<?= e($form['namPhienBan']) ?>">
                                <?= $bao('namPhienBan') ?>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="hinh_thuc" class="form-label fw-semibold">Hình thức <span class="text-danger">*</span></label>
                                <select class="form-select<?= $lop('hinhThuc') ?>" id="hinh_thuc" name="hinh_thuc" required>
                                    <option value="trao_doi" <?= $form['hinhThuc'] === 'trao_doi' ? 'selected' : '' ?>>Trao đổi</option>
                                    <option value="ban" <?= $form['hinhThuc'] === 'ban' ? 'selected' : '' ?>>Bán</option>
                                    <option value="tang" <?= $form['hinhThuc'] === 'tang' ? 'selected' : '' ?>>Tặng</option>
                                </select>
                                <?= $bao('hinhThuc') ?>
                            </div>
                            <div class="col-md-6" id="o_gia">
                                <label for="gia" class="form-label fw-semibold">Giá (đồng) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control<?= $lop('gia') ?>" id="gia" name="gia" min="1" value="<?= e((string)$form['gia']) ?>">
                                <?= $bao('gia') ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="dia_diem" class="form-label fw-semibold">Địa điểm giao dịch <span class="text-danger">*</span></label>
                            <input type="text" class="form-control<?= $lop('diaDiemGiaoDich') ?>" id="dia_diem" name="dia_diem" maxlength="150" value="<?= e($form['diaDiemGiaoDich']) ?>" required>
                            <?= $bao('diaDiemGiaoDich') ?>
                        </div>

                        <div class="mb-3">
                            <label for="ma_danh_muc" class="form-label fw-semibold">Danh mục</label>
                            <select class="form-select<?= $lop('maDanhMuc') ?>" id="ma_danh_muc" name="ma_danh_muc">
                                <option value="">-- Chọn danh mục (không bắt buộc) --</option>
                                <?php foreach ($danhMuc as $dm): ?>
                                    <option value="<?= (int)$dm['maDanhMuc'] ?>" <?= (string)$form['maDanhMuc'] === (string)$dm['maDanhMuc'] ? 'selected' : '' ?>><?= e($dm['tenDanhMuc']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $bao('maDanhMuc') ?>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="ma_nganh" class="form-label fw-semibold">Ngành</label>
                                <select class="form-select<?= $lop('maNganh') ?>" id="ma_nganh" name="ma_nganh">
                                    <option value="">-- Chọn ngành (không bắt buộc) --</option>
                                    <?php foreach ($nganh as $ng): ?>
                                        <option value="<?= (int)$ng['maNganh'] ?>" <?= (string)$form['maNganh'] === (string)$ng['maNganh'] ? 'selected' : '' ?>><?= e($ng['tenNganh']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?= $bao('maNganh') ?>
                            </div>
                            <div class="col-md-6">
                                <label for="ma_mon" class="form-label fw-semibold">Môn học</label>
                                <select class="form-select<?= $lop('maMon') ?>" id="ma_mon" name="ma_mon" data-da-chon="<?= e((string)$form['maMon']) ?>"></select>
                                <?= $bao('maMon') ?>
                            </div>
                        </div>

                        <?php if (!empty($anhHienTai)): ?>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Ảnh hiện tại (tích vào ảnh muốn xóa)</label>
                                <div class="row g-2">
                                    <?php foreach ($anhHienTai as $anh): ?>
                                        <?php $maAnh = (int)$anh['maAnh']; ?>
                                        <div class="col-4 col-sm-3">
                                            <div class="border rounded-3 p-2 text-center bg-white h-100">
                                                <img src="<?= e(base_url($anh['duongDan'])) ?>" alt="Ảnh đồ dùng" class="img-fluid rounded mb-2 object-fit-cover" style="height: 80px; width: 100%;">
                                                <?php if ((int)$anh['laAnhBia'] === 1): ?>
                                                    <div class="badge bg-primary mb-1 d-block">Ảnh bìa</div>
                                                <?php endif; ?>
                                                <div class="form-check form-check-inline small mb-0">
                                                    <input class="form-check-input" type="checkbox" name="xoa_anh[]" id="xoa_anh_<?= $maAnh ?>" value="<?= $maAnh ?>" <?= in_array($maAnh, $anhXoa, true) ? 'checked' : '' ?>>
                                                    <label class="form-check-label text-danger" for="xoa_anh_<?= $maAnh ?>">Xóa</label>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-4">
                            <label for="anh" class="form-label fw-semibold">Thêm ảnh mới (tùy chọn)</label>
                            <input type="file" class="form-control<?= $lop('anh') ?>" id="anh" name="anh[]" accept="image/jpeg,image/png,image/webp" multiple>
                            <?= $bao('anh') ?>
                            <div class="form-text">Tổng số ảnh giữ lại và ảnh mới tối thiểu 1 ảnh, tối đa 5 ảnh (JPG, PNG, WEBP, tối đa 3 MB/ảnh).</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-ued-blue flex-grow-1">Lưu thay đổi</button>
                            <a href="<?= base_url('post/mine') ?>" class="btn btn-outline-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const monHoc = <?= json_encode($monHoc, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const chonNganh = document.getElementById('ma_nganh');
    const chonMon = document.getElementById('ma_mon');
    const hinhThuc = document.getElementById('hinh_thuc');
    const oGia = document.getElementById('o_gia');
    let monDaChon = chonMon.dataset.daChon;

    function napMon() {
        const nganh = chonNganh.value;
        chonMon.innerHTML = '';
        chonMon.add(new Option(nganh ? '-- Chọn môn học (không bắt buộc) --' : '-- Chọn ngành trước --', ''));
        monHoc
            .filter(function (m) { return String(m.maNganh) === nganh; })
            .forEach(function (m) {
                chonMon.add(new Option(m.tenMon, m.maMon, false, String(m.maMon) === monDaChon));
            });
        chonMon.disabled = nganh === '';
    }

    function hienGia() {
        oGia.classList.toggle('d-none', hinhThuc.value !== 'ban');
    }

    chonNganh.addEventListener('change', function () {
        monDaChon = '';
        napMon();
    });
    hinhThuc.addEventListener('change', hienGia);

    napMon();
    hienGia();
})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
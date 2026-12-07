<?php
$pageTitle = 'Đăng tin — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$loi = $loi ?? [];
$lop = fn(string $khoa): string => isset($loi[$khoa]) ? ' is-invalid' : '';
$bao = fn(string $khoa): string => isset($loi[$khoa]) ? '<div class="invalid-feedback">' . e($loi[$khoa]) . '</div>' : '';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Đăng tin trao đổi</h1>
                        <p class="text-secondary small mb-0">Tin của bạn sẽ hiển thị công khai sau khi Admin duyệt</p>
                    </div>

                    <form method="post" action="<?= base_url('post/create') ?>" enctype="multipart/form-data" novalidate>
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

                        <div class="mb-4">
                            <label for="anh" class="form-label fw-semibold">Ảnh đồ dùng <span class="text-danger">*</span></label>
                            <input type="file" class="form-control<?= $lop('anh') ?>" id="anh" name="anh[]" accept="image/jpeg,image/png,image/webp" multiple required>
                            <?= $bao('anh') ?>
                            <div class="form-text">Bắt buộc ít nhất 1 ảnh, tối đa 5 ảnh JPG, PNG hoặc WEBP (mỗi ảnh không quá 3 MB). Ảnh đầu tiên là ảnh bìa.</div>
                        </div>

                        <button type="submit" class="btn btn-ued-blue w-100">Đăng tin</button>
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
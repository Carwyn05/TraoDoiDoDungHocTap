<?php
$pageTitle = 'Tìm kiếm học liệu — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$anhMacDinh = asset_url('images/default-item.svg');

$taoLinkTrang = function (int $trang) use ($boLoc): string {
    $thamSo = array_filter([
        'q' => $boLoc['q'] !== '' ? $boLoc['q'] : null,
        'danh_muc' => $boLoc['maDanhMuc'] > 0 ? $boLoc['maDanhMuc'] : null,
        'nganh' => $boLoc['maNganh'] > 0 ? $boLoc['maNganh'] : null,
        'mon' => $boLoc['maMon'] > 0 ? $boLoc['maMon'] : null,
        'hinh_thuc' => $boLoc['hinhThuc'] !== '' ? $boLoc['hinhThuc'] : null,
        'tinh_trang' => $boLoc['tinhTrang'] !== '' ? $boLoc['tinhTrang'] : null,
        'gia_tu' => $boLoc['giaTu'] !== null ? $boLoc['giaTu'] : null,
        'gia_den' => $boLoc['giaDen'] !== null ? $boLoc['giaDen'] : null,
        'sap_xep' => $boLoc['sapXep'] !== 'moi_nhat' ? $boLoc['sapXep'] : null,
        'page' => $trang > 1 ? $trang : null,
    ], fn($v) => $v !== null);

    $query = http_build_query($thamSo);
    return base_url('home/search' . ($query !== '' ? '?' . $query : ''));
};
?>

<section class="py-5">
    <div class="container">
        <div class="section-header-glass p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Kho tài liệu</h1>
                    <p class="text-secondary small mb-0">
                        Tìm thấy <strong><?= (int)$tongKetQua ?></strong> học liệu phù hợp
                        <?php if ($boLoc['q'] !== ''): ?>
                            cho từ khóa <strong>"<?= e($boLoc['q']) ?>"</strong>
                        <?php endif; ?>
                    </p>
                </div>
                <a href="<?= base_url('home/search') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Đặt lại bộ lọc
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-3">
                <form method="get" action="<?= base_url('home/search') ?>" class="section-header-glass p-3 p-md-4">
                    <div class="mb-3">
                        <label for="q" class="form-label small fw-bold">Từ khóa</label>
                        <input type="text" class="form-control form-control-sm" id="q" name="q" maxlength="100" placeholder="Tên sách, môn học..." value="<?= e($boLoc['q']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="danh_muc" class="form-label small fw-bold">Danh mục</label>
                        <select class="form-select form-select-sm" id="danh_muc" name="danh_muc">
                            <option value="">Tất cả danh mục</option>
                            <?php foreach ($danhMuc as $dm): ?>
                                <option value="<?= (int)$dm['maDanhMuc'] ?>" <?= $boLoc['maDanhMuc'] === (int)$dm['maDanhMuc'] ? 'selected' : '' ?>>
                                    <?= e($dm['tenDanhMuc']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="loc_nganh" class="form-label small fw-bold">Ngành học</label>
                        <select class="form-select form-select-sm" id="loc_nganh" name="nganh">
                            <option value="">Tất cả ngành</option>
                            <?php foreach ($nganh as $ng): ?>
                                <option value="<?= (int)$ng['maNganh'] ?>" <?= $boLoc['maNganh'] === (int)$ng['maNganh'] ? 'selected' : '' ?>>
                                    <?= e($ng['tenNganh']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="loc_mon" class="form-label small fw-bold">Môn học</label>
                        <select class="form-select form-select-sm" id="loc_mon" name="mon" data-da-chon="<?= (int)$boLoc['maMon'] ?>"></select>
                    </div>

                    <div class="mb-3">
                        <label for="hinh_thuc" class="form-label small fw-bold">Hình thức</label>
                        <select class="form-select form-select-sm" id="hinh_thuc" name="hinh_thuc">
                            <option value="">Tất cả hình thức</option>
                            <option value="trao_doi" <?= $boLoc['hinhThuc'] === 'trao_doi' ? 'selected' : '' ?>>Trao đổi</option>
                            <option value="ban" <?= $boLoc['hinhThuc'] === 'ban' ? 'selected' : '' ?>>Bán</option>
                            <option value="tang" <?= $boLoc['hinhThuc'] === 'tang' ? 'selected' : '' ?>>Tặng</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tinh_trang" class="form-label small fw-bold">Tình trạng</label>
                        <select class="form-select form-select-sm" id="tinh_trang" name="tinh_trang">
                            <option value="">Tất cả tình trạng</option>
                            <?php foreach ($danhSachTinhTrang as $tt): ?>
                                <option value="<?= e($tt) ?>" <?= $boLoc['tinhTrang'] === $tt ? 'selected' : '' ?>><?= e($tt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Khoảng giá bán (VNĐ)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" name="gia_tu" min="0" placeholder="Từ" value="<?= $boLoc['giaTu'] !== null ? (int)$boLoc['giaTu'] : '' ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" name="gia_den" min="0" placeholder="Đến" value="<?= $boLoc['giaDen'] !== null ? (int)$boLoc['giaDen'] : '' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="sap_xep" class="form-label small fw-bold">Sắp xếp theo</label>
                        <select class="form-select form-select-sm" id="sap_xep" name="sap_xep">
                            <option value="moi_nhat" <?= $boLoc['sapXep'] === 'moi_nhat' ? 'selected' : '' ?>>Mới nhất</option>
                            <option value="cu_nhat" <?= $boLoc['sapXep'] === 'cu_nhat' ? 'selected' : '' ?>>Cũ nhất</option>
                            <option value="gia_tang" <?= $boLoc['sapXep'] === 'gia_tang' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                            <option value="gia_giam" <?= $boLoc['sapXep'] === 'gia_giam' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-ued-blue btn-sm w-100 fw-semibold">
                        <i class="bi bi-funnel me-1"></i>Áp dụng bộ lọc
                    </button>
                </form>
            </div>

            <div class="col-lg-9">
                <?php if (!empty($posts)): ?>
                    <div class="row g-4">
                        <?php foreach ($posts as $post): ?>
                            <?php
                            $anh = !empty($post['duongDan']) ? base_url($post['duongDan']) : $anhMacDinh;
                            $linkChiTiet = base_url('home/detail/' . (int)$post['maTin']);
                            ?>
                            <div class="col-12 col-sm-6 col-xl-4">
                                <div class="card-3d-wrapper">
                                    <a href="<?= e($linkChiTiet) ?>" class="text-decoration-none text-reset d-block h-100 position-relative" style="z-index: 2;">
                                        <article class="item-card-3d">
                                            <div class="item-card-media">
                                                <img src="<?= e($anh) ?>" alt="<?= e($post['tieuDe']) ?>" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                                                <span class="badge-status"><?= e($post['tinhTrang'] ?? '') ?></span>
                                                <span class="badge-exchange-type"><?= e(format_price_or_exchange((float)($post['gia'] ?? 0), (string)($post['hinhThuc'] ?? 'trao_doi'))) ?></span>
                                            </div>
                                            <div class="item-card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="item-category-tag mb-0"><?= e($post['tenDanhMuc'] ?? 'Khác') ?></span>
                                                    <span class="text-muted" style="font-size: 0.72rem;"><?= e(date('d/m/Y', strtotime((string)$post['ngayDang']))) ?></span>
                                                </div>
                                                <h2 class="item-title"><?= e($post['tieuDe']) ?></h2>
                                                <div class="item-meta-footer">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="avatar-circle"><?= e(get_initials((string)($post['hoTen'] ?? 'SV'))) ?></div>
                                                        <span class="small fw-medium text-secondary"><?= e($post['hoTen'] ?? '') ?></span>
                                                    </div>
                                                    <span class="small text-muted"><i class="bi bi-geo-alt me-1"></i><?= e($post['diaDiemGiaoDich'] ?? '') ?></span>
                                                </div>
                                            </div>
                                        </article>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($tongTrang > 1): ?>
                        <nav aria-label="Phân trang kết quả tìm kiếm" class="mt-4">
                            <ul class="pagination justify-content-center mb-0">
                                <li class="page-item <?= $trangHienTai <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= e($taoLinkTrang($trangHienTai - 1)) ?>">Trước</a>
                                </li>
                                <?php for ($p = 1; $p <= $tongTrang; $p++): ?>
                                    <li class="page-item <?= $p === $trangHienTai ? 'active' : '' ?>">
                                        <a class="page-link" href="<?= e($taoLinkTrang($p)) ?>"><?= $p ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= $trangHienTai >= $tongTrang ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= e($taoLinkTrang($trangHienTai + 1)) ?>">Sau</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state-glass">
                        <i class="bi bi-search fs-1" style="color: var(--ued-blue);"></i>
                        <h4 class="mt-3 mb-2" style="color: var(--ued-blue-dark);">Không tìm thấy học liệu phù hợp</h4>
                        <p class="text-secondary mb-3">Thử thay đổi từ khóa hoặc xóa bớt điều kiện lọc để xem nhiều kết quả hơn.</p>
                        <a href="<?= base_url('home/search') ?>" class="btn btn-ued-blue">Xem tất cả học liệu</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const monHoc = <?= json_encode($monHoc, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const chonNganh = document.getElementById('loc_nganh');
    const chonMon = document.getElementById('loc_mon');
    let monDaChon = chonMon.dataset.daChon;

    function napMon() {
        const nganh = chonNganh.value;
        chonMon.innerHTML = '';
        chonMon.add(new Option(nganh ? 'Tất cả môn thuộc ngành' : 'Chọn ngành trước', ''));
        monHoc
            .filter(function (m) { return String(m.maNganh) === nganh; })
            .forEach(function (m) {
                chonMon.add(new Option(m.tenMon, m.maMon, false, String(m.maMon) === monDaChon));
            });
        chonMon.disabled = nganh === '';
    }

    chonNganh.addEventListener('change', function () {
        monDaChon = '';
        napMon();
    });

    napMon();
})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
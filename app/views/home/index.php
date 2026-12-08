<?php
$pageTitle = 'Trang chủ - Cổng trao đổi đồ dùng học tập UED';
$csrfToken = Controller::csrfToken();
$featuredList = array_slice($featuredPosts ?? [], 0, 7);
$postList = $posts ?? [];
$categoryList = $categories ?? [];
$stats = $thongKe ?? ['tongTin' => 0, 'tongNguoiDung' => 0, 'tongGiaoDich' => 0];

$formatPrice = static function (?string $hinhThuc, $gia): string {
    if ($hinhThuc === 'tang') {
        return 'Tặng miễn phí';
    }
    if ($hinhThuc === 'ban') {
        $val = (int)($gia ?? 0);
        return $val > 0 ? number_format($val, 0, ',', '.') . 'đ' : 'Thỏa thuận';
    }
    return 'Trao đổi';
};

$formatBadge = static function (?string $hinhThuc): array {
    return match ($hinhThuc) {
        'tang' => ['text' => 'Tặng', 'class' => 'bg-success-subtle text-success border border-success-subtle'],
        'ban' => ['text' => 'Bán', 'class' => 'bg-warning-subtle text-dark border border-warning-subtle'],
        default => ['text' => 'Trao đổi', 'class' => 'bg-primary-subtle text-primary border border-primary-subtle'],
    };
};

$defaultSvg = 'data:image/svg+xml;utf8,' . rawurlencode(
    '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">' .
    '<rect width="400" height="300" fill="#eef4fb"/>' .
    '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#64748b" font-family="sans-serif" font-size="16">Chưa có ảnh minh họa</text>' .
    '</svg>'
);

$buildImgUrl = static function (?string $duongDan) use ($defaultSvg): string {
    if (!empty($duongDan)) {
        if (preg_match('#^https?://#i', $duongDan)) {
            return $duongDan;
        }
        $clean = ltrim($duongDan, '/');
        $clean = preg_replace('#^public/#i', '', $clean);
        if (str_starts_with($clean, 'uploads/')) {
            return BASE_URL . '/' . $clean;
        }
        return BASE_URL . '/uploads/' . $clean;
    }
    return $defaultSvg;
};

$getInitials = static function (?string $name): string {
    $name = trim((string)$name);
    if ($name === '') {
        return 'U';
    }
    $parts = preg_split('/\s+/u', $name);
    $last = end($parts) ?: 'U';
    return mb_strtoupper(mb_substr($last, 0, 1, 'UTF-8'), 'UTF-8');
};

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<style>
    .ued-latest-band {
        background: rgba(235, 244, 251, 0.22);
    }

    .ued-search-glass {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 16px;
        padding: 0.55rem;
        box-shadow: 0 12px 28px rgba(0, 62, 112, 0.1);
    }

    .ued-spotlight-box {
        background: linear-gradient(145deg, rgba(0, 91, 159, 0.94) 0%, rgba(0, 62, 112, 0.97) 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 1.75rem 1.85rem 2.2rem;
        min-height: 315px;
        box-shadow: 0 20px 42px rgba(0, 62, 112, 0.24);
        border-top: 4px solid var(--ued-yellow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .ued-spotlight-gold-badge {
        background: var(--ued-yellow);
        color: var(--ued-blue-dark);
        font-weight: 700;
        font-size: 0.78rem;
        border-radius: 999px;
        padding: 0.28rem 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .ued-like-pill {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 999px;
        padding: 0.24rem 0.68rem;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ued-like-pill:hover,
    .ued-like-pill.is-saved {
        background: var(--ued-yellow);
        color: var(--ued-blue-dark);
        border-color: var(--ued-yellow);
    }

    .ued-carousel-arrow {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(0, 91, 159, 0.22);
        background: rgba(255, 255, 255, 0.9);
        color: var(--ued-blue-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .ued-carousel-arrow:hover {
        background: var(--ued-blue);
        color: #ffffff;
    }

    .ued-floating-campus-note {
        position: relative;
        z-index: 5;
        margin-top: -1.5rem;
        margin-left: 1rem;
        max-width: 280px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        color: var(--text-primary);
        border-radius: 15px;
        padding: 0.8rem 0.95rem;
        box-shadow: 0 14px 30px rgba(0, 62, 112, 0.15);
        border-left: 4px solid var(--ued-yellow);
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }

    .ued-card-save-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 3;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.92);
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ued-card-save-btn:hover,
    .ued-card-save-btn.is-saved {
        background: #fff1f2;
        color: #e11d48;
    }

    .ued-like-stat {
        color: var(--text-secondary);
        text-decoration: none !important;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .ued-like-stat span {
        text-decoration: none !important;
    }
</style>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="hero-pill mb-3">
                    <span class="hero-pill-dot"></span>
                    <span>Cộng đồng trao đổi học liệu UED</span>
                </div>

                <h1 class="fw-bold lh-sm mb-3 hero-title-shadow" style="font-size: clamp(1.9rem, 3.2vw, 2.7rem); color: var(--ued-blue-dark);">
                    Sẻ chia giáo trình &amp; đồ dùng học tập <span style="color: var(--ued-blue);">tiết kiệm, nhanh gọn</span>
                </h1>

                <p class="mb-4" style="color: var(--text-secondary); max-width: 540px;">
                    Tìm giáo trình theo môn học, trao đổi hoặc tặng lại đồ dùng còn tốt ngay trong trường, lưu lại những tin yêu thích để theo dõi dễ dàng.
                </p>

                <form action="<?= base_url('home/search') ?>" method="GET" class="ued-search-glass mb-4">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-secondary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text"
                                       name="q"
                                       class="form-control border-0 bg-transparent shadow-none"
                                       placeholder="Tên sách, môn học, dụng cụ...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="danh_muc" class="form-select border-0 bg-white bg-opacity-75 rounded-3">
                                <option value="">Tất cả danh mục</option>
                                <?php foreach ($categoryList as $cat): ?>
                                    <option value="<?= (int)$cat['maDanhMuc'] ?>">
                                        <?= e((string)$cat['tenDanhMuc']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-ued-blue py-2 px-3">
                                Tìm
                            </button>
                        </div>
                    </div>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                    <a href="<?= base_url('home/search') ?>" class="btn btn-ued-blue">
                        Khám phá tin đăng
                    </a>
                   
                    <a href="<?= base_url('post/saved') ?>" class="btn btn-ued-outline">
                        <i class="bi bi-bookmark-heart me-1 text-danger"></i>Tin đã lưu
                    </a>
                </div>

                <div class="stats-glass-strip">
                    <div>
                        <div class="fw-bold fs-5 lh-1" style="color: var(--ued-blue-dark);"><?= (int)$stats['tongTin'] ?></div>
                        <div class="small text-secondary mt-1">Tin đang mở</div>
                    </div>
                    <div class="vr"></div>
                    <div>
                        <div class="fw-bold fs-5 lh-1" style="color: var(--ued-blue-dark);"><?= (int)$stats['tongNguoiDung'] ?></div>
                        <div class="small text-secondary mt-1">Sinh viên</div>
                    </div>
                    <div class="vr"></div>
                    <div>
                        <div class="fw-bold fs-5 lh-1" style="color: var(--ued-blue-dark);"><?= (int)$stats['tongGiaoDich'] ?></div>
                        <div class="small text-secondary mt-1">Đã trao đổi</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="position-relative pb-3" data-csrf="<?= e($csrfToken) ?>">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold" style="color: var(--ued-blue-dark);">
                            <i class="bi bi-stars text-warning me-1"></i>
                            Top tin được yêu thích nhiều nhất (tối đa 7 tin)
                        </span>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="ued-carousel-arrow" data-bs-target="#featuredCarousel" data-bs-slide="prev" aria-label="Tin nổi bật trước">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button type="button" class="ued-carousel-arrow" data-bs-target="#featuredCarousel" data-bs-slide="next" aria-label="Tin nổi bật tiếp theo">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <?php if (!empty($featuredList)): ?>
                        <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3800" data-bs-pause="hover">
                            <div class="carousel-inner">
                                <?php foreach ($featuredList as $idx => $item): ?>
                                    <?php
                                    $maTin = (int)$item['maTin'];
                                    $soLuotLuu = (int)($item['soLuotLuu'] ?? 0);
                                    $daLuu = !empty($item['daLuu']);
                                    $nguoiDang = (string)($item['tenHienThi'] ?: $item['hoTen'] ?: 'Sinh viên UED');
                                    $nhanTheLoai = (string)($item['tenMon'] ?: $item['tenDanhMuc'] ?: 'Học liệu UED');
                                    $diaDiem = (string)($item['diaDiemGiaoDich'] ?: 'Khuôn viên UED');
                                    $moTaNgan = mb_strimwidth(strip_tags((string)($item['moTa'] ?? '')), 0, 105, '...', 'UTF-8');
                                    ?>
                                    <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                                        <div class="ued-spotlight-box">
                                            <div>
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="ued-spotlight-gold-badge">
                                                            <i class="bi bi-lightning-charge-fill"></i>
                                                            Nổi bật #<?= $idx + 1 ?>
                                                        </span>
                                                        <button type="button"
                                                                class="ued-like-pill js-toggle-save <?= $daLuu ? 'is-saved' : '' ?>"
                                                                data-post-id="<?= $maTin ?>"
                                                                aria-pressed="<?= $daLuu ? 'true' : 'false' ?>"
                                                                title="<?= $daLuu ? 'Bỏ lưu tin' : 'Lưu / Thích tin' ?>">
                                                            <i class="bi <?= $daLuu ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                                                            <span class="js-save-count"><?= $soLuotLuu ?></span>
                                                        </button>
                                                    </div>
                                                    <span class="small fw-medium" style="color: rgba(255,255,255,0.78);">
                                                        <?= e($nhanTheLoai) ?>
                                                    </span>
                                                </div>

                                                <h2 class="h4 fw-bold mb-2 text-white">
                                                    <a href="<?= base_url('home/detail/' . $maTin) ?>" class="text-white text-decoration-none">
                                                        <?= e((string)$item['tieuDe']) ?>
                                                    </a>
                                                </h2>

                                                <p class="small mb-0" style="color: rgba(255,255,255,0.84);">
                                                    <?= e($moTaNgan !== '' ? $moTaNgan : 'Học liệu còn tốt, sẵn sàng trao đổi trực tiếp tại trường.') ?>
                                                </p>
                                            </div>

                                            <div class="pt-3 mt-3 border-top border-white border-opacity-15 d-flex align-items-center justify-content-between gap-3">
                                                <div class="d-flex align-items-center gap-2 min-w-0">
                                                    <span class="avatar-circle">
                                                        <?= e($getInitials($nguoiDang)) ?>
                                                    </span>
                                                    <div class="text-truncate">
                                                        <div class="fw-semibold small text-truncate"><?= e($nguoiDang) ?></div>
                                                        <div class="small text-truncate" style="color: rgba(255,255,255,0.72);">
                                                            Giao nhận: <?= e($diaDiem) ?>
                                                        </div>
                                                    </div>
                                                </div>

                                                <a href="<?= base_url('home/detail/' . $maTin) ?>" class="btn btn-ued-yellow py-2 px-3 text-decoration-none flex-shrink-0">
                                                    <?= e($formatPrice($item['hinhThuc'] ?? null, $item['gia'] ?? 0)) ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if (count($featuredList) > 1): ?>
                                <div class="carousel-indicators position-static mt-3 mb-0 justify-content-end me-1">
                                    <?php foreach ($featuredList as $idx => $_): ?>
                                        <button type="button"
                                                data-bs-target="#featuredCarousel"
                                                data-bs-slide-to="<?= $idx ?>"
                                                class="<?= $idx === 0 ? 'active' : '' ?>"
                                                style="width: 10px; height: 10px; border-radius: 50%; background-color: var(--ued-blue);"
                                                aria-current="<?= $idx === 0 ? 'true' : 'false' ?>"
                                                aria-label="Slide <?= $idx + 1 ?>"></button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="ued-spotlight-box">
                            <div>
                                <span class="ued-spotlight-gold-badge mb-3">Gợi ý nổi bật</span>
                                <h2 class="h4 fw-bold text-white mb-2">Chưa có tin nổi bật nào</h2>
                                <p class="small mb-0" style="color: rgba(255,255,255,0.82);">
                                    Hãy đăng tin và bấm yêu thích các tin đăng để danh sách nổi bật tự động cập nhật.
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="ued-floating-campus-note">
                        <div class="brand-badge" style="width: 38px; height: 38px; border-radius: 10px;">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Giao nhận trực tiếp</div>
                            <div class="small text-secondary lh-sm">Hẹn trao đổi ngay tại khuôn viên UED</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 ued-latest-band" data-csrf="<?= e($csrfToken) ?>">
    <div class="container">
        <div class="section-header-glass mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h2 class="h4 fw-bold mb-1" style="color: var(--ued-blue-dark);">Tin đăng mới nhất</h2>
                    <p class="text-secondary small mb-0">Cập nhật liên tục từ sinh viên các khoa, ngành</p>
                </div>
                <a href="<?= base_url('home/search') ?>" class="btn btn-ued-outline btn-sm">
                    Xem tất cả <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap" id="categoryFilter">
                <span class="small fw-semibold text-secondary me-1">
                    <i class="bi bi-funnel me-1"></i>Danh mục:
                </span>
                <button type="button" class="filter-chip active" data-filter="all">Tất cả</button>
                <?php foreach ($categoryList as $cat): ?>
                    <button type="button"
                            class="filter-chip"
                            data-filter="<?= (int)$cat['maDanhMuc'] ?>">
                        <?= e((string)$cat['tenDanhMuc']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($postList)): ?>
            <div class="empty-state-glass">
                <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                <p class="text-secondary mb-3">Hiện chưa có tin đăng nào được duyệt.</p>
                <a href="<?= base_url('post/create') ?>" class="btn btn-ued-blue">
                    Đăng tin đầu tiên
                </a>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="itemsGrid">
                <?php foreach ($postList as $post): ?>
                    <?php
                    $maTin = (int)$post['maTin'];
                    $badge = $formatBadge($post['hinhThuc'] ?? null);
                    $daLuu = !empty($post['daLuu']);
                    $soLuotLuu = (int)($post['soLuotLuu'] ?? 0);
                    ?>
                    <div class="col item-col" data-category="<?= (int)($post['maDanhMuc'] ?? 0) ?>">
                        <div class="card-3d-wrapper">
                            <article class="item-card-3d">
                                <div class="item-card-media">
                                    <a href="<?= base_url('home/detail/' . $maTin) ?>" class="d-block w-100 h-100">
                                        <img src="<?= e($buildImgUrl($post['duongDan'] ?? null)) ?>"
                                             alt="<?= e((string)$post['tieuDe']) ?>"
                                             onerror="this.onerror=null;this.src='<?= $defaultSvg ?>';">
                                    </a>
                                    <?php if (!empty($post['tinhTrang'])): ?>
                                        <span class="badge-status"><?= e((string)$post['tinhTrang']) ?></span>
                                    <?php endif; ?>
                                    <span class="badge-exchange-type"><?= e($badge['text']) ?></span>
                                    <button type="button"
                                            class="ued-card-save-btn js-toggle-save <?= $daLuu ? 'is-saved' : '' ?>"
                                            data-post-id="<?= $maTin ?>"
                                            aria-pressed="<?= $daLuu ? 'true' : 'false' ?>"
                                            title="<?= $daLuu ? 'Đã lưu (bấm để bỏ lưu)' : 'Lưu tin yêu thích' ?>">
                                        <i class="bi <?= $daLuu ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                                    </button>
                                </div>

                                <div class="item-card-body">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <span class="item-category-tag m-0">
                                            <?= e((string)($post['tenMon'] ?: $post['tenDanhMuc'] ?: 'Học liệu UED')) ?>
                                        </span>
                                        <span class="ued-like-stat">
                                            <i class="bi bi-heart-fill text-danger"></i>
                                            <span class="js-save-count"><?= $soLuotLuu ?></span>
                                        </span>
                                    </div>

                                    <h3 class="item-title">
                                        <a href="<?= base_url('home/detail/' . $maTin) ?>" class="text-decoration-none" style="color: inherit;">
                                            <?= e((string)$post['tieuDe']) ?>
                                        </a>
                                    </h3>

                                    <?php if (!empty($post['diaDiemGiaoDich'])): ?>
                                        <div class="small text-secondary text-truncate mb-2">
                                            <i class="bi bi-geo-alt me-1"></i><?= e((string)$post['diaDiemGiaoDich']) ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="item-meta-footer">
                                        <span class="fw-bold small" style="color: var(--ued-blue-dark);">
                                            <?= e($formatPrice($post['hinhThuc'] ?? null, $post['gia'] ?? 0)) ?>
                                        </span>
                                        <span class="small text-secondary text-truncate" style="max-width: 115px;">
                                            <?= e((string)($post['hoTen'] ?? '')) ?>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    window.APP_BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="<?= asset_url('js/save-post.js') ?>"></script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
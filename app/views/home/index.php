<?php
$pageTitle = 'Trang chủ - Cổng trao đổi đồ dùng học tập UED';
$csrfToken = Controller::csrfToken();
$featuredList = array_slice($featuredPosts ?? [], 0, 7);
$postList = $posts ?? [];
$categoryList = $categories ?? [];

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

$buildAvatarUrl = static function (?string $duongDan): string {
    $raw = trim((string)$duongDan);
    if ($raw === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $raw)) {
        return $raw;
    }
    $clean = ltrim($raw, '/');
    $clean = preg_replace('#^public/#i', '', $clean);
    return str_starts_with($clean, 'uploads/')
        ? BASE_URL . '/' . $clean
        : BASE_URL . '/uploads/' . $clean;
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
    html {
        scroll-behavior: smooth;
    }

    #latestPosts {
        scroll-margin-top: 88px;
    }

    .ued-latest-band {
        background: rgba(235, 244, 251, 0.28);
    }

    .ued-search-glass {
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(255, 255, 255, 0.9);
        border-radius: 16px;
        padding: 0.5rem;
        box-shadow: 0 16px 36px rgba(0, 34, 64, 0.24);
    }

    #heroBanner.ued-hero-banner {
        min-height: 90vh; /* hoặc 108vh / calc(100vh - 60px) nếu muốn cao hơn nữa */
        display: flex;
        align-items: center;
        padding-top: 5rem;
        padding-bottom: 5rem;
    }

    .eduswap-showcase {
        position: relative;
        border-radius: 26px;
        background:
            radial-gradient(circle at 72% 42%, rgba(255, 255, 255, 0.88), rgba(226, 238, 250, 0.68) 55%, rgba(206, 225, 244, 0.58) 100%),
            linear-gradient(135deg, #f7fafd 0%, #e7f0f8 100%);
        border: 1px solid rgba(0, 62, 112, 0.11);
        box-shadow: 0 18px 42px -26px rgba(0, 52, 96, 0.32);
        overflow: hidden;
        padding: 2rem 1.75rem 1.5rem;
    }

    .es-copy-eyebrow {
        font-family: 'Playfair Display', Georgia, serif;
        font-style: italic;
        font-weight: 700;
        color: var(--ued-blue);
        font-size: 1.05rem;
        display: inline-block;
        margin-bottom: 0.35rem;
    }

    .es-copy-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-weight: 800;
        color: var(--ued-blue-dark);
        font-size: clamp(1.7rem, 3vw, 2.45rem);
        line-height: 1.12;
        margin-bottom: 0.65rem;
    }

    .es-copy-title span {
        color: var(--ued-blue);
        position: relative;
        display: inline-block;
    }

    .es-copy-title span::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 2px;
        height: 4px;
        border-radius: 999px;
        background: var(--ued-yellow);
        opacity: 0.9;
    }

    /* Cụm dụng cụ bay lơ lửng quây tụ gọn ở mục dưới */
    .es-cluster-visual {
        position: relative;
        width: 100%;
        height: clamp(290px, 31vw, 370px);
        perspective: 1100px;
    }

    .es-cluster-glow {
        position: absolute;
        inset: 14% 16%;
        border-radius: 50%;
        background: radial-gradient(ellipse, rgba(0, 91, 159, 0.16), rgba(245, 197, 24, 0.12) 55%, transparent 75%);
        filter: blur(14px);
        pointer-events: none;
    }

    .es-cluster-item {
        position: absolute;
        display: block;
        transform-style: preserve-3d;
        will-change: transform;
        transition: transform 0.25s ease, filter 0.25s ease;
    }

    .es-cluster-item img {
        display: block;
        width: 100%;
        height: auto;
        object-fit: contain;
        filter: drop-shadow(0 16px 18px rgba(0, 42, 82, 0.22));
        animation: esClusterFloat var(--es-dur, 5.2s) ease-in-out var(--es-delay, 0s) infinite;
        transition: transform 0.25s ease, filter 0.25s ease;
        user-select: none;
        -webkit-user-drag: none;
    }

    .es-cluster-item:hover {
        z-index: 6;
    }

    .es-cluster-item:hover img {
        transform: scale(1.07);
        filter: drop-shadow(0 22px 22px rgba(0, 42, 82, 0.3));
    }

    .es-item-backpack { width: 42%; left: 30%; top: 12%; z-index: 3; --es-dur: 6.4s; --es-delay: -0.6s; }
    .es-item-book { width: 29%; left: 12%; top: 14%; z-index: 4; --es-dur: 5.2s; --es-delay: -1.8s; }
    .es-item-calculator { width: 15%; left: 15%; top: 47%; z-index: 4; --es-dur: 4.8s; --es-delay: -1.2s; }
    .es-item-notebook { width: 17%; right: 14%; top: 20%; z-index: 4; --es-dur: 5.8s; --es-delay: -2.6s; }
    .es-item-pen { width: 10%; right: 27%; top: 8%; z-index: 5; --es-dur: 4.5s; --es-delay: -0.9s; }
    .es-item-ruler { width: 13%; left: 22%; bottom: 10%; z-index: 4; --es-dur: 5.1s; --es-delay: -2.2s; }
    .es-item-docs { width: 20%; right: 15%; bottom: 12%; z-index: 4; --es-dur: 6.0s; --es-delay: -1.5s; }

    @keyframes esClusterFloat {
        0%, 100% { translate: 0 0; rotate: 0deg; }
        50% { translate: 0 -11px; rotate: -1.8deg; }
    }

    /* Thanh 3 giá trị cốt lõi ở đáy */
    .es-value-strip {
        margin-top: 1.25rem;
        background: rgba(255, 255, 255, 0.84);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(0, 62, 112, 0.12);
        border-radius: 18px;
        box-shadow: 0 12px 28px -20px rgba(0, 52, 96, 0.35);
    }

    .es-value-btn {
        width: 100%;
        border: 0;
        background: transparent;
        padding: 0.85rem 1.1rem;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        text-align: left;
        color: #17191c;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .es-value-btn:hover,
    .es-value-btn.is-active {
        background: #ffffff;
        box-shadow: 0 6px 18px -12px rgba(0, 91, 159, 0.38);
    }

    .es-value-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 91, 159, 0.1);
        color: var(--ued-blue-dark);
        font-size: 1.05rem;
        line-height: 1;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .es-value-icon i {
        display: inline-block;
        line-height: 1;
        color: inherit;
    }

    .es-value-btn:hover .es-value-icon,
    .es-value-btn.is-active .es-value-icon {
        background: rgba(0, 91, 159, 0.16);
        color: var(--ued-blue);
    }

    @media (max-width: 991.98px) {
        .es-cluster-visual {
            height: 270px;
        }
        .es-item-backpack { width: 46%; left: 28%; top: 10%; }
        .es-item-book { width: 32%; left: 10%; top: 12%; }
    }

    @media (max-width: 575.98px) {
        .es-cluster-visual {
            height: 230px;
        }
        .es-item-backpack { width: 48%; left: 26%; top: 12%; }
        .es-item-book { width: 32%; left: 8%; top: 10%; }
        .es-item-calculator { width: 16%; left: 11%; top: 46%; }
        .es-item-notebook { width: 18%; right: 10%; top: 18%; }
        .es-item-ruler { width: 14%; left: 19%; bottom: 8%; }
        .es-item-docs { width: 21%; right: 11%; bottom: 10%; }
    }

    @media (prefers-reduced-motion: reduce) {
        .es-cluster-item,
        .es-cluster-item img {
            animation: none !important;
            transition: none !important;
        }
    }

    /* Chuyển đổi tự động cho Top tin yêu thích */
    .ued-auto-stage {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
    }

    .ued-auto-track {
        display: flex;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }

    .ued-auto-slide {
        flex: 0 0 100%;
        width: 100%;
    }

    /* Khung tổng trải rộng bằng thanh tin nổi bật, đồng bộ nền trắng/xanh nhạt */
    .ued-spotlight-box {
        background:
            radial-gradient(circle at 72% 42%, rgba(255, 255, 255, 0.9), rgba(232, 242, 251, 0.72) 58%, rgba(214, 231, 247, 0.62) 100%),
            linear-gradient(135deg, #f8fbfe 0%, #ebf3fa 100%);
        color: var(--ued-blue-dark);
        border-radius: 26px;
        border: 1px solid rgba(0, 62, 112, 0.11);
        box-shadow: 0 18px 42px -26px rgba(0, 52, 96, 0.32);
        padding: 1.5rem;
        width: 100%;
    }

    /* Bố cục 2 khối vuông vắn cân đối: bên trái ảnh tin đăng, bên phải nội dung */
    .ued-spotlight-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
        align-items: stretch;
    }

    .ued-square-panel {
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(0, 62, 112, 0.1);
        box-shadow: 0 10px 24px -18px rgba(0, 52, 96, 0.28);
        overflow: hidden;
        height: clamp(320px, 34vw, 430px);
    }

    .ued-square-media {
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(160deg, #ffffff 0%, #f1f6fb 100%);
    }

    .ued-square-media-link {
        width: 100%;
        height: 100%;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f6f9fc;
    }

    .ued-square-media-link img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .ued-square-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1rem;
    }

    .ued-spotlight-top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .ued-spotlight-category-pill {
        background: rgba(0, 91, 159, 0.09);
        color: var(--ued-blue-dark);
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.28rem 0.78rem;
        border: 1px solid rgba(0, 91, 159, 0.14);
        max-width: 100%;
    }

    .ued-spotlight-avatar-wrap {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        border: 2px solid rgba(0, 91, 159, 0.18);
        background: var(--ued-blue);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.88rem;
    }

    .ued-spotlight-avatar-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }

    .ued-card-avatar-wrap {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        background: #1d6fa5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.65rem;
    }

    .ued-card-avatar-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }

    .ued-spotlight-gold-badge {
        background: var(--ued-yellow);
        color: var(--ued-blue-dark);
        font-weight: 700;
        font-size: 0.8rem;
        border-radius: 999px;
        padding: 0.3rem 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        box-shadow: 0 4px 10px rgba(0, 34, 64, 0.08);
    }

    .ued-like-pill {
        background: #ffffff;
        color: var(--ued-blue-dark);
        border: 1px solid rgba(0, 62, 112, 0.16);
        border-radius: 999px;
        padding: 0.26rem 0.72rem;
        font-size: 0.82rem;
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
        background: #fff1f2;
        color: #e11d48;
        border-color: rgba(225, 29, 72, 0.28);
    }

    @media (max-width: 767.98px) {
        .ued-spotlight-box {
            padding: 1rem;
        }
        .ued-spotlight-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        .ued-square-panel {
            height: auto;
        }
        .ued-square-media {
            aspect-ratio: 1 / 1;
        }
        .ued-square-body {
            padding: 1.1rem;
        }
    }

    .ued-carousel-arrow {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(0, 91, 159, 0.22);
        background: rgba(255, 255, 255, 0.94);
        color: var(--ued-blue-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .ued-carousel-arrow:hover {
        background: var(--ued-blue);
        color: #ffffff;
    }

    .ued-slide-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        margin-top: 0.85rem;
    }

    .ued-slide-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        border: 0;
        padding: 0;
        background: rgba(0, 62, 112, 0.22);
        cursor: pointer;
        transition: width 0.25s ease, background-color 0.25s ease;
    }

    .ued-slide-dot.is-active {
        width: 24px;
        background: var(--ued-blue);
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

<section class="ued-hero-banner text-white" id="heroBanner">
    <div class="ued-hero-mesh" aria-hidden="true"></div>

    <div class="container position-relative py-3 text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: var(--ued-yellow); color: var(--ued-blue-dark); font-weight: 700;">
            EduLoop · Cổng trao đổi đồ dùng học tập UED
        </span>

        <h1 class="font-serif-display fw-bold lh-sm mb-3 mx-auto" style="font-size: clamp(2rem, 3.8vw, 3.1rem); max-width: 820px;">
            Sẻ chia giáo trình &amp; đồ dùng học tập <span style="color: var(--ued-yellow);">tiết kiệm, nhanh gọn</span>
        </h1>

        <p class="mb-4 mx-auto" style="color: rgba(255, 255, 255, 0.92); max-width: 660px;">
            Tìm giáo trình theo môn học, trao đổi hoặc tặng lại đồ dùng còn tốt ngay trong trường, lưu lại những tin yêu thích để theo dõi dễ dàng.
        </p>

        <form action="<?= base_url('home/search') ?>" method="GET" class="ued-search-glass text-dark mx-auto" style="max-width: 780px;">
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
                    <select name="danh_muc" class="form-select border-0 bg-light rounded-3" aria-label="Chọn danh mục">
                        <option value="">Tất cả danh mục</option>
                        <?php foreach ($categoryList as $cat): ?>
                            <option value="<?= (int)$cat['maDanhMuc'] ?>">
                                <?= e((string)$cat['tenDanhMuc']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-ued-yellow py-2 px-3">
                        Tìm
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="py-4" id="aboutEduLoop">
    <div class="container">
        <div class="eduswap-showcase">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <div class="es-copy-eyebrow">EduLoop – Share More, Learn More.</div>
                    <h2 class="es-copy-title">
                        Đồ Dùng Cũ,<br> Giá Trị Mới
                    </h2>
                    <p class="text-secondary mb-4" style="font-size: 0.94rem; max-width: 440px;">
                        Cùng nhau trao đổi, tái sử dụng giáo trình, tài liệu và dụng cụ học tập còn tốt để tiết kiệm chi phí và lan tỏa lối sống xanh mỗi học kỳ.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#latestPosts" class="btn btn-ued-blue">
                            Khám phá ngay <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="<?= base_url('post/create') ?>" class="btn btn-ued-outline">
                            Đăng đồ sẻ chia
                        </a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="es-cluster-visual" id="esClusterVisual" aria-label="">
                        <span class="es-cluster-glow" aria-hidden="true"></span>

                        <span class="es-cluster-item es-item-book" data-depth="14">
                            <img src="<?= asset_url('images/eduloop/open-book.png') ?>" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="es-cluster-item es-item-calculator" data-depth="22">
                            <img src="<?= asset_url('images/eduloop/calculator.png') ?>" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="es-cluster-item es-item-backpack" data-depth="18">
                            <img src="<?= asset_url('images/eduloop/backpack.png') ?>" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="es-cluster-item es-item-notebook" data-depth="16">
                            <img src="<?= asset_url('images/eduloop/notebook.png') ?>" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="es-cluster-item es-item-pen" data-depth="26">
                            <img src="<?= asset_url('images/eduloop/pen.png') ?>" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="es-cluster-item es-item-ruler" data-depth="20">
                            <img src="<?= asset_url('images/eduloop/thuoc.png') ?>" alt="" loading="lazy" decoding="async">
                        </span>
                        <span class="es-cluster-item es-item-docs" data-depth="15">
                            <img src="<?= asset_url('images/eduloop/in-tai-lieu.png') ?>" alt="" loading="lazy" decoding="async">
                        </span>
                    </div>
                </div>
            </div>

            <div class="es-value-strip px-2 py-1" id="esValueStrip">
                <div class="row g-1 row-cols-1 row-cols-md-3 align-items-center">
                    <div class="col">
                        <button type="button" class="es-value-btn is-active" data-group="reuse">
                            <span class="es-value-icon"><i class="bi bi-arrow-repeat"></i></span>
                            <span>
                                <strong class="d-block small fw-bold" style="color: var(--ued-blue-dark);">Tái sử dụng</strong>
                                <small class="text-secondary">Vì một tương lai xanh</small>
                            </span>
                        </button>
                    </div>
                    <div class="col">
                        <button type="button" class="es-value-btn" data-group="save">
                            <span class="es-value-icon"><i class="bi bi-shield-check"></i></span>
                            <span>
                                <strong class="d-block small fw-bold" style="color: var(--ued-blue-dark);">Tiết kiệm chi phí</strong>
                                <small class="text-secondary">Cho hành trình học tập</small>
                            </span>
                        </button>
                    </div>
                    <div class="col">
                        <button type="button" class="es-value-btn" data-group="community">
                            <span class="es-value-icon"><i class="bi bi-people-fill"></i></span>
                            <span>
                                <strong class="d-block small fw-bold" style="color: var(--ued-blue-dark);">Kết nối cộng đồng</strong>
                                <small class="text-secondary">Cùng chia sẻ, cùng phát triển</small>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4" data-csrf="<?= e($csrfToken) ?>">
    <div class="container">
        <div class="section-header-glass mb-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="small fw-semibold" style="color: var(--ued-blue-dark);">
                        <i class="bi bi-stars text-warning me-1"></i>
                        Top tin được yêu thích nhiều nhất
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="ued-carousel-arrow" id="topStripPrev" aria-label="Tin nổi bật trước">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="ued-carousel-arrow" id="topStripNext" aria-label="Tin nổi bật tiếp theo">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <?php if (!empty($featuredList)): ?>
            <div class="ued-auto-stage" id="featuredAutoStage">
                <div class="ued-auto-track" id="featuredAutoTrack">
                    <?php foreach ($featuredList as $idx => $item): ?>
                        <?php
                        $maTin = (int)$item['maTin'];
                        $soLuotLuu = (int)($item['soLuotLuu'] ?? 0);
                        $daLuu = !empty($item['daLuu']);
                        $nguoiDang = (string)($item['tenHienThi'] ?: $item['hoTen'] ?: 'Sinh viên UED');
                        $nhanTheLoai = (string)($item['tenMon'] ?: $item['tenDanhMuc'] ?: 'Học liệu UED');
                        $diaDiem = (string)($item['diaDiemGiaoDich'] ?: 'Khuôn viên UED');
                        $moTaNgan = mb_strimwidth(strip_tags((string)($item['moTa'] ?? '')), 0, 145, '...', 'UTF-8');
                        $anhTinUrl = $buildImgUrl($item['duongDan'] ?? null);
                        $avatarUrl = $buildAvatarUrl($item['anhDaiDien'] ?? null);
                        ?>
                        <div class="ued-auto-slide">
                            <div class="ued-spotlight-box">
                                <div class="ued-spotlight-grid">
                                    <div class="ued-square-panel ued-square-media">
                                        <a href="<?= base_url('home/detail/' . $maTin) ?>"
                                           class="ued-square-media-link"
                                           aria-label="<?= e((string)$item['tieuDe']) ?>">
                                            <img src="<?= e($anhTinUrl) ?>"
                                                 alt="<?= e((string)$item['tieuDe']) ?>"
                                                 loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>"
                                                 onerror="this.onerror=null;this.src='<?= $defaultSvg ?>';">
                                        </a>
                                    </div>

                                    <div class="ued-square-panel ued-square-body">
                                        <div>
                                            <div class="ued-spotlight-top-bar mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="ued-spotlight-gold-badge">
                                                        <i class="bi bi-lightning-charge-fill"></i>
                                                        #<?= $idx + 1 ?> Yêu thích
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
                                                <span class="ued-spotlight-category-pill text-truncate">
                                                    <?= e($nhanTheLoai) ?>
                                                </span>
                                            </div>

                                            <h2 class="h4 fw-bold mb-2" style="color: var(--ued-blue-dark);">
                                                <a href="<?= base_url('home/detail/' . $maTin) ?>" class="text-decoration-none" style="color: inherit;">
                                                    <?= e((string)$item['tieuDe']) ?>
                                                </a>
                                            </h2>

                                            <p class="small text-secondary mb-3" style="line-height: 1.6;">
                                                <?= e($moTaNgan !== '' ? $moTaNgan : 'Học liệu còn tốt, sẵn sàng trao đổi trực tiếp tại khuôn viên trường.') ?>
                                            </p>

                                            <div class="small text-secondary text-truncate">
                                                <i class="bi bi-geo-alt me-1" style="color: var(--ued-blue);"></i>
                                                <?= e($diaDiem) ?>
                                            </div>
                                        </div>

                                        <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                            <div class="d-flex align-items-center gap-2 min-w-0">
                                                <div class="ued-spotlight-avatar-wrap">
                                                    <?php if ($avatarUrl !== ''): ?>
                                                        <img src="<?= e($avatarUrl) ?>"
                                                             alt="<?= e($nguoiDang) ?>"
                                                             referrerpolicy="no-referrer"
                                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                        <span style="display:none;"><?= e($getInitials($nguoiDang)) ?></span>
                                                    <?php else: ?>
                                                        <span><?= e($getInitials($nguoiDang)) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-truncate">
                                                    <div class="fw-semibold small text-truncate" style="color: var(--ued-blue-dark);"><?= e($nguoiDang) ?></div>
                                                    <div class="small text-secondary text-truncate">Sinh viên UED</div>
                                                </div>
                                            </div>

                                            <a href="<?= base_url('home/detail/' . $maTin) ?>" class="btn btn-ued-yellow py-1 px-3 text-decoration-none flex-shrink-0">
                                                <?= e($formatPrice($item['hinhThuc'] ?? null, $item['gia'] ?? 0)) ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (count($featuredList) > 1): ?>
                <div class="ued-slide-dots" id="featuredSlideDots" aria-label="Chọn tin nổi bật">
                    <?php foreach ($featuredList as $idx => $_): ?>
                        <button type="button"
                                class="ued-slide-dot <?= $idx === 0 ? 'is-active' : '' ?>"
                                data-slide="<?= $idx ?>"
                                aria-label="Xem tin nổi bật thứ <?= $idx + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="ued-spotlight-box">
                <div class="text-center py-4">
                    <span class="ued-spotlight-gold-badge mb-3">Gợi ý nổi bật</span>
                    <h2 class="h4 fw-bold mb-2" style="color: var(--ued-blue-dark);">Chưa có tin nổi bật nào</h2>
                    <p class="small text-secondary mb-0">
                        Hãy đăng tin và bấm yêu thích các tin đăng để danh sách nổi bật tự động cập nhật.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="py-5 ued-latest-band" id="latestPosts" data-csrf="<?= e($csrfToken) ?>">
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

            <div class="d-flex flex-column gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap" id="typeFilter">
                    <span class="small fw-semibold text-secondary me-1">
                        <i class="bi bi-tags me-1"></i>Hình thức:
                    </span>
                    <button type="button" class="filter-chip active" data-type="all">Tất cả hình thức</button>
                    <button type="button" class="filter-chip" data-type="tang">Tặng</button>
                    <button type="button" class="filter-chip" data-type="trao_doi">Trao đổi</button>
                    <button type="button" class="filter-chip" data-type="ban">Bán</button>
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
                    $hinhThucRaw = strtolower(trim((string)($post['hinhThuc'] ?? 'trao_doi')));
                    if ($hinhThucRaw === 'trao-doi' || $hinhThucRaw === 'doi') {
                        $hinhThucRaw = 'trao_doi';
                    }
                    $badge = $formatBadge($hinhThucRaw);
                    $daLuu = !empty($post['daLuu']);
                    $soLuotLuu = (int)($post['soLuotLuu'] ?? 0);
                    $nguoiDangTin = (string)($post['tenHienThi'] ?: $post['hoTen'] ?: 'Sinh viên UED');
                    $avatarTinUrl = $buildAvatarUrl($post['anhDaiDien'] ?? null);
                    ?>
                    <div class="col item-col"
                         data-category="<?= (int)($post['maDanhMuc'] ?? 0) ?>"
                         data-type="<?= e($hinhThucRaw) ?>">
                        <div class="card-3d-wrapper">
                            <article class="item-card-3d">
                                <div class="item-card-media">
                                    <a href="<?= base_url('home/detail/' . $maTin) ?>" class="d-block w-100 h-100">
                                        <img src="<?= e($buildImgUrl($post['duongDan'] ?? null)) ?>"
                                             alt="<?= e((string)$post['tieuDe']) ?>"
                                             loading="lazy"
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
                                            <?= e($formatPrice($hinhThucRaw, $post['gia'] ?? 0)) ?>
                                        </span>
                                        <span class="d-inline-flex align-items-center gap-1 small text-secondary text-truncate" style="max-width: 125px;">
                                            <span class="ued-card-avatar-wrap">
                                                <?php if ($avatarTinUrl !== ''): ?>
                                                    <img src="<?= e($avatarTinUrl) ?>"
                                                         alt="<?= e($nguoiDangTin) ?>"
                                                         referrerpolicy="no-referrer"
                                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                    <span style="display:none;"><?= e($getInitials($nguoiDangTin)) ?></span>
                                                <?php else: ?>
                                                    <span><?= e($getInitials($nguoiDangTin)) ?></span>
                                                <?php endif; ?>
                                            </span>
                                            <span class="text-truncate"><?= e($nguoiDangTin) ?></span>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="empty-state-glass mt-4 d-none" id="filteredEmptyState">
                <i class="bi bi-funnel fs-2 text-secondary d-block mb-2"></i>
                <p class="text-secondary mb-3">Không có tin đăng nào khớp với bộ lọc hiện tại.</p>
                <button type="button" class="btn btn-ued-outline btn-sm" id="resetLatestFilters">
                    Đặt lại bộ lọc
                </button>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="py-4" id="rules">
    <div class="container">
        <div class="section-header-glass mb-4">
            <h2 class="h4 fw-bold mb-1" style="color: var(--ued-blue-dark);">Quy định trao đổi tại UED</h2>
            <p class="text-secondary small mb-0">Nguyên tắc chung giúp việc chia sẻ giáo trình và đồ dùng học tập minh bạch, an toàn</p>
        </div>

        <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-4">
            <div class="col">
                <div class="ued-rule-card">
                    <div class="ued-rule-icon"><i class="bi bi-clipboard-check"></i></div>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--ued-blue-dark);">1. Tình trạng đồ dùng trung thực</h3>
                    <p class="small text-secondary mb-0">Mô tả đúng mức độ còn mới, ghi chú, trang sách hoặc lỗi kỹ thuật (nếu có) trước khi đăng tin bán, trao đổi hoặc tặng.</p>
                </div>
            </div>
            <div class="col">
                <div class="ued-rule-card">
                    <div class="ued-rule-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--ued-blue-dark);">2. Giao nhận an toàn trong trường</h3>
                    <p class="small text-secondary mb-0">Ưu tiên hẹn gặp trực tiếp tại các khu vực công cộng trong khuôn viên UED như thư viện, giảng đường hoặc sảnh khoa vào giờ hành chính/giờ ra chơi.</p>
                </div>
            </div>
            <div class="col">
                <div class="ued-rule-card">
                    <div class="ued-rule-icon"><i class="bi bi-shield-exclamation"></i></div>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--ued-blue-dark);">3. Không đăng nội dung cấm</h3>
                    <p class="small text-secondary mb-0">Không đăng tài liệu vi phạm bản quyền có tính chất phát tán trái phép, hàng cấm, hàng giả hoặc thông tin sai lệch gây hiểu nhầm cho sinh viên.</p>
                </div>
            </div>
            <div class="col">
                <div class="ued-rule-card">
                    <div class="ued-rule-icon"><i class="bi bi-flag-fill"></i></div>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--ued-blue-dark);">4. Báo cáo vi phạm kịp thời</h3>
                    <p class="small text-secondary mb-0">Khi phát hiện tin đăng không đúng thực tế hoặc hành vi thiếu minh bạch, hãy gửi báo cáo trên trang chi tiết tin để ban quản trị kiểm tra và xử lý.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    window.APP_BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
    document.addEventListener('DOMContentLoaded', function () {
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const stage = document.getElementById('featuredAutoStage');
        const track = document.getElementById('featuredAutoTrack');
        const prevBtn = document.getElementById('topStripPrev');
        const nextBtn = document.getElementById('topStripNext');
        const dots = document.querySelectorAll('#featuredSlideDots .ued-slide-dot');

        if (stage && track) {
            const slideCount = track.children.length;
            let currentIndex = 0;
            let autoTimer = 0;

            const goToSlide = function (index, userAction = false) {
                if (slideCount <= 0) return;
                currentIndex = ((index % slideCount) + slideCount) % slideCount;
                track.style.transform = 'translate3d(-' + (currentIndex * 100) + '%, 0, 0)';
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('is-active', i === currentIndex);
                });
                if (userAction) {
                    restartAuto();
                }
            };

            const stopAuto = function () {
                if (autoTimer) {
                    clearInterval(autoTimer);
                    autoTimer = 0;
                }
            };

            const startAuto = function () {
                stopAuto();
                if (!reduced && slideCount > 1) {
                    autoTimer = window.setInterval(function () {
                        goToSlide(currentIndex + 1, false);
                    }, 4200);
                }
            };

            const restartAuto = function () {
                startAuto();
            };

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    goToSlide(currentIndex - 1, true);
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    goToSlide(currentIndex + 1, true);
                });
            }

            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    const idx = parseInt(dot.getAttribute('data-slide') || '0', 10);
                    goToSlide(idx, true);
                });
            });

            stage.addEventListener('pointerenter', stopAuto);
            stage.addEventListener('pointerleave', startAuto);
            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    stopAuto();
                } else {
                    startAuto();
                }
            });

            startAuto();
        }

        const chipButtons = document.querySelectorAll('#categoryFilter .filter-chip');
        const typeButtons = document.querySelectorAll('#typeFilter .filter-chip');
        const itemCols = document.querySelectorAll('#itemsGrid .item-col');
        const emptyFiltered = document.getElementById('filteredEmptyState');
        const resetFilterBtn = document.getElementById('resetLatestFilters');

        let activeCategory = 'all';
        let activeType = 'all';

        const applyLatestFilters = function () {
            chipButtons.forEach(function (btn) {
                btn.classList.toggle('active', (btn.getAttribute('data-filter') || 'all') === activeCategory);
            });
            typeButtons.forEach(function (btn) {
                btn.classList.toggle('active', (btn.getAttribute('data-type') || 'all') === activeType);
            });

            let visibleCount = 0;
            itemCols.forEach(function (col) {
                const colCat = col.getAttribute('data-category') || '';
                const colType = col.getAttribute('data-type') || '';
                const matchCat = (activeCategory === 'all' || colCat === activeCategory);
                const matchType = (activeType === 'all' || colType === activeType);
                const show = matchCat && matchType;
                col.style.display = show ? '' : 'none';
                if (show) {
                    visibleCount += 1;
                }
            });

            if (emptyFiltered) {
                emptyFiltered.classList.toggle('d-none', visibleCount > 0 || itemCols.length === 0);
            }
        };

        chipButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeCategory = btn.getAttribute('data-filter') || 'all';
                applyLatestFilters();
            });
        });

        typeButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeType = btn.getAttribute('data-type') || 'all';
                applyLatestFilters();
            });
        });

        if (resetFilterBtn) {
            resetFilterBtn.addEventListener('click', function () {
                activeCategory = 'all';
                activeType = 'all';
                applyLatestFilters();
            });
        }

        const clusterVisual = document.getElementById('esClusterVisual');
        if (!reduced && clusterVisual) {
            const clusterItems = clusterVisual.querySelectorAll('.es-cluster-item');
            let frame = 0;

            clusterVisual.addEventListener('pointermove', function (e) {
                const rect = clusterVisual.getBoundingClientRect();
                const nx = (e.clientX - rect.left) / Math.max(rect.width, 1) - 0.5;
                const ny = (e.clientY - rect.top) / Math.max(rect.height, 1) - 0.5;
                if (frame) cancelAnimationFrame(frame);
                frame = requestAnimationFrame(function () {
                    clusterItems.forEach(function (el) {
                        const depth = parseFloat(el.getAttribute('data-depth') || '14');
                        el.style.transform = 'translate3d(' + (-nx * depth).toFixed(1) + 'px, ' + (-ny * depth).toFixed(1) + 'px, 0)';
                    });
                });
            });

            clusterVisual.addEventListener('pointerleave', function () {
                if (frame) cancelAnimationFrame(frame);
                clusterItems.forEach(function (el) {
                    el.style.transform = 'translate3d(0, 0, 0)';
                });
            });
        }

        const valueBtns = document.querySelectorAll('#esValueStrip .es-value-btn');
        valueBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                valueBtns.forEach(function (b) {
                    b.classList.toggle('is-active', b === btn);
                });
            });
        });
    });
</script>
<script src="<?= asset_url('js/save-post.js') ?>"></script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
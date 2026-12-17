<?php
$pageTitle = 'Tin đã lưu - Cổng trao đổi đồ dùng học tập UED';
$csrfToken = Controller::csrfToken();
$savedList = $danhSachDaLuu ?? [];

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

$formatStatus = static function (?string $trangThai): array {
    return match ($trangThai) {
        'da_duyet' => ['label' => 'Đang hiển thị', 'class' => 'bg-success-subtle text-success'],
        'da_trao_doi' => ['label' => 'Đã trao đổi', 'class' => 'bg-secondary-subtle text-secondary'],
        default => ['label' => 'Tạm ẩn / Chờ duyệt', 'class' => 'bg-warning-subtle text-dark'],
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
    .ued-saved-avatar-wrap {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        background: #1d6fa5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.6rem;
    }

    .ued-saved-avatar-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }
</style>

<div class="py-5" style="background: #f4f7fb; min-height: 70vh;" data-csrf="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1" style="color: #00468c;">
                    <i class="bi bi-bookmark-heart-fill text-danger me-2"></i>Tin đã lưu của tôi
                </h1>
                <p class="text-secondary small mb-0">
                    Danh sách các tin đăng bạn đã bấm lưu để tiện theo dõi và liên hệ trao đổi.
                </p>
            </div>
            <a href="<?= BASE_URL ?>/" class="btn btn-outline-primary rounded-3 fw-semibold" style="border-color: #00468c; color: #00468c;">
                <i class="bi bi-arrow-left me-1"></i>Về trang chủ
            </a>
        </div>

        <?php if (empty($savedList)): ?>
            <div class="bg-white rounded-4 border p-5 text-center">
                <i class="bi bi-heart fs-1 text-secondary d-block mb-3"></i>
                <h2 class="h5 fw-bold text-dark mb-2">Bạn chưa lưu tin đăng nào</h2>
                <p class="text-secondary small mb-4">
                    Bấm biểu tượng trái tim trên tin nổi bật hoặc danh sách tin để lưu lại những món đồ bạn quan tâm.
                </p>
                <a href="<?= BASE_URL ?>/home/search" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold" style="background: #00468c; border-color: #00468c;">
                    Khám phá tin đăng ngay
                </a>
            </div>
        <?php else: ?>
            <div class="row g-3" id="savedPostsContainer">
                <?php foreach ($savedList as $item): ?>
                    <?php
                    $maTin = (int)$item['maTin'];
                    $status = $formatStatus($item['trangThai'] ?? null);
                    $nguoiDang = (string)($item['tenHienThi'] ?: $item['hoTen'] ?: 'Sinh viên');
                    $avatarUrl = $buildAvatarUrl($item['anhDaiDien'] ?? null);
                    ?>
                    <div class="col-12 js-saved-item" data-post-id="<?= $maTin ?>">
                        <div class="bg-white border rounded-4 p-3 shadow-sm">
                            <div class="row align-items-center g-3">
                                <div class="col-sm-3 col-md-2">
                                    <a href="<?= BASE_URL ?>/home/detail/<?= $maTin ?>" class="d-block rounded-3 overflow-hidden bg-light" style="aspect-ratio: 4/3;">
                                        <img src="<?= htmlspecialchars($buildImgUrl($item['duongDan'] ?? null), ENT_QUOTES, 'UTF-8') ?>"
                                             alt="<?= htmlspecialchars((string)$item['tieuDe'], ENT_QUOTES, 'UTF-8') ?>"
                                             class="w-100 h-100 object-fit-cover"
                                             onerror="this.onerror=null;this.src='<?= $defaultSvg ?>';">
                                    </a>
                                </div>

                                <div class="col-sm-6 col-md-7">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="badge rounded-pill <?= $status['class'] ?>">
                                            <?= htmlspecialchars($status['label'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <span class="fw-bold small" style="color: #00468c;">
                                            <?= htmlspecialchars($formatPrice($item['hinhThuc'] ?? null, $item['gia'] ?? 0), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <span class="small text-secondary">
                                            <i class="bi bi-heart-fill text-danger me-1"></i><?= (int)($item['soLuotLuu'] ?? 0) ?> lượt thích
                                        </span>
                                    </div>

                                    <h2 class="h6 fw-bold mb-1">
                                        <a href="<?= BASE_URL ?>/home/detail/<?= $maTin ?>" class="text-dark text-decoration-none">
                                            <?= htmlspecialchars((string)$item['tieuDe'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </h2>

                                    <div class="small text-secondary d-flex flex-wrap align-items-center gap-1">
                                        <span>Người đăng:</span>
                                        <span class="d-inline-flex align-items-center gap-1">
                                            <span class="ued-saved-avatar-wrap">
                                                <?php if ($avatarUrl !== ''): ?>
                                                    <img src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8') ?>"
                                                         alt="<?= htmlspecialchars($nguoiDang, ENT_QUOTES, 'UTF-8') ?>"
                                                         referrerpolicy="no-referrer"
                                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                    <span style="display:none;"><?= htmlspecialchars($getInitials($nguoiDang), ENT_QUOTES, 'UTF-8') ?></span>
                                                <?php else: ?>
                                                    <span><?= htmlspecialchars($getInitials($nguoiDang), ENT_QUOTES, 'UTF-8') ?></span>
                                                <?php endif; ?>
                                            </span>
                                            <strong><?= htmlspecialchars($nguoiDang, ENT_QUOTES, 'UTF-8') ?></strong>
                                        </span>
                                        <?php if (!empty($item['diaDiemGiaoDich'])): ?>
                                            <span class="mx-1">•</span>
                                            <span><i class="bi bi-geo-alt"></i> <?= htmlspecialchars((string)$item['diaDiemGiaoDich'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="col-sm-3 d-flex flex-sm-column align-items-end justify-content-end gap-2">
                                    <a href="<?= BASE_URL ?>/home/detail/<?= $maTin ?>" class="btn btn-sm btn-primary rounded-3 px-3 fw-semibold" style="background: #00468c; border-color: #00468c;">
                                        Xem chi tiết
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-3 px-3 js-toggle-save"
                                            data-post-id="<?= $maTin ?>"
                                            data-remove-card="1">
                                        <i class="bi bi-bookmark-x me-1"></i>Bỏ lưu
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="<?= asset_url('js/save-post.js') ?>"></script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
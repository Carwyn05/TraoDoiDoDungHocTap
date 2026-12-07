<?php
$pageTitle = 'Trang chủ — Cổng trao đổi học liệu UED';
require_once __DIR__ . '/../layouts/header.php';
$posts = $posts ?? [];
$categories = $categories ?? [];
$thongKe = $thongKe ?? ['tongTin' => count($posts), 'tongNguoiDung' => 0, 'tongGiaoDich' => 0];
$noiBat = $posts[0] ?? null;
$anhMacDinh = asset_url('images/default-item.svg');
?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-pill mb-4">
                    <span class="hero-pill-dot"></span>
                    <span>Đại học Đà Nẵng — Trường Đại học Sư phạm</span>
                </div>
                <h1 class="font-serif-display display-5 fw-bold mb-3 hero-title-shadow" style="color: var(--ued-blue-dark); line-height: 1.2;">
                    Tiếp nối tri thức,<br>tối ưu chi phí giảng đường.
                </h1>
                <p class="fs-6 fw-medium mb-4" style="max-width: 540px; color: #1E293B;">
                    Nền tảng luân chuyển giáo trình, máy tính khoa học, dụng cụ thí nghiệm và tài liệu chuyên ngành dành cho sinh viên UED.
                </p>

                <form action="<?= base_url('home/search') ?>" method="get" class="bento-filter-bar d-flex flex-column flex-sm-row gap-2 mb-4" style="max-width: 580px;">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0" style="color: var(--ued-blue);">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-0 shadow-none bg-transparent" placeholder="Tìm giáo trình Giải tích, máy tính Casio, sách CNTT...">
                    </div>
                    <button type="submit" class="btn btn-ued-yellow px-4 text-nowrap">Tìm kiếm</button>
                </form>

                <div class="stats-glass-strip">
                    <div>
                        <div class="fw-bold fs-4 lh-1" style="color: var(--ued-blue);"><?= (int)$thongKe['tongTin'] ?></div>
                        <div class="small text-secondary mt-1">Học liệu sẵn sàng</div>
                    </div>
                    <div class="vr" style="height: 32px;"></div>
                    <div>
                        <div class="fw-bold fs-4 lh-1" style="color: var(--ued-blue);"><?= (int)$thongKe['tongNguoiDung'] ?></div>
                        <div class="small text-secondary mt-1">Thành viên</div>
                    </div>
                    <div class="vr" style="height: 32px;"></div>
                    <div>
                        <div class="fw-bold fs-4 lh-1" style="color: var(--ued-blue);"><?= (int)$thongKe['tongGiaoDich'] ?></div>
                        <div class="small text-secondary mt-1">Lượt trao đổi</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="floating-stage d-flex align-items-center justify-content-center">
                    <div class="hero-card-main w-100">
                        <?php if ($noiBat): ?>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge px-3 py-2 rounded-pill fw-bold" style="background: var(--ued-yellow); color: var(--ued-blue-dark);">Nổi bật tuần này</span>
                                <span class="small text-white-50"><?= e($noiBat['tenDanhMuc'] ?? '') ?></span>
                            </div>
                            <h4 class="fw-semibold mb-2"><?= e($noiBat['tieuDe']) ?></h4>
                            <p class="small text-white-50 mb-4"><?= e(mb_strimwidth(strip_tags((string)($noiBat['moTa'] ?? '')), 0, 140, '…', 'UTF-8')) ?></p>
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top border-white border-opacity-15">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle" style="background: var(--ued-yellow); color: var(--ued-blue-dark);"><?= e(get_initials((string)($noiBat['hoTen'] ?? 'SV'))) ?></div>
                                    <div>
                                        <div class="small fw-medium text-white"><?= e($noiBat['hoTen'] ?? '') ?></div>
                                        <div class="text-white-50" style="font-size: 0.72rem;">Giao nhận: <?= e($noiBat['diaDiemGiaoDich'] ?? 'Thỏa thuận') ?></div>
                                    </div>
                                </div>
                                <span class="fw-bold" style="color: var(--ued-yellow);"><?= e(format_price_or_exchange((float)($noiBat['gia'] ?? 0), (string)($noiBat['hinhThuc'] ?? 'trao_doi'))) ?></span>
                            </div>
                        <?php else: ?>
                            <h4 class="fw-semibold mb-2">Chưa có học liệu nổi bật</h4>
                            <p class="small text-white-50 mb-0">Hãy là người đầu tiên đăng học liệu để chia sẻ với bạn bè cùng trường.</p>
                        <?php endif; ?>
                    </div>

                    <div class="hero-card-sub d-none d-sm-block">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: var(--ued-blue-light); color: var(--ued-blue);">
                                <i class="bi bi-arrow-left-right fs-5"></i>
                            </div>
                            <div>
                                <div class="small fw-bold" style="color: var(--ued-blue-dark);">Giao nhận trực tiếp</div>
                                <div class="text-secondary" style="font-size: 0.75rem;">Hẹn trao đổi ngay tại khuôn viên UED</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 section-header-glass">
            <div>
                <span class="item-category-tag d-block">Kho học liệu mới cập nhật</span>
                <h2 class="font-serif-display fw-bold mb-0 fs-3" style="color: var(--ued-blue-dark);">Bài đăng trao đổi mới nhất</h2>
            </div>

            <div class="d-flex flex-wrap gap-1" id="categoryFilter">
                <button class="filter-chip active" type="button" data-filter="all">Tất cả (<?= count($posts) ?>)</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-chip" type="button" data-filter="<?= (int)$cat['maDanhMuc'] ?>"><?= e($cat['tenDanhMuc']) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($posts): ?>
            <div class="row g-4" id="itemsGrid">
                <?php foreach ($posts as $post): ?>
                    <?php
                    $anh = !empty($post['duongDan']) ? base_url($post['duongDan']) : $anhMacDinh;
                    $linkChiTiet = base_url('home/detail/' . (int)$post['maTin']);
                    ?>
                    <div class="col-12 col-sm-6 col-lg-3 item-col" data-category="<?= (int)$post['maDanhMuc'] ?>">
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
                                            <span class="item-category-tag mb-0"><?= e($post['tenDanhMuc'] ?? '') ?></span>
                                            <span class="text-muted" style="font-size: 0.72rem;"><?= e(date('d/m/Y', strtotime((string)$post['ngayDang']))) ?></span>
                                        </div>
                                        <h3 class="item-title"><?= e($post['tieuDe']) ?></h3>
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
        <?php else: ?>
            <div class="empty-state-glass">
                <i class="bi bi-inbox fs-1" style="color: var(--ued-blue);"></i>
                <h4 class="mt-3 mb-2" style="color: var(--ued-blue-dark);">Chưa có học liệu nào</h4>
                <p class="text-secondary mb-3">Hãy đăng học liệu đầu tiên để chia sẻ với bạn bè.</p>
                <a href="<?= base_url('post/create') ?>" class="btn btn-ued-blue">Đăng học liệu</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
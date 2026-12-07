<?php
$pageTitle = 'Tin đã đăng của tôi — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';

$nhanTrangThai = [
    'cho_duyet' => ['Chờ duyệt', 'bg-warning text-dark'],
    'da_duyet' => ['Đang hiển thị', 'bg-success'],
    'da_trao_doi' => ['Đã trao đổi', 'bg-primary'],
    'tu_choi' => ['Bị từ chối', 'bg-danger'],
    'an' => ['Đang bị ẩn', 'bg-secondary'],
];
?>

<section class="py-5">
    <div class="container">
        <div class="section-header-glass p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Tin đã đăng của tôi</h1>
                    <p class="text-secondary small mb-0">Quản lý trạng thái duyệt, yêu cầu trao đổi và chỉnh sửa tin đăng của bạn</p>
                </div>
                <?php if ($coTheDang): ?>
                    <a href="<?= base_url('post/create') ?>" class="btn btn-ued-yellow fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i> Đăng tin mới
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($danhSachTin)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                    <p class="text-secondary mb-3">Bạn chưa đăng tin nào.</p>
                    <?php if ($coTheDang): ?>
                        <a href="<?= base_url('post/create') ?>" class="btn btn-ued-blue">Đăng tin đầu tiên</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($danhSachTin as $tin): ?>
                        <?php
                        $maTin = (int)$tin['maTin'];
                        $tt = $tin['trangThai'];
                        [$tenTT, $lopTT] = $nhanTrangThai[$tt] ?? [$tt, 'bg-secondary'];
                        $anh = !empty($tin['anhBia']) ? base_url($tin['anhBia']) : asset_url('images/default-item.svg');
                        $daChotGiaoDich = (int)($tin['soYeuCauChapNhan'] ?? 0) > 0;
                        $choPhepSua = $coTheSua && in_array($tt, ['cho_duyet', 'da_duyet', 'tu_choi'], true) && !$daChotGiaoDich;
                        $choPhepXoa = $coTheXoa && in_array($tt, ['cho_duyet', 'da_duyet', 'tu_choi', 'an'], true) && !$daChotGiaoDich;
                        ?>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                                <div class="card-body p-3 p-md-4">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-auto">
                                            <img src="<?= e($anh) ?>" alt="<?= e($tin['tieuDe']) ?>" class="rounded-3 object-fit-cover border" style="width: 96px; height: 96px;">
                                        </div>

                                        <div class="col">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                <span class="badge <?= $lopTT ?>"><?= e($tenTT) ?></span>
                                                <?php if ($daChotGiaoDich && $tt === 'da_duyet'): ?>
                                                    <span class="badge bg-info text-dark">Đang giao dịch</span>
                                                <?php endif; ?>
                                                <span class="fw-bold text-primary"><?= e(format_price_or_exchange((float)$tin['gia'], $tin['hinhThuc'])) ?></span>
                                                <?php if ((int)$tin['soYeuCauCho'] > 0): ?>
                                                    <span class="badge bg-warning-subtle text-dark border">
                                                        <i class="bi bi-chat-dots me-1"></i><?= (int)$tin['soYeuCauCho'] ?> yêu cầu chờ
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <h2 class="h6 fw-bold mb-1"><?= e($tin['tieuDe']) ?></h2>

                                            <div class="small text-secondary d-flex flex-wrap gap-3">
                                                <?php if (!empty($tin['tenDanhMuc'])): ?>
                                                    <span><i class="bi bi-tag me-1"></i><?= e($tin['tenDanhMuc']) ?></span>
                                                <?php endif; ?>
                                                <?php if (!empty($tin['tenMon'])): ?>
                                                    <span><i class="bi bi-book me-1"></i><?= e($tin['tenMon']) ?></span>
                                                <?php endif; ?>
                                                <span><i class="bi bi-clock me-1"></i><?= e(date('d/m/Y H:i', strtotime($tin['ngayDang']))) ?></span>
                                            </div>

                                            <?php if ($tt === 'tu_choi' && !empty($tin['lyDoTuChoi'])): ?>
                                                <div class="alert alert-danger py-1 px-2 small mt-2 mb-0">
                                                    <strong>Lý do từ chối:</strong> <?= e($tin['lyDoTuChoi']) ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($tt === 'an' && !empty($tin['lyDoAn'])): ?>
                                                <div class="alert alert-secondary py-1 px-2 small mt-2 mb-0">
                                                    <strong>Lý do ẩn tin:</strong> <?= e($tin['lyDoAn']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="col-12 col-md-auto d-flex flex-wrap gap-2 justify-content-md-end">
                                            <?php if ($choPhepSua): ?>
                                                <a href="<?= base_url('post/edit/' . $maTin) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil-square me-1"></i>Sửa
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($choPhepXoa): ?>
                                                <form method="post" action="<?= base_url('post/delete/' . $maTin) ?>" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa tin này?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash me-1"></i>Xóa
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
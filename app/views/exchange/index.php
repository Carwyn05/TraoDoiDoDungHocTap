<?php
$pageTitle = 'Yêu cầu trao đổi — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$anhMacDinh = asset_url('images/default-item.svg');

$nhanTT = [
    'cho_phan_hoi' => ['Chờ phản hồi', 'bg-warning text-dark'],
    'chap_nhan' => ['Đã chấp nhận', 'bg-success'],
    'tu_choi' => ['Đã từ chối', 'bg-danger'],
    'da_huy' => ['Đã hủy', 'bg-secondary'],
    'hoan_tat' => ['Hoàn tất giao dịch', 'bg-primary'],
];

$lichSuNhan = $lichSuNhan ?? [];
$lichSuGui  = $lichSuGui ?? [];
$tongLichSu = count($lichSuNhan) + count($lichSuGui);

$soChoNhan = count(array_filter($danhSachNhan, fn($r) => $r['trangThai'] === 'cho_phan_hoi'));
?>

<section class="py-5">
    <div class="container">
        <div class="section-header-glass p-4 p-md-5">
            <div class="mb-4">
                <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Quản lý yêu cầu trao đổi</h1>
                <p class="text-secondary small mb-0">Theo dõi đề nghị trao đổi đang xử lý và xem lại lịch sử giao dịch đã kết thúc</p>
            </div>

            <ul class="nav nav-pills gap-2 mb-4">
                <li class="nav-item">
                    <a class="nav-link <?= $tab === 'nhan' ? 'active' : 'bg-white text-dark border' ?>" href="<?= base_url('exchange?tab=nhan') ?>">
                        <i class="bi bi-inbox me-1"></i>Yêu cầu nhận được (<?= count($danhSachNhan) ?>)
                        <?php if ($soChoNhan > 0): ?>
                            <span class="badge bg-danger ms-1"><?= $soChoNhan ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $tab === 'gui' ? 'active' : 'bg-white text-dark border' ?>" href="<?= base_url('exchange?tab=gui') ?>">
                        <i class="bi bi-send me-1"></i>Yêu cầu đã gửi (<?= count($danhSachGui) ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $tab === 'lich_su' ? 'active' : 'bg-white text-dark border' ?>" href="<?= base_url('exchange?tab=lich_su') ?>">
                        <i class="bi bi-clock-history me-1"></i>Lịch sử (<?= $tongLichSu ?>)
                    </a>
                </li>
            </ul>

            <?php if ($tab === 'nhan'): ?>
                <?php if (empty($danhSachNhan)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                        <p class="text-secondary mb-0">Hiện không có yêu cầu trao đổi nào đang chờ xử lý trên tin của bạn.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($danhSachNhan as $yc): ?>
                            <?php
                            $maYC = (int)$yc['maYC'];
                            $tt = $yc['trangThai'];
                            $laTinBan = (($yc['hinhThuc'] ?? '') === 'ban');
                            [$tenTT, $lopTT] = $nhanTT[$tt] ?? [$tt, 'bg-secondary'];
                            $anh = !empty($yc['anhBia']) ? base_url($yc['anhBia']) : $anhMacDinh;
                            $moLienHe = ($tt === 'chap_nhan');
                            ?>
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4">
                                    <div class="card-body p-3 p-md-4">
                                        <div class="row g-3 align-items-start">
                                            <div class="col-auto">
                                                <img src="<?= e($anh) ?>" alt="<?= e($yc['tieuDe']) ?>" class="rounded-3 object-fit-cover border" style="width: 84px; height: 84px;" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                                            </div>
                                            <div class="col">
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                    <span class="badge <?= $lopTT ?>"><?= e($tenTT) ?></span>
                                                    <span class="fw-bold text-primary small"><?= e(format_price_or_exchange((float)$yc['gia'], (string)$yc['hinhThuc'])) ?></span>
                                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i><?= e(date('d/m/Y H:i', strtotime((string)$yc['ngayGui']))) ?></span>
                                                </div>

                                                <h2 class="h6 fw-bold mb-1">
                                                    <a href="<?= base_url('home/detail/' . (int)$yc['maTin']) ?>" class="text-decoration-none text-reset"><?= e($yc['tieuDe']) ?></a>
                                                </h2>

                                                <div class="small mb-2">
                                                    <strong>Người gửi đề nghị:</strong> <?= e($yc['tenNguoiGui']) ?>
                                                </div>

                                                <div class="bg-light rounded-3 p-2 px-3 small mb-2 border">
                                                    <i class="bi bi-chat-quote text-primary me-1"></i><?= e($yc['noiDung']) ?>
                                                </div>

                                                <?php if ($moLienHe): ?>
                                                    <div class="alert alert-success py-2 px-3 small mb-2">
                                                        <div class="fw-bold mb-1"><i class="bi bi-person-lines-fill me-1"></i>Thông tin liên hệ người nhận/mua:</div>
                                                        <div>Email: <strong><?= e($yc['emailNguoiGui']) ?></strong></div>
                                                        <div>Số điện thoại: <strong><?= !empty($yc['sdtNguoiGui']) ? e($yc['sdtNguoiGui']) : 'Chưa cập nhật SĐT' ?></strong></div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <div class="col-12 col-md-auto d-flex flex-column gap-2" style="min-width: 175px;">
                                                <?php if ($coQuyenXuLy && $tt === 'cho_phan_hoi'): ?>
                                                    <form method="post" action="<?= base_url('exchange/accept/' . $maYC) ?>">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-sm btn-success w-100" onclick="return confirm('Chấp nhận yêu cầu này và tự động từ chối các yêu cầu khác của tin này?');">
                                                            <i class="bi bi-check-lg me-1"></i>Chấp nhận
                                                        </button>
                                                    </form>
                                                    <button type="button" class="btn btn-sm btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalTuChoi<?= $maYC ?>">
                                                        <i class="bi bi-x-lg me-1"></i>Từ chối
                                                    </button>
                                                <?php endif; ?>

                                                <?php if ($tt === 'chap_nhan'): ?>
                                                    <?php if ($coQuyenXacNhanGD): ?>
                                                        <button type="button" class="btn btn-sm btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalHoanTat<?= $maYC ?>">
                                                            <i class="bi bi-bag-check me-1"></i><?= $laTinBan ? 'Đã nhận tiền & hoàn tất' : 'Xác nhận hoàn tất' ?>
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if ($coQuyenXuLy): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalTuChoi<?= $maYC ?>">
                                                            <i class="bi bi-x-circle me-1"></i>Hủy kèo này
                                                        </button>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modalTuChoi<?= $maYC ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form method="post" action="<?= base_url('exchange/reject/' . $maYC) ?>" class="modal-content">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title fs-6 fw-bold">
                                                <?= $tt === 'chap_nhan' ? 'Hủy giao dịch / kèo hẹn' : 'Từ chối yêu cầu trao đổi' ?>
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="form-label small fw-semibold">Lý do (tùy chọn)</label>
                                            <input type="text" class="form-control form-control-sm" name="ly_do" maxlength="255" placeholder="Ví dụ: Người mua không đến điểm hẹn, hoặc không khớp thời gian...">

                                            <?php if ($tt === 'chap_nhan'): ?>
                                                <div class="form-check mt-3">
                                                    <input class="form-check-input" type="checkbox" name="no_show" value="1" id="noShow<?= $maYC ?>" checked>
                                                    <label class="form-check-label small fw-semibold text-danger" for="noShow<?= $maYC ?>">
                                                        Người mua không đến / không phản hồi (giải phóng đơn &amp; giữ tin mở bán)
                                                    </label>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <?= $tt === 'chap_nhan' ? 'Xác nhận hủy kèo' : 'Xác nhận từ chối' ?>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <?php if ($tt === 'chap_nhan'): ?>
                                <div class="modal fade" id="modalHoanTat<?= $maYC ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form method="post" action="<?= base_url('exchange/complete/' . $maYC) ?>" class="modal-content">
                                            <?= csrf_field() ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title fs-6 fw-bold">
                                                    <?= $laTinBan ? 'Xác nhận đã nhận tiền mặt &amp; hoàn tất' : 'Xác nhận hoàn tất giao dịch' ?>
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                            </div>
                                            <div class="modal-body">
                                                <?php if ($laTinBan): ?>
                                                    <p class="small text-secondary mb-2">
                                                        Xác nhận bạn đã nhận đủ <strong><?= number_format((float)$yc['gia'], 0, ',', '.') ?> đ</strong> tiền mặt từ <strong><?= e($yc['tenNguoiGui']) ?></strong> cho tin <strong><?= e($yc['tieuDe']) ?></strong>?
                                                    </p>
                                                    <p class="small text-muted mb-0">
                                                        Sau khi xác nhận, trạng thái thanh toán chuyển sang <strong>Đã thanh toán</strong>, yêu cầu chuyển sang <strong>Hoàn tất</strong> và tin sẽ tự động rời khỏi trang chính.
                                                    </p>
                                                    <input type="hidden" name="phuong_thuc_tt" value="tien_mat">
                                                <?php else: ?>
                                                    <p class="small text-secondary mb-3">
                                                        Xác nhận bạn đã bàn giao xong <strong><?= e($yc['tieuDe']) ?></strong> cho <strong><?= e($yc['tenNguoiGui']) ?></strong>? Tin đăng sẽ chuyển sang trạng thái <strong>Đã trao đổi</strong>.
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Chưa xong</button>
                                                <button type="submit" class="btn btn-sm btn-primary">
                                                    <?= $laTinBan ? 'Đã nhận tiền &amp; hoàn tất' : 'Xác nhận hoàn tất' ?>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            <?php elseif ($tab === 'gui'): ?>
                <?php if (empty($danhSachGui)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-send fs-1 text-secondary d-block mb-2"></i>
                        <p class="text-secondary mb-3">Bạn không có yêu cầu trao đổi nào đang chờ xử lý.</p>
                        <a href="<?= base_url('home/search') ?>" class="btn btn-ued-blue">Khám phá học liệu</a>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($danhSachGui as $yc): ?>
                            <?php
                            $maYC = (int)$yc['maYC'];
                            $tt = $yc['trangThai'];
                            [$tenTT, $lopTT] = $nhanTT[$tt] ?? [$tt, 'bg-secondary'];
                            $anh = !empty($yc['anhBia']) ? base_url($yc['anhBia']) : $anhMacDinh;
                            $moLienHe = ($tt === 'chap_nhan');
                            ?>
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4">
                                    <div class="card-body p-3 p-md-4">
                                        <div class="row g-3 align-items-start">
                                            <div class="col-auto">
                                                <img src="<?= e($anh) ?>" alt="<?= e($yc['tieuDe']) ?>" class="rounded-3 object-fit-cover border" style="width: 84px; height: 84px;" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                                            </div>
                                            <div class="col">
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                    <span class="badge <?= $lopTT ?>"><?= e($tenTT) ?></span>
                                                    <span class="fw-bold text-primary small"><?= e(format_price_or_exchange((float)$yc['gia'], (string)$yc['hinhThuc'])) ?></span>
                                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i><?= e(date('d/m/Y H:i', strtotime((string)$yc['ngayGui']))) ?></span>
                                                </div>

                                                <h2 class="h6 fw-bold mb-1">
                                                    <a href="<?= base_url('home/detail/' . (int)$yc['maTin']) ?>" class="text-decoration-none text-reset"><?= e($yc['tieuDe']) ?></a>
                                                </h2>

                                                <div class="small text-secondary mb-2">
                                                    <strong>Người đăng:</strong> <?= e($yc['tenChuTin']) ?> • <strong>Địa điểm:</strong> <?= e($yc['diaDiemGiaoDich'] ?? 'Thỏa thuận') ?>
                                                </div>

                                                <div class="bg-light rounded-3 p-2 px-3 small mb-2 border">
                                                    <strong>Lời nhắn của bạn:</strong> <?= e($yc['noiDung']) ?>
                                                </div>

                                                <?php if ($moLienHe): ?>
                                                    <div class="alert alert-success py-2 px-3 small mb-2">
                                                        <div class="fw-bold mb-1"><i class="bi bi-person-lines-fill me-1"></i>Chủ tin đã đồng ý! Thông tin liên hệ người đăng:</div>
                                                        <div>Email: <strong><?= e($yc['emailChuTin']) ?></strong></div>
                                                        <div>Số điện thoại: <strong><?= !empty($yc['sdtChuTin']) ? e($yc['sdtChuTin']) : 'Chưa cập nhật SĐT' ?></strong></div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <div class="col-12 col-md-auto">
                                                <form method="post" action="<?= base_url('exchange/cancel/' . $maYC) ?>" onsubmit="return confirm('Bạn chắc chắn muốn hủy yêu cầu trao đổi này?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                        <i class="bi bi-x-circle me-1"></i>Hủy yêu cầu
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <?php if ($tongLichSu === 0): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-clock-history fs-1 text-secondary d-block mb-2"></i>
                        <p class="text-secondary mb-0">Chưa có giao dịch hoặc yêu cầu nào đã hoàn tất / bị hủy.</p>
                    </div>
                <?php else: ?>
                    <?php if (!empty($lichSuNhan)): ?>
                        <h2 class="h6 fw-bold text-secondary mb-3">Trên tin đăng của bạn (<?= count($lichSuNhan) ?>)</h2>
                        <div class="row g-3 mb-4">
                            <?php foreach ($lichSuNhan as $yc): ?>
                                <?php
                                $tt = $yc['trangThai'];
                                [$tenTT, $lopTT] = $nhanTT[$tt] ?? [$tt, 'bg-secondary'];
                                $anh = !empty($yc['anhBia']) ? base_url($yc['anhBia']) : $anhMacDinh;
                                ?>
                                <div class="col-12">
                                    <div class="card border-0 shadow-sm rounded-4 bg-light bg-opacity-75">
                                        <div class="card-body p-3 p-md-4">
                                            <div class="row g-3 align-items-start">
                                                <div class="col-auto">
                                                    <img src="<?= e($anh) ?>" alt="<?= e($yc['tieuDe']) ?>" class="rounded-3 object-fit-cover border" style="width: 72px; height: 72px;" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                                                </div>
                                                <div class="col">
                                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                        <span class="badge <?= $lopTT ?>"><?= e($tenTT) ?></span>
                                                        <span class="fw-bold text-primary small"><?= e(format_price_or_exchange((float)$yc['gia'], (string)$yc['hinhThuc'])) ?></span>
                                                        <span class="text-muted small"><i class="bi bi-clock me-1"></i><?= e(date('d/m/Y H:i', strtotime((string)$yc['ngayGui']))) ?></span>
                                                    </div>
                                                    <div class="fw-bold small mb-1"><?= e($yc['tieuDe']) ?></div>
                                                    <div class="small text-secondary mb-1"><strong>Người gửi đề nghị:</strong> <?= e($yc['tenNguoiGui']) ?></div>
                                                    <div class="small text-secondary mb-1"><?= e($yc['noiDung']) ?></div>
                                                    <?php if (!empty($yc['lyDoPhanHoi'])): ?>
                                                        <div class="text-danger small"><strong>Lý do:</strong> <?= e($yc['lyDoPhanHoi']) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($lichSuGui)): ?>
                        <h2 class="h6 fw-bold text-secondary mb-3">Yêu cầu bạn đã gửi (<?= count($lichSuGui) ?>)</h2>
                        <div class="row g-3">
                            <?php foreach ($lichSuGui as $yc): ?>
                                <?php
                                $tt = $yc['trangThai'];
                                [$tenTT, $lopTT] = $nhanTT[$tt] ?? [$tt, 'bg-secondary'];
                                $anh = !empty($yc['anhBia']) ? base_url($yc['anhBia']) : $anhMacDinh;
                                ?>
                                <div class="col-12">
                                    <div class="card border-0 shadow-sm rounded-4 bg-light bg-opacity-75">
                                        <div class="card-body p-3 p-md-4">
                                            <div class="row g-3 align-items-start">
                                                <div class="col-auto">
                                                    <img src="<?= e($anh) ?>" alt="<?= e($yc['tieuDe']) ?>" class="rounded-3 object-fit-cover border" style="width: 72px; height: 72px;" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                                                </div>
                                                <div class="col">
                                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                        <span class="badge <?= $lopTT ?>"><?= e($tenTT) ?></span>
                                                        <span class="fw-bold text-primary small"><?= e(format_price_or_exchange((float)$yc['gia'], (string)$yc['hinhThuc'])) ?></span>
                                                        <span class="text-muted small"><i class="bi bi-clock me-1"></i><?= e(date('d/m/Y H:i', strtotime((string)$yc['ngayGui']))) ?></span>
                                                    </div>
                                                    <div class="fw-bold small mb-1"><?= e($yc['tieuDe']) ?></div>
                                                    <div class="small text-secondary mb-1"><strong>Người đăng:</strong> <?= e($yc['tenChuTin']) ?></div>
                                                    <div class="small text-secondary mb-1"><strong>Lời nhắn của bạn:</strong> <?= e($yc['noiDung']) ?></div>
                                                    <?php if (!empty($yc['lyDoPhanHoi'])): ?>
                                                        <div class="text-danger small"><strong>Lý do:</strong> <?= e($yc['lyDoPhanHoi']) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.modal').forEach(function (modalEl) {
        if (modalEl.parentElement !== document.body) {
            document.body.appendChild(modalEl);
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
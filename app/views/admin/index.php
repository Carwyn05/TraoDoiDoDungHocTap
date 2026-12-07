<?php
$pageTitle = 'Quản trị nội dung — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
$anhMacDinh = asset_url('images/default-item.svg');

$nhanTin = [
    'cho_duyet' => ['Chờ duyệt', 'bg-warning text-dark'],
    'da_duyet' => ['Đang hiển thị', 'bg-success'],
    'da_trao_doi' => ['Đã trao đổi', 'bg-primary'],
    'tu_choi' => ['Từ chối', 'bg-danger'],
    'an' => ['Đang ẩn', 'bg-secondary'],
];

$nhanLoaiVP = [
    'spam' => 'Spam / Quảng cáo',
    'lua_dao' => 'Dấu hiệu lừa đảo',
    'noi_dung_khong_phu_hop' => 'Nội dung không phù hợp',
    'sai_su_that' => 'Thông tin sai sự thật',
    'khac' => 'Vi phạm khác',
];

$nhanTTBaoCao = [
    'cho_xu_ly' => ['Chờ xử lý', 'bg-warning text-dark'],
    'da_xu_ly' => ['Đã xử lý', 'bg-success'],
    'bi_tu_choi' => ['Bác bỏ báo cáo', 'bg-secondary'],
];
?>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php require_once __DIR__ . '/../layouts/admin_sidebar.php'; ?>

            <div class="col-lg-9">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div>
                            <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Bảng điều khiển Quản trị</h1>
                            <p class="text-secondary small mb-0">Kiểm duyệt tin đăng, xử lý báo cáo vi phạm, quản lý sinh viên và danh mục học liệu</p>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-lg-3">
                            <div class="bg-white rounded-4 p-3 border h-100">
                                <div class="small text-secondary">Tin chờ duyệt</div>
                                <div class="fs-3 fw-bold text-warning"><?= (int)$thongKe['choDuyet'] ?></div>
                                <div class="small text-muted">Tổng <?= (int)$thongKe['tongTin'] ?> tin đăng</div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="bg-white rounded-4 p-3 border h-100">
                                <div class="small text-secondary">Báo cáo chờ xử lý</div>
                                <div class="fs-3 fw-bold text-danger"><?= (int)$thongKe['bcChoXuLy'] ?></div>
                                <div class="small text-muted">Tổng <?= (int)$thongKe['tongBaoCao'] ?> báo cáo</div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="bg-white rounded-4 p-3 border h-100">
                                <div class="small text-secondary">Tài khoản hoạt động</div>
                                <div class="fs-3 fw-bold text-primary"><?= (int)$thongKe['hoatDong'] ?></div>
                                <div class="small text-muted">Đang khóa: <?= (int)$thongKe['biKhoa'] ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="bg-white rounded-4 p-3 border h-100">
                                <div class="small text-secondary">Giao dịch hoàn tất</div>
                                <div class="fs-3 fw-bold text-success"><?= (int)$thongKe['tongGiaoDich'] ?></div>
                                <div class="small text-muted">Giá trị: <?= number_format((float)$thongKe['tongGiaTri'], 0, ',', '.') ?> đ</div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-pills gap-2 mb-4">
                        <li class="nav-item">
                            <a class="nav-link <?= $tab === 'tin' ? 'active' : 'bg-white text-dark border' ?>" href="<?= base_url('adminPost?tab=tin') ?>">
                                <i class="bi bi-card-checklist me-1"></i>Tin đăng
                                <?php if ($thongKe['choDuyet'] > 0): ?><span class="badge bg-warning text-dark ms-1"><?= (int)$thongKe['choDuyet'] ?></span><?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $tab === 'bao_cao' ? 'active' : 'bg-white text-dark border' ?>" href="<?= base_url('adminPost?tab=bao_cao') ?>">
                                <i class="bi bi-flag me-1"></i>Báo cáo vi phạm
                                <?php if ($thongKe['bcChoXuLy'] > 0): ?><span class="badge bg-danger ms-1"><?= (int)$thongKe['bcChoXuLy'] ?></span><?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $tab === 'nguoi_dung' ? 'active' : 'bg-white text-dark border' ?>" href="<?= base_url('adminPost?tab=nguoi_dung') ?>">
                                <i class="bi bi-people me-1"></i>Người dùng
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $tab === 'danh_muc' ? 'active' : 'bg-white text-dark border' ?>" href="<?= base_url('adminPost?tab=danh_muc') ?>">
                                <i class="bi bi-tags me-1"></i>Danh mục &amp; Môn học
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $tab === 'thong_ke' ? 'active' : 'bg-white text-dark border' ?>" href="<?= base_url('adminPost?tab=thong_ke') ?>">
                                <i class="bi bi-bar-chart-line me-1"></i>Thống kê &amp; Giao dịch
                            </a>
                        </li>
                    </ul>

                    <?php if ($tab === 'tin'): ?>
                        <form method="get" action="<?= base_url('adminPost') ?>" class="row g-2 mb-3">
                            <input type="hidden" name="tab" value="tin">
                            <div class="col-md-5">
                                <input type="text" class="form-control form-control-sm" name="q_tin" placeholder="Tìm theo tiêu đề tin, tên hoặc email người đăng..." value="<?= e($tuKhoaTin) ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select form-select-sm" name="tt_tin">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="cho_duyet" <?= $locTrangThaiTin === 'cho_duyet' ? 'selected' : '' ?>>Chờ duyệt</option>
                                    <option value="da_duyet" <?= $locTrangThaiTin === 'da_duyet' ? 'selected' : '' ?>>Đang hiển thị</option>
                                    <option value="da_trao_doi" <?= $locTrangThaiTin === 'da_trao_doi' ? 'selected' : '' ?>>Đã trao đổi</option>
                                    <option value="an" <?= $locTrangThaiTin === 'an' ? 'selected' : '' ?>>Đang ẩn</option>
                                    <option value="tu_choi" <?= $locTrangThaiTin === 'tu_choi' ? 'selected' : '' ?>>Từ chối</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-sm btn-ued-blue">Lọc tin</button>
                                <a href="<?= base_url('adminPost?tab=tin') ?>" class="btn btn-sm btn-outline-secondary">Đặt lại</a>
                            </div>
                        </form>

                        <div class="table-responsive bg-white rounded-4 border">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Học liệu</th>
                                        <th>Người đăng</th>
                                        <th>Hình thức</th>
                                        <th>Trạng thái</th>
                                        <th class="text-end">Kiểm duyệt</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($danhSachTin)): ?>
                                        <tr><td colspan="5" class="text-center py-4 text-secondary">Không có tin đăng phù hợp.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($danhSachTin as $t): ?>
                                            <?php
                                            $maTin = (int)$t['maTin'];
                                            $tt = $t['trangThai'];
                                            [$tenTT, $lopTT] = $nhanTin[$tt] ?? [$tt, 'bg-secondary'];
                                            $anh = !empty($t['anhBia']) ? base_url($t['anhBia']) : $anhMacDinh;
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <img src="<?= e($anh) ?>" alt="" class="rounded border object-fit-cover" style="width: 48px; height: 48px;" onerror="this.onerror=null;this.src='<?= e($anhMacDinh) ?>'">
                                                        <div>
                                                            <a href="<?= base_url('home/detail/' . $maTin) ?>" class="fw-bold text-decoration-none text-dark d-block" target="_blank">#<?= $maTin ?> - <?= e($t['tieuDe']) ?></a>
                                                            <span class="text-muted"><?= e($t['tenDanhMuc'] ?? 'Khác') ?> • <?= e(date('d/m/Y H:i', strtotime((string)$t['ngayDang']))) ?></span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold"><?= e($t['tenNguoiDang']) ?></div>
                                                    <div class="text-muted"><?= e($t['emailNguoiDang']) ?></div>
                                                </td>
                                                <td><?= e(format_price_or_exchange((float)$t['gia'], (string)$t['hinhThuc'])) ?></td>
                                                <td>
                                                    <span class="badge <?= $lopTT ?>"><?= e($tenTT) ?></span>
                                                    <?php if ($tt === 'tu_choi' && !empty($t['lyDoTuChoi'])): ?>
                                                        <div class="text-danger mt-1"><?= e($t['lyDoTuChoi']) ?></div>
                                                    <?php elseif ($tt === 'an' && !empty($t['lyDoAn'])): ?>
                                                        <div class="text-secondary mt-1"><?= e($t['lyDoAn']) ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                                        <?php if (in_array($tt, ['cho_duyet', 'tu_choi', 'an'], true) && Controller::hasPermission('tin.kiem_duyet')): ?>
                                                            <form method="post" action="<?= base_url('adminPost/approvePost/' . $maTin) ?>">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-sm btn-success">Duyệt</button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <?php if ($tt === 'cho_duyet' && Controller::hasPermission('tin.kiem_duyet')): ?>
                                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalTuChoiTin<?= $maTin ?>">Từ chối</button>
                                                        <?php endif; ?>

                                                        <?php if ($tt === 'da_duyet' && Controller::hasPermission('tin.quan_ly')): ?>
                                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalAnTin<?= $maTin ?>">Ẩn tin</button>
                                                        <?php endif; ?>

                                                        <?php if (Controller::hasPermission('tin.quan_ly')): ?>
                                                            <form method="post" action="<?= base_url('adminPost/deletePost/' . $maTin) ?>" onsubmit="return confirm('Xóa vĩnh viễn tin #<?= $maTin ?> khỏi hệ thống?');">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php elseif ($tab === 'bao_cao'): ?>
                        <form method="get" action="<?= base_url('adminPost') ?>" class="row g-2 mb-3">
                            <input type="hidden" name="tab" value="bao_cao">
                            <div class="col-md-3">
                                <select class="form-select form-select-sm" name="tt_bc">
                                    <option value="">Tất cả trạng thái báo cáo</option>
                                    <option value="cho_xu_ly" <?= $locTrangThaiBC === 'cho_xu_ly' ? 'selected' : '' ?>>Chờ xử lý</option>
                                    <option value="da_xu_ly" <?= $locTrangThaiBC === 'da_xu_ly' ? 'selected' : '' ?>>Đã xử lý</option>
                                    <option value="bi_tu_choi" <?= $locTrangThaiBC === 'bi_tu_choi' ? 'selected' : '' ?>>Bác bỏ báo cáo</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-sm btn-ued-blue">Lọc</button>
                            </div>
                        </form>

                        <div class="table-responsive bg-white rounded-4 border">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Đối tượng bị báo cáo</th>
                                        <th>Loại &amp; Nội dung vi phạm</th>
                                        <th>Người báo cáo</th>
                                        <th>Trạng thái</th>
                                        <th class="text-end">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($danhSachBaoCao)): ?>
                                        <tr><td colspan="5" class="text-center py-4 text-secondary">Chưa có báo cáo vi phạm nào.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($danhSachBaoCao as $bc): ?>
                                            <?php
                                            $maBC = (int)$bc['maBC'];
                                            [$tenTT, $lopTT] = $nhanTTBaoCao[$bc['trangThai']] ?? [$bc['trangThai'], 'bg-secondary'];
                                            ?>
                                            <tr>
                                                <td>
                                                    <?php if ($bc['loaiDoiTuong'] === 'tin_dang'): ?>
                                                        <span class="badge bg-info-subtle text-info mb-1">Tin đăng #<?= (int)$bc['maTin'] ?></span>
                                                        <div><a href="<?= base_url('home/detail/' . (int)$bc['maTin']) ?>" target="_blank" class="fw-bold text-decoration-none"><?= e($bc['tieudeTin'] ?? $bc['tieuDeTin'] ?? 'Tin đã xóa') ?></a></div>
                                                    <?php else: ?>
                                                        <span class="badge bg-dark-subtle text-dark mb-1">Người dùng #<?= (int)$bc['maNguoiBi'] ?></span>
                                                        <div class="fw-bold"><?= e($bc['tenNguoiBi'] ?? '') ?></div>
                                                        <div class="text-muted"><?= e($bc['emailNguoiBi'] ?? '') ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-danger"><?= e($nhanLoaiVP[$bc['loaiViPham']] ?? $bc['loaiViPham']) ?></div>
                                                    <div><?= e($bc['noiDung']) ?></div>
                                                    <div class="text-muted"><?= e(date('d/m/Y H:i', strtotime((string)$bc['ngayGui']))) ?></div>
                                                </td>
                                                <td>
                                                    <div><?= e($bc['tenNguoiBaoCao']) ?></div>
                                                    <div class="text-muted"><?= e($bc['emailNguoiBaoCao']) ?></div>
                                                </td>
                                                <td>
                                                    <span class="badge <?= $lopTT ?>"><?= e($tenTT) ?></span>
                                                    <?php if (!empty($bc['ketQuaXuLy'])): ?>
                                                        <div class="mt-1 text-secondary"><?= e($bc['ketQuaXuLy']) ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <?php if ($bc['trangThai'] === 'cho_xu_ly' && Controller::hasPermission('bao_cao.xu_ly')): ?>
                                                        <button type="button" class="btn btn-sm btn-ued-blue" data-bs-toggle="modal" data-bs-target="#modalXuLyBC<?= $maBC ?>">Xử lý</button>
                                                    <?php else: ?>
                                                        <span class="text-muted">Đã đóng</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php elseif ($tab === 'nguoi_dung'): ?>
                        <form method="get" action="<?= base_url('adminPost') ?>" class="row g-2 mb-3">
                            <input type="hidden" name="tab" value="nguoi_dung">
                            <div class="col-md-5">
                                <input type="text" class="form-control form-control-sm" name="q_nd" placeholder="Tìm họ tên, email, số điện thoại..." value="<?= e($tuKhoaND) ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select form-select-sm" name="tt_nd">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="hoat_dong" <?= $locTrangThaiND === 'hoat_dong' ? 'selected' : '' ?>>Hoạt động</option>
                                    <option value="khoa" <?= $locTrangThaiND === 'khoa' ? 'selected' : '' ?>>Đang khóa</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-sm btn-ued-blue">Tra cứu</button>
                            </div>
                        </form>

                        <div class="table-responsive bg-white rounded-4 border">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sinh viên / Tài khoản</th>
                                        <th>Vai trò</th>
                                        <th>Số tin</th>
                                        <th>Trạng thái</th>
                                        <th class="text-end">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($danhSachNguoiDung as $nd): ?>
                                        <?php $idND = (int)$nd['maND']; ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?= e($nd['hoTen']) ?></div>
                                                <div class="text-muted"><?= e($nd['email']) ?><?= !empty($nd['sdt']) ? ' • ' . e($nd['sdt']) : '' ?></div>
                                            </td>
                                            <td><span class="badge bg-light text-dark border"><?= e($nd['tenVaiTro'] ?? $nd['vaiTro']) ?></span></td>
                                            <td><?= (int)$nd['soTinDang'] ?></td>
                                            <td>
                                                <?php if ($nd['trangThai'] === 'hoat_dong'): ?>
                                                    <span class="badge bg-success">Hoạt động</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Đang khóa</span>
                                                    <?php if (!empty($nd['lyDoKhoa'])): ?>
                                                        <div class="text-danger mt-1"><?= e($nd['lyDoKhoa']) ?></div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <?php if ($nd['vaiTro'] === 'sinh_vien'): ?>
                                                    <?php if ($nd['trangThai'] === 'hoat_dong' && Controller::hasPermission('nguoi_dung.khoa')): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalKhoaND<?= $idND ?>">Khóa tài khoản</button>
                                                    <?php elseif ($nd['trangThai'] === 'khoa' && Controller::hasPermission('nguoi_dung.mo_khoa')): ?>
                                                        <form method="post" action="<?= base_url('adminPost/unlockUser/' . $idND) ?>">
                                                            <?= csrf_field() ?>
                                                            <button type="submit" class="btn btn-sm btn-success">Mở khóa</button>
                                                        </form>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Quản trị</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php elseif ($tab === 'danh_muc'): ?>
                        <div class="row g-4">
                            <div class="col-lg-4">
                                <div class="bg-white rounded-4 border p-3 h-100">
                                    <h2 class="h6 fw-bold mb-3">Danh mục vật phẩm</h2>
                                    <form method="post" action="<?= base_url('adminPost/saveCatalog') ?>" class="mb-3">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="loai" value="them_danh_muc">
                                        <input type="text" class="form-control form-control-sm mb-2" name="ten_danh_muc" placeholder="Tên danh mục mới..." required>
                                        <input type="text" class="form-control form-control-sm mb-2" name="mo_ta" placeholder="Mô tả ngắn (tùy chọn)">
                                        <button type="submit" class="btn btn-sm btn-ued-blue w-100">Thêm danh mục</button>
                                    </form>
                                    <ul class="list-group list-group-flush small">
                                        <?php foreach ($danhMuc as $dm): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                <span><?= e($dm['tenDanhMuc']) ?></span>
                                                <form method="post" action="<?= base_url('adminPost/saveCatalog') ?>" onsubmit="return confirm('Xóa danh mục này?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="loai" value="xoa_danh_muc">
                                                    <input type="hidden" name="id" value="<?= (int)$dm['maDanhMuc'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0">Xóa</button>
                                                </form>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="bg-white rounded-4 border p-3 h-100">
                                    <h2 class="h6 fw-bold mb-3">Ngành đào tạo</h2>
                                    <form method="post" action="<?= base_url('adminPost/saveCatalog') ?>" class="mb-3">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="loai" value="them_nganh">
                                        <input type="text" class="form-control form-control-sm mb-2" name="ten_nganh" placeholder="Tên ngành học mới..." required>
                                        <button type="submit" class="btn btn-sm btn-ued-blue w-100">Thêm ngành</button>
                                    </form>
                                    <ul class="list-group list-group-flush small">
                                        <?php foreach ($nganh as $ng): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                <span><?= e($ng['tenNganh']) ?></span>
                                                <form method="post" action="<?= base_url('adminPost/saveCatalog') ?>" onsubmit="return confirm('Xóa ngành học này?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="loai" value="xoa_nganh">
                                                    <input type="hidden" name="id" value="<?= (int)$ng['maNganh'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0">Xóa</button>
                                                </form>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="bg-white rounded-4 border p-3 h-100">
                                    <h2 class="h6 fw-bold mb-3">Môn học</h2>
                                    <form method="post" action="<?= base_url('adminPost/saveCatalog') ?>" class="mb-3">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="loai" value="them_mon">
                                        <select class="form-select form-select-sm mb-2" name="ma_nganh" required>
                                            <option value="">-- Chọn ngành học --</option>
                                            <?php foreach ($nganh as $ng): ?>
                                                <option value="<?= (int)$ng['maNganh'] ?>"><?= e($ng['tenNganh']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="text" class="form-control form-control-sm mb-2" name="ten_mon" placeholder="Tên môn học mới..." required>
                                        <button type="submit" class="btn btn-sm btn-ued-blue w-100">Thêm môn học</button>
                                    </form>
                                    <ul class="list-group list-group-flush small" style="max-height: 360px; overflow-y: auto;">
                                        <?php foreach ($monHoc as $mh): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                <div>
                                                    <div class="fw-semibold"><?= e($mh['tenMon']) ?></div>
                                                    <div class="text-muted" style="font-size: 0.72rem;"><?= e($mh['tenNganh'] ?? '') ?></div>
                                                </div>
                                                <form method="post" action="<?= base_url('adminPost/saveCatalog') ?>" onsubmit="return confirm('Xóa môn học này?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="loai" value="xoa_mon">
                                                    <input type="hidden" name="id" value="<?= (int)$mh['maMon'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0">Xóa</button>
                                                </form>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    <?php else: ?>
                        <h2 class="h6 fw-bold mb-3">Lịch sử giao dịch toàn hệ thống (<?= count($danhSachGiaoDich) ?>)</h2>
                        <div class="table-responsive bg-white rounded-4 border">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mã GD</th>
                                        <th>Học liệu</th>
                                        <th>Người chuyển / bán</th>
                                        <th>Người nhận / mua</th>
                                        <th>Giá trị &amp; Hình thức</th>
                                        <th>Thời gian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($danhSachGiaoDich)): ?>
                                        <tr><td colspan="6" class="text-center py-4 text-secondary">Chưa có giao dịch nào được ghi nhận.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($danhSachGiaoDich as $gd): ?>
                                            <tr>
                                                <td>#<?= (int)$gd['maGD'] ?></td>
                                                <td><a href="<?= base_url('home/detail/' . (int)$gd['maTin']) ?>" target="_blank" class="fw-semibold text-decoration-none"><?= e($gd['tieuDe']) ?></a></td>
                                                <td><?= e($gd['tenNguoiBan']) ?></td>
                                                <td><?= e($gd['tenNguoiMua']) ?></td>
                                                <td>
                                                    <?php if ((float)$gd['soTien'] > 0): ?>
                                                        <strong><?= number_format((float)$gd['soTien'], 0, ',', '.') ?> đ</strong>
                                                        <span class="text-muted">(<?= $gd['phuongThucTT'] === 'chuyen_khoan' ? 'Chuyển khoản' : 'Tiền mặt' ?>)</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-info-subtle text-info">Trao đổi / Tặng</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= e(date('d/m/Y H:i', strtotime((string)$gd['ngayThanhToan']))) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($tab === 'tin' && !empty($danhSachTin)): ?>
    <?php foreach ($danhSachTin as $t): ?>
        <?php $maTin = (int)$t['maTin']; $tt = $t['trangThai']; ?>
        <?php if ($tt === 'cho_duyet' && Controller::hasPermission('tin.kiem_duyet')): ?>
            <div class="modal fade" id="modalTuChoiTin<?= $maTin ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="post" action="<?= base_url('adminPost/rejectPost/' . $maTin) ?>" class="modal-content">
                        <?= csrf_field() ?>
                        <div class="modal-header">
                            <h5 class="modal-title fs-6 fw-bold">Từ chối tin #<?= $maTin ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label small fw-semibold">Lý do từ chối <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="ly_do" maxlength="255" required placeholder="Ví dụ: Thiếu ảnh thật sản phẩm, thông tin không rõ ràng...">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-sm btn-danger">Xác nhận từ chối</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($tt === 'da_duyet' && Controller::hasPermission('tin.quan_ly')): ?>
            <div class="modal fade" id="modalAnTin<?= $maTin ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="post" action="<?= base_url('adminPost/hidePost/' . $maTin) ?>" class="modal-content">
                        <?= csrf_field() ?>
                        <div class="modal-header">
                            <h5 class="modal-title fs-6 fw-bold">Ẩn tin đăng #<?= $maTin ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label small fw-semibold">Lý do ẩn tin <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="ly_do" maxlength="255" required placeholder="Ví dụ: Vi phạm quy định đăng bài, nghi ngờ lừa đảo...">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-sm btn-secondary">Xác nhận ẩn</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php if ($tab === 'bao_cao' && !empty($danhSachBaoCao)): ?>
    <?php foreach ($danhSachBaoCao as $bc): ?>
        <?php $maBC = (int)$bc['maBC']; ?>
        <?php if ($bc['trangThai'] === 'cho_xu_ly' && Controller::hasPermission('bao_cao.xu_ly')): ?>
            <div class="modal fade" id="modalXuLyBC<?= $maBC ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="post" action="<?= base_url('adminPost/handleReport/' . $maBC) ?>" class="modal-content">
                        <?= csrf_field() ?>
                        <div class="modal-header">
                            <h5 class="modal-title fs-6 fw-bold">Xử lý báo cáo vi phạm #<?= $maBC ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Quyết định xử lý</label>
                                <select class="form-select form-select-sm" name="hanh_dong">
                                    <option value="da_xu_ly">Xác nhận có vi phạm (Đã xử lý)</option>
                                    <option value="bi_tu_choi">Không có vi phạm (Bác bỏ báo cáo)</option>
                                </select>
                            </div>
                            <?php if (!empty($bc['maTin'])): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="an_tin_vi_pham" value="1" id="anTinBC<?= $maBC ?>" checked>
                                    <label class="form-check-label small" for="anTinBC<?= $maBC ?>">Đồng thời ẩn tin đăng bị báo cáo (#<?= (int)$bc['maTin'] ?>)</label>
                                </div>
                            <?php endif; ?>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="khoa_tai_khoan_vi_pham" value="1" id="khoaNDBC<?= $maBC ?>">
                                <label class="form-check-label small text-danger" for="khoaNDBC<?= $maBC ?>">Đồng thời khóa tài khoản người vi phạm</label>
                            </div>
                            <div>
                                <label class="form-label small fw-semibold">Ghi chú kết quả xử lý <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-sm" name="ket_qua" rows="3" maxlength="255" required placeholder="Nhập kết luận xử lý..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                            <button type="submit" class="btn btn-sm btn-ued-blue">Lưu kết quả</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php if ($tab === 'nguoi_dung' && !empty($danhSachNguoiDung)): ?>
    <?php foreach ($danhSachNguoiDung as $nd): ?>
        <?php $idND = (int)$nd['maND']; ?>
        <?php if ($nd['vaiTro'] === 'sinh_vien' && $nd['trangThai'] === 'hoat_dong' && Controller::hasPermission('nguoi_dung.khoa')): ?>
            <div class="modal fade" id="modalKhoaND<?= $idND ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="post" action="<?= base_url('adminPost/lockUser/' . $idND) ?>" class="modal-content">
                        <?= csrf_field() ?>
                        <div class="modal-header">
                            <h5 class="modal-title fs-6 fw-bold">Khóa tài khoản: <?= e($nd['hoTen']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label small fw-semibold">Lý do khóa tài khoản <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="ly_do" maxlength="255" required placeholder="Nhập lý do vi phạm...">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-sm btn-danger">Xác nhận khóa</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
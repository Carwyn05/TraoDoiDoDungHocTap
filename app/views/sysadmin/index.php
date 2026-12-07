<?php
$pageTitle = 'Quản trị hệ thống — ' . Controller::getConfig('ten_website', 'Cổng trao đổi học liệu');
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php require_once __DIR__ . '/../layouts/admin_sidebar.php'; ?>

            <div class="col-lg-9">
                <div class="section-header-glass p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div>
                            <h1 class="font-serif-display fw-bold fs-3 mb-1" style="color: var(--ued-blue-dark);">Quản trị Hệ thống</h1>
                            <p class="text-secondary small mb-0">Giám sát nhật ký, phân quyền vai trò, cấu hình tham số và sao lưu cơ sở dữ liệu</p>
                        </div>
                    </div>

                    <?php if ($tab === 'tong_quan'): ?>
                        <div class="row g-3">
                            <div class="col-sm-6 col-xl-4">
                                <div class="bg-white rounded-4 p-3 border h-100">
                                    <div class="small text-secondary">Tổng tài khoản</div>
                                    <div class="fs-3 fw-bold text-primary"><?= (int)$thongKe['tongNguoiDung'] ?></div>
                                    <div class="small text-muted"><?= (int)$thongKe['tongVaiTro'] ?> vai trò • <?= (int)$thongKe['tongQuyen'] ?> quyền</div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-4">
                                <div class="bg-white rounded-4 p-3 border h-100">
                                    <div class="small text-secondary">Nhật ký hệ thống</div>
                                    <div class="fs-3 fw-bold text-dark"><?= (int)$thongKe['logHoatDong'] ?></div>
                                    <div class="small text-muted"><?= (int)$thongKe['logDangNhap'] ?> lượt đăng nhập/xuất</div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-4">
                                <div class="bg-white rounded-4 p-3 border h-100">
                                    <div class="small text-secondary">Bản sao lưu CSDL</div>
                                    <div class="fs-3 fw-bold text-success"><?= (int)$thongKe['soBanSaoLuu'] ?></div>
                                    <div class="small text-muted">Lưu trữ tại backups/</div>
                                </div>
                            </div>
                        </div>

                    <?php elseif ($tab === 'nhat_ky_hd'): ?>
                        <h2 class="h6 fw-bold mb-3">Nhật ký hoạt động hệ thống (Chỉ đọc)</h2>
                        <form method="get" action="<?= base_url('sysAdmin') ?>" class="row g-2 mb-3">
                            <input type="hidden" name="tab" value="nhat_ky_hd">
                            <div class="col-md-5">
                                <input type="text" class="form-control form-control-sm" name="q" placeholder="Tìm tài khoản, nội dung thao tác, IP..." value="<?= e($tuKhoa) ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control form-control-sm" name="loc" placeholder="Mã loại thao tác (vd: duyet_tin)..." value="<?= e($boLoc) ?>">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-sm btn-ued-blue">Lọc</button>
                                <a href="<?= base_url('sysAdmin?tab=nhat_ky_hd') ?>" class="btn btn-sm btn-outline-secondary">Đặt lại</a>
                            </div>
                        </form>
                        <div class="table-responsive bg-white rounded-4 border">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Thời gian</th>
                                        <th>Tài khoản</th>
                                        <th>Thao tác</th>
                                        <th>Nội dung</th>
                                        <th>IP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($nhatKyHD)): ?>
                                        <tr><td colspan="5" class="text-center py-4 text-secondary">Chưa có bản ghi nhật ký hoạt động.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($nhatKyHD as $log): ?>
                                            <tr>
                                                <td class="text-nowrap"><?= e(date('d/m/Y H:i:s', strtotime((string)$log['thoiGian']))) ?></td>
                                                <td>
                                                    <div class="fw-semibold"><?= e($log['tenTaiKhoan']) ?></div>
                                                    <span class="badge bg-light text-dark border"><?= e($log['vaiTro']) ?></span>
                                                </td>
                                                <td><code><?= e($log['loaiThaoTac']) ?></code></td>
                                                <td><?= e($log['noiDung']) ?></td>
                                                <td class="text-muted"><?= e($log['diaChiIP'] ?? '') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php elseif ($tab === 'nhat_ky_dn'): ?>
                        <h2 class="h6 fw-bold mb-3">Nhật ký đăng nhập / đăng xuất (Chỉ đọc)</h2>
                        <form method="get" action="<?= base_url('sysAdmin') ?>" class="row g-2 mb-3">
                            <input type="hidden" name="tab" value="nhat_ky_dn">
                            <div class="col-md-5">
                                <input type="text" class="form-control form-control-sm" name="q" placeholder="Tìm email, IP, lý do..." value="<?= e($tuKhoa) ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select form-select-sm" name="loc">
                                    <option value="">Tất cả kết quả</option>
                                    <option value="thanh_cong" <?= $boLoc === 'thanh_cong' ? 'selected' : '' ?>>Thành công</option>
                                    <option value="that_bai" <?= $boLoc === 'that_bai' ? 'selected' : '' ?>>Thất bại</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-sm btn-ued-blue">Lọc</button>
                                <a href="<?= base_url('sysAdmin?tab=nhat_ky_dn') ?>" class="btn btn-sm btn-outline-secondary">Đặt lại</a>
                            </div>
                        </form>
                        <div class="table-responsive bg-white rounded-4 border">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Thời gian</th>
                                        <th>Tài khoản</th>
                                        <th>Hành động</th>
                                        <th>Kết quả</th>
                                        <th>IP / Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($nhatKyDN)): ?>
                                        <tr><td colspan="5" class="text-center py-4 text-secondary">Chưa có dữ liệu nhật ký đăng nhập.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($nhatKyDN as $dn): ?>
                                            <tr>
                                                <td class="text-nowrap"><?= e(date('d/m/Y H:i:s', strtotime((string)$dn['thoiGian']))) ?></td>
                                                <td><?= e($dn['tenTaiKhoan']) ?></td>
                                                <td><?= $dn['hanhDong'] === 'dang_nhap' ? 'Đăng nhập' : 'Đăng xuất' ?> (<?= e($dn['phuongThuc']) ?>)</td>
                                                <td>
                                                    <?php if ($dn['ketQua'] === 'thanh_cong'): ?>
                                                        <span class="badge bg-success">Thành công</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Thất bại</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-muted"><?= e($dn['diaChiIP'] ?? '') ?> <?= !empty($dn['lyDo']) ? '— ' . e($dn['lyDo']) : '' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php elseif ($tab === 'phan_quyen'): ?>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h2 class="h6 fw-bold mb-0">Quản lý Vai trò &amp; Ma trận Phân quyền</h2>
                            <?php if (Controller::hasPermission('phan_quyen.vai_tro')): ?>
                                <button type="button" class="btn btn-sm btn-ued-blue" data-bs-toggle="modal" data-bs-target="#modalTaoVaiTro">
                                    <i class="bi bi-plus-lg me-1"></i>Thêm vai trò mới
                                </button>
                            <?php endif; ?>
                        </div>

                        <div class="accordion" id="accordionVaiTro">
                            <?php foreach ($danhSachVaiTro as $idx => $vt): ?>
                                <?php
                                $maVT = (int)$vt['maVaiTro'];
                                $quyenCuaVT = $quyenTheoVaiTro[$maVT] ?? [];
                                ?>
                                <div class="accordion-item rounded-3 mb-2 border overflow-hidden">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?> py-2 small fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVT<?= $maVT ?>">
                                            <span><?= e($vt['nhan']) ?> (<code><?= e($vt['tenVaiTro']) ?></code>)</span>
                                            <span class="badge bg-primary-subtle text-primary ms-2"><?= (int)$vt['soQuyen'] ?> quyền</span>
                                            <span class="badge bg-light text-dark border ms-1"><?= (int)$vt['soNguoiDung'] ?> tài khoản</span>
                                        </button>
                                    </h2>
                                    <div id="collapseVT<?= $maVT ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#accordionVaiTro">
                                        <div class="accordion-body bg-white small">
                                            <?php if (!empty($vt['moTa'])): ?>
                                                <p class="text-secondary mb-3"><?= e($vt['moTa']) ?></p>
                                            <?php endif; ?>

                                            <form method="post" action="<?= base_url('sysAdmin/saveRolePermissions/' . $maVT) ?>">
                                                <?= csrf_field() ?>
                                                <div class="row g-2 mb-3">
                                                    <?php foreach ($tatCaQuyen as $q): ?>
                                                        <?php $qId = (int)$q['maQuyen']; ?>
                                                        <div class="col-md-6">
                                                            <div class="form-check border rounded-2 p-2 ps-4 bg-light">
                                                                <input class="form-check-input" type="checkbox" name="quyen[]" value="<?= $qId ?>" id="q_<?= $maVT ?>_<?= $qId ?>" <?= in_array($qId, $quyenCuaVT, true) ? 'checked' : '' ?> <?= !Controller::hasPermission('phan_quyen.quyen') ? 'disabled' : '' ?>>
                                                                <label class="form-check-label d-block" for="q_<?= $maVT ?>_<?= $qId ?>">
                                                                    <span class="fw-semibold"><?= e($q['nhan']) ?></span>
                                                                    <span class="text-muted d-block" style="font-size: 0.72rem;"><?= e($q['nhomChucNang']) ?> • <code><?= e($q['tenQuyen']) ?></code></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <?php if (Controller::hasPermission('phan_quyen.quyen')): ?>
                                                        <button type="submit" class="btn btn-sm btn-ued-blue">Lưu quyền cho <?= e($vt['nhan']) ?></button>
                                                    <?php endif; ?>
                                                    <?php if ((int)$vt['laHeThong'] === 0 && (int)$vt['soNguoiDung'] === 0 && Controller::hasPermission('phan_quyen.vai_tro')): ?>
                                                        <button type="submit" form="formXoaVT<?= $maVT ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa vai trò này?');">Xóa vai trò</button>
                                                    <?php endif; ?>
                                                </div>
                                            </form>
                                            <?php if ((int)$vt['laHeThong'] === 0 && (int)$vt['soNguoiDung'] === 0 && Controller::hasPermission('phan_quyen.vai_tro')): ?>
                                                <form id="formXoaVT<?= $maVT ?>" method="post" action="<?= base_url('sysAdmin/deleteRole/' . $maVT) ?>" class="d-none">
                                                    <?= csrf_field() ?>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ($tab === 'gan_vai_tro'): ?>
                        <h2 class="h6 fw-bold mb-3">Gán vai trò cho tài khoản</h2>
                        <form method="get" action="<?= base_url('sysAdmin') ?>" class="row g-2 mb-3">
                            <input type="hidden" name="tab" value="gan_vai_tro">
                            <div class="col-md-5">
                                <input type="text" class="form-control form-control-sm" name="q" placeholder="Tìm họ tên hoặc email..." value="<?= e($tuKhoa) ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select form-select-sm" name="loc">
                                    <option value="">Tất cả vai trò</option>
                                    <?php foreach ($danhSachVaiTro as $vt): ?>
                                        <option value="<?= e($vt['tenVaiTro']) ?>" <?= $boLoc === $vt['tenVaiTro'] ? 'selected' : '' ?>><?= e($vt['nhan']) ?></option>
                                    <?php endforeach; ?>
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
                                        <th>Tài khoản</th>
                                        <th>Vai trò hiện tại</th>
                                        <th class="text-end">Thay đổi vai trò</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($danhSachTaiKhoan as $tk): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?= e($tk['hoTen']) ?></div>
                                                <div class="text-muted"><?= e($tk['email']) ?></div>
                                            </td>
                                            <td><span class="badge bg-primary-subtle text-primary"><?= e($tk['tenVaiTro'] ?? $tk['vaiTro']) ?></span></td>
                                            <td class="text-end">
                                                <form method="post" action="<?= base_url('sysAdmin/assignRole/' . (int)$tk['maND']) ?>" class="d-inline-flex gap-2 align-items-center">
                                                    <?= csrf_field() ?>
                                                    <select name="vai_tro" class="form-select form-select-sm" style="width: auto;">
                                                        <?php foreach ($danhSachVaiTro as $vt): ?>
                                                            <option value="<?= e($vt['tenVaiTro']) ?>" <?= $tk['vaiTro'] === $vt['tenVaiTro'] ? 'selected' : '' ?>><?= e($vt['nhan']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-ued-blue">Cập nhật</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php elseif ($tab === 'cau_hinh'): ?>
                        <h2 class="h6 fw-bold mb-3">Cấu hình tham số website</h2>
                        <form method="post" action="<?= base_url('sysAdmin/saveConfig') ?>" class="bg-white rounded-4 border p-4 small">
                            <?= csrf_field() ?>
                            <?php foreach ($danhSachCauHinh as $ch): ?>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold"><code><?= e($ch['khoa']) ?></code></label>
                                    <input type="text" class="form-control form-control-sm" name="cfg[<?= e($ch['khoa']) ?>]" value="<?= e($ch['giaTri']) ?>">
                                </div>
                            <?php endforeach; ?>

                            <div class="border-top pt-3 mt-4">
                                <div class="fw-bold mb-2">Thêm tham số cấu hình mới (tùy chọn)</div>
                                <div class="row g-2">
                                    <div class="col-md-5">
                                        <input type="text" class="form-control form-control-sm" name="khoa_moi" placeholder="Mã khóa (vd: so_tin_toi_da)">
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control form-control-sm" name="gia_tri_moi" placeholder="Giá trị tham số...">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-sm btn-ued-blue px-4">Lưu cấu hình</button>
                            </div>
                        </form>

                    <?php else: ?>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h2 class="h6 fw-bold mb-0">Sao lưu &amp; Phục hồi Cơ sở dữ liệu</h2>
                            <?php if (Controller::hasPermission('sao_luu.thuc_hien')): ?>
                                <form method="post" action="<?= base_url('sysAdmin/backupDatabase') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-ued-blue">
                                        <i class="bi bi-download me-1"></i>Tạo bản sao lưu ngay (.sql)
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="table-responsive bg-white rounded-4 border">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Thời gian</th>
                                        <th>Loại</th>
                                        <th>Tên tệp</th>
                                        <th>Dung lượng</th>
                                        <th>Trạng thái</th>
                                        <th class="text-end">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($lichSuSaoLuu)): ?>
                                        <tr><td colspan="6" class="text-center py-4 text-secondary">Chưa có lịch sử sao lưu hoặc phục hồi nào.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($lichSuSaoLuu as $sl): ?>
                                            <?php
                                            $fileTonTai = file_exists(rtrim((string)BACKUP_DIR, '/\\') . DIRECTORY_SEPARATOR . basename((string)$sl['tenFile']));
                                            ?>
                                            <tr>
                                                <td><?= e(date('d/m/Y H:i:s', strtotime((string)$sl['thoiGian']))) ?></td>
                                                <td><?= $sl['loai'] === 'sao_luu' ? 'Sao lưu' : 'Phục hồi' ?></td>
                                                <td><code><?= e($sl['tenFile']) ?></code></td>
                                                <td><?= number_format((int)$sl['kichThuoc'] / 1024, 1) ?> KB</td>
                                                <td>
                                                    <?php if ($sl['trangThai'] === 'thanh_cong'): ?>
                                                        <span class="badge bg-success">Thành công</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Thất bại</span>
                                                        <div class="text-danger mt-1"><?= e($sl['ghiChu']) ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <?php if ($sl['loai'] === 'sao_luu' && $sl['trangThai'] === 'thanh_cong' && Controller::hasPermission('sao_luu.phuc_hoi')): ?>
                                                        <?php if ($fileTonTai): ?>
                                                            <form method="post" action="<?= base_url('sysAdmin/restoreDatabase') ?>" onsubmit="return confirm('Phục hồi CSDL từ tệp <?= e($sl['tenFile']) ?>? Dữ liệu hiện tại sẽ được ghi đè!');">
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="ten_file" value="<?= e($sl['tenFile']) ?>">
                                                                <button type="submit" class="btn btn-sm btn-outline-warning">Phục hồi</button>
                                                            </form>
                                                        <?php else: ?>
                                                            <span class="text-muted">Không có tệp</span>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </td>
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

<?php if ($tab === 'phan_quyen' && Controller::hasPermission('phan_quyen.vai_tro')): ?>
    <div class="modal fade" id="modalTaoVaiTro" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="<?= base_url('sysAdmin/createRole') ?>" class="modal-content">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fs-6 fw-bold">Thêm vai trò mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mã vai trò (tiếng Việt không dấu) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="ten_vai_tro" maxlength="30" required placeholder="Ví dụ: cong_tac_vien">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tên hiển thị <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="nhan" maxlength="60" required placeholder="Ví dụ: Cộng tác viên kiểm duyệt">
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Mô tả</label>
                        <input type="text" class="form-control form-control-sm" name="mo_ta" maxlength="255" placeholder="Mô tả phạm vi nhiệm vụ...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-ued-blue">Tạo vai trò</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
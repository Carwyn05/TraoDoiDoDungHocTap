<?php
$tenWebChan = Controller::getConfig('ten_website', 'Trao đổi đồ dùng học tập');
$diaChiLH = Controller::getConfig('dia_chi_lien_he', '');
$emailLH = Controller::getConfig('email_lien_he', '');
$sdtLH = Controller::getConfig('sdt_lien_he', '');
if ($diaChiLH === '') {
    $diaChiLH = '459 Tôn Đức Thắng, phường Hòa Khánh, thành phố Đà Nẵng';
}
if ($emailLH === '') {
    $emailLH = 'UED@ued.udn.vn';
}
?>
    </main>

    <footer class="footer-ued">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-badge">UED</span>
                        <span class="fw-bold fs-5" style="color: var(--ued-yellow);">TRƯỜNG ĐẠI HỌC SƯ PHẠM - ĐHĐN</span>
                    </div>
                    <p class="small mb-2"><strong>Địa chỉ:</strong> <?= e($diaChiLH) ?>.</p>
                    <p class="small mb-3">
                        <strong>Liên hệ:</strong> <?= e($emailLH) ?><?= $sdtLH !== '' ? ' • ' . e($sdtLH) : '' ?>
                    </p>
                    <span class="badge px-3 py-2 rounded-pill fw-semibold" style="background: rgba(245, 197, 24, 0.16); color: var(--ued-yellow); border: 1px solid rgba(245, 197, 24, 0.35);">
                        <i class="bi bi-mortarboard me-1"></i> Dành cho sinh viên Trường Đại học Sư phạm
                    </span>
                </div>
                <div class="col-6 col-lg-2 offset-lg-1">
                    <h6 class="mb-3">Danh mục học liệu</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="<?= base_url('home/search?q=' . urlencode('Giáo trình')) ?>" class="footer-link">Giáo trình</a></li>
                        <li><a href="<?= base_url('home/search?q=' . urlencode('Dụng cụ')) ?>" class="footer-link">Dụng cụ học tập</a></li>
                        <li><a href="<?= base_url('home/search?q=' . urlencode('Tài liệu')) ?>" class="footer-link">Tài liệu</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="mb-3">Quy định trao đổi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="#" class="footer-link">Nguyên tắc cộng đồng</a></li>
                        <li><a href="#" class="footer-link">Điểm giao nhận tại trường</a></li>
                        <li><a href="#" class="footer-link">Báo cáo vi phạm</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h6 class="mb-3">Điểm hẹn UED</h6>
                    <p class="small mb-1">Sảnh Thư viện Trung tâm</p>
                    <p class="small mb-1">Khu Giảng đường A & B</p>
                    <p class="small text-white-50">Văn phòng Khoa Toán - Tin</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom-bar">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
                <span>Copyright <?= date('Y') ?> &copy; ĐỒ ÁN LẬP TRÌNH WEB — KHOA TOÁN TIN (UED)</span>
                <span class="mt-2 mt-md-0"><?= e($tenWebChan) ?></span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.item-card-3d').forEach((card) => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = ((y - centerY) / centerY) * -5;
                    const rotateY = ((x - centerX) / centerX) * 5;
                    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0px)';
                });
            });

            const filterButtons = document.querySelectorAll('#categoryFilter .filter-chip');
            const itemCols = document.querySelectorAll('#itemsGrid .item-col');

            filterButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    filterButtons.forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');
                    const filter = btn.getAttribute('data-filter');
                    itemCols.forEach((col) => {
                        col.style.display = (filter === 'all' || col.getAttribute('data-category') === filter) ? 'block' : 'none';
                    });
                });
            });
        });
    </script>
</body>
</html>
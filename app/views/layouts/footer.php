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
            <div class="row g-2 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="brand-badge">UED</span>
                        <span class="fw-bold" style="font-size: 0.85rem; color: var(--ued-yellow);">TRƯỜNG ĐẠI HỌC SƯ PHẠM - ĐHĐN</span>
                        <span class="badge px-2 py-0 rounded-pill fw-semibold" style="font-size: 0.7rem; background: rgba(245, 197, 24, 0.16); color: var(--ued-yellow); border: 1px solid rgba(245, 197, 24, 0.35);">
                            <i class="bi bi-mortarboard me-1"></i>SV UED
                        </span>
                    </div>
                    <div class="footer-meta">
                        <span><strong>ĐC:</strong> <?= e($diaChiLH) ?></span>
                        <span class="mx-1">•</span>
                        <span><strong>LH:</strong> <?= e($emailLH) ?><?= $sdtLH !== '' ? ' • ' . e($sdtLH) : '' ?></span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="d-flex flex-wrap justify-content-lg-end align-items-center column-gap-3 row-gap-1 footer-compact-links">
    <a href="<?= base_url('home/search?q=' . urlencode('Giáo trình')) ?>" class="footer-link">Giáo trình</a>
    <a href="<?= base_url('home/search?q=' . urlencode('Dụng cụ')) ?>" class="footer-link">Dụng cụ</a>
    <a href="<?= base_url('home/search?q=' . urlencode('Tài liệu')) ?>" class="footer-link">Tài liệu</a>
    <span class="text-white-50 mx-1">|</span>
    <a href="#" class="footer-link">Quy định</a>
    <a href="#" class="footer-link">Điểm giao nhận</a>
    <a href="#" class="footer-link">Báo cáo</a>
    <span class="text-white-50 mx-1 d-none d-sm-inline">|</span>
    <span class="footer-spot d-none d-sm-inline">Thư viện - Giảng đường - Khoa Toán & Tin</span>
</div>
                </div>
            </div>
        </div>
        <div class="footer-bottom-bar">
            <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center">
                <span>Copyright <?= date('Y') ?> &copy; ĐỒ ÁN LẬP TRÌNH WEB — KHOA TOÁN TIN (UED)</span>
                <span><?= e($tenWebChan) ?></span>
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
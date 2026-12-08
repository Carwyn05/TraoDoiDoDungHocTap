document.addEventListener('DOMContentLoaded', () => {
    const baseUrl = (window.APP_BASE_URL || '').replace(/\/+$/, '');

    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('.js-toggle-save');
        if (!btn) return;

        e.preventDefault();
        e.stopPropagation();

        if (btn.dataset.loading === '1') return;
        btn.dataset.loading = '1';

        const postId = btn.dataset.postId;
        const container = btn.closest('[data-csrf]');
        const csrfToken = container ? container.dataset.csrf : '';

        try {
            const formData = new URLSearchParams();
            formData.append('ma_tin', postId);
            if (csrfToken) {
                formData.append('csrf_token', csrfToken);
            }

            const res = await fetch(`${baseUrl}/post/toggleSave`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData.toString()
            });

            const data = await res.json();

            if (res.status === 401 || data?.requireLogin) {
                window.location.href = data?.loginUrl || `${baseUrl}/auth/login`;
                return;
            }

            if (!res.ok || !data || !data.ok) {
                if (data?.profileUrl) {
                    alert(data.message || 'Vui lòng hoàn thiện hồ sơ trước khi lưu tin.');
                    window.location.href = data.profileUrl;
                    return;
                }
                alert(data?.message || 'Không thể lưu tin lúc này.');
                return;
            }

            const isSaved = Boolean(data.daLuu);
            const count = Number(data.soLuotLuu ?? 0);

            document.querySelectorAll(`.js-toggle-save[data-post-id="${postId}"]`).forEach((el) => {
                el.classList.toggle('is-saved', isSaved);
                el.setAttribute('aria-pressed', isSaved ? 'true' : 'false');
                const icon = el.querySelector('i');
                if (icon) {
                    icon.className = isSaved ? 'bi bi-heart-fill' : 'bi bi-heart';
                }
                const insideCount = el.querySelector('.js-save-count');
                if (insideCount) {
                    insideCount.textContent = count;
                }
            });

            document.querySelectorAll('.item-card-3d').forEach((card) => {
                if (card.querySelector(`.js-toggle-save[data-post-id="${postId}"]`)) {
                    const cardCount = card.querySelector('.js-save-count');
                    if (cardCount) {
                        cardCount.textContent = count;
                    }
                }
            });
        } catch (err) {
            console.error('Lỗi lưu tin:', err);
        } finally {
            delete btn.dataset.loading;
        }
    });
});
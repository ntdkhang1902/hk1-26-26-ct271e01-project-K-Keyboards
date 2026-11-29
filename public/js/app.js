/* K Keyboards – tiện ích giao diện dùng chung */
(function () {
    'use strict';

    const wrap = document.getElementById('toastWrap');
    const ICONS = { success: 'bi-check-circle-fill', error: 'bi-exclamation-octagon-fill', info: 'bi-bell-fill' };

    function hide(el) {
        el.classList.add('hide');
        setTimeout(() => el.remove(), 300);
    }

    /** Hiển thị toast; nội dung gán bằng textContent để tránh XSS. */
    window.kkToast = function (message, type = 'info', link = null) {
        if (!wrap) return;
        const el = document.createElement('div');
        el.className = 'kk-toast ' + type;
        const icon = document.createElement('i');
        icon.className = 'bi ' + (ICONS[type] || ICONS.info);
        const body = document.createElement('div');
        body.className = 'flex-grow-1';
        body.textContent = message;
        if (link) {
            const a = document.createElement('a');
            a.href = link.url;
            a.className = 'd-block small fw-semibold mt-1';
            a.textContent = link.text + ' →';
            body.appendChild(a);
        }
        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'btn-close btn-sm';
        close.addEventListener('click', () => hide(el));
        el.append(icon, body, close);
        wrap.appendChild(el);
        setTimeout(() => hide(el), 7000);
    };

    document.querySelectorAll('[data-autohide]').forEach((el) => setTimeout(() => hide(el), 5000));
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-dismiss-toast]');
        if (btn) hide(btn.closest('.kk-toast'));
    });

    // Hỏi xác nhận trước khi gửi form nguy hiểm
    document.addEventListener('submit', (e) => {
        const msg = e.target.getAttribute('data-confirm');
        if (msg && !window.confirm(msg)) e.preventDefault();
    });

    // Nút tăng/giảm số lượng
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-qty]');
        if (!btn) return;
        const input = btn.closest('.kk-qty').querySelector('input');
        const min = parseInt(input.min || '1', 10);
        const max = parseInt(input.max || '99', 10);
        const next = Math.min(max, Math.max(min, (parseInt(input.value, 10) || min) + parseInt(btn.dataset.qty, 10)));
        if (next !== parseInt(input.value, 10)) {
            input.value = next;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });
    // Tự gửi form cập nhật giỏ hàng khi đổi số lượng
    document.querySelectorAll('[data-autosubmit]').forEach((form) => {
        let t;
        form.addEventListener('change', () => { clearTimeout(t); t = setTimeout(() => form.submit(), 450); });
    });

    // Xem trước ảnh trước khi upload
    document.querySelectorAll('[data-preview-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const target = document.querySelector(input.dataset.previewInput);
            const file = input.files && input.files[0];
            if (!target || !file) return;
            if (file.size > 2 * 1024 * 1024) {
                window.kkToast('Ảnh vượt quá 2 MB, vui lòng chọn ảnh nhỏ hơn.', 'error');
                input.value = '';
                return;
            }
            target.src = URL.createObjectURL(file);
            target.classList.remove('d-none');
        });
    });

    /* ---------- Server-Sent Events: cập nhật trạng thái đơn thời gian thực ---------- */
    const sseUrl = document.body.dataset.sseUrl;
    if (sseUrl && 'EventSource' in window) {
        const es = new EventSource(sseUrl);

        es.addEventListener('order-status', (e) => {
            const d = JSON.parse(e.data);
            window.kkToast('Đơn ' + d.code + ' đã chuyển sang "' + d.label + '"', 'info', { url: d.url, text: 'Xem đơn hàng' });
            document.querySelectorAll('[data-order-status="' + d.id + '"]').forEach((badge) => {
                badge.className = 'badge text-bg-' + d.color + ' kk-flash-status';
                badge.textContent = d.label;
            });
            document.dispatchEvent(new CustomEvent('kk:order-status', { detail: d }));
        });

        es.addEventListener('new-order', (e) => {
            const d = JSON.parse(e.data);
            window.kkToast('Đơn mới ' + d.code + ' từ ' + d.customer + ' – ' + d.total, 'success', { url: d.url, text: 'Xem & duyệt đơn' });
            const bell = document.getElementById('kkBellCount');
            if (bell) {
                bell.textContent = (parseInt(bell.textContent || '0', 10) + 1).toString();
                bell.classList.remove('d-none');
            }
            document.dispatchEvent(new CustomEvent('kk:new-order', { detail: d }));
        });

        window.addEventListener('beforeunload', () => es.close());
    }
})();

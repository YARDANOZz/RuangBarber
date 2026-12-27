(function () {
    'use strict';

    const body = document.body;
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            body.classList.toggle('rb-sidebar-open');
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function () {
            body.classList.remove('rb-sidebar-open');
        });
    }

    // Toast auto dismiss
    document.querySelectorAll('.rb-toast').forEach(function (toast) {
        function closeToast() {
            toast.classList.add('hide');
            setTimeout(function () {
                toast.remove();
            }, 320);
        }

        const closeBtn = toast.querySelector('[data-toast-close]');
        if (closeBtn) {
            closeBtn.addEventListener('click', closeToast);
        }

        setTimeout(closeToast, 5500);
    });

    // Global confirm modal for forms with [data-confirm]
    const confirmEl = document.getElementById('rbConfirmModal');
    if (confirmEl && window.bootstrap) {
        const modal = new bootstrap.Modal(confirmEl);
        const titleEl = document.getElementById('rbConfirmTitle');
        const messageEl = document.getElementById('rbConfirmMessage');
        const okBtn = document.getElementById('rbConfirmOk');
        let pendingForm = null;

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (form.dataset.confirmed === '1') {
                    return;
                }

                event.preventDefault();
                pendingForm = form;
                titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi';
                messageEl.textContent = form.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                okBtn.textContent = form.dataset.confirmButton || 'Ya, Lanjutkan';
                modal.show();
            });
        });

        okBtn.addEventListener('click', function () {
            if (!pendingForm) {
                return;
            }

            const form = pendingForm;
            pendingForm = null;
            form.dataset.confirmed = '1';
            modal.hide();
            HTMLFormElement.prototype.submit.call(form);
        });

        confirmEl.addEventListener('hidden.bs.modal', function () {
            pendingForm = null;
        });
    }

    // Password visibility toggle
    document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
        const target = document.querySelector(btn.dataset.passwordToggle);
        if (!target) {
            return;
        }

        btn.addEventListener('click', function () {
            const show = target.getAttribute('type') === 'password';
            target.setAttribute('type', show ? 'text' : 'password');
            btn.innerHTML = '<i class="bi ' + (show ? 'bi-eye-slash' : 'bi-eye') + '"></i>';
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
})();

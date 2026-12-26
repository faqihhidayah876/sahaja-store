document.addEventListener('alpine:init', () => {
    Alpine.store('confirm', {
        open: false,
        title: '',
        message: '',
        confirmText: 'Ya, Lanjutkan',
        cancelText: 'Batal',
        variant: 'danger',
        onConfirm: null,
        show(opts = {}) {
            this.title = opts.title ?? 'Konfirmasi';
            this.message = opts.message ?? '';
            this.confirmText = opts.confirmText ?? 'Ya, Lanjutkan';
            this.cancelText = opts.cancelText ?? 'Batal';
            this.variant = opts.variant ?? 'danger';
            this.onConfirm = opts.onConfirm ?? null;
            this.open = true;
        },
        confirm() {
            const cb = this.onConfirm;
            this.open = false;
            if (typeof cb === 'function') cb();
        },
        cancel() {
            this.open = false;
        },
    });

    Alpine.store('theme', {
        dark: document.documentElement.getAttribute('data-theme') === 'dark',
        toggle() {
            this.dark = !this.dark;
            const value = this.dark ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', value);
            try {
                localStorage.setItem('sahaja-theme', value);
            } catch (e) {}
        },
    });
});


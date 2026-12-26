document.addEventListener('alpine:init', () => {
    Alpine.data('appLauncher', () => ({
        open: false,
        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.$nextTick(() => {
                    const first = this.$refs.panel?.querySelector('[role="menuitem"]');
                    if (first) first.focus();
                });
            }
        },
        close(returnFocus = false) {
            if (!this.open) return;
            this.open = false;
            if (returnFocus) {
                this.$nextTick(() => {
                    this.$refs.trigger?.focus();
                });
            }
        },
    }));
});


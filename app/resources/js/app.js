import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('heroSlider', (count = 1, interval = 6000) => ({
    active: 0,
    count,
    paused: false,
    timer: null,

    init() {
        if (! window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this.start();
        }
    },

    destroy() {
        this.stop();
    },

    start() {
        if (this.count < 2 || this.paused) {
            return;
        }

        this.stop();
        this.timer = window.setInterval(() => this.next(), interval);
    },

    stop() {
        if (this.timer !== null) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    next() {
        this.active = (this.active + 1) % this.count;
    },

    prev() {
        this.active = (this.active - 1 + this.count) % this.count;
    },

    goTo(index) {
        this.active = ((index % this.count) + this.count) % this.count;
        this.stop();
        this.start();
    },

    pause() {
        this.paused = true;
        this.stop();
    },

    resume() {
        this.paused = false;
        this.start();
    },
}));

Alpine.data('galleryGrid', (items = [], initialFilter = 'Semua') => ({
    items: Array.isArray(items) ? items : [],
    filter: initialFilter,
    lightboxOpen: false,
    selected: null,
    lastFocused: null,

    get count() {
        if (this.filter === 'Semua') {
            return this.items.length;
        }

        return this.items.filter((item) => item === this.filter).length;
    },

    setFilter(filter) {
        this.filter = filter;
    },

    isVisible(category) {
        return this.filter === 'Semua' || this.filter === category;
    },

    open(item, event = null) {
        this.selected = item;
        this.lastFocused = event?.currentTarget ?? null;
        this.lightboxOpen = true;
        document.body.classList.add('overflow-hidden');

        this.$nextTick(() => {
            const dialog = this.$refs.dialog;
            const target = dialog?.querySelector('[data-autofocus]') ?? this.$refs.closeButton;
            target?.focus();
        });
    },

    close() {
        this.lightboxOpen = false;
        document.body.classList.remove('overflow-hidden');

        this.$nextTick(() => {
            this.lastFocused?.focus?.();
        });
    },
}));

Alpine.start();

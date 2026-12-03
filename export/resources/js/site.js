import Alpine from 'alpinejs';
import { markTableOfContents } from './table-of-contents';
import { loadEmbeds } from './embeds';
import { playAutoplayVideos } from './autoplay';

const storage = {
    get(key) {
        try {
            return localStorage.getItem(key);
        } catch {
            return null;
        }
    },
    set(key, value) {
        try {
            localStorage.setItem(key, value);
        } catch {}
    },
};

Alpine.store('theme', storage.get('theme') ?? 'system');

Alpine.data('themeToggle', () => ({
    get choice() {
        return Alpine.store('theme');
    },

    choose(choice) {
        Alpine.store('theme', choice);
        storage.set('theme', choice);

        if (choice === 'system') {
            delete document.documentElement.dataset.theme;
        } else {
            document.documentElement.dataset.theme = choice;
        }
    },
}));

Alpine.data('menu', () => ({
    open: false,

    toggle() {
        this.open ? this.close(true) : this.show();
    },

    show() {
        this.open = true;
        this.$nextTick(() => this.$refs.menu.querySelector('a, button')?.focus());
    },

    close(returnFocus = false) {
        if (! this.open) {
            return;
        }

        this.open = false;

        if (returnFocus) {
            this.$refs.toggle.focus();
        }
    },
}));

Alpine.data('searchDialog', () => ({
    show() {
        if (! this.$el.open) {
            this.$el.showModal();
        }

        this.$refs.input.focus();
    },
}));

window.Alpine = Alpine;
Alpine.start();

markTableOfContents();
loadEmbeds();
playAutoplayVideos();

export function loadEmbeds() {
    document.querySelectorAll('[data-embed]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            const frame = document.createElement('iframe');
            const url = new URL(link.dataset.embed);

            url.searchParams.set('autoplay', '1');

            frame.src = url.toString();
            frame.title = link.dataset.embedTitle;
            frame.allow = 'autoplay; fullscreen; picture-in-picture';
            frame.allowFullscreen = true;
            frame.className = 'absolute inset-0 size-full';

            link.replaceWith(frame);
            frame.focus();
        }, { once: true });
    });
}

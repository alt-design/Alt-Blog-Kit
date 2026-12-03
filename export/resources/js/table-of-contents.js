export function markTableOfContents() {
    const links = [...document.querySelectorAll('[data-toc-link]')];

    const headings = links
        .map((link) => document.getElementById(decodeURIComponent(link.hash.slice(1))))
        .filter(Boolean);

    if (! headings.length) {
        return;
    }

    let current = null;
    let queued = false;

    const mark = () => {
        queued = false;

        const atBottom = innerHeight + scrollY >= document.documentElement.scrollHeight - 2;
        const passed = headings.filter((heading) => heading.getBoundingClientRect().top < innerHeight * 0.3);
        const next = atBottom ? headings.at(-1) : passed.at(-1) ?? headings[0];

        if (next === current) {
            return;
        }

        current = next;

        links.forEach((link) => {
            if (decodeURIComponent(link.hash.slice(1)) === current.id) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    addEventListener('scroll', () => {
        if (! queued) {
            queued = true;
            requestAnimationFrame(mark);
        }
    }, { passive: true });

    mark();
}

export function playAutoplayVideos() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    document.querySelectorAll('video[data-autoplay]').forEach((video) => {
        video.play().catch(() => {});
    });
}

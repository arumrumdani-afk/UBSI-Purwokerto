// Only prepare elements below the viewport; never hide content already on screen.
export function initLandingMotion() {
    const page = document.querySelector('.landing-page');
    if (!page || !window.matchMedia || !Element.prototype.animate || !('IntersectionObserver' in window)) return;

    const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
    // Anchor navigation and restored scroll positions must show settled content immediately.
    if (preference.matches || location.hash || window.scrollY > 0 || document.hidden) return;

    const pending = new Set();
    const running = new Map();
    let observer;

    const show = (element) => {
        observer.unobserve(element);
        pending.delete(element);
        element.classList.remove('motion-pending');
        running.get(element)?.cancel();
        running.delete(element);
    };

    const settle = () => {
        observer.disconnect();
        for (const element of pending) show(element);
        for (const element of running.keys()) show(element);
    };

    observer = new IntersectionObserver((entries) => {
        for (const {target, isIntersecting} of entries) {
            if (!isIntersecting) continue;
            observer.unobserve(target);
            pending.delete(target);

            if (preference.matches || document.hidden || target.contains(document.activeElement)) {
                show(target);
                continue;
            }

            try {
                // Opacity is independent of hover transforms. No movement, delays or final snap.
                const animation = target.animate([{opacity: 0.85}, {opacity: 1}], {
                    duration: 320,
                    easing: 'ease-out',
                    fill: 'none',
                });
                running.set(target, animation);
                const release = () => {
                    if (running.get(target) === animation) running.delete(target);
                };
                animation.addEventListener('finish', release, {once: true});
                animation.addEventListener('cancel', release, {once: true});
            } catch {
                // A browser that cannot start an effect must still show the content.
                running.delete(target);
            } finally {
                target.classList.remove('motion-pending');
            }
        }
    }, {threshold: 0, rootMargin: '0px 0px 48px 0px'});

    const selector = '.campus-benefit-card, .intro-photo, main .program-card, .facility-tile, .story-card, .cta-inner';
    // Read geometry as a batch before changing styles.
    const candidates = [...page.querySelectorAll(selector)].filter((element) => {
        const bounds = element.getBoundingClientRect();
        return bounds.top >= window.innerHeight + 32 && bounds.height > 0;
    });
    for (const element of candidates) {
        pending.add(element);
        element.classList.add('motion-pending');
        observer.observe(element);
    }

    page.addEventListener('focusin', ({target}) => {
        for (const element of pending) if (element.contains(target)) show(element);
        for (const element of running.keys()) if (element.contains(target)) show(element);
    });
    preference.addEventListener('change', () => {
        if (preference.matches) settle();
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) settle();
    });
    window.addEventListener('hashchange', settle);
    window.addEventListener('pagehide', settle);
    window.addEventListener('beforeprint', settle);
    window.addEventListener('pageshow', (event) => {
        if (event.persisted || window.scrollY > 0 || location.hash) settle();
    });
}

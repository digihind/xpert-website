/**
 * Homepage / site motion: scroll reveals + in-view counters.
 */
function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function initScrollReveals() {
    const nodes = document.querySelectorAll('.reveal');
    if (!nodes.length) return;

    if (prefersReducedMotion()) {
        nodes.forEach((el) => el.classList.add('is-in'));
        return;
    }

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-in');
                io.unobserve(entry.target);
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -4% 0px' },
    );

    nodes.forEach((el) => io.observe(el));

    // Failsafe: never leave content invisible if observer misses
    window.setTimeout(() => {
        nodes.forEach((el) => {
            if (!el.classList.contains('is-in')) el.classList.add('is-in');
        });
    }, 1800);
}

function initInViewCounters() {
    document.querySelectorAll('[data-counter-section]').forEach((section) => {
        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    section.dispatchEvent(new CustomEvent('xpert:count', { bubbles: true }));
                    io.unobserve(section);
                });
            },
            { threshold: 0.35 },
        );
        io.observe(section);
    });
}

function bootMotion() {
    initScrollReveals();
    initInViewCounters();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootMotion);
} else {
    bootMotion();
}

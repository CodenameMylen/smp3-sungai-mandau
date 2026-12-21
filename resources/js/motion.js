const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const initScrollProgress = () => {
    const bar = document.getElementById('mg-scroll-progress');
    if (!bar) return;

    let ticking = false;
    const update = () => {
        const doc = document.documentElement;
        const max = Math.max(doc.scrollHeight - window.innerHeight, 1);
        const progress = Math.min(Math.max(window.scrollY / max, 0), 1);
        bar.style.transform = `scaleX(${progress.toFixed(4)})`;

        const header = document.querySelector('[data-mg-header]');
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 18);
        }
        ticking = false;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        },
        { passive: true }
    );
    update();
};

const animateCounter = (el) => {
    if (el.dataset.mgCounted === '1') return;
    el.dataset.mgCounted = '1';

    const raw = (el.dataset.mgCounter || el.textContent || '0').trim();
    const target = parseInt(raw.replace(/[^\d]/g, ''), 10);
    if (Number.isNaN(target) || target <= 0) {
        return;
    }

    if (prefersReducedMotion()) {
        el.textContent = target.toLocaleString('id-ID');
        return;
    }

    const duration = Math.min(1400, Math.max(700, target * 12));
    const start = performance.now();

    const step = (now) => {
        const t = Math.min((now - start) / duration, 1);
        const eased = t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
        const current = Math.round(target * eased);
        el.textContent = current.toLocaleString('id-ID');
        if (t < 1) {
            window.requestAnimationFrame(step);
        }
    };

    window.requestAnimationFrame(step);
};

const initRevealObserver = () => {
    const revealEls = Array.from(document.querySelectorAll('[data-mg-reveal]'));
    const counterEls = Array.from(document.querySelectorAll('[data-mg-counter]'));

    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
        counterEls.forEach(animateCounter);
        return;
    }

    document.querySelectorAll('[data-mg-stagger]').forEach((container) => {
        const step = Number(container.dataset.mgStagger) || 70;
        container.querySelectorAll('[data-mg-reveal]').forEach((child, idx) => {
            if (!child.style.getPropertyValue('--mg-delay')) {
                child.style.setProperty('--mg-delay', `${Math.min(idx * step, 560)}ms`);
            }
        });
    });

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                el.classList.add('is-visible');
                if (el.hasAttribute('data-mg-counter')) {
                    animateCounter(el);
                }
                el.querySelectorAll('[data-mg-counter]').forEach(animateCounter);
                obs.unobserve(el);
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -36px 0px',
        }
    );

    revealEls.forEach((el) => observer.observe(el));
    counterEls.forEach((el) => observer.observe(el));

    // Failsafe so above-the-fold or tall elements never stay hidden
    window.setTimeout(() => {
        revealEls.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 1.08) {
                el.classList.add('is-visible');
                el.querySelectorAll('[data-mg-counter]').forEach(animateCounter);
            }
        });
    }, 350);
};

const initHeroParallax = () => {
    if (prefersReducedMotion()) return;
    const parallaxEls = Array.from(document.querySelectorAll('[data-mg-parallax]'));
    if (!parallaxEls.length) return;

    let ticking = false;
    const update = () => {
        const y = window.scrollY;
        parallaxEls.forEach((el) => {
            const speed = Number(el.dataset.mgParallax) || 0.12;
            const clamped = Math.min(Math.max(y * speed, -40), 70);
            el.style.transform = `translate3d(0, ${clamped.toFixed(1)}px, 0)`;
        });
        ticking = false;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        },
        { passive: true }
    );
};

export const initMotionGraphics = () => {
    initScrollProgress();
    initRevealObserver();
    initHeroParallax();
};

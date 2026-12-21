import './bootstrap';
import { initMotionGraphics } from './motion';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMotionGraphics, { once: true });
} else {
    initMotionGraphics();
}

const loader = document.getElementById('app-loader');
const loaderStartedAt = window.performance ? window.performance.now() : Date.now();
const minimumVisibleMs = 260;

const hideLoader = (force = false) => {
    if (!loader) return;

    const now = window.performance ? window.performance.now() : Date.now();
    const elapsed = now - loaderStartedAt;

    if (!force && elapsed < minimumVisibleMs) {
        window.setTimeout(() => hideLoader(true), minimumVisibleMs - elapsed);
        return;
    }

    loader.classList.remove('is-active');
    loader.classList.add('is-hidden');
    loader.setAttribute('aria-hidden', 'true');
    window.setTimeout(() => {
        if (loader.parentNode) {
            loader.parentNode.removeChild(loader);
        }
    }, 300);
};

const showLoader = () => {
    if (!loader) return;
    loader.classList.remove('is-hidden');
    loader.classList.add('is-active');
    loader.setAttribute('aria-hidden', 'false');
};

const hideLoaderSoon = () => {
    window.requestAnimationFrame(() => {
        window.setTimeout(() => hideLoader(), 60);
    });
};

if (document.readyState === 'interactive' || document.readyState === 'complete') {
    hideLoaderSoon();
} else {
    document.addEventListener('DOMContentLoaded', hideLoaderSoon, { once: true });
}

window.addEventListener('load', hideLoaderSoon, { once: true });
window.addEventListener('pageshow', hideLoaderSoon);

window.setTimeout(() => hideLoader(true), 2200);

const shouldShowLoaderForLink = (link) => {
    if (!link || !link.href) return false;
    if (link.target === '_blank' || link.hasAttribute('download')) return false;
    if (link.dataset.noLoader !== undefined) return false;
    if (link.getAttribute('href')?.startsWith('#')) return false;
    return link.origin === window.location.origin;
};

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!shouldShowLoaderForLink(link)) return;
    showLoader();
}, true);

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (form.dataset.noLoader !== undefined) return;
    showLoader();
}, true);

window.addEventListener('beforeunload', () => {
    showLoader();
});

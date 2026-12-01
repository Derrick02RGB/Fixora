import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Interactive Apple Liquid Glass specular tracking & tap wave on buttons
const LG_SELECTOR = '.apple-btn-primary, .apple-btn-dark, .apple-btn-secondary, .apple-btn, .liquid-glass-btn, button.rounded-full, a.rounded-full';

document.addEventListener('pointermove', (e) => {
    const target = e.target.closest(LG_SELECTOR);
    if (!target) return;
    const rect = target.getBoundingClientRect();
    target.style.setProperty('--lg-x', `${e.clientX - rect.left}px`);
    target.style.setProperty('--lg-y', `${e.clientY - rect.top}px`);
}, { passive: true });

document.addEventListener('pointerdown', (e) => {
    const target = e.target.closest(LG_SELECTOR);
    if (!target || target.disabled) return;

    const style = window.getComputedStyle(target);
    if (style.position === 'static') {
        target.style.position = 'relative';
    }
    if (style.overflow !== 'hidden') {
        target.style.overflow = 'hidden';
    }

    const rect = target.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const wave = document.createElement('span');
    wave.className = 'lg-wave';
    wave.style.width = `${size}px`;
    wave.style.height = `${size}px`;
    wave.style.left = `${e.clientX - rect.left}px`;
    wave.style.top = `${e.clientY - rect.top}px`;

    target.appendChild(wave);
    wave.addEventListener('animationend', () => wave.remove(), { once: true });
}, { passive: true });

// Theme (Dark / Light Contrast) Manager
window.applyFixoraThemeIcons = function () {
    const isDark = document.documentElement.classList.contains('dark');
    document.querySelectorAll('[data-theme-icon="sun"]').forEach(el => el.classList.toggle('hidden', !isDark));
    document.querySelectorAll('[data-theme-icon="moon"]').forEach(el => el.classList.toggle('hidden', isDark));
    document.querySelectorAll('[data-theme-label]').forEach(el => {
        el.textContent = isDark ? 'Light' : 'Dark';
    });
};

window.toggleFixoraTheme = function () {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('fixora-theme', isDark ? 'dark' : 'light');
    window.applyFixoraThemeIcons();
};

document.addEventListener('DOMContentLoaded', () => {
    window.applyFixoraThemeIcons();
    initLiquidGlassNav();
});

function initLiquidGlassNav() {
    const pill = document.getElementById('lgNavPill');
    const bubble = document.getElementById('lgNavBubble');
    if (!pill || !bubble) return;

    const items = Array.from(pill.querySelectorAll('.lg-nav-item'));
    if (!items.length) return;

    let activeEl = pill.querySelector('.lg-nav-item[data-active="true"]') || items[0];

    const moveBubble = (el, squish = false) => {
        if (!el) return;
        const pillRect = pill.getBoundingClientRect();
        const elRect = el.getBoundingClientRect();
        const x = elRect.left - pillRect.left - 4;
        bubble.style.width = `${elRect.width}px`;
        bubble.style.transform = `translate3d(${x}px, 0, 0) scaleY(${squish ? 0.92 : 1})`;
        bubble.style.opacity = '1';
    };

    // Initial position without initial animation jump
    requestAnimationFrame(() => moveBubble(activeEl));

    items.forEach((item) => {
        item.addEventListener('mouseenter', () => {
            moveBubble(item, true);
            setTimeout(() => moveBubble(item, false), 140);
        });

        item.addEventListener('click', () => {
            items.forEach(i => i.classList.remove('is-active'));
            item.classList.add('is-active');
            activeEl = item;
            moveBubble(item, true);
            setTimeout(() => moveBubble(item, false), 140);
        });
    });

    pill.addEventListener('mouseleave', () => {
        moveBubble(activeEl, false);
    });

    window.addEventListener('resize', () => moveBubble(activeEl, false), { passive: true });
}

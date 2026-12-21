/**
 * Ruang Belajar — Scroll Reveal Observer & Animated Counters (Kodland-style Motion)
 */
(function () {
    'use strict';

    // 1. Staggered Scroll-Reveal via IntersectionObserver
    const revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const io = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const delay = parseInt(el.getAttribute('data-delay') || '0', 10);
                if (delay > 0) {
                    el.style.transitionDelay = delay + 'ms';
                }
                el.classList.add('is-visible');
                obs.unobserve(el);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 2. Smooth Animated Counters (e.g. 8+, 35+, 13+)
    const counterEls = document.querySelectorAll('[data-counter]');
    if (counterEls.length > 0) {
        const animateCounter = (el) => {
            const target = parseFloat(el.getAttribute('data-counter') || '0');
            const suffix = el.getAttribute('data-suffix') || '';
            const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
            const duration = 950;
            const start = performance.now();

            function step(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const val = target * eased;
                el.textContent = (decimals > 0 ? val.toFixed(decimals) : Math.round(val).toString()) + suffix;
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = (decimals > 0 ? target.toFixed(decimals) : Math.round(target).toString()) + suffix;
                }
            }
            requestAnimationFrame(step);
        };

        if ('IntersectionObserver' in window) {
            const cObs = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    animateCounter(entry.target);
                    obs.unobserve(entry.target);
                });
            }, { threshold: 0.25 });
            counterEls.forEach((el) => cObs.observe(el));
        } else {
            counterEls.forEach(animateCounter);
        }
    }

    // 3. Scroll-Reactive Brand Logo: disappears smoothly when scrolling down, pops back at top!
    const scrollBrands = document.querySelectorAll('.rb-scroll-brand');
    if (scrollBrands.length > 0) {
        const updateBrandVisibility = () => {
            const hide = window.scrollY > 36;
            scrollBrands.forEach((el) => el.classList.toggle('is-hidden-scroll', hide));
        };
        updateBrandVisibility();
        window.addEventListener('scroll', updateBrandVisibility, { passive: true });
    }
})();

/**
 * Ruang Belajar — Festive Christmas Background Atmosphere & Snowfall Engine
 * Injects delicate corner pine garlands + hanging ornaments into the background,
 * smooth 60fps winter snowfall + golden holiday sparkles, and live Dec 25 countdown.
 */
(function () {
    'use strict';

    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Activate rich winter-Christmas page background canvas
    document.body.classList.add('rb-xmas-bg');

    // 2. Inject tasteful corner pine-branch & hanging ornaments framing the background
    if (!document.querySelector('.rb-xmas-backdrop-layer')) {
        const garlandSvg = `
            <svg viewBox="0 0 280 260" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <radialGradient id="rbBgRed" cx="35%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#FCA5A5"/>
                        <stop offset="45%" stop-color="#DC2626"/>
                        <stop offset="100%" stop-color="#7F1D1D"/>
                    </radialGradient>
                    <radialGradient id="rbBgGold" cx="35%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#FEF9C3"/>
                        <stop offset="50%" stop-color="#F59E0B"/>
                        <stop offset="100%" stop-color="#B45309"/>
                    </radialGradient>
                </defs>
                <!-- Soft Pine Boughs -->
                <path d="M-10 -6C40 16 115 26 218 14C155 42 96 58 26 52C6 50 -6 46 -10 42Z" fill="#065F46" fill-opacity="0.22"/>
                <path d="M-8 0C36 28 84 58 142 66C92 84 44 96 -8 92Z" fill="#047857" fill-opacity="0.2"/>
                <path d="M-10 12C22 52 46 98 56 156C22 126 4 98 -10 74Z" fill="#064E3B" fill-opacity="0.18"/>
                <!-- Subtle Pine Needles -->
                <g stroke="#059669" stroke-opacity="0.34" stroke-width="2" stroke-linecap="round">
                    <path d="M18 18L42 36M44 16L68 38M76 18L98 38M112 18L132 34M148 16L166 28"/>
                    <path d="M14 44L44 64M18 72L48 92M16 102L38 122"/>
                </g>
                <!-- Holly Berries -->
                <circle cx="52" cy="24" r="4.5" fill="#DC2626" fill-opacity="0.72"/>
                <circle cx="61" cy="29" r="4" fill="#EF4444" fill-opacity="0.68"/>
                <circle cx="51" cy="33" r="3.6" fill="#B91C1C" fill-opacity="0.7"/>
                <!-- Hanging Gold Bauble 1 -->
                <g class="rb-hanging-bauble">
                    <line x1="116" y1="24" x2="116" y2="92" stroke="#D97706" stroke-opacity="0.55" stroke-width="1.5"/>
                    <rect x="110" y="90" width="12" height="6" rx="2" fill="#F59E0B"/>
                    <circle cx="116" cy="112" r="18" fill="url(#rbBgGold)" fill-opacity="0.88"/>
                    <ellipse cx="110" cy="105" rx="4" ry="6" transform="rotate(-24 110 105)" fill="rgba(255,255,255,0.4)"/>
                </g>
                <!-- Hanging Crimson Bauble 2 -->
                <g class="rb-hanging-bauble b2">
                    <line x1="48" y1="54" x2="48" y2="152" stroke="#DC2626" stroke-opacity="0.45" stroke-width="1.5"/>
                    <rect x="41" y="150" width="14" height="7" rx="2" fill="#FBBF24"/>
                    <circle cx="48" cy="176" r="22" fill="url(#rbBgRed)" fill-opacity="0.86"/>
                    <path d="M30 174C38 179 58 179 66 174" stroke="#FDE047" stroke-opacity="0.8" stroke-width="2" stroke-dasharray="3 4"/>
                    <ellipse cx="41" cy="167" rx="4.5" ry="7" transform="rotate(-24 41 167)" fill="rgba(255,255,255,0.35)"/>
                </g>
                <!-- Delicate Hanging Star 3 -->
                <g class="rb-hanging-bauble">
                    <line x1="184" y1="16" x2="184" y2="62" stroke="#F59E0B" stroke-opacity="0.45" stroke-width="1.2"/>
                    <path d="M184 58L187.2 65.2L195 66.2L189.2 71.5L190.8 79.2L184 75.4L177.2 79.2L178.8 71.5L173 66.2L180.8 65.2L184 58Z" fill="#FBBF24" fill-opacity="0.82"/>
                </g>
            </svg>`;
        const layer = document.createElement('div');
        layer.className = 'rb-xmas-backdrop-layer';
        layer.setAttribute('aria-hidden', 'true');
        layer.innerHTML = `<div class="rb-corner-garland left">${garlandSvg}</div><div class="rb-corner-garland right">${garlandSvg}</div>`;
        document.body.prepend(layer);
    }

    // 3. Update any Christmas Countdown elements
    const countdownEls = document.querySelectorAll('[data-xmas-countdown]');
    if (countdownEls.length > 0) {
        const now = new Date();
        let target = new Date(now.getFullYear(), 11, 25, 0, 0, 0);
        if (now > target && now.getDate() > 25) {
            target = new Date(now.getFullYear() + 1, 11, 25, 0, 0, 0);
        }
        const diffDays = Math.max(0, Math.ceil((target - now) / (1000 * 60 * 60 * 24)));
        const label = diffDays === 0 ? 'Merry Christmas! 🎄' : `H-${diffDays} Menuju Natal`;
        countdownEls.forEach((el) => { el.textContent = label; });
    }

    if (prefersReduced) return;

    // 4. Create gentle snowfall + golden holiday sparkle canvas
    const canvas = document.createElement('canvas');
    canvas.id = 'rbSnowCanvas';
    canvas.setAttribute('aria-hidden', 'true');
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    let width = window.innerWidth;
    let height = window.innerHeight;
    let flakes = [];

    function resize() {
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = width;
        canvas.height = height;
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    const count = width < 768 ? 38 : 66;
    for (let i = 0; i < count; i++) {
        flakes.push({
            x: Math.random() * width,
            y: Math.random() * height,
            r: 1.6 + Math.random() * 3.4,
            vy: 0.45 + Math.random() * 1.05,
            vx: -0.35 + Math.random() * 0.7,
            phase: Math.random() * Math.PI * 2,
            alpha: 0.35 + Math.random() * 0.55,
            kind: i % 8 === 0 ? 'star' : (i % 11 === 0 ? 'gold' : 'snow'),
        });
    }

    function drawSnowflake(f) {
        ctx.save();
        ctx.globalAlpha = f.alpha;
        if (f.kind === 'star') {
            ctx.translate(f.x, f.y);
            ctx.strokeStyle = '#93c5fd';
            ctx.lineWidth = 1.15;
            for (let k = 0; k < 3; k++) {
                ctx.beginPath();
                ctx.moveTo(-f.r * 1.45, 0);
                ctx.lineTo(f.r * 1.45, 0);
                ctx.stroke();
                ctx.rotate(Math.PI / 3);
            }
        } else if (f.kind === 'gold') {
            const grad = ctx.createRadialGradient(f.x, f.y, 0, f.x, f.y, f.r * 1.3);
            grad.addColorStop(0, 'rgba(254, 240, 138, 0.95)');
            grad.addColorStop(0.55, 'rgba(245, 158, 11, 0.55)');
            grad.addColorStop(1, 'rgba(245, 158, 11, 0)');
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.arc(f.x, f.y, f.r * 1.3, 0, Math.PI * 2);
            ctx.fill();
        } else {
            const grad = ctx.createRadialGradient(f.x, f.y, 0, f.x, f.y, f.r);
            grad.addColorStop(0, 'rgba(255, 255, 255, 0.98)');
            grad.addColorStop(0.6, 'rgba(186, 230, 253, 0.75)');
            grad.addColorStop(1, 'rgba(255, 255, 255, 0)');
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
            ctx.fill();
        }
        ctx.restore();
    }

    function loop() {
        ctx.clearRect(0, 0, width, height);
        for (let i = 0; i < flakes.length; i++) {
            const f = flakes[i];
            f.phase += 0.015;
            f.y += f.vy;
            f.x += f.vx + Math.sin(f.phase) * 0.35;
            if (f.y > height + 8) {
                f.y = -8;
                f.x = Math.random() * width;
            }
            if (f.x > width + 8) f.x = -8;
            if (f.x < -8) f.x = width + 8;
            drawSnowflake(f);
        }
        requestAnimationFrame(loop);
    }

    requestAnimationFrame(loop);
})();

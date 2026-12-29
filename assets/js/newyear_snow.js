document.addEventListener('DOMContentLoaded', () => {
    const now = new Date();
    const year = now.getMonth() === 0 ? now.getFullYear() : now.getFullYear() + 1;
    const thaiYear = year + 543;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const snowCapTargets = '.skj-news-card, .reward-glass-card, .skj-fb-card, .excellence-card, .pillar-card, .premium-feature-card, .counter-glass-card, .news-article-card';
    document.querySelectorAll(snowCapTargets).forEach((card) => {
        const cap = document.createElement('span');
        cap.className = 'festive-card-snow';
        cap.setAttribute('aria-hidden', 'true');
        card.classList.add('festive-snow-capped');
        card.prepend(cap);
    });
    document.querySelectorAll('.news-section, .news-reward-section, .skj-group-section').forEach((section) => {
        const cap = document.createElement('span');
        cap.className = 'festive-section-snow';
        cap.setAttribute('aria-hidden', 'true');
        section.classList.add('festive-snow-capped');
        section.prepend(cap);
    });
    const footer = document.querySelector('.footer-main');
    if (footer) {
        const scene = document.createElement('div');
        scene.className = 'festive-landscape';
        scene.setAttribute('aria-hidden', 'true');
        scene.innerHTML = `
            <div class="festive-trees festive-trees-back"><span></span><span></span><span></span><span></span><span></span><span></span></div>
            <div class="festive-campus" aria-hidden="true"><div class="festive-campus-roof"></div><div class="festive-campus-windows">▯ ▯ ▯ ▯ ▯ ▯</div></div>
            <div class="festive-trees festive-trees-front"><span></span><span></span><span></span><span></span><span></span><span></span></div>
            <div class="festive-snowbank"></div>
            <div class="festive-roses"><span>🌹</span><span>🌹</span><span>🌹</span><span>🌹</span><span>🌹</span></div>
            <div class="festive-sign">สวัสดีปีใหม่ ${new Intl.NumberFormat('th-TH-u-nu-thai', { useGrouping: false }).format(thaiYear)}</div>
            <div class="festive-gifts">🎁</div>
            <div class="festive-lights"><i></i><i></i><i></i><i></i><i></i></div>`;
        document.body.appendChild(scene);
        if (!reducedMotion) {
            let scheduled = false;
            const updateLandscape = () => {
                const distance = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
                const progress = Math.max(0, Math.min(1, window.scrollY / distance));
                scene.style.setProperty('--trees-back-shift', `${Math.round(progress * 28)}px`);
                scene.style.setProperty('--trees-front-shift', `${Math.round(progress * -18)}px`);
                const travel = Math.max(0, scene.clientWidth / 2 - (window.innerWidth <= 767 ? 75 : 125));
                scene.style.setProperty('--trees-inward', `${Math.round(progress * travel)}px`);
                scheduled = false;
            };
            let previousScroll = window.scrollY;
            let lastRoseSnow = 0;
            window.addEventListener('scroll', () => {
                if (!scheduled) { scheduled = true; requestAnimationFrame(updateLandscape); }
                if (window.scrollY > previousScroll && performance.now() - lastRoseSnow > 300) {
                    const roses = scene.querySelector('.festive-roses');
                    for (let i = 0; i < 3; i++) {
                        const flake = document.createElement('i');
                        flake.className = 'festive-rose-snow';
                        flake.style.left = `${15 + Math.random() * 70}%`;
                        roses.appendChild(flake);
                        flake.addEventListener('animationend', () => flake.remove(), { once: true });
                    }
                    lastRoseSnow = performance.now();
                }
                previousScroll = window.scrollY;
            }, { passive: true });
            updateLandscape();
        }
        const snowman = document.createElement('div');
        snowman.className = 'festive-snowman';
        snowman.setAttribute('aria-hidden', 'true');
        snowman.innerHTML = `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="60" cy="121" rx="49" ry="5" fill="#c9e2ef" opacity=".6"/>
            <path d="M31 78 15 68m74 10 16-12" fill="none" stroke="#805c4c" stroke-width="4" stroke-linecap="round"/>
            <circle cx="60" cy="91" r="29" fill="#eaf6fb" stroke="#b5d2e1" stroke-width="2"/>
            <circle cx="60" cy="52" r="23" fill="#f8fdff" stroke="#b5d2e1" stroke-width="2"/>
            <path d="M37 32h46l-5 6H42z" fill="#354a6a"/><path d="M44 32V15q0-4 4-4h24q4 0 4 4v17" fill="#354a6a"/><path d="M44 25h32v6H44z" fill="#e77891"/>
            <circle cx="52" cy="50" r="2.3" fill="#34445a"/><circle cx="68" cy="50" r="2.3" fill="#34445a"/>
            <circle cx="47" cy="57" r="4" fill="#f2a5af" opacity=".6"/><circle cx="73" cy="57" r="4" fill="#f2a5af" opacity=".6"/>
            <path d="M59 53l12 4-12 2z" fill="#ec9b59"/><path d="M54 63q6 5 12 0" fill="none" stroke="#75535b" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M39 72q21 9 42 0l-2 9q-19 7-38-1z" fill="#e77891"/><path d="M72 79l8 1 2 17-8 2z" fill="#df6883"/>
            <circle cx="57" cy="88" r="2" fill="#6b8192"/><circle cx="57" cy="98" r="2" fill="#6b8192"/>
        </svg>`;
        scene.appendChild(snowman);
        const littleSnowman = snowman.cloneNode(true);
        littleSnowman.classList.add('festive-snowman-friend');
        scene.appendChild(littleSnowman);
    }

    if (footer && !reducedMotion) {
        const container = document.createElement('div');
        container.id = 'snow-container';
        container.setAttribute('aria-hidden', 'true');
        document.body.appendChild(container);
        let previousPointerX = null;
        let windTimer;
        window.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse') return;
            if (previousPointerX !== null) {
                const wind = Math.max(-80, Math.min(80, (event.clientX - previousPointerX) * 5));
                container.style.setProperty('--snow-wind', `${wind}px`);
                clearTimeout(windTimer);
                windTimer = setTimeout(() => container.style.setProperty('--snow-wind', '0px'), 250);
            }
            previousPointerX = event.clientX;
        }, { passive: true });
        window.addEventListener('blur', () => {
            previousPointerX = null;
            container.style.setProperty('--snow-wind', '0px');
        });
        const spawn = (scrollFlake = false) => {
            if (document.hidden || container.children.length >= (window.innerWidth < 768 ? 32 : 60)) return;
            const particle = document.createElement('span');
            particle.className = 'snowflake';
            particle.style.left = `${Math.random() * 100}%`;
            const depth = Math.random();
            particle.style.setProperty('--duration', `${scrollFlake ? 4 + Math.random() * 4 : depth < 0.45 ? 15 + Math.random() * 8 : 8 + Math.random() * 7}s`);
            particle.style.setProperty('--size', `${depth < 0.45 ? 2 + Math.random() * 3 : 4 + Math.random() * 5}px`);
            particle.style.setProperty('--drift', `${Math.round(Math.random() * 120 - 60)}px`);
            particle.style.setProperty('--flake-opacity', `${0.45 + depth * 0.45}`);
            container.appendChild(particle);
            particle.addEventListener('animationend', () => particle.remove(), { once: true });
        };
        for (let i = 0; i < 12; i++) setTimeout(spawn, i * 140);
        setInterval(() => spawn(), 350);
        let lastScrollY = window.scrollY;
        let lastScrollSnow = 0;
        window.addEventListener('scroll', () => {
            const currentY = window.scrollY;
            const now = performance.now();
            if (currentY > lastScrollY && now - lastScrollSnow >= 160) {
                for (let i = 0; i < 3; i++) spawn(true);
                lastScrollSnow = now;
            }
            lastScrollY = currentY;
        }, { passive: true });
    }

    const countdown = document.getElementById('nav-countdown');
    if (countdown) {
        const update = () => {
            const distance = new Date(year, 0, 1).getTime() - Date.now();
            if (distance <= 0) {
                countdown.textContent = `สวัสดีปีใหม่ ${thaiYear}`;
                return;
            }
            const units = [Math.floor(distance / 86400000), Math.floor(distance / 3600000) % 24, Math.floor(distance / 60000) % 60, Math.floor(distance / 1000) % 60];
            ['cd-days', 'cd-hours', 'cd-mins', 'cd-secs'].forEach((id, i) => {
                const el = document.getElementById(id);
                if (el) el.textContent = String(units[i]).padStart(2, '0');
            });
        };
        update();
        setInterval(update, 1000);
    }
});


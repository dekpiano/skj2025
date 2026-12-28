(() => {
    const dialog = document.getElementById('ny2570');
    if (!dialog.showModal) return;

    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const picture = dialog.querySelector('img');
    const canvas = dialog.querySelector('canvas');
    const ctx = canvas.getContext('2d');
    const wishes = [
        'ขอให้ทุกความพยายามออกดอกผล 🌹',
        'ขอให้ได้เจอเพื่อนดี ๆ และเรื่องราวดี ๆ',
        'ขอให้กล้าลองสิ่งใหม่และภูมิใจในตัวเอง',
        'ขอให้ปีนี้เต็มไปด้วยรอยยิ้มและความสุข'
    ];
    const present = dialog.querySelector('#nyPresent');
    const wishKey = 'skj-wish-2570';
    let wish;
    const sparks = [];
    let frame;
    dialog.querySelector('#nyGift').onclick = () => {
        if (!wish) {
            try {
                wish = localStorage.getItem(wishKey);
                if (!wishes.includes(wish)) {
                    wish = wishes[Math.floor(Math.random() * wishes.length)];
                    localStorage.setItem(wishKey, wish);
                }
            } catch {
                // Keep a stable greeting even when storage is disabled.
                wish = wishes[0];
            }
        }
        present.querySelector('#nyWish').textContent = wish;
        present.showModal();
    };
    present.querySelector('#nyClose').onclick = () => present.close();
    const wall = dialog.querySelector('#nyWall');
    const form = wall.querySelector('form');
    const send = form.querySelector('button');
    const status = form.querySelector('[role=status]');
    const posts = wall.querySelector('#nyPosts');
    const searchInput = wall.querySelector('#nySearch');
    const prev = wall.querySelector('#nyPrev');
    const nextPageButton = wall.querySelector('#nyNext');
    const pageNumber = wall.querySelector('#nyPageNumber');
    let page = 1;
    let searchTimer;
    let csrf;
    async function loadPosts() {
        prev.disabled = nextPageButton.disabled = true;
        try {
            const url = new URL(form.action);
            url.searchParams.set('page', page);
            if (searchInput.value.trim()) url.searchParams.set('q', searchInput.value.trim());
            const response = await fetch(url, {cache: 'no-store'});
            if (!response.ok) throw new Error();
            const data = await response.json();
            csrf = data;
            send.disabled = false;
            posts.replaceChildren();
            for (const item of data.items) {
                const post = document.createElement('article');
                if (item.message) {
                    const message = document.createElement('div');
                    message.textContent = item.message;
                    post.append(message);
                }
                if (item.picture) {
                    const img = new Image();
                    img.alt = 'การ์ดสวัสดีปีใหม่';
                    img.loading = 'lazy';
                    img.src = item.thumbnail || item.picture;
                    const link = document.createElement('a');
                    link.href = item.picture;
                    link.target = '_blank';
                    link.rel = 'noopener';
                    link.append(img);
                    post.append(link);
                }
                posts.append(post);
            }
            if (!data.items.length) posts.textContent = searchInput.value.trim()
                ? 'ไม่พบคำอวยพรที่ตรงกับคำค้นหา' : 'ยังไม่มีคำอวยพรที่เผยแพร่';
            prev.disabled = page <= 1;
            nextPageButton.hidden = !data.next;
            nextPageButton.disabled = !data.next;
            pageNumber.textContent = 'หน้า ' + page;
        } catch {
            posts.textContent = 'โหลดคำอวยพรไม่สำเร็จ';
            prev.disabled = page <= 1;
            nextPageButton.disabled = false;
        }
    }
    prev.onclick = () => { if (page > 1) { page--; loadPosts(); } };
    nextPageButton.onclick = () => { page++; loadPosts(); };
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => { page = 1; loadPosts(); }, 300);
    });
    function openWall() {
        wall.showModal();
        wall.scrollTop = 0;
        page = 1;
        posts.textContent = 'กำลังโหลด…';
        send.disabled = true;
        loadPosts();
    }
    present.querySelector('#nyShare').onclick = openWall;
    const glass = dialog.querySelector('.nyGlass');
    let queue = [];
    let before = null;
    let timer;
    let generation = 0;
    let side = 1;
    let batchSize = 0;
    let replay = [];
    let refreshAt = 0;
    async function dropWish() {
        const current = generation;
        if (!dialog.open) return;
        if (document.hidden || present.open || wall.open) {
            timer = setTimeout(dropWish, 1500);
            return;
        }
        if (!queue.length && Date.now() < refreshAt) queue = replay.slice();
        if (!queue.length) {
            try {
                const url = new URL(form.action);
                if (before) url.searchParams.set('before', before);
                const response = await fetch(url, {cache: 'no-store'});
                if (!response.ok) throw new Error();
                const data = await response.json();
                if (current !== generation || !dialog.open) return;
                queue = data.items;
                if (!before) {
                    batchSize = queue.length;
                    replay = data.more ? [] : queue.slice();
                    refreshAt = data.more ? 0 : Date.now() + 30000;
                }
                before = data.more ? queue[queue.length - 1].id : null;
            } catch {
                if (current !== generation || !dialog.open) return;
                before = null;
            }
        }
        const amount = motion.matches ? 1 : Math.min(batchSize, glass.clientWidth < 340 ? 2 : 3);
        const snow = amount > 1;
        if (!snow || glass.querySelector('.nyReading')) glass.replaceChildren();
        const item = queue.shift();
        if (!item) {
            timer = setTimeout(dropWish, 30000);
            return;
        }
        const card = document.createElement('button');
        card.type = 'button';
        card.className = 'nyDrop';
        if (snow) {
            while (glass.childElementCount >= amount) glass.firstElementChild.remove();
            side *= -1;
            card.classList.add('nyFlake');
            card.style.setProperty('--side', side);
            card.addEventListener('animationend', event => {
                if (event.animationName === 'nySnowCard') card.remove();
            });
        }
        card.onclick = () => {
            openWall();
            const preview = document.createElement('article');
            for (const child of card.children) preview.append(child.cloneNode(true));
            if (item.picture) preview.querySelector('img').src = item.picture;
            preview.className = 'nyPreview';
            wall.querySelector('.nyPreview')?.remove();
            wall.querySelector('#nyWallTitle').after(preview);
        };
        if (item.picture) {
            const image = new Image();
            image.alt = 'การ์ดอวยพรปีใหม่';
            image.src = item.thumbnail || item.picture;
            card.append(image);
        }
        if (item.message) {
            const caption = document.createElement('div');
            caption.textContent = item.message;
            card.append(caption);
        }
        glass.append(card);
        if (item.message) {
            const size = picture.clientWidth;
            const limit = size * (snow ? (item.picture ? .29 : .22) : .39);
            const fit = maxHeight => {
                card.style.fontSize = '';
                let px = parseFloat(getComputedStyle(card).fontSize);
                const caption = card.querySelector('div');
                while ((card.offsetHeight > maxHeight || caption.scrollHeight > caption.clientHeight + 1) && px > 13) {
                    px = Math.max(13, px - 1);
                    card.style.fontSize = px + 'px';
                }
            };
            fit(limit);
            if (card.offsetHeight > limit) {
                glass.replaceChildren(card);
                card.classList.remove('nyFlake');
                card.classList.add('nyReading');
                fit(size * .36 + 1);
                const duration = Math.max(9000, item.message.length * 85);
                card.style.setProperty('--reading-time', duration + 'ms');
                const caption = card.querySelector('div');
                const start = performance.now() + 2200;
                let manual = false;
                caption.onpointerdown = caption.onwheel = () => { manual = true; };
                function readAlong(now) {
                    if (manual || motion.matches || !card.isConnected || !dialog.open) return;
                    const progress = Math.max(0, (now - start) / (duration - 4200));
                    caption.scrollTop = (caption.scrollHeight - caption.clientHeight) * progress;
                    if (progress < 1) requestAnimationFrame(readAlong);
                }
                if (caption.scrollHeight > caption.clientHeight) requestAnimationFrame(readAlong);
                timer = setTimeout(dropWish, duration);
                return;
            }
        }
        timer = setTimeout(dropWish, snow ? 9000 / amount : motion.matches ? 12000 : 7000);
    }
    wall.addEventListener('close', () => wall.querySelector('.nyPreview')?.remove());
    wall.querySelector('#nyBack').onclick = () => wall.close();
    form.onsubmit = async event => {
        event.preventDefault();
        if (send.disabled) return;
        const file = form.elements.picture.files[0];
        if (!file && !form.elements.message.value.trim()) {
            status.textContent = 'กรุณาเขียนคำอวยพรหรือเลือกรูปภาพ';
            return;
        }
        if (file && file.size > 5242880) {
            status.textContent = 'กรุณาเลือกรูปไม่เกิน 5 MB';
            return;
        }
        const body = new FormData(form);
        body.set(csrf.token, csrf.hash);
        send.disabled = true;
        status.textContent = 'กำลังส่ง…';
        try {
            const response = await fetch(form.action, {method: 'POST', body, headers: {'X-Requested-With':'XMLHttpRequest'}});
            const data = await response.json();
            if (response.ok && data.published) {
                form.reset();
                status.textContent = '';
                wall.close();
                if (present.open) present.close();
                // Show the saved card alone before resuming the public feed.
                generation++;
                refreshAt = 0;
                glass.replaceChildren();
                clearTimeout(timer);
                batchSize = 1;
                queue = [data.item];
                before = null;
                dropWish();
            } else {
                status.textContent = data.error || 'ส่งไม่สำเร็จ กรุณาเปิดกระดานใหม่';
            }
        } catch {
            status.textContent = 'ส่งไม่สำเร็จ กรุณาตรวจการเชื่อมต่อ';
        } finally {
            send.disabled = false;
        }
    };
    dialog.querySelector('#nyEnter').onclick = () => {
        dialog.classList.add('nyExit');
        setTimeout(() => dialog.close(), motion.matches ? 0 : 300);
    };
    dialog.onclose = () => {
        clearTimeout(timer);
        cancelAnimationFrame(frame);
        observer?.disconnect();
    };
    let observer;
    picture.src = picture.dataset.src;
    dialog.showModal();
    dropWish();
    if (!ctx || motion.matches) return;

    let globe;
    observer = new ResizeObserver(() => {
        canvas.width = innerWidth;
        canvas.height = innerHeight;
        globe = picture.getBoundingClientRect();
    });
    observer.observe(dialog);
    observer.observe(picture);
    const flakes = Array.from({length: 80}, () => ({
        x: Math.random(), y: Math.random(), speed: .03 + Math.random() * .08
    }));
    function burst(x, y) {
        if (motion.matches || !ctx) return;
        const color = ['#ff75c2','#67dcff','#ffdc8a'][Math.floor(Math.random()*3)];
        for (let i = 0; i < 56; i++) {
            const angle = Math.PI * 2 * i / 56;
            const speed = Math.min(innerWidth, innerHeight) * (.08 + Math.random() * .16);
            sparks.push({x, y, color, dx: speed*Math.cos(angle), dy: speed*Math.sin(angle), life: 1});
        }
        if (sparks.length > 450) sparks.splice(0, 56);
    }
    dialog.addEventListener('pointerdown', event => {
        if (!event.target.closest('button')) burst(event.clientX, event.clientY);
    });
    let last = performance.now();
    let next = 0;
    function draw(now) {
        const dt = Math.min(.05, (now - last) / 1000);
        last = now;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        if (motion.matches || !dialog.open) return;
        if (now > next) {
            burst(Math.random()*canvas.width, Math.random()*canvas.height*.32);
            next = now + 680;
        }
        if (globe) {
            const size = globe.width;
            ctx.save();
            ctx.beginPath();
            ctx.ellipse(globe.left + size*.49, globe.top + size*.36 - dialog.scrollTop,
                size*.34, size*.29, 0, 0, Math.PI*2);
            ctx.clip();
            ctx.fillStyle = '#ffffffcf';
            for (const flake of flakes) {
                flake.y = (flake.y + dt*flake.speed) % .6;
                ctx.beginPath();
                ctx.arc(globe.left + size*(.15 + .68*flake.x) + 5*Math.sin(now/800 + flake.x*20),
                    globe.top + size*(.06 + flake.y) - dialog.scrollTop, flake.speed*16, 0, Math.PI*2);
                ctx.fill();
            }
            ctx.restore();
        }
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        for (let i = sparks.length - 1; i >= 0; i--) {
            const p = sparks[i];
            p.life -= dt*.8;
            if (p.life <= 0) { sparks.splice(i,1); continue; }
            p.dy += 65*dt;
            p.x += p.dx*dt;
            p.y += p.dy*dt;
            ctx.globalAlpha = p.life;
            ctx.strokeStyle = p.color;
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(p.x - p.dx*.08, p.y - p.dy*.08);
            ctx.stroke();
        }
        ctx.globalAlpha = 1;
        frame = requestAnimationFrame(draw);
    }
    frame = requestAnimationFrame(draw);
})();

/* Jodohin · Rumah Oyen
   1. Scroll vertikal -> rumah bergeser ke kanan (stage sticky + translateX).
   2. Interaksi tiap ruangan: profil, swipe, chat, ketemuan, dan benda yang bisa diklik. */
(() => {
    const $ = (s, el = document) => el.querySelector(s);
    const $$ = (s, el = document) => [...el.querySelectorAll(s)];
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const wait = (ms) => new Promise((r) => setTimeout(r, reduce ? Math.min(ms, 120) : ms));
    const live = $('[data-live]');
    const say = (text) => { if (live) { live.textContent = ''; setTimeout(() => { live.textContent = text; }, 30); } };

    /* ================= 1. tur horizontal ================= */
    const tour = $('[data-tour]');
    const track = $('[data-track]');
    const bar = $('[data-progress]');
    let maxX = 0, tourTop = 0, x = 0, ticking = false;
    let reveals = [];

    function measure() {
        maxX = Math.max(0, track.scrollWidth - innerWidth);
        tour.style.height = `${maxX + innerHeight}px`;
        tourTop = tour.getBoundingClientRect().top + scrollY;
        reveals = $$('[data-reveal]').map((el) => ({ el, left: el.getBoundingClientRect().left + x }));
        render();
    }

    function render() {
        ticking = false;
        x = Math.min(Math.max(scrollY - tourTop, 0), maxX);
        track.style.transform = `translate3d(${-x}px,0,0)`;
        if (bar) bar.style.transform = `scaleX(${maxX ? x / maxX : 0})`;
        for (const r of reveals) {
            if (!r.done && r.left < x + innerWidth * 0.8) {
                r.done = true;
                r.el.dispatchEvent(new CustomEvent('reveal'));
            }
        }
    }

    function xToScroll(targetX) {
        return tourTop + Math.min(Math.max(targetX, 0), maxX);
    }

    function goTo(target, smooth = !reduce) {
        const room = target.closest('.room') || target;
        scrollTo({ top: xToScroll(room.offsetLeft), behavior: smooth ? 'smooth' : 'auto' });
    }

    addEventListener('scroll', () => {
        if (!ticking) { ticking = true; requestAnimationFrame(render); }
    }, { passive: true });
    addEventListener('resize', measure);
    if ('ResizeObserver' in window) new ResizeObserver(measure).observe(track);
    if (document.fonts) document.fonts.ready.then(measure);

    // Trackpad geser ke samping ikut menggerakkan tur
    addEventListener('wheel', (e) => {
        if (Math.abs(e.deltaX) > Math.abs(e.deltaY) && !e.target.closest('[data-deck]')) {
            e.preventDefault();
            scrollBy(0, e.deltaX);
        }
    }, { passive: false });

    // Panah kiri/kanan pindah ruangan
    const rooms = $$('.room', track);
    addEventListener('keydown', (e) => {
        if (!['ArrowRight', 'ArrowLeft'].includes(e.key)) return;
        if (e.target.closest('input, textarea, select, [contenteditable]')) return;
        const idx = rooms.findIndex((r) => r.offsetLeft + r.offsetWidth / 2 > x + 1);
        const cur = idx < 0 ? rooms.length - 1 : idx;
        const next = rooms[Math.min(Math.max(cur + (e.key === 'ArrowRight' ? 1 : -1), 0), rooms.length - 1)];
        e.preventDefault();
        goTo(next);
    });

    // Fokus keyboard (Tab) di luar layar -> geser ke sana
    document.addEventListener('focusin', (e) => {
        if (!track.contains(e.target) || !e.target.matches(':focus-visible')) return;
        const r = e.target.getBoundingClientRect();
        if (r.left < 0 || r.right > innerWidth) {
            scrollTo({ top: xToScroll(x + r.left - innerWidth * 0.3), behavior: 'auto' });
        }
    });

    // Link daftar isi & to-do
    document.addEventListener('click', (e) => {
        const link = e.target.closest('[data-goto]');
        if (!link) return;
        const target = $(link.getAttribute('href') || link.dataset.goto);
        if (!target) return;
        e.preventDefault();
        goTo(target);
        history.replaceState(null, '', `#${target.id}`);
        const toc = link.closest('details');
        if (toc) toc.open = false;
    });

    // Tutup daftar isi saat klik di luar
    document.addEventListener('click', (e) => {
        const toc = $('[data-toc]');
        if (toc && toc.open && !toc.contains(e.target)) toc.open = false;
    });

    measure();
    if (location.hash) {
        const t = $(location.hash);
        if (t && track.contains(t)) requestAnimationFrame(() => goTo(t, false));
    }

    /* ================= 2. benda yang bisa diklik ================= */
    function poke(el) {
        el.classList.remove('is-poked');
        void el.offsetWidth;
        el.classList.add('is-poked');
    }
    $$('[data-poke]').forEach((el) => {
        el.addEventListener('click', () => poke(el));
        el.addEventListener('animationend', (e) => { if (e.target === el) el.classList.remove('is-poked'); });
    });

    const meows = ['Meong!', 'Prrr…', 'Swipe kanan dong', 'Lapar ikan…', 'Halo, mahasiswa!'];
    let meowIdx = 0;
    $$('[data-meow]').forEach((el) => {
        const bubble = $('.bubble', el);
        let timer;
        el.addEventListener('click', () => {
            const text = meows[meowIdx++ % meows.length];
            bubble.textContent = text;
            bubble.classList.add('is-on');
            poke(el);
            say(`Oyen: ${text}`);
            clearTimeout(timer);
            timer = setTimeout(() => bubble.classList.remove('is-on'), 1600);
        });
        el.addEventListener('animationend', (e) => { if (e.target === el) el.classList.remove('is-poked'); });
    });

    const lamp = $('[data-lamp]');
    if (lamp) {
        lamp.addEventListener('click', () => {
            const room = lamp.closest('[data-lamp-room]');
            const dark = room.classList.toggle('is-dark');
            lamp.setAttribute('aria-pressed', String(!dark));
            say(dark ? 'Lampu dimatikan. Layar HP jadi paling terang.' : 'Lampu dinyalakan.');
        });
    }

    /* ================= 3. kamar: profil di cermin ================= */
    const goalOut = $('[data-goal-out]');
    const interestOut = $('[data-interest-out]');
    $$('[data-goal] input').forEach((i) => i.addEventListener('change', () => { goalOut.textContent = i.value; }));
    $$('[data-interests] input').forEach((i) => i.addEventListener('change', () => {
        interestOut.textContent = $$('[data-interests] input:checked').length;
    }));

    /* ================= 4. ruang tamu: swipe ================= */
    const deck = $('[data-deck]');
    if (deck) {
        const cards = $$('[data-card]', deck);
        const count = $('[data-deck-count]');
        const empty = $('[data-deck-empty]');
        const matchPanel = $('[data-match-panel]');
        const toast = $('[data-toast]');
        let toastTimer;

        const remaining = () => cards.filter((c) => !c.classList.contains('is-gone'));
        const top = () => remaining().at(-1);

        function refresh() {
            const left = remaining();
            cards.forEach((c) => c.classList.toggle('is-top', c === left.at(-1)));
            count.textContent = `${left.length} kartu`;
            empty.hidden = left.length > 0;
        }

        function showToast(text) {
            toast.textContent = text;
            toast.classList.add('is-on');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('is-on'), 2200);
        }

        // Opasitas stempel SUKA / LEWAT (nama --like-o, bukan --like, karena --like = warna hijau)
        function setStamp(card, like, nope) {
            card.style.setProperty('--like-o', like);
            card.style.setProperty('--nope-o', nope);
        }

        function fling(card, dir) {
            if (!card) return;
            card.style.transform = '';
            card.style.setProperty('--dir', dir);
            setStamp(card, dir > 0 ? 1 : 0, dir < 0 ? 1 : 0);
            card.classList.add('is-gone');
            const name = card.dataset.name;
            if (dir > 0 && card.hasAttribute('data-match')) {
                setTimeout(() => { matchPanel.hidden = false; $('input', matchPanel).focus({ preventScroll: true }); }, 350);
                say(`Kamu dan ${name} saling suka. Chat sudah terbuka.`);
            } else if (dir > 0) {
                showToast(`Kamu suka ${name}. Kalau ${name} juga suka, kalian match.`);
                say(`Kamu suka ${name}.`);
            } else {
                showToast(`${name} dilewati.`);
                say(`${name} dilewati.`);
            }
            refresh();
        }

        // Drag dengan pointer (mouse / jari)
        let drag = null;
        deck.addEventListener('pointerdown', (e) => {
            const card = e.target.closest('[data-card]');
            if (!card || card !== top()) return;
            drag = { card, sx: e.clientX, sy: e.clientY, dx: 0 };
            card.setPointerCapture(e.pointerId);
            card.classList.add('is-dragging');
        });
        deck.addEventListener('pointermove', (e) => {
            if (!drag) return;
            drag.dx = e.clientX - drag.sx;
            const dy = (e.clientY - drag.sy) * 0.2;
            drag.card.style.transform = `translate(${drag.dx}px, ${dy}px) rotate(${drag.dx / 16}deg)`;
            setStamp(drag.card, Math.max(0, Math.min(drag.dx / 100, 1)), Math.max(0, Math.min(-drag.dx / 100, 1)));
        });
        const end = () => {
            if (!drag) return;
            const { card, dx } = drag;
            drag = null;
            card.classList.remove('is-dragging');
            const limit = Math.min(110, deck.offsetWidth * 0.32);
            if (Math.abs(dx) > limit) {
                fling(card, dx > 0 ? 1 : -1);
            } else {
                card.style.transform = '';
                setStamp(card, 0, 0);
            }
        };
        deck.addEventListener('pointerup', end);
        deck.addEventListener('pointercancel', end);

        $$('[data-swipe]').forEach((btn) => btn.addEventListener('click', () => {
            if (!matchPanel.hidden) return;
            fling(top(), btn.dataset.swipe === 'like' ? 1 : -1);
        }));

        $('[data-match-close]').addEventListener('click', () => { matchPanel.hidden = true; });

        // Pesan pertama dari layar "Saling suka!" -> masuk ke chat di dapur
        $('[data-match-send]').addEventListener('submit', (e) => {
            e.preventDefault();
            const input = $('input', e.currentTarget);
            const text = input.value.trim() || 'Hai Mochi!';
            input.value = '';
            matchPanel.hidden = true;
            const chatEl = $('[data-chat]');
            if (chatEl) chatEl.dispatchEvent(new CustomEvent('first-message', { detail: text }));
            goTo($('#dapur'));
            say(`Pesan terkirim ke Mochi: ${text}`);
        });

        $('[data-deck-reset]').addEventListener('click', () => {
            cards.forEach((c) => {
                c.classList.remove('is-gone');
                c.style.removeProperty('--dir');
                setStamp(c, 0, 0);
            });
            refresh();
            say('Kartu diulang dari awal.');
        });

        refresh();
    }

    /* ================= 5. dapur: chat ================= */
    const chat = $('[data-chat]');
    const invite = $('[data-invite]');
    if (chat) {
        const log = $('[data-chat-log]', chat);
        const typing = $('[data-typing]', chat);
        const replies = $('[data-replies]', chat);
        let played = false;

        const scrollLog = () => { log.scrollTop = log.scrollHeight; };
        async function type(ms) {
            log.appendChild(typing);
            typing.hidden = false;
            scrollLog();
            await wait(ms);
            typing.hidden = true;
        }
        function addMsg(text, cls = '') {
            const p = document.createElement('p');
            p.className = `msg ${cls}`.trim();
            p.textContent = text;
            log.insertBefore(p, typing);
            scrollLog();
            return p;
        }

        chat.addEventListener('first-message', (e) => {
            const p = document.createElement('p');
            p.className = 'msg msg--me';
            p.textContent = e.detail;
            // Sebelum skrip chat jalan: taruh paling atas. Sesudahnya: taruh di akhir.
            const firstStep = $('[data-step][hidden]', log);
            log.insertBefore(p, played ? typing : (firstStep || typing));
            scrollLog();
        });

        chat.addEventListener('reveal', async () => {
            if (played) return;
            played = true;
            for (const m of $$('[data-step]', log)) {
                await type(m.classList.contains('msg--me') ? 700 : 1100);
                m.hidden = false;
                scrollLog();
                await wait(350);
            }
            replies.hidden = false;
        });

        $$('[data-reply]', replies).forEach((btn) => btn.addEventListener('click', async () => {
            const place = btn.dataset.reply;
            replies.hidden = true;
            addMsg(btn.textContent, 'msg--me');
            await type(1000);
            addMsg(`Oke! Ajakannya aku kirim: ${place}, Kamis 15.00.`);
            await wait(300);
            const note = addMsg('', 'msg--note');
            const go = document.createElement('button');
            go.type = 'button';
            go.textContent = 'Lihat ajakannya di ruang makan →';
            go.addEventListener('click', () => goTo($('#ruang-makan')));
            note.appendChild(go);
            if (invite) {
                const radio = $(`input[name="tempat"][value="${place}"]`, invite);
                if (radio) radio.checked = true;
            }
            say(`Mochi mengirim ajakan ketemuan di ${place}.`);
        }));
    }

    /* ================= 6. ruang makan: ketemuan ================= */
    const dinner = $('[data-dinner]');
    if (dinner && invite) {
        const status = $('[data-invite-status]', invite);
        const candles = $$('[data-candle]', dinner);
        const light = (on) => candles.forEach((c) => { c.classList.toggle('is-lit', on); c.setAttribute('aria-pressed', String(on)); });

        candles.forEach((c) => c.addEventListener('click', () => {
            const on = !c.classList.contains('is-lit');
            c.classList.toggle('is-lit', on);
            c.setAttribute('aria-pressed', String(on));
        }));

        $$('[data-answer]', invite).forEach((btn) => btn.addEventListener('click', () => {
            const place = ($('input[name="tempat"]:checked', invite) || {}).value || 'Perpustakaan';
            if (btn.dataset.answer === 'accept') {
                dinner.classList.add('is-accepted');
                light(true);
                status.textContent = `Diterima. Sampai ketemu Kamis 15.00 di ${place}.`;
            } else {
                dinner.classList.remove('is-accepted');
                light(false);
                status.textContent = 'Ditolak. Mochi dapat kabar, tanpa drama. Kamu bisa ganti tempat lalu terima.';
            }
        }));
    }
})();

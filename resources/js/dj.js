/**
 * DJ landing — deck hero, scroll reveal, booking
 */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const prefersReducedData = window.matchMedia('(prefers-reduced-data: reduce)').matches;
const isPerfLite = document.documentElement.classList.contains('perf-lite');

function initPerfToggle() {
    const btn = document.getElementById('perf-toggle');
    if (!btn) return;

    const sync = () => {
        const on = document.documentElement.classList.contains('perf-lite');
        btn.textContent = on ? 'Full visuals' : 'Lite visuals';
        btn.setAttribute('aria-pressed', on ? 'true' : 'false');
    };

    sync();
    btn.addEventListener('click', () => {
        const on = !document.documentElement.classList.contains('perf-lite');
        document.documentElement.classList.toggle('perf-lite', on);
        localStorage.setItem('dj-perf-lite', on ? '1' : '0');
        sync();
    });
}

function initPerfFpsProbe() {
    if (document.documentElement.classList.contains('perf-lite')) return;
    if (localStorage.getItem('dj-perf-lite') !== null) return;

    let frames = 0;
    const start = performance.now();
    const sample = () => {
        frames += 1;
        if (performance.now() - start < 1200) {
            requestAnimationFrame(sample);
            return;
        }
        if (frames / 1.2 < 42) {
            document.documentElement.classList.add('perf-lite');
            localStorage.setItem('dj-perf-lite', '1');
            const btn = document.getElementById('perf-toggle');
            if (btn) {
                btn.textContent = 'Full visuals';
                btn.setAttribute('aria-pressed', 'true');
            }
        }
    };
    requestAnimationFrame(sample);
}

/* Scroll reveal */
function initReveal() {
    const els = document.querySelectorAll('.reveal');
    if (!els.length) return;

    if (prefersReducedMotion) {
        els.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -8% 0px' }
    );

    els.forEach((el) => io.observe(el));
}

/* Section nav — desktop + mobile */
function initSectionNav() {
    const links = document.querySelectorAll('.section-nav .nav-link, .mobile-nav__link');
    const sections = [...new Set(
        [...links].map((l) => document.querySelector(l.getAttribute('href'))).filter(Boolean)
    )];

    if (!sections.length) return;

    const setActive = (id) => {
        links.forEach((link) => {
            link.classList.toggle('is-active', link.getAttribute('href') === `#${id}`);
        });
    };

    const io = new IntersectionObserver(
        (entries) => {
            const visible = entries.filter((entry) => entry.isIntersecting);
            if (!visible.length) return;

            const best = visible.reduce((current, entry) =>
                entry.intersectionRatio > current.intersectionRatio ? entry : current
            );

            setActive(best.target.id);
        },
        { threshold: [0.2, 0.35, 0.5, 0.65], rootMargin: '-10% 0px -45% 0px' }
    );

    sections.forEach((s) => io.observe(s));
}

/* Lightweight hover on channel cards only */
function initMagnetic() {
    if (prefersReducedMotion || !window.matchMedia('(pointer: fine)').matches) return;

    document.querySelectorAll('.magnetic').forEach((el) => {
        el.addEventListener('mouseenter', () => el.classList.add('is-hovered'));
        el.addEventListener('mouseleave', () => el.classList.remove('is-hovered'));
    });
}

function buildBookingMessage(template, fd, djName) {
    const vars = {
        '{name}': djName,
        '{dj_name}': djName,
        '{event_type}': String(fd.get('event_type') || ''),
        '{date}': String(fd.get('event_date') || ''),
        '{location}': String(fd.get('location') || ''),
        '{guest_name}': String(fd.get('guest_name') || ''),
        '{guests}': String(fd.get('guests') || ''),
        '{budget}': String(fd.get('budget') || ''),
    };

    let text = template.trim();
    if (text) {
        Object.entries(vars).forEach(([key, value]) => {
            text = text.split(key).join(value);
        });

        return text;
    }

    const lines = [
        `Hi! I'd like to book ${djName} for an event.`,
        '',
        `Event type: ${vars['{event_type}']}`,
        `Date: ${vars['{date}']}`,
        `Location: ${vars['{location}']}`,
        `Name: ${vars['{guest_name}']}`,
    ];
    if (vars['{guests}']) lines.push(`Estimated guests: ${vars['{guests}']}`);
    if (vars['{budget}']) lines.push(`Budget: ${vars['{budget}']}`);

    return lines.join('\n');
}

function toYmd(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

function parseYmd(value) {
    const [y, m, d] = value.split('-').map(Number);
    return new Date(y, m - 1, d);
}

function formatHumanDate(ymd) {
    return parseYmd(ymd).toLocaleDateString(undefined, {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function isPastDate(value) {
    if (!value) return false;
    const selected = parseYmd(value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    return selected < today;
}

/* Booking calendar — airline-style open / unavailable days */
function initBookingCalendar() {
    const root = document.getElementById('booking-calendar');
    const hiddenInput = document.getElementById('event_date');
    const statusEl = document.getElementById('booking-date-status');
    const daysEl = root?.querySelector('[data-cal-days]');
    const titleEl = root?.querySelector('[data-cal-title]');
    const openCountEl = root?.querySelector('[data-cal-open-count]');
    const meterEl = root?.querySelector('[data-cal-meter]');

    if (!root || !hiddenInput || !daysEl || !titleEl) {
        return null;
    }

    let blocked = new Set();
    try {
        blocked = new Set(JSON.parse(root.dataset.blocked || '[]'));
    } catch {
        blocked = new Set();
    }

    const today = new Date();
    today.setHours(0, 0, 0, 0);
    let view = new Date(today.getFullYear(), today.getMonth(), 1);
    let selected = hiddenInput.value || '';

    const isBlocked = (ymd) => blocked.has(ymd);
    const isSelectable = (ymd) => !isPastDate(ymd) && !isBlocked(ymd);

    const setStatus = (message, tone = '') => {
        if (!statusEl) return;
        statusEl.textContent = message;
        statusEl.classList.remove('is-open', 'is-busy');
        if (tone) statusEl.classList.add(tone);
    };

    const syncChips = () => {
        document.querySelectorAll('[data-suggest-date]').forEach((chip) => {
            chip.classList.toggle('is-active', chip.dataset.suggestDate === selected);
        });
    };

    const selectDate = (ymd) => {
        if (!isSelectable(ymd)) {
            setStatus('That date is not available — pick an open day or use Quick line on WhatsApp.', 'is-busy');
            return;
        }

        selected = ymd;
        hiddenInput.value = ymd;
        setStatus(`Open — ${formatHumanDate(ymd)}. Complete the form and send on WhatsApp.`, 'is-open');
        syncChips();
        render();
    };

    const render = () => {
        const year = view.getFullYear();
        const month = view.getMonth();
        titleEl.textContent = view.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });

        const firstDow = (new Date(year, month, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        daysEl.innerHTML = '';
        let openInMonth = 0;

        for (let i = 0; i < firstDow; i++) {
            const pad = document.createElement('span');
            pad.className = 'booking-calendar__day is-empty';
            pad.setAttribute('aria-hidden', 'true');
            daysEl.appendChild(pad);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const ymd = toYmd(date);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'booking-calendar__day';

            const num = document.createElement('span');
            num.className = 'booking-calendar__day-num';
            num.textContent = String(day);
            const state = document.createElement('span');
            state.className = 'booking-calendar__day-state';
            btn.append(num, state);

            if (date < today) {
                btn.classList.add('is-past');
                btn.disabled = true;
                state.textContent = 'PAST';
                btn.setAttribute('aria-label', `${day} — past`);
            } else if (isBlocked(ymd)) {
                btn.classList.add('is-busy');
                btn.disabled = true;
                state.textContent = 'LOCK';
                btn.setAttribute('aria-label', `${day} — unavailable`);
            } else {
                btn.classList.add('is-open');
                state.textContent = 'OPEN';
                openInMonth += 1;
                btn.setAttribute('aria-label', `${day} — available`);
                btn.addEventListener('click', () => selectDate(ymd));
            }

            if (ymd === selected) {
                btn.classList.add('is-selected');
                state.textContent = 'PICK';
                btn.setAttribute('aria-pressed', 'true');
            }

            daysEl.appendChild(btn);
        }

        const futureDays = daysInMonth - [...Array(daysInMonth)].filter((_, i) => {
            const d = new Date(year, month, i + 1);
            return d < today;
        }).length;
        const openPct = futureDays > 0 ? Math.round((openInMonth / futureDays) * 100) : 0;

        if (openCountEl) {
            openCountEl.textContent = `${openInMonth} open slot${openInMonth === 1 ? '' : 's'} this month`;
        }
        if (meterEl) {
            meterEl.style.width = `${openPct}%`;
        }
    };

    root.querySelector('[data-cal-prev]')?.addEventListener('click', () => {
        view = new Date(view.getFullYear(), view.getMonth() - 1, 1);
        if (view < new Date(today.getFullYear(), today.getMonth(), 1)) {
            view = new Date(today.getFullYear(), today.getMonth(), 1);
        }
        render();
    });

    root.querySelector('[data-cal-next]')?.addEventListener('click', () => {
        view = new Date(view.getFullYear(), view.getMonth() + 1, 1);
        render();
    });

    document.querySelectorAll('[data-suggest-date]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const ymd = chip.dataset.suggestDate;
            if (!ymd) return;
            view = new Date(parseYmd(ymd).getFullYear(), parseYmd(ymd).getMonth(), 1);
            selectDate(ymd);
        });
    });

    render();
    if (!selected) {
        setStatus('Select an open date to continue.');
    } else if (isSelectable(selected)) {
        setStatus(`Open — ${formatHumanDate(selected)}. Complete the form and send on WhatsApp.`, 'is-open');
    }

    return {
        getSelected: () => selected,
        isSelectable,
        isBlocked,
    };
}

/* Transmission booking — validation + WhatsApp */
function initBooking() {
    const form = document.getElementById('booking-form');
    if (!form || document.body.dataset.booking !== '1') return;

    const calendar = initBookingCalendar();
    const djName = document.body.dataset.djName || 'DJ';
    const whatsapp = document.body.dataset.whatsapp || '';
    let template = '';
    try {
        template = JSON.parse(document.body.dataset.bookingTemplate || '""');
    } catch {
        template = document.body.dataset.bookingTemplate || '';
    }
    const errorEl = document.getElementById('booking-form-error');

    const showError = (message) => {
        if (!errorEl) return;
        errorEl.textContent = message;
        errorEl.hidden = !message;
    };

    const clearFieldErrors = () => {
        form.querySelectorAll('.field.is-invalid').forEach((f) => f.classList.remove('is-invalid'));
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!whatsapp) return;

        clearFieldErrors();
        showError('');

        const fd = new FormData(form);
        if (String(fd.get('website') || '').trim() !== '') {
            return;
        }

        const eventType = String(fd.get('event_type') || '').trim();
        const eventDate = String(fd.get('event_date') || '').trim();
        const location = String(fd.get('location') || '').trim();
        const guestName = String(fd.get('guest_name') || '').trim();

        if (!eventType) {
            form.querySelector('#event_type')?.closest('.field')?.classList.add('is-invalid');
            showError('Please choose an event type.');
            form.querySelector('#event_type')?.focus();
            return;
        }

        if (!eventDate) {
            form.querySelector('.field--date-picker')?.classList.add('is-invalid');
            showError('Please select an open date on the calendar.');
            document.getElementById('booking-calendar')?.focus();
            return;
        }

        if (calendar && !calendar.isSelectable(eventDate)) {
            form.querySelector('.field--date-picker')?.classList.add('is-invalid');
            showError('That date is no longer available. Please choose another open day.');
            return;
        }

        if (isPastDate(eventDate)) {
            form.querySelector('.field--date-picker')?.classList.add('is-invalid');
            showError('Please choose today or a future date.');
            return;
        }

        if (!guestName) {
            form.querySelector('#guest_name')?.closest('.field')?.classList.add('is-invalid');
            showError('Please enter your name.');
            form.querySelector('#guest_name')?.focus();
            return;
        }

        if (!location) {
            form.querySelector('#location')?.closest('.field')?.classList.add('is-invalid');
            showError('Please enter a location.');
            form.querySelector('#location')?.focus();
            return;
        }

        const message = buildBookingMessage(template, fd, djName);
        window.open(`https://wa.me/${whatsapp}?text=${encodeURIComponent(message)}`, '_blank');
    });
}

/* Pause deck light animations when hero leaves viewport */
function initHeroDeckLights() {
    const scene = document.querySelector('.hero-deck-scene');
    const hero = document.getElementById('hero');
    if (!scene || !hero || prefersReducedMotion) return;

    const setPaused = (paused) => {
        scene.classList.toggle('is-paused', paused);
        hero.classList.toggle('is-hero-paused', paused);
    };

    const io = new IntersectionObserver(
        ([entry]) => {
            setPaused(!entry.isIntersecting);
        },
        { threshold: 0.05 }
    );

    io.observe(hero);

    document.addEventListener('visibilitychange', () => {
        setPaused(document.hidden);
    });
}

/* Hero neon reveal — headlines + photo frame + video play/pause */
function initHeroDjPhoto() {
    const hero = document.getElementById('hero');
    if (!hero) return;

    const photoFrame = document.querySelector('.hero-dj-frame--neon');
    const headlineBlock = document.querySelector('.hero-headlines--neon');
    const video = photoFrame?.querySelector('.hero-dj-video');
    const allowVideo =
        video && !prefersReducedData && !prefersReducedMotion && video.dataset.autoplay === '1';

    const setRevealed = (visible) => {
        headlineBlock?.classList.toggle('is-revealed', visible);
        photoFrame?.classList.toggle('is-revealed', visible);
    };

    const setVideoPlayback = (visible) => {
        if (!video || !allowVideo) {
            video?.pause();
            return;
        }
        if (visible && !document.hidden) {
            const startPlayback = () => {
                if (video.preload !== 'auto') {
                    video.preload = 'auto';
                }
                if (video.readyState < 2) {
                    video.load();
                }
                video.play().catch(() => {});
            };
            const delay = document.documentElement.classList.contains('perf-lite') ? 350 : 120;
            setTimeout(startPlayback, delay);
        } else {
            video.pause();
        }
    };

    if (prefersReducedMotion) {
        setRevealed(true);
        video?.pause();
        return;
    }

    const io = new IntersectionObserver(
        ([entry]) => {
            const visible = entry.isIntersecting;
            setRevealed(visible);
            setVideoPlayback(visible);
        },
        { threshold: 0.15, rootMargin: '0px 0px -5% 0px' }
    );

    io.observe(hero);

    const rect = hero.getBoundingClientRect();
    if (rect.bottom > 0 && rect.top < window.innerHeight) {
        setRevealed(true);
        setVideoPlayback(true);
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            video?.pause();
        } else if (photoFrame?.classList.contains('is-revealed')) {
            setVideoPlayback(true);
        }
    });
}

/* Analytics — booking CTA click */
function initAnalytics() {
    const form = document.getElementById('booking-form');
    if (!form || typeof window.plausible !== 'function') return;

    form.addEventListener('submit', () => {
        window.plausible('Booking Submit');
    });
}

/* Signal Archive — lazy SoundCloud + smooth card focus */
function initSignalArchive() {
    const section = document.getElementById('music');
    if (!section) return;

    const cards = section.querySelectorAll('.signal-track');
    const iframes = section.querySelectorAll('.signal-track__player iframe[data-lazy-src]');

    if (!prefersReducedMotion) {
        const cardIo = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    entry.target.classList.toggle('is-active', entry.isIntersecting && entry.intersectionRatio > 0.4);
                });
            },
            { threshold: [0.25, 0.4, 0.6] }
        );
        cards.forEach((card) => cardIo.observe(card));
    }

    if (!iframes.length) return;

    const loadIframe = (iframe) => {
        if (!iframe.dataset.lazySrc) return;
        const player = iframe.closest('.signal-track__player');

        iframe.addEventListener(
            'load',
            () => {
                player?.classList.add('is-loaded');
                if (typeof window.plausible === 'function') {
                    window.plausible('SoundCloud Embed');
                }
            },
            { once: true }
        );

        iframe.src = iframe.dataset.lazySrc;
        iframe.removeAttribute('data-lazy-src');
    };

    const embedIo = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                loadIframe(entry.target);
                embedIo.unobserve(entry.target);
            });
        },
        { rootMargin: '180px 0px', threshold: 0.01 }
    );

    iframes.forEach((iframe) => embedIo.observe(iframe));
}

/* Gallery lightbox */
function initGalleryLightbox() {
    const lightbox = document.getElementById('gallery-lightbox');
    const img = lightbox?.querySelector('.gallery-lightbox__img');
    const video = lightbox?.querySelector('.gallery-lightbox__video');
    const caption = lightbox?.querySelector('.gallery-lightbox__caption');
    const closeBtn = lightbox?.querySelector('.gallery-lightbox__close');
    const items = document.querySelectorAll('.gallery-item[data-gallery-src], .gallery-item[data-gallery-video-src], #gallery-video-carousel');

    if (!lightbox || !img || !video || !items.length) return;

    let lastFocused = null;

    const focusableSelector = 'button, [href], [tabindex]:not([tabindex="-1"])';

    const trapFocus = (e) => {
        if (e.key !== 'Tab' || lightbox.hidden) return;

        const focusable = [...lightbox.querySelectorAll(focusableSelector)].filter(
            (el) => !el.hasAttribute('disabled')
        );
        if (!focusable.length) return;

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    };

    const close = () => {
        lightbox.hidden = true;
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('gallery-lightbox-open');
        img.removeAttribute('src');
        video.pause();
        video.removeAttribute('src');
        video.innerHTML = '';
        video.hidden = true;
        img.hidden = false;
        document.removeEventListener('keydown', trapFocus);
        lastFocused?.focus();
    };

    const openImage = (src, text) => {
        lastFocused = document.activeElement;
        video.pause();
        video.removeAttribute('src');
        video.innerHTML = '';
        video.hidden = true;
        img.hidden = false;
        img.src = src;
        img.alt = text || 'Gallery image';
        if (caption) {
            caption.textContent = '';
            caption.hidden = true;
        }
        lightbox.hidden = false;
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.classList.add('gallery-lightbox-open');
        closeBtn?.focus();
        document.addEventListener('keydown', trapFocus);
    };

    const openVideo = (src, type, text) => {
        lastFocused = document.activeElement;
        img.removeAttribute('src');
        img.hidden = true;
        video.hidden = false;
        video.innerHTML = '';
        const source = document.createElement('source');
        source.src = src;
        source.type = type || 'video/mp4';
        video.appendChild(source);
        video.load();
        video.currentTime = 0;
        video.play().catch(() => {});
        if (caption) {
            caption.textContent = text || '';
            caption.hidden = !text;
        }
        lightbox.hidden = false;
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.classList.add('gallery-lightbox-open');
        closeBtn?.focus();
        document.addEventListener('keydown', trapFocus);
    };

    items.forEach((item) => {
        item.addEventListener('click', () => {
            const videoSrc = item.dataset.galleryVideoSrc;
            if (videoSrc) {
                openVideo(videoSrc, item.dataset.galleryVideoType || 'video/mp4', item.dataset.galleryCaption || '');
                return;
            }

            const imageSrc = item.dataset.gallerySrc;
            if (imageSrc) {
                openImage(imageSrc, item.dataset.galleryCaption || '');
            }
        });
    });

    closeBtn?.addEventListener('click', close);
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) close();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !lightbox.hidden) close();
    });
}

/* Gallery videos — looping short preview carousel */
function initGalleryVideoCarousel() {
    const root = document.getElementById('gallery-video-carousel');
    if (!root) return;

    const cards = [...root.querySelectorAll('.gallery-video-card')];
    const player = root.querySelector('.gallery-video-deck__player');
    const ticksWrap = root.querySelector('[data-gallery-ticks]');
    const progressEl = root.querySelector('[data-gallery-progress]');
    const counterEl = root.querySelector('[data-gallery-counter]');
    if (!cards.length || !player) return;

    let active = 0;
    let timer = null;
    let progressTimer = null;
    const previewSeconds = Math.max(
        ...cards.map((card) => Number(card.dataset.previewSeconds || '10'))
    );
    const intervalMs = (previewSeconds + 1) * 1000;

    const activateCard = (card) => {
        const src = card.dataset.galleryVideoSrc || '';
        const type = card.dataset.galleryVideoType || 'video/mp4';
        const clipSeconds = Number(card.dataset.previewSeconds || String(previewSeconds));
        player.muted = true;
        player.defaultMuted = true;
        player.setAttribute('muted', '');
        player.playsInline = true;
        player.setAttribute('playsinline', '');
        player.autoplay = true;
        player.preload = 'auto';
        player.dataset.previewSeconds = String(clipSeconds);

        if (!player.dataset.previewBound) {
            player.addEventListener('timeupdate', () => {
                const max = Number(player.dataset.previewSeconds || String(previewSeconds));
                if (player.currentTime >= max) {
                    player.currentTime = 0;
                }
            });
            player.dataset.previewBound = '1';
        }

        let source = player.querySelector('source');
        if (!source) {
            source = document.createElement('source');
            player.appendChild(source);
        }
        const currentSrc = source.getAttribute('src') || '';
        if (currentSrc !== src) {
            source.setAttribute('src', src);
            source.setAttribute('type', type);
            player.load();
        }
        player.addEventListener(
            'loadedmetadata',
            () => {
                const duration = Number.isFinite(player.duration) ? player.duration : 0;
                const capped = duration > 0 ? Math.max(1, Math.min(clipSeconds, duration - 0.15)) : clipSeconds;
                player.dataset.previewSeconds = String(capped);
            },
            { once: true }
        );
        player.currentTime = 0;
        const tryPlay = () => player.play().catch(() => {});
        player.addEventListener('canplay', tryPlay, { once: true });
        tryPlay();
        setTimeout(tryPlay, 250);
    };

    const deactivateCard = (card) => {
        if (!card.classList.contains('is-active')) return;
        player.pause();
    };

    const render = () => {
        cards.forEach((card, index) => {
            const isActive = index === active;
            card.classList.toggle('is-active', isActive);
            if (isActive) {
                activateCard(card);
                root.dataset.galleryVideoSrc = card.dataset.galleryVideoSrc || '';
                root.dataset.galleryVideoType = card.dataset.galleryVideoType || 'video/mp4';
                root.dataset.galleryCaption = '';
            } else {
                deactivateCard(card);
            }
        });

        ticksWrap?.querySelectorAll('.gallery-video-deck__tick').forEach((tick, index) => {
            tick.classList.toggle('is-active', index === active);
            tick.setAttribute('aria-selected', index === active ? 'true' : 'false');
        });

        if (counterEl) {
            const pad = (n) => String(n).padStart(2, '0');
            counterEl.textContent = `${pad(active + 1)} / ${pad(cards.length)}`;
        }
    };

    const goTo = (index) => {
        active = (index + cards.length) % cards.length;
        render();
    };

    const resetProgress = () => {
        if (!progressEl) return;
        progressEl.style.transition = 'none';
        progressEl.style.width = '0%';
        progressEl.offsetHeight;
        progressEl.style.transition = 'width 0.1s linear';
    };

    const runProgress = () => {
        if (!progressEl || prefersReducedMotion || cards.length < 2) return;
        resetProgress();
        if (progressTimer) clearInterval(progressTimer);
        const started = performance.now();
        progressTimer = setInterval(() => {
            const pct = Math.min(100, ((performance.now() - started) / intervalMs) * 100);
            progressEl.style.width = `${pct}%`;
            if (pct >= 100 && progressTimer) {
                clearInterval(progressTimer);
            }
        }, 50);
    };

    const start = () => {
        if (cards.length < 2 || prefersReducedMotion) return;
        if (timer) clearInterval(timer);
        runProgress();
        timer = setInterval(() => {
            goTo(active + 1);
            runProgress();
        }, intervalMs);
    };

    const stop = () => {
        if (timer) clearInterval(timer);
        if (progressTimer) clearInterval(progressTimer);
        timer = null;
        progressTimer = null;
    };

    if (cards.length > 1 && ticksWrap) {
        cards.forEach((_, idx) => {
            const tick = document.createElement('button');
            tick.type = 'button';
            tick.className = 'gallery-video-deck__tick';
            tick.setAttribute('role', 'tab');
            tick.setAttribute('aria-label', `Video ${idx + 1}`);
            tick.addEventListener('click', () => {
                goTo(idx);
                start();
            });
            ticksWrap.appendChild(tick);
        });
    }

    cards.forEach((card, idx) => {
        card.addEventListener('mouseenter', () => {
            stop();
            goTo(idx);
        });
    });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stop();
        } else {
            start();
        }
    });

    goTo(0);
    start();

    const gallerySection = document.getElementById('gallery');
    if (gallerySection) {
        const visibilityIo = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    goTo(active);
                    start();
                } else {
                    stop();
                    player.pause();
                }
            },
            { threshold: 0.12 }
        );
        visibilityIo.observe(gallerySection);
    }
}

/* Voices — holographic deck carousel */
function initVoicesCarousel() {
    const root = document.getElementById('voices-carousel');
    if (!root) return;

    const slides = [...root.querySelectorAll('.voice-slide')];
    const ticksWrap = root.querySelector('[data-voices-ticks]');
    const prevBtn = root.querySelector('[data-voices-prev]');
    const nextBtn = root.querySelector('[data-voices-next]');
    const counterEl = root.querySelector('[data-voices-counter]');
    const progressEl = root.querySelector('[data-voices-progress]');

    if (!slides.length) return;

    const pad = (n) => String(n).padStart(2, '0');
    let index = 0;
    let timer = null;
    let progressTimer = null;
    const intervalMs = 6000;

    const goTo = (nextIndex) => {
        index = (nextIndex + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === index;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
        });
        ticksWrap?.querySelectorAll('.voices-deck__tick').forEach((tick, i) => {
            tick.classList.toggle('is-active', i === index);
            tick.setAttribute('aria-selected', i === index ? 'true' : 'false');
        });
        if (counterEl) {
            counterEl.textContent = `${pad(index + 1)} / ${pad(slides.length)}`;
        }
    };

    const resetProgress = () => {
        if (!progressEl) return;
        progressEl.style.transition = 'none';
        progressEl.style.width = '0%';
        progressEl.offsetHeight;
        progressEl.style.transition = 'width 0.1s linear';
    };

    const runProgress = () => {
        if (!progressEl || prefersReducedMotion) return;
        resetProgress();
        if (progressTimer) clearInterval(progressTimer);
        const started = performance.now();
        progressTimer = setInterval(() => {
            const pct = Math.min(100, ((performance.now() - started) / intervalMs) * 100);
            progressEl.style.width = `${pct}%`;
            if (pct >= 100 && progressTimer) {
                clearInterval(progressTimer);
            }
        }, 50);
    };

    if (slides.length >= 2 && ticksWrap) {
        slides.forEach((_, i) => {
            const tick = document.createElement('button');
            tick.type = 'button';
            tick.className = 'voices-deck__tick';
            tick.setAttribute('role', 'tab');
            tick.setAttribute('aria-label', `Testimonial ${i + 1}`);
            tick.addEventListener('click', () => {
                goTo(i);
                restartAutoplay();
            });
            ticksWrap.appendChild(tick);
        });
    }

    const stopAutoplay = () => {
        if (timer) clearInterval(timer);
        if (progressTimer) clearInterval(progressTimer);
        timer = null;
        progressTimer = null;
    };

    const startAutoplay = () => {
        if (prefersReducedMotion || slides.length < 2) return;
        stopAutoplay();
        runProgress();
        timer = setInterval(() => {
            goTo(index + 1);
            runProgress();
        }, intervalMs);
    };

    const restartAutoplay = () => {
        stopAutoplay();
        startAutoplay();
    };

    prevBtn?.addEventListener('click', () => {
        goTo(index - 1);
        restartAutoplay();
    });

    nextBtn?.addEventListener('click', () => {
        goTo(index + 1);
        restartAutoplay();
    });

    root.addEventListener('mouseenter', stopAutoplay);
    root.addEventListener('mouseleave', startAutoplay);
    root.addEventListener('focusin', stopAutoplay);
    root.addEventListener('focusout', startAutoplay);

    goTo(0);
    if (slides.length >= 2) {
        startAutoplay();
    }

    const voicesSection = document.getElementById('voices');
    if (voicesSection && slides.length >= 2) {
        const visibilityIo = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    startAutoplay();
                } else {
                    stopAutoplay();
                }
            },
            { threshold: 0.12 }
        );
        visibilityIo.observe(voicesSection);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initPerfToggle();
    initPerfFpsProbe();
    initReveal();
    initSectionNav();
    initMagnetic();
    initBooking();
    initHeroDeckLights();
    initHeroDjPhoto();
    initSignalArchive();
    initGalleryLightbox();
    initGalleryVideoCarousel();
    initVoicesCarousel();
    initAnalytics();

    document.querySelector('.hero')?.classList.add('is-visible');
});

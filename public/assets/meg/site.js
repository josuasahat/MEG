/* PT Main Epic Global — site interactions (no framework, no build step) */
(function () {
    'use strict';

    var doc = document;
    var root = doc.documentElement;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $ = function (s, c) { return (c || doc).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

    if (window.lucide) window.lucide.createIcons();

    /* broken images: hide gracefully and let the container's surface show */
    $$('img').forEach(function (img) {
        var mark = function () {
            img.classList.add('is-broken');
            var label = img.parentNode && img.parentNode.querySelector('.bead__text');
            if (label) label.hidden = false;   // partner card without its logo shows the name
        };
        if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) mark();
        else img.addEventListener('error', mark);
    });

    /* ---------- hero loom + load sequence ---------- */
    var hero = $('.hero');
    var loomCanvas = $('.hero__loom');
    var markWoven = function () { if (hero) hero.classList.add('is-woven'); };
    if (loomCanvas && window.MEGLoom) {
        // the copy arrives as the shuttle reaches the middle of the weave
        setTimeout(markWoven, reduce ? 0 : 450);
        window.MEGLoom(loomCanvas, { focusX: $('.hero__frame') ? 0.5 : 0.74 });
    } else {
        markWoven();
    }

    /* hero image: gentle tilt toward the pointer */
    var frame = $('.hero__frame');
    if (frame && !reduce) {
        var card = $('.hero__frame-card', frame);
        frame.addEventListener('pointermove', function (e) {
            var r = frame.getBoundingClientRect();
            card.style.setProperty('--ry', (((e.clientX - r.left) / r.width) - 0.5) * 10 + 'deg');
            card.style.setProperty('--rx', (((e.clientY - r.top) / r.height) - 0.5) * -10 + 'deg');
        });
        frame.addEventListener('pointerleave', function () {
            card.style.setProperty('--rx', '0deg'); card.style.setProperty('--ry', '0deg');
        });
    }

    /* ---------- nav: solid on scroll, progress thread, active section ---------- */
    var nav = $('.nav');
    var progress = $('.progress');
    var ticking = false;
    function onScroll() {
        var y = window.scrollY;
        if (nav) nav.classList.toggle('is-solid', y > 40);
        if (progress) {
            var max = root.scrollHeight - window.innerHeight;
            progress.style.setProperty('--p', max > 0 ? (y / max).toFixed(4) : 0);
        }
        updateProcess();
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
    }, { passive: true });

    var navLinks = $$('.nav__links a[href^="#"]');
    if ('IntersectionObserver' in window && navLinks.length) {
        var byId = {};
        navLinks.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                navLinks.forEach(function (a) { a.removeAttribute('aria-current'); });
                var link = byId[en.target.id];
                if (link) link.setAttribute('aria-current', 'true');
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        Object.keys(byId).forEach(function (id) { var s = doc.getElementById(id); if (s) spy.observe(s); });
    }

    /* mobile menu */
    var toggle = $('.nav__toggle');
    var menu = $('#menu');
    function setMenu(open) {
        if (!toggle || !menu) return;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        menu.classList.toggle('is-open', open);
        menu.toggleAttribute('inert', !open);
        doc.body.style.overflow = open ? 'hidden' : '';
        if (open) { var first = $('a', menu); if (first) setTimeout(function () { first.focus(); }, 200); }
    }
    if (toggle && menu) {
        menu.setAttribute('inert', '');
        toggle.addEventListener('click', function () { setMenu(toggle.getAttribute('aria-expanded') !== 'true'); });
        $$('a', menu).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
        doc.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && menu.classList.contains('is-open')) { setMenu(false); toggle.focus(); }
        });
        window.addEventListener('resize', function () { if (window.innerWidth > 960) setMenu(false); });
    }

    /* ---------- services: tabs on desktop, accordion on mobile ---------- */
    var svcList = $('.svc-list');
    if (svcList) {
        var tabs = $$('.svc__tab', svcList);
        var mq = window.matchMedia('(max-width: 900px)');
        svcList.style.setProperty('--rows', tabs.length);

        function selectTab(tab, focus) {
            var accordion = mq.matches;
            var already = tab.getAttribute('aria-expanded') === 'true';
            tabs.forEach(function (t) {
                var on = t === tab && !(accordion && already);
                t.setAttribute('aria-expanded', String(on));
                var panel = doc.getElementById(t.getAttribute('aria-controls'));
                if (!panel) return;
                if (on) {
                    var wasHidden = panel.hidden;
                    panel.hidden = false;
                    if (wasHidden && !reduce) {
                        panel.classList.remove('is-entering'); void panel.offsetWidth; panel.classList.add('is-entering');
                    }
                } else {
                    panel.hidden = true;
                }
            });
            if (focus) tab.focus();
        }
        tabs.forEach(function (tab, idx) {
            tab.addEventListener('click', function () { selectTab(tab); });
            tab.addEventListener('keydown', function (e) {
                if (mq.matches) return;
                var next = null;
                if (e.key === 'ArrowDown' || e.key === 'ArrowRight') next = tabs[(idx + 1) % tabs.length];
                if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') next = tabs[(idx - 1 + tabs.length) % tabs.length];
                if (e.key === 'Home') next = tabs[0];
                if (e.key === 'End') next = tabs[tabs.length - 1];
                if (next) { e.preventDefault(); selectTab(next, true); }
            });
            // on desktop, hovering previews the service
            tab.addEventListener('pointerenter', function (e) {
                if (!mq.matches && e.pointerType === 'mouse') selectTab(tab);
            });
        });
        mq.addEventListener && mq.addEventListener('change', function () {
            var cur = tabs.filter(function (t) { return t.getAttribute('aria-expanded') === 'true'; })[0] || tabs[0];
            if (!mq.matches) { tabs.forEach(function (t) { t.setAttribute('aria-expanded', 'false'); }); selectTab(cur); }
        });
    }

    /* "Diskusikan layanan ini" pre-selects the service in the contact form */
    $$('[data-pick-service]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var select = $('#f-service');
            if (!select) return;
            var val = btn.getAttribute('data-pick-service');
            $$('option', select).forEach(function (o) { if (o.value === val) select.value = val; });
            setTimeout(function () { var msg = $('#f-message'); if (msg) msg.focus({ preventScroll: true }); }, reduce ? 0 : 700);
        });
    });

    /* ---------- stats: count up when seen ---------- */
    var counters = $$('[data-count]');
    function runCounter(el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        if (reduce) { el.textContent = target + suffix; return; }
        var start = null, dur = 1400;
        function step(ts) {
            if (!start) start = ts;
            var p = Math.min((ts - start) / dur, 1);
            el.textContent = Math.round((1 - Math.pow(1 - p, 3)) * target) + suffix;
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }
    if (counters.length && 'IntersectionObserver' in window) {
        var co = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { runCounter(en.target); co.unobserve(en.target); } });
        }, { threshold: 0.6 });
        counters.forEach(function (el) { co.observe(el); });
    }

    /* ---------- process: thread follows scroll ---------- */
    var proc = $('.process');
    var procSteps = proc ? $$('.step', proc) : [];
    function updateProcess() {
        if (!proc) return;
        var r = proc.getBoundingClientRect();
        var vh = window.innerHeight;
        var vertical = window.innerWidth <= 860;
        var t = vertical
            ? (vh * 0.65 - r.top) / r.height
            : (vh * 0.85 - r.top) / (vh * 0.45);
        t = Math.max(0, Math.min(1, t));
        proc.style.setProperty('--t', t.toFixed(3));
        procSteps.forEach(function (s, i) {
            var at = procSteps.length > 1 ? i / (procSteps.length - 1) : 0;
            s.classList.toggle('is-reached', t >= at - 0.02 && t > 0);
        });
    }
    onScroll();

    /* ---------- portfolio: filter + detail dialog ---------- */
    var chips = $$('.chip[data-filter]');
    var works = $$('.work');
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            var f = chip.getAttribute('data-filter');
            var apply = function () {
                chips.forEach(function (c) { c.setAttribute('aria-pressed', String(c === chip)); });
                works.forEach(function (w) { w.hidden = !(f === '*' || w.getAttribute('data-cat') === f); });
            };
            if (doc.startViewTransition && !reduce) doc.startViewTransition(apply); else apply();
            var live = $('#works-status');
            if (live) {
                var n = works.filter(function (w) { return !w.hidden; }).length;
                live.textContent = n + ' proyek ditampilkan';
            }
        });
    });

    function openDialog(dlg, opener) {
        if (!dlg) return;
        dlg._opener = opener;
        if (dlg.showModal) dlg.showModal(); else dlg.setAttribute('open', '');
        doc.body.style.overflow = 'hidden';
    }
    $$('dialog.dialog').forEach(function (dlg) {
        dlg.addEventListener('close', function () {
            doc.body.style.overflow = '';
            if (dlg._opener) dlg._opener.focus();
        });
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
        $$('[data-close]', dlg).forEach(function (b) { b.addEventListener('click', function () { dlg.close(); }); });
    });

    var workDlg = $('#work-dialog');
    $$('.work__btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var d;
            try { d = JSON.parse(btn.getAttribute('data-work')); } catch (e) { return; }
            var img = $('[data-w="img"]', workDlg);
            var media = $('.dialog__media', workDlg);
            img.onerror = function () { media.hidden = true; };
            if (d.image) { media.hidden = false; img.alt = d.title; img.src = d.image; } else { media.hidden = true; img.removeAttribute('src'); }
            $('[data-w="cat"]', workDlg).textContent = d.category || '';
            $('[data-w="title"]', workDlg).textContent = d.title;
            var client = $('[data-w="client"]', workDlg);
            client.textContent = d.client ? 'Klien: ' + d.client : '';
            client.hidden = !d.client;
            var desc = $('[data-w="desc"]', workDlg);
            desc.textContent = d.description || '';
            desc.hidden = !d.description;
            var tags = $('[data-w="tags"]', workDlg);
            tags.innerHTML = '';
            (d.tags || []).forEach(function (t) { var li = doc.createElement('li'); li.textContent = t; tags.appendChild(li); });
            var link = $('[data-w="link"]', workDlg);
            if (d.url) { link.href = d.url; link.hidden = false; } else { link.hidden = true; }
            openDialog(workDlg, btn);
        });
    });

    var certDlg = $('#cert-dialog');
    $$('.cert[data-cert]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var d;
            try { d = JSON.parse(btn.getAttribute('data-cert')); } catch (e) { return; }
            var img = $('[data-c="img"]', certDlg);
            var media = $('.dialog__media', certDlg);
            img.onerror = function () { media.hidden = true; };
            if (d.image) { media.hidden = false; img.alt = d.name; img.src = d.image; } else { media.hidden = true; }
            $('[data-c="type"]', certDlg).textContent = d.type;
            $('[data-c="name"]', certDlg).textContent = d.name;
            $('[data-c="meta"]', certDlg).textContent = d.meta || '';
            openDialog(certDlg, btn);
        });
    });

    /* ---------- contact: copy buttons, char count, submit state ---------- */
    var toastEl = $('.toast');
    var toastTimer;
    function toast(msg) {
        if (!toastEl) return;
        $('span', toastEl).textContent = msg;
        toastEl.classList.add('is-on');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toastEl.classList.remove('is-on'); }, 2400);
    }
    $$('.copy[data-copy]').forEach(function (b) {
        b.addEventListener('click', function () {
            var text = b.getAttribute('data-copy');
            var done = function () {
                b.classList.add('is-done');
                var label = $('.copy__label', b); var old = label.textContent;
                label.textContent = 'Tersalin';
                toast(text + ' disalin ke clipboard');
                setTimeout(function () { b.classList.remove('is-done'); label.textContent = old; }, 1800);
            };
            if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(text).then(done);
            else {
                var ta = doc.createElement('textarea'); ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
                doc.body.appendChild(ta); ta.select();
                try { doc.execCommand('copy'); done(); } catch (e) { /* ignore */ }
                doc.body.removeChild(ta);
            }
        });
    });

    /* ---------- partners: logo cards strung on a thread ----------
       The strand drifts, follows the page's scroll speed and can be dragged.
       Cards hang from the thread and swing when it speeds up or stops; the
       cards near the cursor grow toward it. */
    var strand = $('[data-strand]');
    if (strand) (function () {
        var clamp = function (v, a, b) { return Math.max(a, Math.min(b, v)); };
        var track = $('.strand__track', strand);
        var list = $('.strand__list', strand);
        var beads = $$('.bead', strand).map(function (el, i) {
            return { el: el, card: $('.bead__card', el), c: 0, ang: 0, av: 0, lift: 0, k: 0.05 + (i % 5) * 0.012 };
        });
        var BASE = reduce ? 0 : 0.55;              // px per 60fps frame, leftwards
        var x = 0, half = 1, speed = BASE, fling = 0, held = false, drag = null, suppressClick = false;
        var mx = null, scrollV = 0, lastY = window.scrollY, last = 0, raf = 0, visible = false, prevX = 0, vs = -BASE;
        var hot = null, pinned = false;

        function measure() {
            half = list.offsetWidth || 1;
            beads.forEach(function (b) { b.c = b.el.parentNode.offsetLeft + b.el.offsetLeft + b.el.offsetWidth / 2; });
        }
        function wrap() { while (x <= -half) x += half; while (x > 0) x -= half; }
        function setHot(b, pin) {
            if (hot && hot !== b) hot.el.classList.remove('is-hot');
            hot = b; pinned = !!(b && pin);
            if (b) b.el.classList.add('is-hot');
        }
        function beadOf(el) { var li = el && el.closest && el.closest('.bead'); if (!li) return null; for (var i = 0; i < beads.length; i++) if (beads[i].el === li) return beads[i]; return null; }

        function frame(t) {
            raf = 0;
            var dt = last ? Math.min(3, (t - last) / 16.67) : 1; last = t;
            var y = window.scrollY, dy = y - lastY; lastY = y;
            scrollV += (dy - scrollV) * 0.15;
            if (Math.abs(scrollV) < 0.02) scrollV = 0;

            if (!drag) {
                var target = held ? 0 : BASE + (reduce ? 0 : scrollV * 0.4);
                speed += (target - speed) * 0.07;
                x += (-speed + fling) * dt;
                fling *= Math.pow(0.93, dt);
                if (Math.abs(fling) < 0.02) fling = 0;
            }
            wrap();
            var v = (x - prevX) / dt; prevX = x;
            if (Math.abs(v) > half / 2) v = 0;     // ignore the jump when the strand wraps around
            track.style.transform = 'translate3d(' + x.toFixed(2) + 'px,0,0)';

            var w = strand.clientWidth, busy = false;
            // swing reacts to changes in speed (v against its slow average), so any steady motion hangs still
            vs += (v - vs) * 0.05 * dt;
            var swingTarget = reduce ? 0 : clamp((v - vs) * -1.6, -9, 9);
            for (var i = 0; i < beads.length; i++) {
                var b = beads[i];
                var cx = b.c + x;
                if (cx < -200 || cx > w + 200) { if (b.ang || b.lift) { b.ang = 0; b.av = 0; b.lift = 0; b.card.style.transform = ''; } continue; }
                b.av += (swingTarget - b.ang) * b.k;
                b.av *= 0.86;
                b.ang += b.av * dt;
                var near = mx === null ? 0 : Math.max(0, 1 - Math.abs(cx - mx) / 260);
                near = near * near * (3 - 2 * near);   // smoothstep
                var liftTarget = (b === hot ? 1.25 : near) * (reduce ? 0 : 1);
                b.lift += (liftTarget - b.lift) * 0.18;
                if (Math.abs(b.av) > 0.01 || Math.abs(b.ang - swingTarget) > 0.05 || Math.abs(b.lift - liftTarget) > 0.005) busy = true;
                b.card.style.transform = 'rotate(' + b.ang.toFixed(2) + 'deg) scale(' + (1 + b.lift * 0.07).toFixed(4) + ')';
            }
            if (speed > 0.01 || fling || drag || scrollV || Math.abs(speed - (held ? 0 : BASE)) > 0.01 || Math.abs(v - vs) > 0.02) busy = true;
            if (visible && busy) raf = requestAnimationFrame(frame); else last = 0;
        }
        function kick() { if (!raf && visible) raf = requestAnimationFrame(frame); }

        /* mouse: hold the strand, light the thread and raise the cards near the cursor */
        strand.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { held = true; kick(); } });
        strand.addEventListener('pointerleave', function (e) {
            if (e.pointerType !== 'mouse' || drag) return;
            held = false; mx = null; strand.style.setProperty('--mx', '-999px');
            if (!pinned) setHot(null);
            kick();
        });
        strand.addEventListener('pointermove', function (e) {
            if (e.pointerType !== 'mouse') return;
            var r = strand.getBoundingClientRect();
            mx = e.clientX - r.left;
            strand.style.setProperty('--mx', mx.toFixed(0) + 'px');
            if (!drag && !pinned) setHot(beadOf(e.target.closest('.bead__card')));
            kick();
        });

        /* drag to scrub, with inertia on release */
        strand.addEventListener('pointerdown', function (e) {
            if (e.button !== 0) return;
            drag = { id: e.pointerId, sx: e.clientX, lx: e.clientX, lt: performance.now(), v: 0, moved: false };
            fling = 0; speed = 0;
        });
        strand.addEventListener('pointermove', function (e) {
            if (!drag || drag.id !== e.pointerId) return;
            var now = performance.now(), dx = e.clientX - drag.lx;
            if (!drag.moved && Math.abs(e.clientX - drag.sx) > 6) {
                drag.moved = true; strand.classList.add('is-dragging');
                try { strand.setPointerCapture(e.pointerId); } catch (err) { /* ignore */ }
            }
            if (drag.moved) {
                x += dx;
                drag.v = drag.v * 0.6 + (dx / Math.max(1, now - drag.lt)) * 16.67 * 0.4;
                kick();
            }
            drag.lx = e.clientX; drag.lt = now;
        });
        function endDrag(e) {
            if (!drag || drag.id !== e.pointerId) return;
            var d = drag; drag = null; strand.classList.remove('is-dragging');
            if (e.pointerType === 'mouse') held = strand.matches(':hover');
            if (d.moved) { fling = clamp(d.v, -60, 60); suppressClick = true; }
            else if (e.type === 'pointerup' && e.pointerType !== 'mouse') {
                // tap on touch: show the partner's name; a second tap on a linked card opens it
                var b = beadOf(e.target);
                if (b && b !== hot) {
                    setHot(b, true); held = true;
                    if (b.card.tagName === 'A') suppressClick = true;
                } else if (!b) { setHot(null); held = false; }
            }
            kick();
        }
        strand.addEventListener('pointerup', endDrag);
        strand.addEventListener('pointercancel', endDrag);
        strand.addEventListener('click', function (e) { if (suppressClick) { e.preventDefault(); suppressClick = false; } }, true);
        strand.addEventListener('dragstart', function (e) { e.preventDefault(); });
        doc.addEventListener('pointerdown', function (e) { if (pinned && !strand.contains(e.target)) { setHot(null); held = false; kick(); } });

        /* keyboard: bring the focused card to the middle */
        strand.addEventListener('focusin', function (e) {
            var b = beadOf(e.target);
            if (!b) return;
            held = true; speed = 0; fling = 0;
            x = -(b.c - strand.clientWidth / 2); wrap(); prevX = x; vs = 0;
            setHot(b, true); kick();
        });
        strand.addEventListener('focusout', function (e) {
            if (!strand.contains(e.relatedTarget)) { setHot(null); held = false; kick(); }
        });

        window.addEventListener('scroll', kick, { passive: true });
        window.addEventListener('resize', function () { measure(); kick(); });
        if (doc.fonts && doc.fonts.ready) doc.fonts.ready.then(function () { measure(); kick(); });
        $$('img', strand).forEach(function (img) { img.addEventListener('load', measure); });
        measure();

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (en) { visible = en[0].isIntersecting; if (visible) kick(); }, { rootMargin: '60px 0px' }).observe(strand);
        } else { visible = true; kick(); }
    })();

    var msg = $('#f-message');
    var count = $('#f-message-count');
    if (msg && count) {
        var max = parseInt(msg.getAttribute('maxlength'), 10) || 5000;
        var upd = function () { count.textContent = msg.value.length + ' / ' + max; };
        msg.addEventListener('input', upd); upd();
    }

    var form = $('#contact-form');
    if (form) {
        form.addEventListener('submit', function () {
            var btn = $('button[type="submit"]', form);
            if (btn) { btn.setAttribute('aria-busy', 'true'); $('.btn__label', btn).textContent = 'Mengirim pesan'; }
        });
        $$('.field__input', form).forEach(function (inp) {
            inp.addEventListener('input', function () { inp.removeAttribute('aria-invalid'); });
        });
    }

    /* scroll the visitor back to the form after a validation error or success */
    var flash = $('[data-scroll-here]');
    if (flash) setTimeout(function () { flash.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' }); }, 300);
})();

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

    /* ---------- partners: two woven rows that drift, follow scroll, and can be dragged ---------- */
    var allies = $('.allies');
    if (allies) (function () {
        var clamp = function (v, a, b) { return Math.max(a, Math.min(b, v)); };
        var rows = $$('.allies__row', allies).map(function (row) {
            return {
                el: row, track: $('.allies__track', row), list: $('.allies__list', row),
                dir: row.hasAttribute('data-reverse') ? 1 : -1,
                x: 0, speed: 0, fling: 0, half: 1, held: false, drag: null, suppressClick: false
            };
        });
        var BASE = reduce ? 0 : 0.7;               // px per 60fps frame
        var card = $('.allies__card', allies);
        var cardLogo = $('.allies__card-logo', card);
        var cardName = $('.allies__card-name', card);
        var cardLink = $('.allies__card-link', card);
        var cardFor = null, pinned = false;
        var cx = 0, cy = 0, tx = 0, ty = 0, tilt = 0, cardLive = false;
        var scrollV = 0, lastY = window.scrollY, last = 0, raf = 0, visible = false;

        function measure() {
            rows.forEach(function (r) { r.half = r.list.offsetWidth || 1; r.x = ((r.x % r.half) - r.half) % r.half; });
        }
        function wrap(r) {
            while (r.x <= -r.half) r.x += r.half;
            while (r.x > 0) r.x -= r.half;
        }
        function rowOf(el) { for (var i = 0; i < rows.length; i++) if (rows[i].el.contains(el)) return rows[i]; return null; }

        /* the logo tag */
        function initials(name) {
            return name.split(/\s+/).filter(Boolean).slice(0, 2).map(function (w) { return w.charAt(0).toUpperCase(); }).join('');
        }
        function fillCard(ally) {
            if (cardFor === ally) return;
            cardFor = ally;
            var name = ally.getAttribute('data-name'), logo = ally.getAttribute('data-logo'), url = ally.getAttribute('data-url');
            cardName.textContent = name;
            cardLogo.innerHTML = '';
            var mono = doc.createElement('span'); mono.className = 'mono'; mono.textContent = initials(name);
            if (logo) {
                var img = doc.createElement('img'); img.alt = ''; img.src = logo;
                img.onerror = function () { if (img.parentNode) img.replaceWith(mono); };
                cardLogo.appendChild(img);
            } else {
                cardLogo.appendChild(mono);
            }
            if (url) { cardLink.href = url; cardLink.hidden = false; } else { cardLink.hidden = true; }
            $$('.ally.is-active', allies).forEach(function (a) { if (a !== ally) a.classList.remove('is-active'); });
        }
        function showCard(ally, x, y, pin) {
            fillCard(ally);
            tx = x; ty = y;
            if (!cardLive) { cx = x; cy = y; tilt = 0; }
            cardLive = true; pinned = !!pin;
            card.classList.add('is-on');
            card.classList.toggle('is-pinned', pinned);
            if (pin) ally.classList.add('is-active');
            kick();
        }
        function hideCard() {
            cardLive = false; pinned = false; cardFor = null;
            card.classList.remove('is-on', 'is-pinned');
            $$('.ally.is-active', allies).forEach(function (a) { a.classList.remove('is-active'); });
            rows.forEach(function (r) { if (!r.drag) r.held = false; });
        }
        function anchorFor(ally) {
            var b = ally.getBoundingClientRect();
            // keep the tag inside the viewport
            return { x: clamp(b.left + b.width / 2, 130, window.innerWidth - 130), y: Math.min(b.bottom + 8, window.innerHeight - 190) };
        }

        /* animation loop: runs only while the section is on screen and something moves */
        function frame(t) {
            raf = 0;
            var dt = last ? Math.min(3, (t - last) / 16.67) : 1; last = t;
            var y = window.scrollY, dy = y - lastY; lastY = y;
            scrollV += (dy - scrollV) * 0.15;
            if (Math.abs(scrollV) < 0.01) scrollV = 0;
            var busy = false;

            rows.forEach(function (r) {
                if (!r.drag) {
                    // rows drift on their own, and the page's scroll speed pushes them along (or back)
                    var target = r.held ? 0 : BASE + (reduce ? 0 : scrollV * 0.35);
                    r.speed += (target - r.speed) * 0.08;
                    r.x += (r.dir * r.speed + r.fling) * dt;
                    r.fling *= Math.pow(0.93, dt);
                    if (Math.abs(r.fling) < 0.02) r.fling = 0;
                }
                wrap(r);
                var pull = r.drag ? r.drag.v : r.fling + r.dir * (r.speed - BASE);
                var skew = reduce ? 0 : clamp(-pull * 0.45, -9, 9);
                r.track.style.transform = 'translate3d(' + r.x.toFixed(2) + 'px,0,0) skewX(' + skew.toFixed(2) + 'deg)';
                if (r.speed > 0.01 || r.fling || r.drag || Math.abs(r.speed - (r.held ? 0 : BASE)) > 0.01) busy = true;
            });

            if (cardLive) {
                if (pinned && cardFor) { var a = anchorFor(cardFor); tx = a.x; ty = a.y; }
                var px = cx;
                cx += (tx - cx) * (reduce ? 1 : 0.2);
                cy += (ty - cy) * (reduce ? 1 : 0.2);
                tilt += (clamp(-(cx - px) * 1.6, -16, 16) - tilt) * 0.15;
                card.style.transform = 'translate3d(' + (cx - 118).toFixed(1) + 'px,' + (cy + 30).toFixed(1) + 'px,0) rotate(' + (reduce ? 0 : tilt).toFixed(2) + 'deg)';
                if (Math.abs(tx - cx) > 0.3 || Math.abs(ty - cy) > 0.3 || Math.abs(tilt) > 0.05) busy = true;
            }
            if (visible && (busy || scrollV)) raf = requestAnimationFrame(frame); else last = 0;
        }
        function kick() { if (!raf && visible) raf = requestAnimationFrame(frame); }

        /* hover (mouse): pause the row under the pointer and hang the logo tag from the cursor */
        rows.forEach(function (r) {
            r.el.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { r.held = true; kick(); } });
            r.el.addEventListener('pointerleave', function (e) {
                if (e.pointerType !== 'mouse' || r.drag) return;
                r.held = false; if (!pinned) hideCard(); kick();
            });
            r.el.addEventListener('pointermove', function (e) {
                if (e.pointerType !== 'mouse' || r.drag || pinned) return;
                var ally = e.target.closest('.ally');
                if (ally) showCard(ally, e.clientX, e.clientY, false);
                else if (cardLive) { card.classList.remove('is-on'); cardLive = false; cardFor = null; }
            });

            /* drag to scrub, with a little inertia when let go */
            r.el.addEventListener('pointerdown', function (e) {
                if (e.button !== 0) return;
                r.drag = { id: e.pointerId, sx: e.clientX, lx: e.clientX, lt: performance.now(), v: 0, moved: false };
                r.fling = 0; r.speed = 0;
            });
            r.el.addEventListener('pointermove', function (e) {
                var d = r.drag;
                if (!d || d.id !== e.pointerId) return;
                var now = performance.now(), dx = e.clientX - d.lx;
                if (!d.moved && Math.abs(e.clientX - d.sx) > 6) {
                    d.moved = true; r.el.classList.add('is-dragging');
                    try { r.el.setPointerCapture(e.pointerId); } catch (err) { /* ignore */ }
                    if (!pinned) { card.classList.remove('is-on'); cardLive = false; cardFor = null; }
                }
                if (d.moved) {
                    r.x += dx;
                    d.v = d.v * 0.6 + (dx / Math.max(1, now - d.lt)) * 16.67 * 0.4;
                    kick();
                }
                d.lx = e.clientX; d.lt = now;
            });
            var end = function (e) {
                var d = r.drag;
                if (!d || d.id !== e.pointerId) return;
                r.drag = null; r.el.classList.remove('is-dragging');
                if (e.pointerType === 'mouse') r.held = r.el.matches(':hover');
                if (d.moved) {
                    r.fling = clamp(d.v, -60, 60);
                    r.suppressClick = true;
                } else if (e.type === 'pointerup' && e.pointerType !== 'mouse') {
                    // tap on touch / pen: pin the tag under the name
                    var ally = e.target.closest('.ally');
                    if (ally && cardFor !== ally) {
                        r.held = true;
                        var a = anchorFor(ally); showCard(ally, a.x, a.y, true);
                        if (ally.tagName === 'A') r.suppressClick = true;   // first tap shows the tag, its link opens the site
                    } else if (!ally) hideCard();
                }
                kick();
            };
            r.el.addEventListener('pointerup', end);
            r.el.addEventListener('pointercancel', end);
            r.el.addEventListener('click', function (e) {
                if (r.suppressClick) { e.preventDefault(); r.suppressClick = false; }
            }, true);
            r.el.addEventListener('dragstart', function (e) { e.preventDefault(); });
        });

        /* keyboard: bring the focused name to the middle and show its tag */
        allies.addEventListener('focusin', function (e) {
            var ally = e.target.closest('.ally');
            var r = ally && rowOf(ally);
            if (!r) return;
            try { if (!e.target.matches(':focus-visible')) return; } catch (err) { /* old browsers: carry on */ }
            r.held = true;
            r.x = -(ally.offsetLeft + ally.offsetWidth / 2 - r.el.clientWidth / 2);
            wrap(r); r.speed = 0; r.fling = 0;
            requestAnimationFrame(function () { var a = anchorFor(ally); showCard(ally, a.x, a.y, true); frame(performance.now()); });
        });
        allies.addEventListener('focusout', function (e) {
            if (!allies.contains(e.relatedTarget)) hideCard();
        });
        doc.addEventListener('pointerdown', function (e) { if (pinned && !allies.contains(e.target)) hideCard(); });
        doc.addEventListener('keydown', function (e) { if (e.key === 'Escape' && cardLive) hideCard(); });

        window.addEventListener('scroll', kick, { passive: true });
        window.addEventListener('resize', function () { measure(); kick(); });
        if (doc.fonts && doc.fonts.ready) doc.fonts.ready.then(function () { measure(); kick(); });
        measure();
        rows[1] && (rows[1].x = -rows[1].half * 0.37);

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (en) {
                visible = en[0].isIntersecting;
                if (visible) kick(); else if (!pinned) hideCard();
            }, { rootMargin: '80px 0px' }).observe(allies);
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

/* PT Main Epic Global — site interactions (no framework, no build step) */
(function () {
    'use strict';

    var doc = document;
    var root = doc.documentElement;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $ = function (s, c) { return (c || doc).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

    if (window.lucide) window.lucide.createIcons();

    /* broken images: hide gracefully (logo tiles then show the partner name) */
    $$('img').forEach(function (img) {
        var mark = function () {
            img.classList.add('is-broken');
            var tile = img.closest('.logo-tile');
            if (tile && !tile.querySelector('.logo-tile__name')) {
                var n = doc.createElement('span'); n.className = 'logo-tile__name'; n.textContent = img.alt; tile.appendChild(n);
            }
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

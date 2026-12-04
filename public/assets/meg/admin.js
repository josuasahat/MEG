/* PT Main Epic Global — admin studio interactions */
(function () {
    'use strict';

    var doc = document;
    var $ = function (s, c) { return (c || doc).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };
    var icons = function (root) { if (window.lucide) window.lucide.createIcons(root ? { root: root } : undefined); };
    icons();

    /* ---------- mobile drawer ---------- */
    var shell = $('.shell');
    var menuBtn = $('.top__menu');
    function setDrawer(open) {
        shell.classList.toggle('is-open', open);
        if (menuBtn) menuBtn.setAttribute('aria-expanded', String(open));
        doc.body.style.overflow = open ? 'hidden' : '';
    }
    if (menuBtn) menuBtn.addEventListener('click', function () { setDrawer(!shell.classList.contains('is-open')); });
    var scrim = $('.scrim');
    if (scrim) scrim.addEventListener('click', function () { setDrawer(false); });
    doc.addEventListener('keydown', function (e) { if (e.key === 'Escape' && shell && shell.classList.contains('is-open')) setDrawer(false); });

    /* ---------- toasts ---------- */
    $$('.toast').forEach(function (t) {
        var close = function () { t.classList.add('is-leaving'); setTimeout(function () { t.remove(); }, 350); };
        var btn = $('button', t);
        if (btn) btn.addEventListener('click', close);
        setTimeout(close, 4500);
    });

    /* ---------- confirm before destructive actions ---------- */
    var dlg = $('#confirm');
    var pendingForm = null;
    $$('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.confirmed === '1' || !dlg || !dlg.showModal) return;
            e.preventDefault();
            pendingForm = form;
            $('[data-confirm-text]', dlg).textContent = form.getAttribute('data-confirm');
            dlg.showModal();
            var cancel = $('[data-cancel]', dlg); if (cancel) cancel.focus();
        });
    });
    if (dlg) {
        $('[data-cancel]', dlg).addEventListener('click', function () { dlg.close(); });
        $('[data-accept]', dlg).addEventListener('click', function () {
            if (!pendingForm) return;
            pendingForm.dataset.confirmed = '1';
            dlg.close();
            pendingForm.requestSubmit ? pendingForm.requestSubmit() : pendingForm.submit();
        });
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
    }

    /* ---------- image drop zones with preview ---------- */
    $$('.drop').forEach(function (zone) {
        var input = $('input[type="file"]', zone);
        var preview = $('.drop__preview', zone);
        var fileLabel = $('.drop__file', zone);
        if (!input) return;
        ['dragenter', 'dragover'].forEach(function (ev) { zone.addEventListener(ev, function () { zone.classList.add('is-over'); }); });
        ['dragleave', 'drop'].forEach(function (ev) { zone.addEventListener(ev, function () { zone.classList.remove('is-over'); }); });
        input.addEventListener('change', function () {
            var f = input.files && input.files[0];
            if (!f) return;
            if (fileLabel) {
                var kb = f.size / 1024;
                fileLabel.textContent = f.name + ' (' + (kb > 1024 ? (kb / 1024).toFixed(1) + ' MB' : Math.round(kb) + ' KB') + ')';
                fileLabel.hidden = false;
                fileLabel.style.color = f.size > 2 * 1024 * 1024 ? 'var(--red)' : '';
                if (f.size > 2 * 1024 * 1024) fileLabel.textContent += ' melebihi 2 MB, pilih file yang lebih kecil';
            }
            if (preview && f.type.indexOf('image/') === 0) {
                var url = URL.createObjectURL(f);
                preview.innerHTML = '';
                var img = doc.createElement('img'); img.src = url; img.alt = 'Pratinjau';
                preview.appendChild(img);
            }
        });
    });

    /* URL field next to a drop zone also previews */
    $$('[data-preview-target]').forEach(function (inp) {
        var target = doc.getElementById(inp.getAttribute('data-preview-target'));
        if (!target) return;
        var t;
        inp.addEventListener('input', function () {
            clearTimeout(t);
            t = setTimeout(function () {
                var v = inp.value.trim();
                if (!/^https?:\/\//.test(v)) return;
                target.innerHTML = '';
                var img = doc.createElement('img'); img.src = v; img.alt = 'Pratinjau';
                img.onerror = function () { target.innerHTML = '<span style="font-size:.75rem;padding:.4rem;text-align:center">URL gambar tidak bisa dimuat</span>'; };
                target.appendChild(img);
            }, 400);
        });
    });

    /* ---------- lucide icon field: live preview + quick picks ---------- */
    $$('.icon-input').forEach(function (wrap) {
        var input = $('input', wrap);
        var preview = $('.icon-input__preview', wrap);
        var picks = wrap.parentNode.querySelectorAll('.icon-pick');
        function render() {
            var name = input.value.trim().toLowerCase();
            preview.innerHTML = '<i data-lucide="' + name.replace(/[^a-z0-9-]/g, '') + '"></i>';
            icons(preview);
            var ok = !!preview.querySelector('svg');
            preview.classList.toggle('is-missing', !ok && name !== '');
            if (!ok) preview.innerHTML = name ? '?' : '';
            input.setAttribute('aria-invalid', String(!ok && name !== ''));
            var hint = wrap.parentNode.querySelector('[data-icon-status]');
            if (hint) hint.textContent = ok || !name ? '' : 'Icon "' + name + '" tidak ditemukan di lucide.dev';
            Array.prototype.forEach.call(picks, function (p) { p.setAttribute('aria-pressed', String(p.getAttribute('data-icon') === name)); });
        }
        input.addEventListener('input', render);
        Array.prototype.forEach.call(picks, function (p) {
            p.addEventListener('click', function () { input.value = p.getAttribute('data-icon'); render(); input.dispatchEvent(new Event('change', { bubbles: true })); });
        });
        render();
    });

    /* ---------- live chips for comma / line separated lists ---------- */
    $$('[data-chips]').forEach(function (inp) {
        var box = inp.parentNode.querySelector('.chips');
        if (!box) return;
        var sep = inp.getAttribute('data-chips') === 'lines' ? /\r?\n/ : /,/;
        function render() {
            box.innerHTML = '';
            inp.value.split(sep).map(function (s) { return s.trim(); }).filter(Boolean).forEach(function (s) {
                var c = doc.createElement('span'); c.textContent = s; box.appendChild(c);
            });
        }
        inp.addEventListener('input', render); render();
    });

    /* ---------- character counters ---------- */
    $$('[data-count]').forEach(function (inp) {
        var out = doc.getElementById(inp.getAttribute('data-count'));
        if (!out) return;
        var max = inp.getAttribute('maxlength');
        var upd = function () { out.textContent = inp.value.length + (max ? ' / ' + max : '') + ' karakter'; };
        inp.addEventListener('input', upd); upd();
    });

    /* ---------- unsaved changes + busy submit ---------- */
    $$('form[data-track]').forEach(function (form) {
        var dirty = false;
        var status = $('.form-foot__hint', form);
        var mark = function () {
            if (dirty) return;
            dirty = true;
            if (status) { status.textContent = 'Ada perubahan yang belum disimpan'; status.classList.add('is-dirty'); }
        };
        form.addEventListener('input', mark);
        form.addEventListener('change', mark);
        window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
        form.addEventListener('submit', function () {
            dirty = false;
            var btn = $('button[type="submit"]', form);
            if (btn) { btn.setAttribute('aria-busy', 'true'); var l = $('.btn__label', btn); if (l) l.textContent = 'Menyimpan'; }
        });
        // Ctrl/Cmd + S saves
        doc.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); form.requestSubmit ? form.requestSubmit() : form.submit(); }
        });
    });

    /* ---------- settings: section spy ---------- */
    var tocLinks = $$('.toc a');
    if (tocLinks.length && 'IntersectionObserver' in window) {
        var map = {};
        tocLinks.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                tocLinks.forEach(function (a) { a.removeAttribute('aria-current'); });
                if (map[en.target.id]) map[en.target.id].setAttribute('aria-current', 'true');
            });
        }, { rootMargin: '-30% 0px -60% 0px' });
        Object.keys(map).forEach(function (id) { var el = doc.getElementById(id); if (el) spy.observe(el); });
    }

    /* broken thumbnails */
    $$('img.thumb, .drop__preview img').forEach(function (img) {
        var fail = function () { img.style.visibility = 'hidden'; };
        if (img.complete && img.naturalWidth === 0) fail(); else img.addEventListener('error', fail);
    });
})();

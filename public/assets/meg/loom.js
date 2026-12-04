/*
 * Loom — a generative songket weave drawn on canvas.
 *
 * Two layers:
 *  1. Ground cloth: indigo warp + teal weft in plain weave (short stitches on a grid).
 *  2. Songket: thin gold supplementary-weft floats laid row by row. Their lengths are
 *     computed per row so together they draw a lattice of "wajik" (diamonds) with
 *     solid cores and small buds, the way real songket is built.
 *
 * The cursor lifts the threads (they brighten and bow away). On first paint the
 * cloth is woven in from top to bottom by a gold shuttle; `onWoven` fires at the end.
 *
 * Usage: MEGLoom(canvasEl, { focusX: 0.72, onWoven: fn })
 */
(function (global) {
    'use strict';

    function MEGLoom(canvas, options) {
        if (!canvas || !canvas.getContext) return null;
        var opts = Object.assign({ focusX: 0.72, onWoven: null }, options || {});
        var ctx = canvas.getContext('2d');
        var reduce = global.matchMedia && global.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var W = 0, H = 0, dpr = 1;
        var cell = 22, tile = 240, rowStep = 6, ring = 26, core = 24;
        var ground = [], floats = [];
        var pointer = { x: -9999, y: -9999, tx: -9999, ty: -9999 };
        var weaveStart = 0, weaveDur = reduce ? 0 : 1800, woven = false;
        var lastMove = 0, raf = 0, running = false, visible = true;

        var WARP = [44, 79, 148], WEFT = [89, 176, 186], GOLD = [216, 147, 25], GOLD_HI = [246, 196, 98];

        function rgba(c, a) { return 'rgba(' + c[0] + ',' + c[1] + ',' + c[2] + ',' + (a < 0 ? 0 : a > 1 ? 1 : a).toFixed(3) + ')'; }

        function maskAt(x) {
            if (W < 760) return 0.5;
            var d = Math.abs(x / W - opts.focusX);
            return Math.max(0, Math.min(1, 1.15 - d * 2.2));
        }

        function pushFloat(x1, x2, y, kind) {
            if (x2 - x1 < 2) return;
            var m = maskAt((x1 + x2) / 2);
            if (m <= 0.02) return;
            floats.push({ x1: x1, x2: x2, y: y, kind: kind, m: m, lift: 0 });
        }

        function build() {
            var rect = canvas.getBoundingClientRect();
            W = Math.max(1, rect.width); H = Math.max(1, rect.height);
            dpr = Math.min(global.devicePixelRatio || 1, 2);
            canvas.width = Math.round(W * dpr); canvas.height = Math.round(H * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            var small = W < 640;
            cell = small ? 18 : 22;
            tile = small ? 168 : 240;
            rowStep = small ? 5 : 6;
            ring = small ? 18 : 26;
            core = small ? 16 : 24;
            var R = tile / 2;

            // ground cloth
            ground = [];
            var cols = Math.ceil(W / cell) + 1, rows = Math.ceil(H / cell) + 1;
            for (var j = 0; j < rows; j++) {
                for (var i = 0; i < cols; i++) {
                    ground.push({ x: i * cell, y: j * cell, over: (i + j) % 2, lift: 0 });
                }
            }

            // songket floats, row by row
            floats = [];
            var x0 = (W * opts.focusX) % tile - tile; // put a diamond centre on the focus line
            for (var y = rowStep / 2; y < H + rowStep; y += rowStep) {
                var m = Math.round(y / tile), dy = Math.abs(y - m * tile);
                var m2 = Math.round((y - R) / tile), dy2 = Math.abs(y - (m2 * tile + R));
                for (var cx = x0; cx < W + tile; cx += tile) {
                    // diamond lattice outline
                    var outer = R - dy, inner = R - ring - dy;
                    if (outer > 0) {
                        if (inner > 0) {
                            pushFloat(cx - outer, cx - inner, y, 2);
                            pushFloat(cx + inner, cx + outer, y, 2);
                        } else {
                            pushFloat(cx - outer, cx + outer, y, 2);
                        }
                    }
                    // solid core
                    var cw = core - dy;
                    if (cw > 0) pushFloat(cx - cw, cx + cw, y, 1);
                    // four buds around the core
                    var bud = 9, bo = R * 0.5;
                    var bw = bud - dy;
                    if (bw > 0) { pushFloat(cx - bo - bw, cx - bo + bw, y, 1); pushFloat(cx + bo - bw, cx + bo + bw, y, 1); }
                    var bwv = bud - Math.abs(dy - bo);
                    if (bwv > 0) pushFloat(cx - bwv, cx + bwv, y, 1);
                    // half-drop diamonds get a hollow core
                    var hx = cx + R, hw = core * 0.9 - dy2, hi = core * 0.9 - 7 - dy2;
                    if (hw > 0) {
                        if (hi > 0) { pushFloat(hx - hw, hx - hi, y, 1); pushFloat(hx + hi, hx + hw, y, 1); }
                        else pushFloat(hx - hw, hx + hw, y, 1);
                    }
                }
            }
        }

        function draw(now) {
            pointer.x += (pointer.tx - pointer.x) * 0.2;
            pointer.y += (pointer.ty - pointer.y) * 0.2;

            ctx.fillStyle = '#0e1a36';
            ctx.fillRect(0, 0, W, H);

            var progress = weaveDur ? Math.min(1, (now - weaveStart) / weaveDur) : 1;
            var eased = 1 - Math.pow(1 - progress, 3);
            var shuttleY = eased * (H + 60) - 20;
            var R = Math.max(130, Math.min(W, H) * 0.24), R2 = R * R;
            var moving = false;
            var px = pointer.x, py = pointer.y;
            var half = cell * 0.4;

            // ---- ground
            ctx.lineCap = 'round';
            ctx.lineWidth = 1.8;
            for (var g = 0; g < ground.length; g++) {
                var c = ground[g];
                var dx = c.x - px, dy = c.y - py, d2 = dx * dx + dy * dy;
                var target = d2 < R2 ? 1 - Math.sqrt(d2) / R : 0;
                var dl = target - c.lift; c.lift += dl * 0.15;
                if (dl > 0.003 || dl < -0.003) moving = true;
                var L = c.lift;
                var ox = 0, oy = 0;
                if (L > 0.01) { var dd = Math.sqrt(d2) + 1; ox = dx / dd * L * 5; oy = dy / dd * L * 5; }
                var x = c.x + ox, y = c.y + oy;
                ctx.beginPath();
                if (c.y > shuttleY) {
                    ctx.strokeStyle = rgba(WARP, 0.16);
                    ctx.moveTo(x, y - cell / 2); ctx.lineTo(x, y + cell / 2);
                } else if (c.over) {
                    ctx.strokeStyle = rgba(WARP, 0.36 + L * 0.5);
                    ctx.moveTo(x, y - half); ctx.lineTo(x, y + half);
                } else {
                    ctx.strokeStyle = rgba(WEFT, 0.13 + L * 0.6);
                    ctx.moveTo(x - half, y); ctx.lineTo(x + half, y);
                }
                ctx.stroke();
            }

            // ---- songket floats
            ctx.lineCap = 'butt';
            var thick = rowStep * 0.5;
            for (var f = 0; f < floats.length; f++) {
                var s = floats[f];
                if (s.y > shuttleY) continue;
                var mx = Math.max(s.x1, Math.min(px, s.x2));      // nearest point on the float
                var fdx = mx - px, fdy = s.y - py, fd2 = fdx * fdx + fdy * fdy;
                var ft = fd2 < R2 ? 1 - Math.sqrt(fd2) / R : 0;
                var fl = ft - s.lift; s.lift += fl * 0.15;
                if (fl > 0.003 || fl < -0.003) moving = true;
                var FL = s.lift;
                var bow = FL > 0.01 ? (fdy / (Math.sqrt(fd2) + 1)) * FL * 7 : 0;
                var a = (s.kind === 1 ? 0.95 : 0.78) * s.m + FL * 0.5;
                ctx.strokeStyle = rgba(FL > 0.3 || s.kind === 1 ? GOLD_HI : GOLD, a);
                ctx.lineWidth = thick + FL * 1.4;
                ctx.beginPath();
                ctx.moveTo(s.x1, s.y + bow);
                ctx.lineTo(s.x2, s.y + bow);
                ctx.stroke();
            }

            // ---- shuttle
            if (progress < 1) {
                var grad = ctx.createLinearGradient(0, 0, W, 0);
                grad.addColorStop(0, rgba(GOLD_HI, 0));
                grad.addColorStop(0.6, rgba(GOLD_HI, 0.95));
                grad.addColorStop(1, rgba(GOLD_HI, 0.2));
                ctx.strokeStyle = grad;
                ctx.lineWidth = 2;
                ctx.beginPath(); ctx.moveTo(0, shuttleY); ctx.lineTo(W, shuttleY); ctx.stroke();
            } else if (!woven) {
                woven = true;
                if (typeof opts.onWoven === 'function') opts.onWoven();
            }

            var settling = pointer.tx > -1000 && Math.abs(pointer.tx - pointer.x) + Math.abs(pointer.ty - pointer.y) > 0.5;
            if (visible && (progress < 1 || moving || settling || now - lastMove < 1000)) {
                raf = requestAnimationFrame(draw);
            } else {
                running = false;
            }
        }

        function start() {
            if (running || !visible) return;
            running = true;
            raf = requestAnimationFrame(draw);
        }

        function onMove(e) {
            var r = canvas.getBoundingClientRect();
            pointer.tx = e.clientX - r.left;
            pointer.ty = e.clientY - r.top;
            if (pointer.x < -1000) { pointer.x = pointer.tx; pointer.y = pointer.ty; }
            lastMove = performance.now();
            start();
        }
        function onLeave() { pointer.tx = pointer.ty = pointer.x = pointer.y = -9999; start(); }

        var host = canvas.parentElement;
        host.addEventListener('pointermove', onMove, { passive: true });
        host.addEventListener('pointerdown', onMove, { passive: true });
        host.addEventListener('pointerleave', onLeave);

        var resizeTimer, lastW = 0;
        global.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                // ignore the small height jitter of mobile URL bars
                var r = canvas.getBoundingClientRect();
                if (Math.abs(r.width - lastW) < 2 && Math.abs(r.height - H) < 120) return;
                lastW = r.width; build(); start();
            }, 150);
        });

        if ('IntersectionObserver' in global) {
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;
                if (visible) start(); else { cancelAnimationFrame(raf); running = false; }
            }).observe(canvas);
        }

        build();
        lastW = W;
        weaveStart = performance.now();
        if (reduce && opts.onWoven) { woven = true; opts.onWoven(); }
        start();

        return { rebuild: build };
    }

    global.MEGLoom = MEGLoom;
})(window);

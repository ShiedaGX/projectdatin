/**
 * Mengubah <select> biasa menjadi pilihan yang bisa dicari (combobox).
 * <select> asli tetap ada di DOM dan tetap sumber nilai: kode lain yang membaca/menulis
 * select.value, mengisi ulang <option>, atau mendengarkan event "change" tetap bekerja.
 */
(function (global) {
    'use strict';

    var CSS = '' +
        '.ss-wrap>select.ss-native{position:absolute!important;width:1px!important;height:1px!important;opacity:0!important;pointer-events:none!important;overflow:hidden!important}' +
        '.ss-wrap{position:relative}' +
        '.ss-btn{display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;min-height:41px;padding:9px 12px;background:#f8fafc;color:#1d344f;border:1px solid #dfe7f0;border-radius:10px;font:inherit;font-size:12px;font-weight:550;text-align:left;cursor:pointer;box-sizing:border-box;transition:border-color .18s,box-shadow .18s}' +
        '.ss-btn:hover{border-color:#afc4dc;background:#fff}' +
        '.ss-btn:focus-visible,.ss-btn[aria-expanded=true]{outline:none;border-color:#4c88df;box-shadow:0 0 0 3px rgba(37,99,235,.11);background:#fff}' +
        '.ss-btn[disabled]{opacity:.65;cursor:not-allowed}' +
        '.ss-label{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}' +
        '.ss-label.ss-placeholder{color:#1d344f}' +
        '.ss-caret{width:10px;height:10px;flex:0 0 10px;border-right:2px solid #6b7f95;border-bottom:2px solid #6b7f95;transform:rotate(45deg) translateY(-2px);transition:transform .15s}' +
        '.ss-btn[aria-expanded=true] .ss-caret{transform:rotate(-135deg) translateY(-2px)}' +
        '.ss-panel{position:fixed;z-index:10000;background:#fff;border:1px solid #cfdbe8;border-radius:12px;box-shadow:0 14px 34px rgba(19,49,79,.18);padding:8px;box-sizing:border-box}' +
        '.ss-panel[hidden]{display:none}' +
        '.ss-search{display:block;width:100%;min-height:36px;padding:7px 11px;border:1px solid #dfe7f0;border-radius:8px;background:#f8fafc;font:inherit;font-size:12px;color:#1d344f;box-sizing:border-box;outline:none}' +
        '.ss-search:focus{border-color:#4c88df;background:#fff;box-shadow:0 0 0 3px rgba(37,99,235,.11)}' +
        '.ss-list{list-style:none;margin:8px 0 0;padding:0;max-height:260px;overflow-y:auto}' +
        '.ss-opt{padding:8px 10px;border-radius:8px;font-size:12px;color:#1d344f;cursor:pointer;line-height:1.35}' +
        '.ss-opt[aria-selected=true]{background:#e8f1ff;font-weight:700}' +
        '.ss-opt.ss-active{background:#eef4fb}' +
        '.ss-opt[aria-selected=true].ss-active{background:#dbe9ff}' +
        '.ss-opt mark{background:#fff0b3;color:inherit;border-radius:2px;padding:0}' +
        '.ss-empty{padding:10px;font-size:12px;color:#7a8ca1;text-align:center}';

    var uid = 0;

    function injectCss() {
        if (document.getElementById('ss-style')) { return; }
        var s = document.createElement('style');
        s.id = 'ss-style';
        s.textContent = CSS;
        document.head.appendChild(s);
    }

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function norm(s) {
        return String(s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    }

    function enhance(sel, opts) {
        if (!sel || sel.dataset.ssReady) { return null; }
        opts = opts || {};
        injectCss();
        sel.dataset.ssReady = '1';

        var id = 'ss' + (++uid);
        var wrap = document.createElement('div');
        wrap.className = 'ss-wrap';

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'ss-btn';
        btn.setAttribute('aria-haspopup', 'listbox');
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('aria-controls', id + '-list');
        btn.innerHTML = '<span class="ss-label"></span><span class="ss-caret" aria-hidden="true"></span>';
        var label = btn.firstChild;

        var panel = document.createElement('div');
        panel.className = 'ss-panel';
        panel.hidden = true;
        var search = document.createElement('input');
        search.type = 'search';
        search.className = 'ss-search';
        search.placeholder = opts.placeholder || 'Ketik untuk mencari…';
        search.autocomplete = 'off';
        search.setAttribute('role', 'combobox');
        search.setAttribute('aria-expanded', 'true');
        search.setAttribute('aria-controls', id + '-list');
        search.setAttribute('aria-label', 'Cari pilihan');
        var list = document.createElement('ul');
        list.className = 'ss-list';
        list.id = id + '-list';
        list.setAttribute('role', 'listbox');
        panel.appendChild(search);
        panel.appendChild(list);

        var lab = sel.id ? document.querySelector('label[for="' + sel.id + '"]') : null;
        if (lab) {
            if (!lab.id) { lab.id = id + '-lab'; }
            btn.setAttribute('aria-labelledby', lab.id);
            list.setAttribute('aria-labelledby', lab.id);
        }

        sel.parentNode.insertBefore(wrap, sel);
        wrap.appendChild(sel);
        wrap.appendChild(btn);
        document.body.appendChild(panel);
        sel.classList.add('ss-native');
        sel.tabIndex = -1;
        sel.setAttribute('aria-hidden', 'true');

        var items = [];
        var active = -1;

        function syncButton() {
            var o = sel.options[sel.selectedIndex];
            var text = o ? o.text.trim() : '';
            label.textContent = text || (opts.empty || 'Pilih…');
            label.classList.toggle('ss-placeholder', !sel.value);
            btn.disabled = sel.disabled;
        }

        function render() {
            var q = norm(search.value.trim());
            items = [];
            Array.prototype.forEach.call(sel.options, function (o, i) {
                if (o.hidden) { return; }
                var t = o.text.trim();
                if (!q || norm(t).indexOf(q) !== -1) { items.push({ i: i, text: t, value: o.value }); }
            });
            if (!items.length) {
                list.innerHTML = '<li class="ss-empty" role="presentation">Tidak ada hasil</li>';
                active = -1;
                return;
            }
            var cur = sel.selectedIndex;
            list.innerHTML = items.map(function (it, n) {
                var html = esc(it.text);
                if (q) {
                    var p = norm(it.text).indexOf(q);
                    if (p >= 0 && norm(it.text).length === it.text.length) {
                        html = esc(it.text.slice(0, p)) + '<mark>' + esc(it.text.slice(p, p + q.length)) + '</mark>' + esc(it.text.slice(p + q.length));
                    }
                }
                return '<li class="ss-opt" role="option" id="' + id + '-o' + n + '" data-n="' + n + '" aria-selected="' + (it.i === cur) + '">' + html + '</li>';
            }).join('');
            var sIdx = items.findIndex(function (it) { return it.i === cur; });
            setActive(sIdx >= 0 ? sIdx : 0, true);
        }

        function setActive(n, scroll) {
            var els = list.querySelectorAll('.ss-opt');
            if (!els.length) { return; }
            n = Math.max(0, Math.min(els.length - 1, n));
            if (active >= 0 && els[active]) { els[active].classList.remove('ss-active'); }
            active = n;
            els[n].classList.add('ss-active');
            search.setAttribute('aria-activedescendant', els[n].id);
            if (scroll) { els[n].scrollIntoView({ block: 'nearest' }); }
        }

        function place() {
            var r = btn.getBoundingClientRect();
            var below = window.innerHeight - r.bottom, above = r.top;
            var h = Math.min(360, panel.scrollHeight || 320);
            panel.style.width = r.width + 'px';
            panel.style.left = Math.max(8, Math.min(r.left, window.innerWidth - r.width - 8)) + 'px';
            if (below < h + 12 && above > below) {
                panel.style.top = 'auto';
                panel.style.bottom = (window.innerHeight - r.top + 6) + 'px';
                list.style.maxHeight = Math.max(120, Math.min(260, above - 70)) + 'px';
            } else {
                panel.style.bottom = 'auto';
                panel.style.top = (r.bottom + 6) + 'px';
                list.style.maxHeight = Math.max(120, Math.min(260, below - 70)) + 'px';
            }
        }

        function open() {
            if (sel.disabled || !panel.hidden) { return; }
            search.value = '';
            // Dalam mode layar penuh hanya isi elemen layar penuh yang tampil, jadi panel dipindahkan ke sana.
            var host = document.fullscreenElement || document.body;
            if (panel.parentNode !== host) { host.appendChild(panel); }
            panel.hidden = false;
            btn.setAttribute('aria-expanded', 'true');
            render();
            place();
            search.focus();
            document.addEventListener('mousedown', outside, true);
            window.addEventListener('resize', close);
            window.addEventListener('scroll', onScroll, true);
        }

        function close(focusBtn) {
            if (panel.hidden) { return; }
            panel.hidden = true;
            btn.setAttribute('aria-expanded', 'false');
            document.removeEventListener('mousedown', outside, true);
            window.removeEventListener('resize', close);
            window.removeEventListener('scroll', onScroll, true);
            if (focusBtn === true) { btn.focus(); }
        }

        function onScroll(e) { if (!panel.contains(e.target)) { close(); } }
        function outside(e) { if (!panel.contains(e.target) && !btn.contains(e.target)) { close(); } }

        function choose(n) {
            var it = items[n];
            if (!it) { return; }
            var changed = sel.selectedIndex !== it.i;
            sel.selectedIndex = it.i;
            syncButton();
            close(true);
            if (changed) { sel.dispatchEvent(new Event('change', { bubbles: true })); }
        }

        if (lab) { lab.addEventListener('click', function (e) { e.preventDefault(); btn.focus(); if (!sel.disabled) { panel.hidden ? open() : close(true); } }); }
        btn.addEventListener('click', function () { panel.hidden ? open() : close(true); });
        btn.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); open(); }
        });
        search.addEventListener('input', render);
        search.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1, true); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1, true); }
            else if (e.key === 'Enter') { e.preventDefault(); if (active >= 0) { choose(active); } }
            else if (e.key === 'Escape') { e.preventDefault(); close(true); }
            else if (e.key === 'Tab') { close(); }
        });
        list.addEventListener('mousemove', function (e) {
            var li = e.target.closest('.ss-opt');
            if (li && Number(li.dataset.n) !== active) { setActive(Number(li.dataset.n)); }
        });
        list.addEventListener('mousedown', function (e) { e.preventDefault(); });
        list.addEventListener('click', function (e) {
            var li = e.target.closest('.ss-opt');
            if (li) { choose(Number(li.dataset.n)); }
        });

        // Kode lain mengubah select.value secara programatik (tanpa event): jaga tampilan tetap sinkron.
        var d = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
        Object.defineProperty(sel, 'value', {
            configurable: true,
            get: function () { return d.get.call(this); },
            set: function (v) { d.set.call(this, v); syncButton(); }
        });
        sel.addEventListener('change', syncButton);

        var mo = new MutationObserver(function () {
            syncButton();
            if (!panel.hidden) { render(); }
        });
        mo.observe(sel, { childList: true, subtree: true, characterData: true, attributes: true, attributeFilter: ['disabled'] });

        syncButton();
        return { refresh: syncButton, destroy: function () {
            close();
            mo.disconnect();
            panel.remove();
            // Only used when the owning point is removed from the DOM.
        } };
    }

    global.IASSearchSelect = { enhance: enhance };
})(window);

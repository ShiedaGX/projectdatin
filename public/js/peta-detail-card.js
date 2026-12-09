/* IAS INTERACTIVE DETAIL CARD */

(function () {

    'use strict';

    const fmt = new Intl.NumberFormat('id-ID');

    function element(tag, className, text) {

        const node = document.createElement(tag);

        if (className) {
            node.className = className;
        }

        if (text !== undefined) {
            node.textContent = text;
        }

        return node;

    }

    function create(options) {

        const canvas =
            document.getElementById('pk-canvas');

        const original =
            document.getElementById('pk-detail');

        if (!canvas || !original) {

            throw new Error(
                'Area detail konektivitas tidak ditemukan.'
            );

        }

        let opened = false;
        let overviewOnly = false;

        let wilayahAwal = null;

        let frame = null;

        let lastSignature = '';

        let lastDetail = '';

        const host = element(
            'section',
            'pk-interactive-card'
        );

        host.id = 'pk-interactive-card';

        host.hidden = true;

        host.setAttribute(
            'aria-label',
            'Detail konektivitas terpilih'
        );

        host.innerHTML = `

            <div class="pk-interactive-header">

                <div class="pk-interactive-pin">

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/>

                        <circle cx="12" cy="10" r="3"/>

                    </svg>

                </div>

                <div class="pk-interactive-heading">

                    <div class="pk-interactive-eyebrow">

                        DETAIL KONEKTIVITAS

                    </div>

                    <h3 class="pk-interactive-title"></h3>

                    <div class="pk-interactive-subtitle"></div>

                </div>

                <button
                    type="button"
                    class="pk-interactive-close"
                    aria-label="Tutup detail konektivitas"
                    title="Tutup detail"
                >

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="m6 6 12 12M18 6 6 18"/>

                    </svg>

                </button>

            </div>

            <div class="pk-interactive-scroll">

                <button
                    type="button"
                    class="pk-interactive-back"
                    hidden
                >

                    <svg viewBox="0 0 24 24" aria-hidden="true">

                        <path d="m12 5-7 7 7 7M5 12h14"/>

                    </svg>

                    Kembali ke detail wilayah

                </button>

                <div class="pk-interactive-summary"></div>

                <div class="pk-interactive-commodity-extra" hidden></div>

                <div class="pk-interactive-section">

                    <div class="pk-interactive-section-title">

                        Rincian hubungan konektivitas

                    </div>

                    <div class="pk-interactive-body"></div>

                </div>

                <div class="pk-embedded-overview" hidden>
                    <p class="pk-overview-scope">ANALISIS BERDASARKAN FILTER AKTIF</p>
                </div>

            </div>

            <div class="pk-interactive-footer">

                Data Verifikasi Final sesuai filter aktif.

            </div>

        `;

        canvas.appendChild(host);

        const title = host.querySelector(
            '.pk-interactive-title'
        );

        const subtitle = host.querySelector(
            '.pk-interactive-subtitle'
        );

        const eyebrow = host.querySelector(
            '.pk-interactive-eyebrow'
        );

        const summary = host.querySelector(
            '.pk-interactive-summary'
        );

        const body = host.querySelector(
            '.pk-interactive-body'
        );

        const scroll = host.querySelector(
            '.pk-interactive-scroll'
        );

        const back = host.querySelector(
            '.pk-interactive-back'
        );

        const closeButton = host.querySelector(
            '.pk-interactive-close'
        );

        // Move the original nodes, not copies: IDs and listeners remain intact.
        const embedded = host.querySelector('.pk-embedded-overview');
        const detailSection = body.closest('.pk-interactive-section');
        const overview = document.querySelector('.pk-external-overview');
        const overviewButton = document.getElementById('pk-overview-open');
        let summaryFold = null;
        const commodityExtra = host.querySelector('.pk-interactive-commodity-extra');

        if (overview) {
            const header = overview.querySelector('.pk-overview-header');
            const stats = overview.querySelector('#pk-summary');
            const commodities = overview.querySelector('.pk-commodity-section');
            if (header && stats && commodities) {
                const fold = (label, ...nodes) => {
                    const details = element('details', 'pk-overview-fold');
                    details.append(element('summary', '', label), ...nodes);
                    return details;
                };
                summaryFold = fold('Ringkasan Konektivitas', header, stats);
                const commodityFold = fold('Rekap Komoditas Rute Tujuan', commodities);
                const nodeSlot = element('div');
                nodeSlot.id = 'pk-overview-node-slot';
                const existing = document.getElementById('pk-node-analysis');
                if (existing) nodeSlot.appendChild(existing);
                const nodeFold = fold('Analisis Simpul Konektivitas Regional', nodeSlot);
                overview.append(summaryFold, commodityFold, nodeFold);
                embedded.appendChild(overview);
                if (overviewButton) {
                    overviewButton.hidden = false;
                    overviewButton.addEventListener('click', () => {
                        overviewOnly = true;
                        opened = true;
                        wilayahAwal = null;
                        summaryFold.open = true;
                        scroll.scrollTop = 0;
                        schedule();
                    });
                }
            }
        }

        function cardStat(label, value, type) {

            const node = element(

                'div',

                'pk-interactive-stat ' + (type || '')

            );

            node.append(

                element(
                    'span',
                    '',
                    label
                ),

                element(
                    'strong',
                    '',
                    fmt.format(value)
                )

            );

            return node;

        }

        function section(label, content) {

            const node = element(

                'div',

                'pk-interactive-section'

            );

            node.append(

                element(
                    'div',
                    'pk-interactive-section-title',
                    label
                ),

                content

            );

            return node;

        }

        function tags(items, isModa) {

            const container = element(

                'div',

                'pk-interactive-tags'

            );

            if (!items.length) {

                container.appendChild(

                    element(
                        'span',
                        'pk-interactive-tag',
                        'Belum tersedia'
                    )

                );

                return container;

            }

            items.forEach(item => {

                const tag = element(

                    'span',

                    'pk-interactive-tag'

                );

                if (isModa) {

                    const line = element(

                        'span',

                        'pk-interactive-moda-line'

                    );

                    line.style.backgroundColor =

                        options.warnaModa(item);

                    tag.appendChild(line);

                }

                tag.appendChild(

                    document.createTextNode(item)

                );

                container.appendChild(tag);

            });

            return container;

        }

        function commodityGroups(reports, isOrigin) {
            const container = element('div', 'pk-commodity-detail-list');
            container.append(element('p', 'pk-commodity-detail-note', isOrigin
                ? 'Potensi asal per LP yang terlihat pada filter aktif; jumlah asli laporan, tidak dikalikan tujuan atau moda.'
                : 'Komoditas keluar dari simpul ini, per LP dan tujuan, sesuai filter aktif. Bukan realisasi angkutan.'));
            if (!reports.length) {
                container.append(element('p', 'pk-commodity-detail-note', 'Tidak ada pengajuan sebagai daerah asal pada filter aktif.'));
            }
            const number = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });
            for (const report of reports) {
                const fold = element('details', 'pk-overview-fold pk-commodity-report');
                fold.append(element('summary', '', report.label + (report.laporan ? ' · ' + report.laporan : '')));
                const body = element('div', 'pk-commodity-detail-body');
                if (report.moda?.length) body.append(tags(report.moda, true));
                const sectors = new Map((report.sektor || []).map(s => [s, []]));
                for (const k of report.komoditas || []) {
                    const sector = k.sektor || 'Sektor belum terpetakan';
                    if (!sectors.has(sector)) sectors.set(sector, []);
                    sectors.get(sector).push(k);
                }
                if (!sectors.size) body.append(element('p', 'pk-commodity-detail-note', 'Belum tersedia data sektor dan komoditas.'));
                for (const [sector, commodities] of sectors) {
                    body.append(element('div', 'pk-commodity-detail-sector', sector));
                    if (!commodities.length) body.append(element('p', 'pk-commodity-detail-note', 'Belum ada rincian komoditas.'));
                    for (const k of commodities) {
                        const row = element('div', 'pk-commodity-detail-row');
                        const valid = k.jumlah !== null && k.jumlah !== undefined && String(k.jumlah).trim() !== '' && Number.isFinite(Number(k.jumlah));
                        const quantity = valid ? number.format(Number(k.jumlah)) : 'Jumlah belum diisi';
                        row.append(element('span', '', k.nama || '-'), element('strong', '', quantity + ' · ' + (k.satuan || 'Satuan belum diisi')));
                        body.append(row);
                    }
                }
                fold.append(body);
                container.append(fold);
            }
            return container;
        }

        function renderSummary(data) {

            const signature =
                JSON.stringify(data);

            if (signature === lastSignature) {

                return;

            }

            lastSignature = signature;

            summary.replaceChildren();
            commodityExtra.replaceChildren();
            commodityExtra.hidden = true;

            if (!data) {

                summary.hidden = true;

                return;

            }

            summary.hidden = false;

            const stats = element(

                'div',

                'pk-interactive-stats'

            );

            stats.append(

                cardStat(
                    'Hubungan keluar',
                    data.keluar,
                    'out'
                ),

                cardStat(
                    'Hubungan masuk',
                    data.masuk,
                    'in'
                ),

                cardStat(
                    'Laporan unik',
                    data.laporan
                ),

                cardStat(
                    'Daerah terhubung',
                    data.pasangan
                )

            );

            summary.append(

                stats,

                section(
                    'Moda transportasi',
                    tags(data.moda, true)
                )

            );

            // Only origin potential belongs here; destination cargo is in each report card.
            const fold = (label, reports, isOrigin) => {
                const node = element('details', 'pk-overview-fold');
                node.append(element('summary', '', label), commodityGroups(reports, isOrigin));
                return node;
            };
            commodityExtra.append(
                fold('Potensi Unggulan Daerah Asal', data.rincianKomoditas?.asal || [], true)
            );
            commodityExtra.hidden = false;

        }

        function aturPosisi() {

            const rect =
                canvas.getBoundingClientRect();

            const tools =
                canvas.querySelector('.pk-map-tools');

            const legend =
                canvas.querySelector('.pk-legend');

            let top = 65;

            let bottom = 15;

            if (tools) {

                top = Math.max(

                    top,

                    tools.getBoundingClientRect().bottom -

                    rect.top + 12

                );

            }

            if (
                legend &&
                legend.getClientRects().length
            ) {

                bottom = Math.max(

                    bottom,

                    rect.bottom -

                    legend.getBoundingClientRect().top +

                    10

                );

            }

            const available =

                canvas.clientHeight -

                top -

                bottom;

            host.style.top =
                top + 'px';

            host.style.maxHeight =

                Math.max(

                    100,

                    available

                ) + 'px';

        }

        // IAS V57A: tabbed presentation of the copied detail only.
        // IAS V57B: keep navigation outside the scrolling content.
        function pk57aTabs() {
            host.querySelector(':scope > .pk57a-nav')?.remove();
            const route = options.getState()?.rute;
            const journey = [...body.querySelectorAll('section.pk-journey-card')].find(n => n.querySelector('.pk-journey-mode-buttons') && n.querySelector('.pk-journey-steps'));
            const facilities = [...body.children].filter(n => n.matches('.pk-spatial-card'));
            if (!route || !journey || !facilities.length) return;
            const mode = journey.querySelector('.pk-journey-mode-buttons');
            let boundary = mode;
            while (boundary.parentElement !== journey && boundary.parentElement) boundary = boundary.parentElement;
            if (boundary.parentElement !== journey || boundary === journey) return;
            const before = boundary.previousElementSibling;
            if (before && before.textContent.trim() === 'Detail Analisis per Moda') boundary = before;
            const moved = [];
            for (let n = boundary; n; n = n.nextElementSibling) moved.push(n);
            if (!moved.length) return;
            const top = [...body.children].find(n => n.contains(journey));
            if (!top || facilities.includes(top)) return;
            const key = JSON.stringify([route.laporan,route.asal,route.tujuan]);
            if (pk57aKey !== key) { pk57aKey = key; pk57aActive = 0; }
            const nav = document.createElement('div');
            nav.className = 'pk57a-nav';
            nav.setAttribute('role','group'); nav.setAttribute('aria-label','Bagian detail konektivitas');
            Object.assign(nav.style,{position:'relative',flex:'0 0 auto',boxSizing:'border-box',width:'100%',zIndex:'3',display:'grid',gridTemplateColumns:'repeat(3,minmax(0,1fr))',gap:'6px',padding:'10px 16px',background:'#ffffff',borderBottom:'1px solid #dce5ee',isolation:'isolate'});
            const panes = ['Ringkasan','Analisis Moda','Fasilitas'].map(label=>{
                const pane = document.createElement('div'); pane.className='pk57a-pane'; pane.setAttribute('aria-label',label); return pane;
            });
            const summary = [...body.children].filter(n=>!facilities.includes(n));
            // The first heading and metadata are already in the floating-card header.
            if (summary[0]?.tagName === 'H3') { summary[0].style.display='none'; if(summary[1]?.tagName==='P') summary[1].style.display='none'; }
            for (const n of moved) panes[1].appendChild(n);
            for (const n of summary) panes[0].appendChild(n);
            for (const n of facilities) panes[2].appendChild(n);
            // Prioritize the current pair and its metrics above the reference controls.
            const check = panes[1].querySelector('[data-pk-ferry37]');
            const pair = panes[1].querySelector('.pk-main-segment-pair');
            if (check && pair && check.parentElement.parentElement === pair.parentElement) {
                const ref = check.parentElement;
                pair.parentElement.appendChild(ref);
            }
            const buttons = ['Ringkasan','Analisis Moda','Fasilitas'].map((label,i)=>{
                const b=document.createElement('button'); b.type='button'; b.textContent=label;
                Object.assign(b.style,{padding:'9px 3px',minWidth:'0',border:'1px solid #dce5ee',borderRadius:'7px',fontSize:'12px',fontWeight:'600',cursor:'pointer'});
                b.addEventListener('click',()=>{pk57aActive=i; activate(); scroll.scrollTop=0;}); nav.appendChild(b); return b;
            });
            function activate(){ panes.forEach((p,i)=>{p.hidden=i!==pk57aActive;p.style.display=i===pk57aActive?'block':'none';buttons[i].setAttribute('aria-pressed',String(i===pk57aActive));buttons[i].style.background=i===pk57aActive?'#193954':'#fff';buttons[i].style.color=i===pk57aActive?'#fff':'#193954';}); }
            body.append(...panes);
            scroll.parentElement.insertBefore(nav,scroll);
            activate();
        }
        let pk57aKey = null, pk57aActive = 0;
        function salinDetail() {

            const detail = original.innerHTML;

            if (detail === lastDetail) {

                return;

            }

            lastDetail = detail;

            /*
             * Gunakan markup detail IAS yang sudah ada.
             * Jangan membuat penghitungan hubungan baru.
             */

            const scrollTop = scroll.scrollTop;

            // Preserve destination accordion state across updates of the same view.
            const expanded = new Map([...body.querySelectorAll('details[data-pk-region-key]')]
                .map(node => [node.dataset.pkRegionKey, node.open]));
            host.querySelector(':scope > .pk57a-nav')?.remove();
            body.innerHTML = detail;
            body.querySelectorAll('details[data-pk-region-key]').forEach(node => {
                if (expanded.has(node.dataset.pkRegionKey)) {
                    node.open = expanded.get(node.dataset.pkRegionKey);
                }
            });

            /*
             * Hindari ID ganda dari salinan panel detail.
             */

            body.querySelectorAll('[id]')
                .forEach(node =>
                    node.removeAttribute('id')
                );

            pk57aTabs();
            scroll.scrollTop = scrollTop;

        }

        function render() {

            if (!opened) {

                return;

            }

            const state = options.getState();

            const noSelection = !state.wilayah && !state.rute;
            const showOverviewOnly = overviewOnly || noSelection;
            if (showOverviewOnly && !summaryFold) {
                close(false);
                return;
            }
            embedded.hidden = !summaryFold || !showOverviewOnly;
            detailSection.hidden = showOverviewOnly;

            host.hidden = false;

            canvas.dataset.detailCardOpen = 'true';

            options.hideTooltip();

            if (showOverviewOnly) {
                eyebrow.textContent = 'ANALISIS KONEKTIVITAS';
                title.textContent = 'Ringkasan Peta';
                subtitle.textContent = 'Sesuai hak akses dan filter aktif';
                renderSummary(null);
                back.hidden = true;
                aturPosisi();
                return;
            }

            if (state.rute) {

                eyebrow.textContent =
                    'DETAIL HUBUNGAN KONEKTIVITAS';

                title.textContent =

                    state.rute.asal +

                    ' \u2192 ' +

                    state.rute.tujuan;

                subtitle.textContent =

                    state.rute.laporan +

                    ' \u00b7 ' +

                    state.rute.moda;

                renderSummary(null);

                back.hidden = !wilayahAwal;

            } else {

                eyebrow.textContent =
                    'DETAIL SIMPUL KONEKTIVITAS';

                title.textContent =
                    state.wilayah.nama;

                subtitle.textContent =
                    state.wilayah.provinsi || '';

                renderSummary(state.statistik);

                back.hidden = true;

            }

            salinDetail();

            aturPosisi();

        }

        function schedule() {

            if (!opened || frame !== null) {

                return;

            }

            frame = requestAnimationFrame(() => {

                frame = null;

                try {

                    render();

                } catch (error) {

                    console.warn(
                        '[IAS] Detail Card:',
                        error
                    );

                    close(false);

                }

            });

        }

        function openWilayah(point) {

            overviewOnly = false;
            opened = true;

            wilayahAwal = point;
            body.replaceChildren();

            lastSignature = '';

            lastDetail = '';

            scroll.scrollTop = 0;

            options.hideTooltip();

            schedule();

        }

        function openRute() {

            overviewOnly = false;

            /*
             * Jika berasal dari detail wilayah,
             * pertahankan wilayah sebagai tujuan kembali.
             */

            if (!opened) {

                wilayahAwal = null;

            }

            opened = true;

            lastSignature = '';

            lastDetail = '';

            scroll.scrollTop = 0;

            options.hideTooltip();

            schedule();

        }

        function close(clearSelection = true) {

            overviewOnly = false;
            opened = false;

            wilayahAwal = null;

            host.hidden = true;

            delete canvas.dataset.detailCardOpen;

            lastSignature = '';

            lastDetail = '';

            options.hideTooltip();

            if (clearSelection) {

                options.onClose();

            }

        }

        closeButton.addEventListener(

            'click',

            () => close(true)

        );

        back.addEventListener(

            'click',

            () => {

                if (wilayahAwal) {

                    options.onWilayah(wilayahAwal);

                }

            }

        );

        /*
         * Teruskan interaksi card ke tombol asli.
         *
         * Filter arah, pilihan laporan dan fokus rute
         * menggunakan event handler IAS sebelumnya.
         */

        body.addEventListener(

            'click',

            event => {

                const button = event.target.closest(

                    '[data-route-index], [data-pk-arah]'

                );

                if (!button) {

                    return;

                }

                event.preventDefault();

                event.stopPropagation();

                const attr = button.hasAttribute(
                    'data-route-index'
                )

                    ? 'data-route-index'

                    : 'data-pk-arah';

                const value =
                    button.getAttribute(attr);

                const target = [

                    ...original.querySelectorAll(
                        '[' + attr + ']'
                    )

                ].find(node =>

                    node.getAttribute(attr) === value

                );

                if (target) {

                    target.click();

                    schedule();

                }

            }

        );

        /*
         * Jika fokus keyboard berada pada card,
         * Escape dapat menutup card.
         *
         * Event Escape fullscreen global
         * tidak diubah.
         */

        host.addEventListener(

            'keydown',

            event => {

                if (event.key === 'Escape') {

                    event.stopPropagation();

                    event.preventDefault();

                    close(true);

                }

            }

        );

        host.addEventListener(

            'pointerenter',

            options.hideTooltip

        );

        /*
         * Pantau detail utama.
         *
         * Card mengikuti perubahan filter, arah
         * konektivitas, detail pengajuan dan reset.
         */

        const observer = new MutationObserver(

            schedule

        );

        observer.observe(

            original,

            {

                childList: true,

                subtree: true,

                characterData: true

            }

        );

        if (typeof ResizeObserver !== 'undefined') {

            const resize = new ResizeObserver(

                schedule

            );

            [

                canvas,

                canvas.querySelector('.pk-legend'),

                canvas.querySelector('.pk-map-tools')

            ].filter(Boolean).forEach(node => {

                resize.observe(node);

            });

        }

        document.addEventListener(

            'fullscreenchange',

            schedule

        );

        window.addEventListener(

            'resize',

            schedule

        );

        return {

            openWilayah,

            openRute,

            close,

            schedule,

            isOpen: () => opened

        };

    }

    window.IASInteractiveDetailCard = {

        create

    };

})();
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

                <div class="pk-interactive-section">

                    <div class="pk-interactive-section-title">

                        Rincian hubungan konektivitas

                    </div>

                    <div class="pk-interactive-body"></div>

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

        function renderSummary(data) {

            const signature =
                JSON.stringify(data);

            if (signature === lastSignature) {

                return;

            }

            lastSignature = signature;

            summary.replaceChildren();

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
                ),

                section(
                    'Potensi komoditas',
                    tags(data.komoditas, false)
                )

            );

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

            body.innerHTML = detail;

            /*
             * Hindari ID ganda dari salinan panel detail.
             */

            body.querySelectorAll('[id]')
                .forEach(node =>
                    node.removeAttribute('id')
                );

            scroll.scrollTop = scrollTop;

        }

        function render() {

            if (!opened) {

                return;

            }

            const state = options.getState();

            if (!state.wilayah && !state.rute) {

                close(false);

                return;

            }

            host.hidden = false;

            canvas.dataset.detailCardOpen = 'true';

            options.hideTooltip();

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

            opened = true;

            wilayahAwal = point;

            lastSignature = '';

            lastDetail = '';

            scroll.scrollTop = 0;

            options.hideTooltip();

            schedule();

        }

        function openRute() {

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
/* IAS CONNECTIVITY EXPORT */

(function () {
    'use strict';

    const $ = id => document.getElementById(id);

    const format = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 2
    });

    const esc = value => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    function timestamp() {
        return new Intl.DateTimeFormat('en-CA', {
            timeZone: 'Asia/Jakarta',
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hourCycle: 'h23'
        }).formatToParts(new Date())
            .filter(x => x.type !== 'literal')
            .map(x => x.value)
            .join('');
    }

    function waktuEkspor() {
        return new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            dateStyle: 'long',
            timeStyle: 'medium'
        }).format(new Date()) + ' WIB';
    }

    function download(blob, nama) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');

        a.href = url;
        a.download = nama;

        document.body.appendChild(a);
        a.click();
        a.remove();

        setTimeout(() => URL.revokeObjectURL(url), 30000);
    }

    function safeCsvCell(value) {
        if (
            typeof value === 'number'
            && Number.isFinite(value)
        ) {
            return String(value);
        }

        let text = String(value ?? '');

        /*
         * Cegah spreadsheet formula injection
         * termasuk awalan whitespace.
         */

        if (
            /^[\s\uFEFF]*[=+\-@]/.test(text)
            || /^[\t\r\n]/.test(text)
        ) {
            text = "'" + text;
        }

        return '"' + text.replace(/"/g, '""') + '"';
    }

    function buatCsv(rows) {
        return '\uFEFF' + rows.map(row =>
            row.map(safeCsvCell).join(',')
        ).join('\r\n');
    }

    function exportCsv(data) {
        const rows = [[
            'No',
            'ID Hubungan',
            'Nomor Laporan',
            'Tanggal Pengajuan',
            'Daerah Asal',
            'Provinsi Asal',
            'Daerah Tujuan',
            'Provinsi Tujuan',
            'Moda',
            'Klasifikasi',
            'Jarak Lurus (km)'
        ]];

        data.routes.forEach((r, i) => {
            rows.push([
                i + 1,
                r.id_hubungan,
                r.laporan,
                r.tanggal_pengajuan,
                r.asal_nama,
                r.asal_provinsi,
                r.tujuan_nama,
                r.tujuan_provinsi,
                r.moda,
                r.klasifikasi,
                r.jarak
            ]);
        });

        download(
            new Blob([buatCsv(rows)], {
                type: 'text/csv;charset=utf-8'
            }),
            'IAS-Hubungan-' + timestamp() + '.csv'
        );
    }

    async function exportXlsx(data, config) {
        const ids = [...new Set(
            data.routes.map(r => Number(r.id_hubungan))
        )];

        if (ids.some(id => !Number.isSafeInteger(id) || id < 1)) {
            throw new Error('ID hubungan tidak valid.');
        }

        if (ids.length > 20000) {
            throw new Error(
                'Maksimal 20.000 hubungan per ekspor. Persempit filter.'
            );
        }

        const response = await fetch(config.url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': config.csrf
            },
            body: JSON.stringify({
                ids,
                sektor: data.sektor || null,
                komoditas: data.komoditas || null,
                periode_awal: data.periode?.awal || null,
                periode_akhir: data.periode?.akhir || null,
                mode: data.mode,
                keterangan_filter: data.filterText.slice(0, 2000)
            })
        });

        if (!response.ok) {
            let message = 'Ekspor Excel gagal (' + response.status + ').';

            try {
                const error = await response.json();
                message = error.message || message;
            } catch (_) {}

            throw new Error(message);
        }

        const type = response.headers.get('content-type') || '';

        if (!type.includes('spreadsheetml.sheet')) {
            throw new Error(
                'Respons Excel tidak valid. Periksa sesi login.'
            );
        }

        download(
            await response.blob(),
            'IAS-Konektivitas-' + timestamp() + '.xlsx'
        );
    }

    // ==========================================
    // KONVERSI SVG MENJADI GAMBAR
    // ==========================================

    function salinSvgAktif() {
        const original = $('pk-map');

        if (!original) {
            throw new Error('SVG peta tidak ditemukan.');
        }

        const rect = original.getBoundingClientRect();

        const width = Math.round(rect.width);
        const height = Math.round(rect.height);

        if (width < 40 || height < 40) {
            throw new Error('Area peta belum siap.');
        }

        const clone = original.cloneNode(true);

        const originalNodes = [
            original,
            ...original.querySelectorAll('*')
        ];

        const copiedNodes = [
            clone,
            ...clone.querySelectorAll('*')
        ];

        /*
         * Style dari Blade/CSS harus disalin
         * karena SVG hasil serialisasi berdiri sendiri.
         */

        const properties = [
            'fill',
            'fill-opacity',
            'fill-rule',
            'stroke',
            'stroke-opacity',
            'stroke-width',
            'stroke-linecap',
            'stroke-linejoin',
            'stroke-dasharray',
            'stroke-dashoffset',
            'vector-effect',
            'paint-order',
            'opacity',
            'visibility',
            'display',
            'font-family',
            'font-size',
            'font-weight',
            'font-style',
            'letter-spacing',
            'text-anchor',
            'dominant-baseline',
            'shape-rendering'
        ];

        originalNodes.forEach((node, i) => {
            const style = getComputedStyle(node);
            const copy = copiedNodes[i];

            properties.forEach(property => {
                const value = style.getPropertyValue(property);

                if (value) {
                    copy.style.setProperty(property, value);
                }
            });

            // Hindari referensi eksternal dan efek yang
            // tidak dibutuhkan dalam hasil ekspor.

            copy.style.setProperty('filter', 'none');
            copy.style.setProperty('transition', 'none');
            copy.style.setProperty('animation', 'none');
        });

        clone.querySelectorAll('title, script, foreignObject')
            .forEach(node => node.remove());

        clone.setAttribute(
            'xmlns',
            'http://www.w3.org/2000/svg'
        );

        clone.setAttribute('width', String(width));
        clone.setAttribute('height', String(height));

        clone.style.setProperty('width', width + 'px');
        clone.style.setProperty('height', height + 'px');

        clone.style.setProperty('position', 'static');
        clone.style.setProperty('background', 'transparent');

        const xml = new XMLSerializer()
            .serializeToString(clone);

        return {xml, width, height};
    }

    function loadSvgImage(xml) {
        return new Promise((resolve, reject) => {
            const blob = new Blob([xml], {
                type: 'image/svg+xml;charset=utf-8'
            });

            const url = URL.createObjectURL(blob);
            const image = new Image();

            image.onload = () => {
                URL.revokeObjectURL(url);
                resolve(image);
            };

            image.onerror = () => {
                URL.revokeObjectURL(url);
                reject(new Error('Gagal merender SVG peta.'));
            };

            image.src = url;
        });
    }

    function wrapLines(ctx, text, maxWidth) {
        const result = [];
        let line = '';

        const words = String(text ?? '')
            .trim()
            .split(/\s+/);

        for (const word of words) {
            const candidate = line
                ? line + ' ' + word
                : word;

            if (
                line &&
                ctx.measureText(candidate).width > maxWidth
            ) {
                result.push(line);
                line = word;
            } else {
                line = candidate;
            }
        }

        if (line) {
            result.push(line);
        }

        return result;
    }

    // ==========================================
    // LEGENDA AKTUAL PETA
    // ==========================================

    function bacaLegenda() {
        return [...document.querySelectorAll(
            '#pk-canvas .pk-legend-row'
        )].map(row => {
            const heading = row.querySelector(
                '.pk-legend-heading'
            )?.textContent.trim() || '';

            const items = [...row.querySelectorAll(
                '.pk-legend-item'
            )].map(item => {
                const dot = item.querySelector('.pk-dot');
                const line = item.querySelector('.pk-line-legend');

                let color = '#52677a';
                let weight = 3;

                if (dot) {
                    color = getComputedStyle(dot)
                        .backgroundColor;
                }

                if (line) {
                    const style = getComputedStyle(line);

                    color = style.borderTopColor;

                    weight = Math.max(
                        1,
                        parseFloat(style.borderTopWidth) || 3
                    );
                }

                return {
                    label: item.textContent.trim(),
                    kind: dot ? 'dot' : 'line',
                    color,
                    weight
                };
            });

            return {heading, items};
        });
    }

    function layoutLegenda(ctx, groups, width) {
        const operations = [];
        const maxWidth = width - 40;
        let y = 0;

        groups.forEach(group => {
            operations.push({
                type: 'heading',
                x: 20,
                y,
                label: group.heading
            });

            y += 22;

            let x = 20;

            ctx.font = '12px Arial';

            group.items.forEach(item => {
                const labelWidth = ctx.measureText(item.label).width;

                const itemWidth = Math.min(
                    labelWidth + 46,
                    maxWidth
                );

                if (
                    x > 20 &&
                    x + itemWidth > width - 20
                ) {
                    x = 20;
                    y += 22;
                }

                operations.push({
                    ...item,
                    type: 'item',
                    x,
                    y
                });

                x += itemWidth;
            });

            y += 28;
        });

        return {
            operations,
            height: y
        };
    }

    function drawLegenda(ctx, layout, offsetY) {
        layout.operations.forEach(op => {
            const y = offsetY + op.y;

            if (op.type === 'heading') {
                ctx.fillStyle = '#334760';
                ctx.font = 'bold 12px Arial';
                ctx.fillText(op.label, op.x, y);
                return;
            }

            ctx.strokeStyle = op.color;
            ctx.fillStyle = op.color;

            if (op.kind === 'dot') {
                ctx.beginPath();
                ctx.arc(op.x + 9, y - 4, 4.5, 0, Math.PI * 2);
                ctx.fill();
            } else {
                ctx.lineWidth = op.weight;
                ctx.lineCap = 'round';

                ctx.beginPath();
                ctx.moveTo(op.x, y - 4);
                ctx.lineTo(op.x + 20, y - 4);
                ctx.stroke();
            }

            ctx.font = '12px Arial';
            ctx.fillStyle = '#475569';
            ctx.fillText(op.label, op.x + 28, y);
        });
    }

    // ==========================================
    // HASIL PNG DENGAN HEADER DAN LEGENDA
    // ==========================================

    async function buatCanvasPeta(data) {
        const snapshot = salinSvgAktif();
        const legend = bacaLegenda();

        const image = await loadSvgImage(snapshot.xml);

        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        const width = Math.max(760, snapshot.width);

        ctx.font = '12px Arial';

        const filters = wrapLines(
            ctx,
            data.filterText,
            width - 40
        );

        const legendLayout = layoutLegenda(
            ctx,
            legend,
            width
        );

        const headerHeight = 103 + filters.length * 18;

        const mapHeight = snapshot.height;

        const note = wrapLines(
            ctx,
            'Garis menunjukkan kebutuhan konektivitas, bukan lintasan transportasi aktual. Jarak = garis lurus Haversine. Batas dan label geografis bersifat referensi.',
            width - 40
        );

        const height =
            headerHeight +
            mapHeight +
            legendLayout.height +
            note.length * 17 +
            65;

        const scale = Math.min(
            2,
            4096 / Math.max(width, height),
            Math.sqrt(16000000 / (width * height))
        );

        canvas.width = Math.ceil(width * scale);
        canvas.height = Math.ceil(height * scale);

        ctx.scale(scale, scale);

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, width, height);

        ctx.fillStyle = '#18324f';
        ctx.font = 'bold 22px Arial';
        ctx.fillText('IAS - Peta Konektivitas Regional', 20, 32);

        ctx.fillStyle = '#64748b';
        ctx.font = '13px Arial';

        ctx.fillText(
            'INTRAM | ' + data.exportedAt,
            20,
            55
        );

        ctx.fillStyle = '#087f83';
        ctx.font = 'bold 12px Arial';

        ctx.fillText(
            format.format(data.routes.length) +
            ' hubungan | Mode: ' + data.modeLabel,
            20,
            76
        );

        ctx.fillStyle = '#64748b';
        ctx.font = '12px Arial';

        filters.forEach((line, i) => {
            ctx.fillText(line, 20, 95 + i * 18);
        });

        ctx.fillStyle = '#dcebf2';

        ctx.fillRect(
            0,
            headerHeight,
            width,
            mapHeight
        );

        ctx.drawImage(
            image,
            (width - snapshot.width) / 2,
            headerHeight,
            snapshot.width,
            mapHeight
        );

        drawLegenda(
            ctx,
            legendLayout,
            headerHeight + mapHeight + 24
        );

        ctx.fillStyle = '#64748b';
        ctx.font = '12px Arial';

        const noteY =
            headerHeight +
            mapHeight +
            legendLayout.height +
            25;

        note.forEach((line, i) => {
            ctx.fillText(line, 20, noteY + i * 17);
        });

        ctx.fillStyle = '#94a3b8';
        ctx.font = '11px Arial';

        ctx.fillText(
            'Sumber: IAS - Data pengajuan berstatus Verifikasi Final',
            20,
            height - 13
        );

        return canvas;
    }

    async function exportPng(data) {
        const canvas = await buatCanvasPeta(data);

        const blob = await new Promise(resolve =>
            canvas.toBlob(resolve, 'image/png')
        );

        if (!blob) {
            throw new Error('Gagal membuat gambar PNG.');
        }

        download(
            blob,
            'IAS-Peta-' + timestamp() + '.png'
        );
    }

    // ==========================================
    // LAPORAN CETAK / PDF
    // ==========================================

    function tabelHtml(headers, rows) {
        return '<table><thead><tr>' +
            headers.map(h => '<th>' + esc(h) + '</th>').join('') +
            '</tr></thead><tbody>' +
            rows.map(row =>
                '<tr>' +
                row.map(v => '<td>' + esc(v) + '</td>').join('') +
                '</tr>'
            ).join('') +
            '</tbody></table>';
    }

    function rankingHtml(items) {
        return tabelHtml(
            [
                'No.',
                'Wilayah',
                'Hubungan',
                'Pasangan wilayah',
                'Laporan',
                'Moda'
            ],
            items.map((r, i) => [
                i + 1,
                r.nama,
                r.hubungan,
                r.pasangan,
                r.laporan,
                r.moda
            ])
        );
    }

    function buatKomoditasUnik(data) {
        const seen = new Set();
        const totals = new Map();
        let missing = 0;

        data.routes.forEach(r => {
            r.komoditas.forEach(k => {
                const id = String(k.id_entri || '');

                if (!id || seen.has(id)) {
                    return;
                }

                seen.add(id);

                const satuan = String(k.satuan || '').trim();

                const valid =
                    satuan !== ''
                    && k.jumlah !== null
                    && String(k.jumlah).trim() !== ''
                    && Number.isFinite(Number(k.jumlah));

                if (!valid) {
                    missing++;
                    return;
                }

                const normalize = value => String(value || '')
                    .trim()
                    .replace(/\s+/g, ' ')
                    .toLowerCase();

                const key = JSON.stringify([
                    normalize(k.nama),
                    normalize(satuan)
                ]);

                if (!totals.has(key)) {
                    totals.set(key, {
                        nama: k.nama,
                        satuan,
                        total: 0
                    });
                }

                totals.get(key).total += Number(k.jumlah);
            });
        });

        return {
            entries: seen.size,
            missing,
            totals: [...totals.values()].sort((a, b) =>
                a.nama.localeCompare(b.nama, 'id') ||
                a.satuan.localeCompare(b.satuan, 'id')
            )
        };
    }

    async function exportPdf(data, popup) {
        if (!popup || popup.closed) {
            throw new Error(
                'Popup diblokir browser. Izinkan popup untuk IAS.'
            );
        }

        const canvas = await buatCanvasPeta(data);
        const image = canvas.toDataURL('image/png');

        if (popup.closed) {
            throw new Error('Jendela cetak ditutup.');
        }

        const commodities = buatKomoditasUnik(data);

        const stats = [
            ['Hubungan konektivitas', data.routes.length],
            ['Daerah asal', data.stats.asal],
            ['Daerah tujuan', data.stats.tujuan],
            ['Provinsi asal', data.stats.provinsi],
            ['Laporan unik', data.stats.laporan],
            ['Moda', data.stats.moda]
        ];

        const html = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>IAS - Laporan Konektivitas Regional</title>
<style>
@page { size: A4 landscape; margin: 12mm; }
* { box-sizing: border-box; }
body {
    margin: 0;
    color: #18324f;
    background: #fff;
    font: 12px/1.5 Arial, sans-serif;
}
h1 { font-size: 24px; margin: 0 0 5px; }
h2 {
    font-size: 15px;
    margin: 20px 0 10px;
    padding-bottom: 5px;
    border-bottom: 1px solid #dce5ee;
    break-after: avoid;
}
p { margin: 5px 0; }
.meta {
    color: #64748b;
    font-size: 11px;
    overflow-wrap: anywhere;
}
.header {
    padding-bottom: 12px;
    border-bottom: 3px solid #087f83;
}
.stats {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 8px;
    margin: 16px 0;
}
.stat {
    border: 1px solid #dce5ee;
    border-radius: 7px;
    padding: 10px;
}
.stat strong {
    display: block;
    font-size: 21px;
    color: #087f83;
}
.stat span { color: #64748b; font-size: 10px; }
.map {
    display: block;
    width: 100%;
    max-height: 138mm;
    object-fit: contain;
    border: 1px solid #dce5ee;
}
.map-page { break-after: page; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 12px;
    font-size: 10px;
}
th, td {
    padding: 7px 8px;
    border: 1px solid #dce5ee;
    text-align: left;
    overflow-wrap: anywhere;
}
th { background: #eaf1f5; color: #18324f; }
tr { break-inside: avoid; }
thead { display: table-header-group; }
.note {
    font-size: 10px;
    color: #64748b;
    margin-top: 12px;
}
.actions {
    padding: 12px;
    background: #eef4f7;
    text-align: right;
}
.actions button {
    border: 0;
    padding: 10px 15px;
    background: #087f83;
    color: #fff;
    border-radius: 5px;
    cursor: pointer;
}
@media print {
    .actions { display: none; }
    body {
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
}
@media screen {
    body { max-width: 1200px; margin: 20px auto; padding: 20px; }
}
</style>
</head>
<body>
<div class="actions">
    <button id="ias-print">Cetak / Simpan PDF</button>
</div>

<section class="map-page">
    <div class="header">
        <h1>Laporan Analisis Konektivitas Regional</h1>
        <p>IAS - INTRAM</p>
        <p class="meta">${esc(data.exportedAt)}</p>
        <p class="meta">${esc(data.filterText)}</p>
    </div>

    <div class="stats">
        ${stats.map(([label, value]) => `
            <div class="stat">
                <strong>${format.format(value)}</strong>
                <span>${esc(label)}</span>
            </div>
        `).join('')}
    </div>

    <img class="map" id="ias-print-map"
        src="${image}"
        alt="Peta konektivitas regional">

    <p class="note">
        Statistik mencakup seluruh hubungan sesuai filter utama.
        Gambar mengikuti posisi dan zoom peta saat ekspor.
    </p>
</section>

<section>
    <h2>Top 5 Daerah Asal</h2>
    ${rankingHtml(data.topAsal)}

    <h2>Top 5 Daerah Tujuan</h2>
    ${rankingHtml(data.topTujuan)}

    <h2>Akumulasi Komoditas per Satuan</h2>

    ${tabelHtml(
        ['No.', 'Komoditas', 'Satuan', 'Total'],
        commodities.totals.map((k, i) => [
            i + 1,
            k.nama,
            k.satuan,
            format.format(k.total)
        ])
    )}

    <p class="note">
        ${format.format(commodities.entries)} rincian komoditas unik.
        ${format.format(commodities.missing)} rincian tanpa jumlah
        atau satuan valid tidak dijumlahkan.
        Komoditas multimoda dihitung satu kali per entri.
    </p>

    <h2>Rincian Hubungan Konektivitas</h2>

    ${tabelHtml(
        [
            'No.',
            'Laporan',
            'Tanggal',
            'Asal',
            'Tujuan',
            'Moda',
            'Klasifikasi',
            'Jarak (km)'
        ],
        data.routes.map((r, i) => [
            i + 1,
            r.laporan,
            r.tanggal_pengajuan || '-',
            r.asal_nama,
            r.tujuan_nama,
            r.moda,
            r.klasifikasi,
            r.jarak
        ])
    )}

    <p class="note">
        Sumber: IAS. Data pengajuan berstatus Verifikasi Final.
        Garis konektivitas merupakan representasi kebutuhan,
        bukan lintasan transportasi aktual.
    </p>
</section>
</body>
</html>`;

        popup.document.open();
        popup.document.write(html);
        popup.document.close();

        popup.document.getElementById('ias-print')
            .addEventListener('click', () => popup.print());

        const img = popup.document.getElementById('ias-print-map');

        if (img && img.decode) {
            try {
                await img.decode();
            } catch (_) {}
        }

        popup.focus();
        popup.print();
    }

    // ==========================================
    // EVENT MENU EKSPOR
    // ==========================================

    function create(config) {
        const menu = $('pk-export-menu');
        const trigger = $('pk-export-button');
        const status = $('pk-export-status');

        if (!menu || !trigger || !status) {
            return;
        }

        let busy = false;

        function close() {
            menu.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        }

        function message(text, error = false) {
            status.textContent = text;
            status.hidden = !text;
            status.classList.toggle('error', error);
        }

        trigger.addEventListener('click', event => {
            event.stopPropagation();

            if (busy) {
                return;
            }

            menu.hidden = !menu.hidden;

            trigger.setAttribute(
                'aria-expanded',
                String(!menu.hidden)
            );

            message('');
        });

        document.addEventListener('click', event => {
            if (!event.target.closest('#pk-export-wrap')) {
                close();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !menu.hidden) {
                close();
                trigger.focus();
            }
        });

        menu.addEventListener('click', async event => {
            const button = event.target.closest('[data-pk-export]');

            if (!button || busy) {
                return;
            }

            const type = button.dataset.pkExport;

            close();

            let popup = null;

            if (type === 'pdf') {
                popup = window.open('', '_blank');

                if (popup) {
                    popup.opener = null;
                    popup.document.title = 'Menyiapkan laporan IAS';
                    popup.document.body.textContent =
                        'Menyiapkan laporan konektivitas...';
                }
            }

            busy = true;
            trigger.disabled = true;

            message('Menyiapkan hasil ekspor...');

            try {
                config.beforeExport();

                const data = config.getData();

                data.exportedAt = waktuEkspor();

                if (type === 'xlsx') {
                    await exportXlsx(data, config);
                } else if (type === 'csv') {
                    exportCsv(data);
                } else if (type === 'png') {
                    await exportPng(data);
                } else if (type === 'pdf') {
                    await exportPdf(data, popup);
                } else {
                    throw new Error('Format ekspor tidak dikenal.');
                }

                message('');

            } catch (error) {
                if (popup && !popup.closed) {
                    popup.close();
                }

                console.error('[IAS] Ekspor:', error);

                message(
                    error.message || 'Ekspor gagal.',
                    true
                );

            } finally {
                busy = false;
                trigger.disabled = false;
            }
        });
    }

    window.IASPetaExport = {
        create,
        safeCsvCell,
        buatCsv,
        buatKomoditasUnik
    };

})();
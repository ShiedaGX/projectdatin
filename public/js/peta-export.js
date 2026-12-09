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

    // IAS V71A: shared authorized export request; no routing request.
    async function requestReport(data, config, formatLaporan) {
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
                format_laporan: formatLaporan,
                ...(formatLaporan === 'pdf' ? {peta_jpeg: data.petaJpeg} : {}),
                sektor: data.sektor || null,
                komoditas: data.komoditas || null,
                periode_awal: data.periode?.awal || null,
                periode_akhir: data.periode?.akhir || null,
                mode: data.mode,
                keterangan_filter: data.filterText.slice(0, 2000),
                analisis_perjalanan: data.analisisPerjalanan || []
            })
        });

        if (!response.ok) {
            let message = 'Ekspor laporan gagal (' + response.status + ').';

            try {
                const error = await response.json();
                message = error.message || message;
            } catch (_) {}

            throw new Error(message);
        }

        return response;
    }

    async function exportXlsx(data, config) {
        const response = await requestReport(data, config, 'xlsx');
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
            'IAS | ' + data.exportedAt,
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
            'Sumber: IAS - Data sesuai cakupan akun dan filter aktif',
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

    // Render the same row sections as Excel, without re-aggregating commodity data.
    function printReportSections(report) {
        if (!Array.isArray(report.rows) || !Array.isArray(report.bold)) {
            throw new Error('Respons laporan cetak tidak valid.');
        }
        const bold = new Set(report.bold);
        const out = [];
        // IAS V71A1: compact print layout; preserve all authorized data.
        let header = null, rows = [], metadata = [];
        const columnWeight = value => {
            const label = String(value).toLowerCase();
            if (/^no\.?$|^urutan$|^peringkat$/.test(label)) return 0.65;
            if (/^no analisis$|^moda$|^sisi$/.test(label)) return 1;
            if (/catatan|keterangan|hasil pemeriksaan/.test(label)) return 2.6;
            if (/daerah|fasilitas|komoditas|sektor|wilayah|sumber/.test(label)) return 1.65;
            if (/jarak|jumlah|durasi|radius|id |satuan/.test(label)) return 1.2;
            return 1.4;
        };
        const columns = labels => {
            const weights = labels.map(columnWeight);
            const total = weights.reduce((a,b) => a+b, 0);
            return '<colgroup>' + weights.map(w => '<col style="width:' + (100*w/total).toFixed(3) + '%">').join('') + '</colgroup>';
        };
        const td = (value, label) => {
            const numeric = typeof value === 'number' || /^(nomor laporan|tanggal pengajuan)$/i.test(String(label));
            return '<td' + (numeric ? ' class="report-nowrap"' : '') + '>' + esc(cell(value)) + '</td>';
        };
        const cell = v => typeof v === 'number'
            ? new Intl.NumberFormat('id-ID', {maximumFractionDigits: 3}).format(v)
            : String(v ?? '');
        const flush = () => {
            if (metadata.length) {
                out.push('<table class="report-meta"><tbody>' + metadata.map(r =>
                    '<tr><th>' + esc(cell(r[0])) + '</th><td>' + esc(cell(r[1])) + '</td></tr>'
                ).join('') + '</tbody></table>');
            }
            if (header) {
                if (header.includes('Hasil pemeriksaan dan alternatif')) {
                    // Long narrative references are much more readable as full-width blocks.
                    rows.forEach(r => {
                        if (r.length === 1) { out.push('<p class="note">' + esc(cell(r[0])) + '</p>'); return; }
                        out.push('<div class="reference-entry"><h3>' + esc(cell(r[6])) + '</h3><p class="meta">' +
                            esc([r[1], r[2] + ' → ' + r[3], r[4] + ' → ' + r[5]].join(' | ')) +
                            '</p><p>' + esc(cell(r[7])) + '</p></div>');
                    });
                } else {
                    out.push('<table class="report-data">' + columns(header) + '<thead><tr>' + header.map(v => '<th>' + esc(cell(v)) + '</th>').join('') +
                        '</tr></thead><tbody>' + rows.map(r => r.length === 1
                            ? '<tr><td colspan="' + header.length + '">' + esc(cell(r[0])) + '</td></tr>'
                            : '<tr>' + header.map((label,i) => td(r[i], label)).join('') + '</tr>'
                        ).join('') + '</tbody></table>');
                }
            }
            header = null; rows = []; metadata = [];
        };
        report.rows.forEach((r,i) => {
            if (!Array.isArray(r)) throw new Error('Baris laporan tidak valid.');
            if (!r.length) { flush(); return; }
            if (bold.has(i) && r.length === 1) { flush(); out.push('<h2>' + esc(cell(r[0])) + '</h2>'); return; }
            if (bold.has(i)) { flush(); header = r; return; }
            if (header) rows.push(r);
            else if (r.length === 2) metadata.push(r);
            else { flush(); out.push('<p class="note">' + esc(r.map(cell).join(' | ')) + '</p>'); }
        });
        flush();
        return out.join('');
    }

    // IAS V71A2: direct PDF download, independent of browser printer.
    async function exportPdf(data, config) {
        const source = await buatCanvasPeta(data);
        const scale = Math.min(1, 1800 / Math.max(source.width, source.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.floor(source.width * scale));
        canvas.height = Math.max(1, Math.floor(source.height * scale));
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(source, 0, 0, canvas.width, canvas.height);
        data.petaJpeg = canvas.toDataURL('image/jpeg', 0.85);
        const response = await requestReport(data, config, 'pdf');
        if (!(response.headers.get('content-type') || '').includes('application/pdf')) {
            throw new Error('Respons PDF tidak valid. Periksa sesi login.');
        }
        download(await response.blob(), 'IAS-Konektivitas-' + timestamp() + '.pdf');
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
                    await exportPdf(data, config);
                } else {
                    throw new Error('Format ekspor tidak dikenal.');
                }

                message('');

            } catch (error) {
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